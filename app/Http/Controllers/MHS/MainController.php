<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\News;
use App\Models\Teacher;
use Illuminate\Http\Request;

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
}
