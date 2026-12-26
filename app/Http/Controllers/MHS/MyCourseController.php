<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseLesson;
use App\Models\DcLessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MyCourseController extends Controller
{
    /**
     * Daftar kursus yang dimiliki pengguna.
     */
    public function index()
    {
        $student = Auth::guard('student')->user();

        $enrollments = CourseEnrollment::with([
            'course.teacher',
            'course.category',
            'course.sections.lessons',
        ])
            ->where('student_account_id', $student->id)
            ->latest('paid_at')
            ->paginate(9);

        $totalCourses = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )->count();

        $activeCourses = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        $expiredCourses = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )
            ->where(function ($query) {
                $query->where('status', '!=', 'active')
                    ->orWhere(function ($q) {
                        $q->whereNotNull('expires_at')
                            ->where('expires_at', '<=', now());
                    });
            })
            ->count();

        return view('lms.frontend.account.my_courses', compact(
            'student',
            'enrollments',
            'totalCourses',
            'activeCourses',
            'expiredCourses'
        ));
    }

    /**
     * Detail pembelajaran suatu kursus.
     */


    public function show($slug)
    {
        $student = Auth::guard('student')->user();

        $course = Course::with([
            'teacher',
            'sections.lessons',
        ])->where('slug', $slug)->firstOrFail();

        $enrollment = CourseEnrollment::where(
            'student_account_id',
            $student->id
        )
            ->where('course_id', $course->id)
            ->firstOrFail();

        $isActive = $enrollment->status === 'active'
            && (
                $enrollment->expires_at === null
                || $enrollment->expires_at->isFuture()
            );

        if (!$isActive) {
            return redirect()
                ->route('lms.mahasiswa.my-courses.index')
                ->with('error', 'Masa akses kursus ini sudah berakhir atau tidak aktif.');
        }

        /*
    |--------------------------------------------------------------------------
    | DAFTAR UJIAN COURSE
    |--------------------------------------------------------------------------
    */

        $courseExams = $course->exams()
            ->where('is_published', true)
            ->withCount('questions')
            ->with([
                'attempts' => function ($query) use ($student) {
                    $query->where('student_account_id', $student->id)
                        ->orderByDesc('id');
                }
            ])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($exam) {
                $attempts = $exam->attempts;

                $inProgressAttempt = $attempts->firstWhere(
                    'status',
                    'in_progress'
                );

                $latestAttempt = $attempts->first();

                $attemptsUsed = $attempts->count();

                $maxAttempts = (int) $exam->max_attempts;

                $remainingAttempts = $maxAttempts === 0
                    ? null
                    : max(0, $maxAttempts - $attemptsUsed);

                $exam->setAttribute(
                    'in_progress_attempt',
                    $inProgressAttempt
                );

                $exam->setAttribute(
                    'latest_attempt',
                    $latestAttempt
                );

                $exam->setAttribute(
                    'attempts_used',
                    $attemptsUsed
                );

                $exam->setAttribute(
                    'remaining_attempts',
                    $remainingAttempts
                );

                $exam->setAttribute(
                    'can_start',
                    $inProgressAttempt === null
                        && (
                            $maxAttempts === 0
                            || $attemptsUsed < $maxAttempts
                        )
                );

                return $exam;
            });

        /*
    |--------------------------------------------------------------------------
    | MATERI COURSE
    |--------------------------------------------------------------------------
    */

        $allLessons = $course->sections->flatMap(function ($section) {
            return $section->lessons;
        });

        /*
     * Kursus boleh tetap dibuka jika memiliki ujian,
     * meskipun belum memiliki materi pembelajaran.
     */
        abort_if(
            $allLessons->isEmpty() && $courseExams->isEmpty(),
            404,
            'Belum ada materi atau ujian kursus.'
        );

        $selectedLesson = null;

        if ($allLessons->isNotEmpty()) {
            if (request()->filled('lesson')) {
                $selectedLesson = $allLessons->firstWhere(
                    'id',
                    (int) request('lesson')
                );

                abort_unless($selectedLesson, 404);
            } else {
                $selectedLesson = $allLessons->first();
            }
        }

        $selectedSectionId = $selectedLesson?->course_section_id;

        $totalLessons = $allLessons->count();

        $completedLessons = DcLessonProgress::where(
            'student_account_id',
            $student->id
        )
            ->whereIn('course_lesson_id', $allLessons->pluck('id'))
            ->whereNotNull('completed_at')
            ->get()
            ->keyBy('course_lesson_id');

        $completedCount = $completedLessons->count();

        $progressPercentage = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;

        $selectedLessonCompleted = $selectedLesson
            ? $completedLessons->has($selectedLesson->id)
            : false;

        $videoEmbedUrl = null;

        if (
            $selectedLesson
            && $selectedLesson->type === 'video'
            && $selectedLesson->video_url
        ) {
            $videoEmbedUrl = $this->makeBunnyEmbedUrl(
                $selectedLesson->video_url
            );
        }

        return view('lms.frontend.account.my_course_detail', compact(
            'student',
            'course',
            'enrollment',
            'courseExams',
            'totalLessons',
            'selectedLesson',
            'selectedSectionId',
            'videoEmbedUrl',
            'completedLessons',
            'completedCount',
            'progressPercentage',
            'selectedLessonCompleted'
        ));
    }

    /**
     * Membuat URL video Bunny Stream.
     */
    private function makeBunnyEmbedUrl($videoId)
    {
        $videoId = trim($videoId);

        $expires = time() + 3600;

        $tokenKey = config('services.bunny.stream_token_key');

        $token = hash(
            'sha256',
            $tokenKey . $videoId . $expires
        );

        return 'https://iframe.mediadelivery.net/embed/'
            . config('services.bunny.stream_library_id')
            . '/'
            . $videoId
            . '?token=' . $token
            . '&expires=' . $expires;
    }

    /**
     * Menandai materi sebagai selesai.
     */
    public function completeLesson(Request $request, $slug, $lesson)
    {
        $student = Auth::guard('student')->user();

        $course = Course::where('slug', $slug)->firstOrFail();

        // Pastikan pengguna masih memiliki akses kursus.
        CourseEnrollment::where('student_account_id', $student->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->firstOrFail();

        // Pastikan materi memang milik kursus tersebut.
        $lesson = CourseLesson::where('id', $lesson)
            ->whereHas('section', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->firstOrFail();

        // Simpan progress. Jika sudah ada, tidak membuat duplikat.
        DcLessonProgress::updateOrCreate(
            [
                'student_account_id' => $student->id,
                'course_lesson_id' => $lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        return redirect()
            ->route('lms.mahasiswa.my-courses.show', [
                'slug' => $slug,
                'lesson' => $lesson->id,
            ])
            ->with('success', 'Materi berhasil ditandai selesai.');
    }

    /**
     * Menampilkan file PDF materi kursus.
     */
    public function lessonFile($slug, $lesson)
    {
        $student = Auth::guard('student')->user();

        $course = Course::where('slug', $slug)->firstOrFail();

        CourseEnrollment::where('student_account_id', $student->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->firstOrFail();

        $lesson = CourseLesson::where('id', $lesson)
            ->where('type', 'file')
            ->whereHas('section', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->firstOrFail();

        abort_unless($lesson->file_path, 404);

        $disk = Storage::disk('course_private');

        abort_unless($disk->exists($lesson->file_path), 404);

        $mime = $disk->mimeType($lesson->file_path);

        abort_unless(
            $mime === 'application/pdf',
            403,
            'Format file tidak diizinkan.'
        );

        return response()->file(
            $disk->path($lesson->file_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
            ]
        );
    }
}
