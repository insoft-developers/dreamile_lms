<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcExam;
use App\Models\DcExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherExamQuestionController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    private function authorizeExam(DcClass $kelas, DcExam $exam, $teacher): void
    {
        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id,
            403,
            'Anda tidak memiliki akses ke kelas ini.'
        );

        abort_unless(
            (int) $exam->class_id === (int) $kelas->id &&
            (int) $exam->teacher_id === (int) $teacher->id,
            404
        );
    }

    /**
     * Daftar soal ujian.
     */
    public function index(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        $questions = DcExamQuestion::where('exam_id', $exam->id)
            ->withCount('answers')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);

        $view = 'dosen-ujian';

        return view(
            'lms.dosen.ujian.questions.index',
            compact('kelas', 'exam', 'questions', 'view')
        );
    }

    /**
     * Form tambah soal.
     */
    public function create(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        $question = null;
        $view = 'dosen-ujian';

        return view(
            'lms.dosen.ujian.questions.form',
            compact('kelas', 'exam', 'question', 'view')
        );
    }

    /**
     * Simpan soal baru.
     */
    public function store(Request $request, DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        $validated = $this->validateQuestion($request);

        $questionImage = null;

        if ($request->hasFile('question_image')) {
            $questionImage = $request->file('question_image')
                ->store('lms/exams/questions', 'public');
        }

        $options = null;
        $optionImages = null;
        $correctAnswer = null;

        if ($validated['type'] === 'multiple_choice') {
            $options = $request->input('options', []);
            $optionImages = [];

            foreach (['A', 'B', 'C', 'D'] as $option) {
                if ($request->hasFile("option_images.$option")) {
                    $optionImages[$option] = $request
                        ->file("option_images.$option")
                        ->store('lms/exams/options', 'public');
                }
            }

            $correctAnswer = $validated['correct_answer'];
        }

        DcExamQuestion::create([
            'exam_id' => $exam->id,
            'type' => $validated['type'],
            'question' => $validated['question'] ?? null,
            'question_image' => $questionImage,
            'options' => $options,
            'option_images' => $optionImages,
            'correct_answer' => $correctAnswer,
            'points' => $validated['points'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('teacher.ujian.questions.index', [
                $kelas->id,
                $exam->id
            ])
            ->with('success', 'Soal ujian berhasil ditambahkan.');
    }

    /**
     * Form edit soal.
     */
    public function edit(
        DcClass $kelas,
        DcExam $exam,
        DcExamQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        abort_unless(
            (int) $question->exam_id === (int) $exam->id,
            404
        );

        $view = 'dosen-ujian';

        return view(
            'lms.dosen.ujian.questions.form',
            compact('kelas', 'exam', 'question', 'view')
        );
    }

    /**
     * Update soal.
     */
    public function update(
        Request $request,
        DcClass $kelas,
        DcExam $exam,
        DcExamQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        abort_unless(
            (int) $question->exam_id === (int) $exam->id,
            404
        );

        $validated = $this->validateQuestion($request);

        $questionImage = $question->question_image;

        if ($request->hasFile('question_image')) {
            if ($questionImage) {
                Storage::disk('public')->delete($questionImage);
            }

            $questionImage = $request->file('question_image')
                ->store('lms/exams/questions', 'public');
        }

        $options = null;
        $optionImages = null;
        $correctAnswer = null;

        if ($validated['type'] === 'multiple_choice') {
            $options = $request->input('options', []);

            $optionImages = $question->option_images ?? [];

            foreach (['A', 'B', 'C', 'D'] as $option) {
                if ($request->hasFile("option_images.$option")) {
                    if (!empty($optionImages[$option])) {
                        Storage::disk('public')->delete(
                            $optionImages[$option]
                        );
                    }

                    $optionImages[$option] = $request
                        ->file("option_images.$option")
                        ->store('lms/exams/options', 'public');
                }
            }

            $correctAnswer = $validated['correct_answer'];
        } else {
            if (!empty($question->option_images)) {
                foreach ($question->option_images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }
        }

        $question->update([
            'type' => $validated['type'],
            'question' => $validated['question'] ?? null,
            'question_image' => $questionImage,
            'options' => $options,
            'option_images' => $optionImages,
            'correct_answer' => $correctAnswer,
            'points' => $validated['points'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('teacher.ujian.questions.index', [
                $kelas->id,
                $exam->id
            ])
            ->with('success', 'Soal ujian berhasil diperbarui.');
    }

    /**
     * Hapus soal.
     */
    public function destroy(
        DcClass $kelas,
        DcExam $exam,
        DcExamQuestion $question
    ) {
        $teacher = $this->teacher();

        $this->authorizeExam($kelas, $exam, $teacher);

        abort_unless(
            (int) $question->exam_id === (int) $exam->id,
            404
        );

        if ($question->question_image) {
            Storage::disk('public')->delete(
                $question->question_image
            );
        }

        if (!empty($question->option_images)) {
            foreach ($question->option_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $question->delete();

        return redirect()
            ->route('teacher.ujian.questions.index', [
                $kelas->id,
                $exam->id
            ])
            ->with('success', 'Soal ujian berhasil dihapus.');
    }

    /**
     * Validasi soal.
     */
    private function validateQuestion(Request $request): array
    {
        $rules = [
            'type' => 'required|in:multiple_choice,essay',
            'question' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'points' => 'required|numeric|min:0.01',
            'sort_order' => 'nullable|integer|min:0',
        ];

        if ($request->input('type') === 'multiple_choice') {
            $rules['options'] = 'required|array';
            $rules['options.A'] = 'nullable|string|max:2000';
            $rules['options.B'] = 'nullable|string|max:2000';
            $rules['options.C'] = 'nullable|string|max:2000';
            $rules['options.D'] = 'nullable|string|max:2000';

            $rules['correct_answer'] = 'required|in:A,B,C,D';

            foreach (['A', 'B', 'C', 'D'] as $option) {
                $rules["option_images.$option"] =
                    'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
            }
        }

        return $request->validate($rules);
    }
}