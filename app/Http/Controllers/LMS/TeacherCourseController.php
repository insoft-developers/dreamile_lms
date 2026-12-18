<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class TeacherCourseController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();

        $courses = Course::where('teacher_id', $teacher->id)
            ->with('category')
            ->withCount('sections')
            ->latest()
            ->paginate(10);

        $view = 'dosen.courses.index';

        return view('lms.dosen.courses.index', compact(
            'courses',
            'view'
        ));
    }

    public function show(Course $course)
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless(
            $course->teacher_id == $teacher->id,
            403
        );

        $course->load([
            'category',
            'sections.lessons',
        ]);

        $view = 'dosen.courses.show';

        return view('lms.dosen.courses.show', compact(
            'course',
            'view'
        ));
    }
}
