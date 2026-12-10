<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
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

        return view('lms.frontend.master', compact(
            'courseCategories',
            'courses'
        ));
    }
}