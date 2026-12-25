<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcAssignment;
use App\Models\DcExam;
use Illuminate\Support\Facades\Auth;

class TeacherGradeController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    /**
     * Daftar kelas milik dosen.
     */
    public function classes()
    {
        $teacher = $this->teacher();

        $classes = DcClass::query()
            ->where('teacher_id', $teacher->id)
            ->withCount('activeStudents')
            ->withCount('assignments')
            ->withCount('exams')
            ->orderBy('name')
            ->get();

        $view = 'dosen-nilai';

        return view('lms.dosen.grades.classes', compact(
            'classes',
            'view'
        ));
    }

    /**
     * Rekap nilai siswa dalam satu kelas.
     */
    public function index(DcClass $kelas)
    {
        $teacher = $this->teacher();

        abort_unless($kelas->teacher_id == $teacher->id, 403);

        $students = $kelas->activeStudents()
            ->with('customer')
            ->get()
            ->filter(fn ($item) => $item->customer !== null)
            ->values();

        $customerIds = $students
            ->pluck('customer_id')
            ->unique()
            ->values();

        $assignments = DcAssignment::query()
            ->where('class_id', $kelas->id)
            ->with([
                'attempts' => function ($query) use ($customerIds) {
                    $query->whereIn('customer_id', $customerIds)
                        ->with('answers.question')
                        ->orderByDesc('attempt_number')
                        ->orderByDesc('id');
                },
            ])
            ->orderBy('deadline_at')
            ->get();

        $exams = DcExam::query()
            ->where('class_id', $kelas->id)
            ->with([
                'attempts' => function ($query) use ($customerIds) {
                    $query->whereIn('customer_id', $customerIds)
                        ->with('answers.question')
                        ->orderByDesc('attempt_number')
                        ->orderByDesc('id');
                },
            ])
            ->orderBy('start_at')
            ->get();

        $gradeRows = $students->map(function ($student) use (
            $assignments,
            $exams
        ) {
            $customerId = $student->customer_id;

            $assignmentGrades = $assignments->map(function ($assignment) use ($customerId) {
                $attempt = $assignment->attempts
                    ->firstWhere('customer_id', $customerId);

                if (!$attempt) {
                    return [
                        'activity' => $assignment,
                        'attempt' => null,
                        'score' => null,
                        'status' => 'Belum mengumpulkan',
                        'is_final' => false,
                    ];
                }

                $isGraded = $attempt->status === 'graded';

                return [
                    'activity' => $assignment,
                    'attempt' => $attempt,
                    'score' => $isGraded ? $attempt->total_score : null,
                    'status' => $isGraded
                        ? 'Sudah dinilai'
                        : 'Menunggu penilaian',
                    'is_final' => $isGraded,
                ];
            });

            $examGrades = $exams->map(function ($exam) use ($customerId) {
                $attempt = $exam->attempts
                    ->firstWhere('customer_id', $customerId);

                if (!$attempt || $attempt->status !== 'submitted') {
                    return [
                        'activity' => $exam,
                        'attempt' => $attempt,
                        'score' => null,
                        'status' => $attempt
                            ? 'Belum selesai'
                            : 'Belum mengikuti',
                        'is_final' => false,
                    ];
                }

                $ungradedEssays = $attempt->answers->filter(function ($answer) {
                    return $answer->question?->type === 'essay'
                        && $answer->score === null;
                })->count();

                $isGraded = $ungradedEssays === 0;

                return [
                    'activity' => $exam,
                    'attempt' => $attempt,
                    'score' => $isGraded ? $attempt->total_score : null,
                    'status' => $isGraded
                        ? 'Sudah dinilai'
                        : 'Menunggu koreksi esai',
                    'is_final' => $isGraded,
                ];
            });

            return [
                'student' => $student->customer,
                'assignments' => $assignmentGrades,
                'exams' => $examGrades,
            ];
        });

        $view = 'dosen-nilai';

        return view('lms.dosen.grades.index', compact(
            'kelas',
            'students',
            'assignments',
            'exams',
            'gradeRows',
            'view'
        ));
    }
}
