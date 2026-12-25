<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcOnlineMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TeacherOnlineMeetingController extends Controller
{
    /**
     * Validasi akun dosen yang sedang login.
     */
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless(
            $teacher && $teacher->is_active,
            403,
            'Akun dosen tidak aktif atau belum login.'
        );

        return $teacher;
    }

    /**
     * Ambil kelas yang dimiliki dosen login.
     */
    private function ownedClass($kelasId)
    {
        $teacher = $this->teacher();

        return DcClass::where('teacher_id', $teacher->id)
            ->findOrFail($kelasId);
    }

    /**
     * Daftar kelas yang diajar dosen.
     */
    public function classes()
    {
        $teacher = $this->teacher();

        $classes = DcClass::where('teacher_id', $teacher->id)
            ->withCount('onlineMeetings')
            ->orderBy('name')
            ->get();

        $view = 'dosen-pertemuan-online';

        return view(
            'lms.dosen.online-meetings.classes',
            compact('classes', 'view')
        );
    }

    /**
     * Daftar pertemuan dalam satu kelas.
     */
    public function index($kelas)
    {
        $kelas = $this->ownedClass($kelas);

        $meetings = DcOnlineMeeting::where('class_id', $kelas->id)
            ->with('teacher')
            ->orderByDesc('scheduled_at')
            ->paginate(15);

        $view = 'dosen-pertemuan-online';

        return view(
            'lms.dosen.online-meetings.index',
            compact('kelas', 'meetings', 'view')
        );
    }

    /**
     * Form membuat pertemuan.
     */
    public function create($kelas)
    {
        $kelas = $this->ownedClass($kelas);

        $view = 'dosen-pertemuan-online';

        return view(
            'lms.dosen.online-meetings.create',
            compact('kelas', 'view')
        );
    }

    /**
     * Aturan validasi form pertemuan.
     */
    private function meetingRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'platform' => [
                'required',
                Rule::in([
                    'zoom',
                    'google_meet',
                    'microsoft_teams',
                    'other',
                ]),
            ],
            'meeting_url' => ['required', 'url', 'max:2000'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => [
                'required',
                'integer',
                'min:5',
                'max:600',
            ],
        ];
    }

    /**
     * Simpan jadwal pertemuan.
     */
    public function store(Request $request, $kelas)
    {
        $teacher = $this->teacher();
        $kelas = $this->ownedClass($kelas);

        $validated = $request->validate($this->meetingRules());

        DcOnlineMeeting::create([
            ...$validated,
            'class_id' => $kelas->id,
            'teacher_id' => $teacher->id,
            'status' => 'scheduled',
        ]);

        return redirect()
            ->route('online-meetings.index', $kelas->id)
            ->with('success', 'Pertemuan online berhasil dijadwalkan.');
    }

    /**
     * Pastikan kelas dan pertemuan milik dosen login.
     */
    private function ownedMeeting($kelasId, $meetingId): array
    {
        $kelas = $this->ownedClass($kelasId);

        $meeting = DcOnlineMeeting::where('class_id', $kelas->id)
            ->findOrFail($meetingId);

        return [$kelas, $meeting];
    }

    /**
     * Form edit pertemuan.
     */
    public function edit($kelas, $meeting)
    {
        [$kelas, $meeting] = $this->ownedMeeting($kelas, $meeting);

        $view = 'dosen-pertemuan-online';

        return view(
            'lms.dosen.online-meetings.edit',
            compact('kelas', 'meeting', 'view')
        );
    }

    /**
     * Update jadwal pertemuan.
     */
    public function update(Request $request, $kelas, $meeting)
    {
        [$kelas, $meeting] = $this->ownedMeeting($kelas, $meeting);

        if ($meeting->status !== 'scheduled') {
            return back()->with(
                'error',
                'Hanya pertemuan terjadwal yang dapat diubah.'
            );
        }

        $validated = $request->validate($this->meetingRules());

        $meeting->update($validated);

        return redirect()
            ->route('online-meetings.index', $kelas->id)
            ->with('success', 'Pertemuan online berhasil diperbarui.');
    }

    /**
     * Mulai pertemuan.
     */
    public function start($kelas, $meeting)
    {
        [$kelas, $meeting] = $this->ownedMeeting($kelas, $meeting);

        if ($meeting->status !== 'scheduled') {
            return back()->with(
                'error',
                'Pertemuan tidak dapat dimulai.'
            );
        }

        $meeting->update([
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        return back()->with('success', 'Pertemuan berhasil dimulai.');
    }

    /**
     * Akhiri pertemuan.
     */
    public function finish($kelas, $meeting)
    {
        [$kelas, $meeting] = $this->ownedMeeting($kelas, $meeting);

        if ($meeting->status !== 'ongoing') {
            return back()->with(
                'error',
                'Pertemuan tidak sedang berlangsung.'
            );
        }

        $meeting->update([
            'status' => 'completed',
            'ended_at' => now(),
        ]);

        return back()->with('success', 'Pertemuan berhasil diselesaikan.');
    }

    /**
     * Batalkan pertemuan.
     */
    public function cancel($kelas, $meeting)
    {
        [$kelas, $meeting] = $this->ownedMeeting($kelas, $meeting);

        if ($meeting->status !== 'scheduled') {
            return back()->with(
                'error',
                'Hanya pertemuan terjadwal yang dapat dibatalkan.'
            );
        }

        $meeting->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Pertemuan berhasil dibatalkan.');
    }
}
