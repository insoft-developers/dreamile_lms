<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\DcLessonProgress;
use App\Models\CourseCertificate;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        // Ambil seluruh enrollment siswa.
        $enrollments = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )->get();

        // Jumlah kursus yang masih aktif dan belum kedaluwarsa.
        $coursesFollowed = $enrollments->filter(function ($enrollment) {
            return $enrollment->isActive();
        })->count();

        // Hitung kursus yang seluruh materinya sudah selesai.
        $coursesCompleted = 0;

        foreach ($enrollments as $enrollment) {

            $lessonIds = CourseLesson::whereHas(
                'section',
                function ($query) use ($enrollment) {
                    $query->where(
                        'course_id',
                        $enrollment->course_id
                    );
                }
            )->pluck('id');

            // Kursus tanpa materi tidak dihitung selesai.
            if ($lessonIds->isEmpty()) {
                continue;
            }

            $completedCount = DcLessonProgress::where(
                'student_account_id',
                $student->id
            )
                ->whereIn('course_lesson_id', $lessonIds)
                ->whereNotNull('completed_at')
                ->distinct('course_lesson_id')
                ->count('course_lesson_id');

            if ($completedCount >= $lessonIds->count()) {
                $coursesCompleted++;
            }
        }

        // Jumlah sertifikat milik siswa.
        $certificatesCount = CourseCertificate::where(
            'student_account_id',
            $student->id
        )->count();

        return view('lms.frontend.dashboard', compact(
            'student',
            'coursesFollowed',
            'coursesCompleted',
            'certificatesCount'
        ));
    }
}
