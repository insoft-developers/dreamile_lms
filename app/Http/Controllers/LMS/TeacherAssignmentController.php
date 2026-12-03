<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAssignment;
use App\Models\DcClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherAssignmentController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    private function authorizeClass(DcClass $kelas, $teacher): void
    {
        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id,
            403,
            'Anda tidak memiliki akses ke kelas ini.'
        );
    }

    /**
     * Daftar kelas untuk Tugas atau Ujian.
     */
    public function classes(string $type)
    {
        $teacher = $this->teacher();

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        $kelas = DcClass::where('teacher_id', $teacher->id)
            ->where('is_active', 1)
            ->withCount([
                'assignments as assignments_count' => function ($query) use ($type) {
                    $query->where('type', $type);
                }
            ])
            ->orderBy('name')
            ->get();

        $judul = $type === 'assignment' ? 'Tugas' : 'Ujian';

        $view = $type === 'assignment'
            ? 'dosen-tugas'
            : 'dosen-ujian';

        return view('lms.dosen.assignments.classes', compact(
            'kelas',
            'type',
            'judul',
            'view'
        ));
    }

    /**
     * Daftar tugas atau ujian dalam satu kelas.
     */
    public function index(DcClass $kelas, string $type)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        $assignments = DcAssignment::where('class_id', $kelas->id)
            ->where('teacher_id', $teacher->id)
            ->where('type', $type)
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        $judul = $type === 'assignment' ? 'Tugas' : 'Ujian';

        $view = $type === 'assignment'
            ? 'dosen-tugas'
            : 'dosen-ujian';

        return view('lms.dosen.assignments.index', compact(
            'kelas',
            'assignments',
            'type',
            'judul',
            'view'
        ));
    }

    public function create(DcClass $kelas, string $type)
    {
        $teacher = $this->teacher();
        $this->authorizeClass($kelas, $teacher);

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        $judul = $type === 'assignment' ? 'Tugas' : 'Ujian';
        $view = $type === 'assignment' ? 'dosen-tugas' : 'dosen-ujian';

        $assignment = null;

        return view(
            'lms.dosen.assignments.form',
            compact('kelas', 'assignment', 'type', 'judul', 'view')
        );
    }

    public function store(Request $request, DcClass $kelas, string $type)
    {
        $teacher = $this->teacher();
        $this->authorizeClass($kelas, $teacher);

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_at' => 'nullable|date',
            'deadline_at' => 'nullable|date|after_or_equal:start_at',
            'duration_minutes' => 'nullable|integer|min:1',
            'max_score' => 'required|numeric|min:0.01',
        ]);

        $validated['class_id'] = $kelas->id;
        $validated['teacher_id'] = $teacher->id;
        $validated['type'] = $type;
        $validated['is_published'] = $request->boolean('is_published');

        DcAssignment::create($validated);

        return redirect()
            ->route(
                $type === 'assignment' ? 'teacher.tugas.index' : 'teacher.ujian.index',
                $kelas->id
            )
            ->with(
                'success',
                ($type === 'assignment' ? 'Tugas' : 'Ujian') . ' berhasil ditambahkan.'
            );
    }

    public function edit(DcClass $kelas, DcAssignment $assignment, string $type)
    {
        $teacher = $this->teacher();
        $this->authorizeClass($kelas, $teacher);

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                $assignment->type === $type,
            404
        );

        $judul = $type === 'assignment' ? 'Tugas' : 'Ujian';
        $view = $type === 'assignment' ? 'dosen-tugas' : 'dosen-ujian';

        return view(
            'lms.dosen.assignments.form',
            compact('kelas', 'assignment', 'type', 'judul', 'view')
        );
    }

    public function update(Request $request, DcClass $kelas, DcAssignment $assignment, string $type)
    {
        $teacher = $this->teacher();
        $this->authorizeClass($kelas, $teacher);

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                $assignment->type === $type,
            404
        );

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_at' => 'nullable|date',
            'deadline_at' => 'nullable|date|after_or_equal:start_at',
            'duration_minutes' => 'nullable|integer|min:1',
            'max_score' => 'required|numeric|min:0.01',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        $assignment->update($validated);

        return redirect()
            ->route(
                $type === 'assignment' ? 'teacher.tugas.index' : 'teacher.ujian.index',
                $kelas->id
            )
            ->with('success', ($type === 'assignment' ? 'Tugas' : 'Ujian') . ' berhasil diperbarui.');
    }

    public function toggle(
        DcClass $kelas,
        DcAssignment $assignment
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $type = $assignment->type;

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id,
            404
        );

        $assignment->update([
            'is_published' => !$assignment->is_published,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                $assignment->is_published
                    ? 'Berhasil dipublikasikan.'
                    : 'Publikasi berhasil dinonaktifkan.'
            );
    }


    public function destroy(
        DcClass $kelas,
        DcAssignment $assignment
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $type = $assignment->type;

        abort_unless(in_array($type, ['assignment', 'quiz']), 404);

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id,
            404
        );

        $assignment->delete();

        return redirect()
            ->route(
                $type === 'assignment'
                    ? 'teacher.tugas.index'
                    : 'teacher.ujian.index',
                $kelas->id
            )
            ->with(
                'success',
                ($type === 'assignment' ? 'Tugas' : 'Ujian') .
                    ' berhasil dihapus.'
            );
    }
}
