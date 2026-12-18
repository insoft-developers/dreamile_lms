<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherCourseSectionController extends Controller
{
    private function authorizeCourse(Course $course): void
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless(
            $course->teacher_id == $teacher->id,
            403
        );
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $course->sections()->create($validated);

        return back()->with('success', 'Bab kursus berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        Course $course,
        CourseSection $section
    ) {
        $this->authorizeCourse($course);

        abort_unless(
            $section->course_id == $course->id,
            404
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $section->update($validated);

        return back()->with('success', 'Bab kursus berhasil diperbarui.');
    }

    public function destroy(Course $course, CourseSection $section)
    {
        $this->authorizeCourse($course);

        abort_unless(
            $section->course_id == $course->id,
            404
        );

        $section->delete();

        return back()->with('success', 'Bab kursus berhasil dihapus.');
    }
}
