<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAssignmentAttempt;
use App\Models\DcExamAttempt;

class StudentGradeController extends Controller
{
    public function index()
    {
        $student = auth('student')->user();
        $student->load('customer');

        // Rekap nilai tugas yang sudah dinilai dosen
        $assignmentAttempts = DcAssignmentAttempt::query()
            ->with([
                'assignment.kelas:id,name,code',
                'assignment.teacher:id,name',
            ])
            ->where('customer_id', $student->customer_id)
            ->where('status', 'graded')
            ->whereNotNull('graded_at')
            ->orderByDesc('graded_at')
            ->get();

        // Rekap nilai ujian yang sudah selesai
        // dan hasilnya diizinkan untuk ditampilkan
        $examAttempts = DcExamAttempt::query()
            ->with([
                'exam.kelas:id,name,code',
                'exam.teacher:id,name',
            ])
            ->where('customer_id', $student->customer_id)
            ->where('status', 'submitted')
            ->whereNotNull('finished_at')
            ->whereHas('exam', function ($query) {
                $query->where('show_result', 1)
                    ->where('is_published', 1);
            })
            ->orderByDesc('finished_at')
            ->get();

        // Statistik nilai tugas
        $assignmentStats = [
            'count' => $assignmentAttempts->count(),
            'average' => $assignmentAttempts->avg('total_score'),
        ];

        // Statistik nilai ujian
        $examStats = [
            'count' => $examAttempts->count(),
            'average' => $examAttempts->avg('total_score'),
        ];

        return view('lms.frontend.nilai', compact(
            'student',
            'assignmentAttempts',
            'examAttempts',
            'assignmentStats',
            'examStats'
        ));
    }

    public function assignmentDetail($attemptId)
    {
        $student = auth('student')->user();

        $attempt = DcAssignmentAttempt::with([
            'assignment.kelas',
            'assignment.teacher',
            'answers.question',
            'answers.files',
        ])
            ->where('id', $attemptId)
            ->where('customer_id', $student->customer_id)
            ->where('status', 'graded')
            ->whereNotNull('graded_at')
            ->firstOrFail();

        return view('lms.frontend.nilai-detail', [
            'student' => $student->load('customer'),
            'attempt' => $attempt,
            'jenis' => 'tugas',
        ]);
    }

    public function examDetail($attemptId)
    {
        $student = auth('student')->user();

        $attempt = DcExamAttempt::with([
            'exam.kelas',
            'exam.teacher',
            'answers.question',
        ])
            ->where('id', $attemptId)
            ->where('customer_id', $student->customer_id)
            ->where('status', 'submitted')
            ->whereNotNull('finished_at')
            ->whereHas('exam', function ($query) {
                $query->where('show_result', 1)
                    ->where('is_published', 1);
            })
            ->firstOrFail();

        return view('lms.frontend.nilai-detail', [
            'student' => $student->load('customer'),
            'attempt' => $attempt,
            'jenis' => 'ujian',
        ]);
    }
}
