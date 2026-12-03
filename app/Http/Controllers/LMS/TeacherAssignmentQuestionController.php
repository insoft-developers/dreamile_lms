<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAssignment;
use App\Models\DcAssignmentQuestion;
use App\Models\DcClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherAssignmentQuestionController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    private function authorizeAssignment(
        DcClass $kelas,
        DcAssignment $assignment,
        $teacher
    ): void {
        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id &&
            (int) $assignment->class_id === (int) $kelas->id &&
            (int) $assignment->teacher_id === (int) $teacher->id,
            403,
            'Anda tidak memiliki akses ke tugas ini.'
        );
    }

    public function index(DcClass $kelas, DcAssignment $assignment)
    {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        $questions = $assignment->questions()->paginate(15);

        $view = $assignment->type === 'assignment'
            ? 'dosen-tugas'
            : 'dosen-ujian';

        return view(
            'lms.dosen.assignments.questions.index',
            compact('kelas', 'assignment', 'questions', 'view')
        );
    }

    public function create(DcClass $kelas, DcAssignment $assignment)
    {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        $question = null;

        $view = $assignment->type === 'assignment'
            ? 'dosen-tugas'
            : 'dosen-ujian';

        return view(
            'lms.dosen.assignments.questions.form',
            compact('kelas', 'assignment', 'question', 'view')
        );
    }

    public function store(Request $request, DcClass $kelas, DcAssignment $assignment)
    {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        $validated = $request->validate([
            'type' => 'required|in:multiple_choice,essay',
            'question' => 'required|string',
            'question_image' => 'nullable|image|max:5120',
            'points' => 'required|numeric|min:0.01',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:2000',
            'option_images' => 'nullable|array',
            'option_images.*' => 'nullable|image|max:5120',
            'correct_answer' => 'nullable|in:A,B,C,D',
        ]);

        if ($validated['type'] === 'multiple_choice') {
            foreach (['A', 'B', 'C', 'D'] as $option) {
                if (empty($validated['options'][$option])) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'options' => "Pilihan jawaban {$option} wajib diisi."
                        ]);
                }
            }

            if (empty($validated['correct_answer'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'correct_answer' => 'Silakan pilih kunci jawaban.'
                    ]);
            }
        } else {
            $validated['options'] = null;
            $validated['correct_answer'] = null;
        }

        $questionImage = null;

        if ($request->hasFile('question_image')) {
            $questionImage = $request->file('question_image')
                ->store('lms/questions', 'public');
        }

        $optionImages = [];

        foreach (['A', 'B', 'C', 'D'] as $option) {
            $optionImages[$option] = null;

            if ($request->hasFile("option_images.{$option}")) {
                $optionImages[$option] = $request
                    ->file("option_images.{$option}")
                    ->store('lms/options', 'public');
            }
        }

        $lastOrder = $assignment->questions()->max('sort_order') ?? 0;

        $assignment->questions()->create([
            'type' => $validated['type'],
            'question' => $validated['question'],
            'question_image' => $questionImage,
            'options' => $validated['type'] === 'multiple_choice'
                ? $validated['options']
                : null,
            'option_images' => $validated['type'] === 'multiple_choice'
                ? $optionImages
                : null,
            'correct_answer' => $validated['correct_answer'] ?? null,
            'points' => $validated['points'],
            'sort_order' => $lastOrder + 1,
        ]);

        return redirect()
            ->route('teacher.assignment.questions.index', [
                $kelas->id,
                $assignment->id
            ])
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        abort_unless(
            (int) $question->assignment_id === (int) $assignment->id,
            404
        );

        $view = $assignment->type === 'assignment'
            ? 'dosen-tugas'
            : 'dosen-ujian';

        return view(
            'lms.dosen.assignments.questions.form',
            compact('kelas', 'assignment', 'question', 'view')
        );
    }

    public function update(
        Request $request,
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        abort_unless(
            (int) $question->assignment_id === (int) $assignment->id,
            404
        );

        $validated = $request->validate([
            'type' => 'required|in:multiple_choice,essay',
            'question' => 'required|string',
            'question_image' => 'nullable|image|max:5120',
            'points' => 'required|numeric|min:0.01',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:2000',
            'option_images' => 'nullable|array',
            'option_images.*' => 'nullable|image|max:5120',
            'correct_answer' => 'nullable|in:A,B,C,D',
        ]);

        if ($validated['type'] === 'multiple_choice') {
            foreach (['A', 'B', 'C', 'D'] as $option) {
                if (empty($validated['options'][$option])) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'options' => "Pilihan jawaban {$option} wajib diisi."
                        ]);
                }
            }

            if (empty($validated['correct_answer'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'correct_answer' => 'Silakan pilih kunci jawaban.'
                    ]);
            }
        } else {
            $validated['options'] = null;
            $validated['correct_answer'] = null;
        }

        $questionImage = $question->question_image;

        if ($request->hasFile('question_image')) {
            if ($questionImage) {
                Storage::disk('public')->delete($questionImage);
            }

            $questionImage = $request->file('question_image')
                ->store('lms/questions', 'public');
        }

        $optionImages = $question->option_images ?? [];

        foreach (['A', 'B', 'C', 'D'] as $option) {
            if ($request->hasFile("option_images.{$option}")) {
                if (!empty($optionImages[$option])) {
                    Storage::disk('public')->delete($optionImages[$option]);
                }

                $optionImages[$option] = $request
                    ->file("option_images.{$option}")
                    ->store('lms/options', 'public');
            }
        }

        $question->update([
            'type' => $validated['type'],
            'question' => $validated['question'],
            'question_image' => $questionImage,
            'options' => $validated['type'] === 'multiple_choice'
                ? $validated['options']
                : null,
            'option_images' => $validated['type'] === 'multiple_choice'
                ? $optionImages
                : null,
            'correct_answer' => $validated['correct_answer'] ?? null,
            'points' => $validated['points'],
        ]);

        return redirect()
            ->route('teacher.assignment.questions.index', [
                $kelas->id,
                $assignment->id
            ])
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeAssignment($kelas, $assignment, $teacher);

        abort_unless(
            (int) $question->assignment_id === (int) $assignment->id,
            404
        );

        if ($question->question_image) {
            Storage::disk('public')->delete($question->question_image);
        }

        foreach (($question->option_images ?? []) as $image) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }
        }

        $question->delete();

        return redirect()
            ->route('teacher.assignment.questions.index', [
                $kelas->id,
                $assignment->id
            ])
            ->with('success', 'Soal berhasil dihapus.');
    }
}
