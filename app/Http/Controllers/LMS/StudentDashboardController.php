<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\DcLessonProgress;
use App\Models\CourseCertificate;
use App\Models\DcAnnouncement;
use App\Models\DcAnnouncementRead;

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

        /*
        |--------------------------------------------------------------------------
        | PENGUMUMAN TERBARU
        |--------------------------------------------------------------------------
        */

        $customer = $student->customer;

        $announcements = collect();

        if ($customer) {

            // Ambil kelas aktif yang diikuti siswa.
            $classIds = $customer->lmsClasses()
                ->where('status', 'active')
                ->pluck('class_id');

            $announcements = DcAnnouncement::with('teacher')
                ->where('status', 'published')
                ->where(function ($query) use ($classIds) {

                    // Pengumuman untuk seluruh kelas dosen.
                    $query->where(function ($q) use ($classIds) {
                        $q->where('target_type', 'all')
                            ->whereHas('teacher.classes', function ($classQuery) use ($classIds) {
                                $classQuery->whereIn(
                                    'dc_classes.id',
                                    $classIds
                                );
                            });
                    })

                    // Pengumuman untuk kelas tertentu.
                    ->orWhere(function ($q) use ($classIds) {
                        $q->where('target_type', 'selected')
                            ->whereHas('classes', function ($classQuery) use ($classIds) {
                                $classQuery->whereIn(
                                    'dc_classes.id',
                                    $classIds
                                );
                            });
                    });

                })
                ->withExists([
                    'reads as is_read' => function ($query) use ($customer) {
                        $query->where('customer_id', $customer->id)
                            ->whereNotNull('read_at');
                    }
                ])
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        return view('lms.frontend.dashboard', compact(
            'student',
            'coursesFollowed',
            'coursesCompleted',
            'certificatesCount',
            'announcements'
        ));
    }
}
