<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseLesson;
use App\Models\News;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MainController extends Controller
{
    public function index()
    {
        $courseCategories = CourseCategory::where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        $courses = Course::with(['category', 'teacher'])
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->latest()
            ->take(6)
            ->get();

        $teachers = Teacher::where('is_active', 1)->get();

        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('lms.frontend.homepage', compact(
            'courseCategories',
            'courses',
            'teachers',
            'recentNews'
        ));
    }


    public function about()
    {
        $courseCategories = CourseCategory::where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        $courses = Course::with(['category', 'teacher'])
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->latest()
            ->take(6)
            ->get();

        $teachers = Teacher::where('is_active', 1)->get();

        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('lms.frontend.about', compact(
            'courseCategories',
            'courses',
            'teachers',
            'recentNews'
        ));
    }

    public function berita()
    {
        $news = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())

            ->latest('published_at')
            ->take(5)
            ->get();

        $categories = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');


        return view('lms.frontend.news', compact('news', 'recentNews', 'categories'));
    }

    public function beritaDetail($slug)
    {
        $news = News::where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('lms.frontend.news_detail', compact(
            'news',
            'recentNews'
        ));
    }

    public function beritaKategori($category)
    {
        $news = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('category', $category)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $categories = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())

            ->latest('published_at')
            ->take(5)
            ->get();

        return view('lms.frontend.news_category', compact(
            'news',
            'categories',
            'category',
            'recentNews'
        ));
    }




    public function courses()
    {
        $query = Course::with(['category', 'teacher'])
            ->where('status', 'published');

        if (request()->filled('category')) {

            $category = CourseCategory::where('slug', request('category'))->first();

            if ($category) {
                $query->where('category_id', $category->id);
            } else {
                // Slug kategori tidak ditemukan
                $query->whereRaw('1 = 0');
            }
        }


        $courses = $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $categories = CourseCategory::orderBy('name', 'asc')->get();

        return view('lms.frontend.courses', compact(
            'courses',
            'categories'
        ));
    }

    public function courseDetail($slug)
    {
        $course = Course::with([
            'category',
            'teacher',
            'sections.lessons',
            'reviews',
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $totalLessons = $course->sections->sum(function ($section) {
            return $section->lessons->count();
        });

        $totalDuration = $course->sections->sum(function ($section) {
            return $section->lessons->sum('duration_minutes');
        });

        $averageRating = round(
            (float) $course->reviews->avg('rating'),
            1
        );

        $totalReviews = $course->reviews->count();

        $relatedCourses = Course::with(['category', 'teacher', 'reviews'])
            ->where('status', 'published')
            ->where('id', '!=', $course->id)
            ->when($course->category_id, function ($query) use ($course) {
                $query->where('category_id', $course->category_id);
            })
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();


        // Course lain dari instruktur yang sama
        $instructorCourses = Course::with(['teacher', 'reviews'])
            ->where('teacher_id', $course->teacher_id)
            ->where('status', 'published')
            ->where('id', '!=', $course->id)
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();

        // Featured courses
        $featuredCourses = Course::with(['teacher', 'reviews'])
            ->where('status', 'published')
            ->where('id', '!=', $course->id)
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();

        return view('lms.frontend.course_detail', compact(
            'course',
            'relatedCourses',
            'instructorCourses',
            'featuredCourses',
            'totalLessons',
            'totalDuration',
            'averageRating',
            'totalReviews'
        ));
    }

    public function previewLesson($slug, $lesson)
    {


        $lesson = CourseLesson::with([
            'section.course.teacher',
            'section.lessons',
        ])
            ->where('id', $lesson)
            ->where('is_preview', true)
            ->whereHas('section.course', function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->where('status', 'published');
            })
            ->firstOrFail();

        $course = $lesson->section->course;

        $videoEmbedUrl = null;

        if ($lesson->type === 'video' && $lesson->video_url) {

            $videoId = trim($lesson->video_url);

            $expires = time() + 3600;

            $tokenKey = config('services.bunny.stream_token_key');

            $token = hash(
                'sha256',
                $tokenKey . $videoId . $expires
            );

            $videoEmbedUrl = 'https://iframe.mediadelivery.net/embed/'
                . config('services.bunny.stream_library_id')
                . '/'
                . $videoId
                . '?token=' . $token
                . '&expires=' . $expires;
        }

        return view('lms.frontend.lesson_preview', compact(
            'course',
            'lesson',
            'videoEmbedUrl'
        ));
    }


    public function previewLessonFile($slug, $lesson)
    {
        $lesson = CourseLesson::where('id', $lesson)
            ->where('type', 'file')
            ->where('is_preview', true)
            ->whereHas('section.course', function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->where('status', 'published');
            })
            ->firstOrFail();

        abort_unless($lesson->file_path, 404);

        $disk = Storage::disk('course_private');

        abort_unless(
            $disk->exists($lesson->file_path),
            404
        );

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

    public function contact()
    {
        return view('lms.frontend.contact');
    }
}
