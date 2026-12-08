<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcClassSchedule;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClassScheduleController extends Controller
{
    private function authorizeLmsAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1,
            403,
            'Anda tidak memiliki akses Admin LMS.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeLmsAdmin();

        $query = DcClassSchedule::with(['kelas', 'teacher']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhereHas('kelas', function ($kelas) use ($search) {
                        $kelas->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('teacher', function ($teacher) use ($search) {
                        $teacher->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        if ($request->filled('day')) {
            $query->where('day_of_week', $request->day);
        }

        $schedules = $query
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        $totalSchedules = DcClassSchedule::count();
        $activeSchedules = DcClassSchedule::where('is_active', true)->count();
        $inactiveSchedules = DcClassSchedule::where('is_active', false)->count();
        // Ambil semua jadwal aktif
        $calendarSchedules = DcClassSchedule::with(['kelas', 'teacher'])
            ->where('is_active', 1)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        // Siapkan kelompok untuk setiap hari
        $weeklySchedules = [];

        foreach (range(1, 7) as $day) {
            $weeklySchedules[$day] = collect();
        }

        // Masukkan jadwal ke kelompok hari masing-masing
        foreach ($calendarSchedules as $jadwal) {
            $day = (int) $jadwal->day_of_week;

            if (isset($weeklySchedules[$day])) {
                $weeklySchedules[$day]->push($jadwal);
            }
        }



        return view('lms.jadwal.index', [
            'view' => 'lms-admin-jadwal',
            'schedules' => $schedules,
            'classes' => DcClass::where('is_active', true)->orderBy('name')->get(),
            'teachers' => Teacher::where('is_active', true)->orderBy('name')->get(),
            'totalSchedules' => $totalSchedules,
            'activeSchedules' => $activeSchedules,
            'inactiveSchedules' => $inactiveSchedules,
            'weeklySchedules' => $weeklySchedules,
            'days' => [
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
                7 => 'Minggu',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([

            'class_id' => [
                'required',
                Rule::exists('dc_classes', 'id')->where('is_active', 1),
            ],
            'teacher_id' => [
                'required',
                Rule::exists('teachers', 'id')->where('is_active', 1),
            ],
            'subject' => ['required', 'string', 'max:150'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = true;

        $this->checkScheduleConflict($validated);

        DcClassSchedule::create($validated);

        return redirect()
            ->route('lms.admin.jadwal.index')
            ->with('success', 'Jadwal mengajar berhasil ditambahkan.');
    }

    public function update(Request $request, DcClassSchedule $jadwal)
    {
        $this->authorizeLmsAdmin();

        $validated = $request->validate([
            'class_id' => [
                'required',
                Rule::exists('dc_classes', 'id')->where('is_active', 1),
            ],
            'teacher_id' => [
                'required',
                Rule::exists('teachers', 'id')->where('is_active', 1),
            ],
            'subject' => ['required', 'string', 'max:150'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($jadwal->is_active) {
            $this->checkScheduleConflict($validated, $jadwal->id);
        }

        $jadwal->update($validated);

        return redirect()
            ->route('lms.admin.jadwal.index')
            ->with('success', 'Jadwal mengajar berhasil diperbarui.');
    }

    public function toggle(DcClassSchedule $jadwal)
    {
        $this->authorizeLmsAdmin();

        // Jika jadwal nonaktif akan diaktifkan
        if (!$jadwal->is_active) {
            $this->checkScheduleConflict([
                'class_id' => $jadwal->class_id,
                'teacher_id' => $jadwal->teacher_id,
                'day_of_week' => $jadwal->day_of_week,
                'start_time' => substr((string) $jadwal->start_time, 0, 5),
                'end_time' => substr((string) $jadwal->end_time, 0, 5),
            ], $jadwal->id);
        }

        $jadwal->update([
            'is_active' => !$jadwal->is_active,
        ]);

        return back()->with(
            'success',
            $jadwal->is_active
                ? 'Jadwal berhasil diaktifkan.'
                : 'Jadwal berhasil dinonaktifkan.'
        );
    }

    public function destroy(DcClassSchedule $jadwal)
    {
        $this->authorizeLmsAdmin();

        $jadwal->delete();

        return redirect()
            ->route('lms.admin.jadwal.index')
            ->with('success', 'Jadwal mengajar berhasil dihapus.');
    }

    private function checkScheduleConflict(array $data, ?int $ignoreId = null): void
    {
        $query = DcClassSchedule::query()
            ->where('day_of_week', $data['day_of_week'])
            ->where('is_active', true)
            ->where(function ($q) use ($data) {
                $q->where('teacher_id', $data['teacher_id'])
                    ->orWhere('class_id', $data['class_id']);
            })
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $conflict = $query->with(['kelas', 'teacher'])->first();

        if ($conflict) {
            $message = 'Jadwal bentrok dengan jadwal ' .
                $conflict->subject . ' di kelas ' .
                ($conflict->kelas->name ?? '-') .
                ' pada hari ' .
                ($this->days()[$conflict->day_of_week] ?? '-');

            throw ValidationException::withMessages([
                'start_time' => $message,
            ]);
        }
    }

    private function days(): array
    {
        return [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
    }
}
