<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {

        $courseCategories = CourseCategory::where('is_active', 1)
            ->orderBy('sort_order')
            ->get();
        return view('lms.frontend.master', compact('courseCategories'));
    }
}
