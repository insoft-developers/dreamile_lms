<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseCertificate;
use App\Models\CourseExam;
use App\Models\CourseExamAttempt;
use App\Models\CourseLesson;
use App\Models\DcLessonProgress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class CourseCertificateController extends Controller
{
    /**
     * Daftar sertifikat milik siswa.
     */
    public function index()
    {
        $student = Auth::guard('student')->user();

        $certificates = CourseCertificate::with('course')
            ->where('student_account_id', $student->id)
            ->latest('issued_at')
            ->paginate(10);

        return view(
            'lms.frontend.account.certificates',
            compact('student', 'certificates')
        );
    }

    /**
     * Memeriksa kelayakan dan menerbitkan sertifikat.
     */
    public function issue($slug)
    {
        $student = Auth::guard('student')->user();

        $course = Course::where('slug', $slug)->firstOrFail();

        $enrollment = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )
            ->where('course_id', $course->id)
            ->firstOrFail();

        // Pastikan enrollment masih aktif.
        if (
            $enrollment->status !== 'active' ||
            (
                $enrollment->expires_at !== null &&
                !$enrollment->expires_at->isFuture()
            )
        ) {
            return back()->with(
                'error',
                'Masa akses kursus sudah berakhir atau tidak aktif.'
            );
        }

        // Ambil seluruh materi kursus.
        $lessonIds = CourseLesson::whereHas(
            'section',
            function ($query) use ($course) {
                $query->where('course_id', $course->id);
            }
        )->pluck('id');

        if ($lessonIds->isEmpty()) {
            return back()->with(
                'error',
                'Kursus belum memiliki materi pembelajaran.'
            );
        }

        // Periksa seluruh materi sudah selesai.
        $completedCount = DcLessonProgress::where(
            'student_account_id',
            $student->id
        )
            ->whereIn('course_lesson_id', $lessonIds)
            ->whereNotNull('completed_at')
            ->distinct('course_lesson_id')
            ->count('course_lesson_id');

        if ($completedCount < $lessonIds->count()) {
            return back()->with(
                'error',
                'Selesaikan seluruh materi kursus sebelum menerbitkan sertifikat.'
            );
        }

        // Ambil ujian wajib yang sudah dipublikasikan.
        $requiredExams = CourseExam::where('course_id', $course->id)
            ->where('is_required', true)
            ->where('is_published', true)
            ->get();

        // Sertifikat wajib memiliki minimal satu ujian wajib.
        if ($requiredExams->isEmpty()) {
            return back()->with(
                'error',
                'Kursus belum memiliki ujian wajib yang dipublikasikan.'
            );
        }

        // Setiap ujian wajib harus sudah lulus.
        foreach ($requiredExams as $exam) {
            $passed = CourseExamAttempt::where(
                'exam_id',
                $exam->id
            )
                ->where('student_account_id', $student->id)
                ->where('status', 'graded')
                ->where('is_passed', true)
                ->exists();

            if (!$passed) {
                return back()->with(
                    'error',
                    'Anda harus lulus ujian wajib: ' . $exam->title
                );
            }
        }

        // Terbitkan satu sertifikat untuk satu enrollment.
        $certificate = DB::transaction(function () use (
            $enrollment,
            $student,
            $course
        ) {
            $lockedEnrollment = CourseEnrollment::where(
                'id',
                $enrollment->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            return CourseCertificate::firstOrCreate(
                [
                    'enrollment_id' => $lockedEnrollment->id,
                ],
                [
                    'student_account_id' => $student->id,
                    'course_id' => $course->id,
                    'certificate_number' => 'DIC-' .
                        now()->format('Y') . '-' .
                        strtoupper(Str::random(10)),
                    'recipient_name' => $student->display_name,
                    'course_title' => $course->title,
                    'issued_at' => now(),
                ]
            );
        }, 3);

        return redirect()
            ->route('lms.mahasiswa.certificates.download', [
                'certificate' => $certificate->id,
            ])
            ->with('success', 'Sertifikat berhasil diterbitkan.');
    }

    /**
     * Download sertifikat PDF.
     */
    public function download($certificate)
    {
        $student = Auth::guard('student')->user();

        $certificate = CourseCertificate::where(
            'id',
            $certificate
        )
            ->where('student_account_id', $student->id)
            ->firstOrFail();

        $pdf = Pdf::loadView(
            'lms.frontend.account.certificate_pdf',
            compact('certificate')
        );

        $pdf->setPaper([0, 0, 841.89, 595.28]);

        return $pdf->stream(
            'Sertifikat-' . $certificate->certificate_number . '.pdf'
        );
    }
}
