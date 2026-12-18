<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherCourseLessonController extends Controller
{
    private function authorizeSection(
        Course $course,
        CourseSection $section
    ): void {
        $teacher = Auth::guard('teacher')->user();

        abort_unless(
            $course->teacher_id == $teacher->id,
            403
        );

        abort_unless(
            $section->course_id == $course->id,
            404
        );
    }

    public function store(
        Request $request,
        Course $course,
        CourseSection $section
    ) {
        $this->authorizeSection($course, $section);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,article,file',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:2000',
            'file' => 'nullable|file|max:51200',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_preview' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request
                ->file('file')
                ->store('course-lessons', 'public');
        }

        unset($validated['file']);

        $validated['is_preview'] = $request->boolean('is_preview');

        $section->lessons()->create($validated);

        return back()->with('success', 'Materi berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        Course $course,
        CourseSection $section,
        CourseLesson $lesson
    ) {
        $this->authorizeSection($course, $section);

        abort_unless(
            $lesson->course_section_id == $section->id,
            404
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,article,file',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:2000',
            'file' => 'nullable|file|max:51200',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_preview' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('file')) {
            if ($lesson->file_path) {
                Storage::disk('public')->delete($lesson->file_path);
            }

            $validated['file_path'] = $request
                ->file('file')
                ->store('course-lessons', 'public');
        }

        unset($validated['file']);

        $validated['is_preview'] = $request->boolean('is_preview');

        $lesson->update($validated);

        return back()->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(
        Course $course,
        CourseSection $section,
        CourseLesson $lesson
    ) {
        $this->authorizeSection($course, $section);

        abort_unless(
            $lesson->course_section_id == $section->id,
            404
        );

        if ($lesson->file_path) {
            Storage::disk('public')->delete($lesson->file_path);
        }

        $lesson->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }
}
