<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseExam;
use App\Models\CourseExamAnswer;
use App\Models\CourseExamAttempt;
use App\Models\CourseExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseExamController extends Controller
{
    /**
     * Memastikan dosen memiliki kursus.
     */
    private function authorizeTeacher(Course $course)
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher, 403);
        abort_unless($course->teacher_id == $teacher->id, 403);

        return $teacher;
    }

    /**
     * Daftar ujian kursus.
     */
    public function teacherIndex(Course $course)
    {
        $this->authorizeTeacher($course);

        $exams = $course->exams()
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        $view = 'dosen.courses.exams';

        return view(
            'lms.dosen.courses.exams.index',
            compact('course', 'exams', 'view')
        );
    }

    /**
     * Form tambah ujian.
     */
    public function teacherCreate(Course $course)
    {
        $this->authorizeTeacher($course);

        $view = 'dosen.courses.exams';

        return view(
            'lms.dosen.courses.exams.create',
            compact('course', 'view')
        );
    }

    /**
     * Simpan ujian baru.
     */
    public function teacherStore(Request $request, Course $course)
    {
        $this->authorizeTeacher($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'required|integer|min:0',
            'is_required' => 'nullable|boolean',
            'shuffle_questions' => 'nullable|boolean',
            'shuffle_options' => 'nullable|boolean',
            'show_result' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $course->exams()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'passing_score' => $validated['passing_score'],
            'max_attempts' => $validated['max_attempts'],
            'is_required' => $request->boolean('is_required'),
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_options' => $request->boolean('shuffle_options'),
            'show_result' => $request->boolean('show_result'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => 0,
        ]);

        return redirect()
            ->route('teacher.courses.exams.index', $course->id)
            ->with('success', 'Ujian kursus berhasil ditambahkan.');
    }



    /**
     * Menampilkan daftar soal ujian.
     */
    public function teacherQuestions(Course $course, CourseExam $exam)
    {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);

        $exam->load('questions.options');

        $view = 'dosen.courses.exams.questions';

        return view(
            'lms.dosen.courses.exams.questions.index',
            compact('course', 'exam', 'view')
        );
    }

    /**
     * Form tambah soal.
     */
    public function teacherCreateQuestion(Course $course, CourseExam $exam)
    {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);

        $view = 'dosen.courses.exams.questions';

        return view(
            'lms.dosen.courses.exams.questions.create',
            compact('course', 'exam', 'view')
        );
    }

    /**
     * Simpan soal ujian.
     */
    public function teacherStoreQuestion(
        Request $request,
        Course $course,
        CourseExam $exam
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);

        $validated = $request->validate([
            'question' => 'required|string',
            'question_type' => 'required|in:multiple_choice,essay',
            'points' => 'required|numeric|min:0.01',
            'explanation' => 'nullable|string',

            'options' => 'required_if:question_type,multiple_choice|array|min:2',
            'options.*' => 'required_if:question_type,multiple_choice|string|max:1000',
            'correct_option' => 'required_if:question_type,multiple_choice|nullable|integer|min:0',
        ], [
            'options.min' => 'Pilihan jawaban minimal harus 2.',
            'correct_option.required_if' => 'Tentukan jawaban yang benar.',
        ]);

        if ($request->question_type === 'multiple_choice') {
            $options = $validated['options'] ?? [];
            $correctIndex = (int) $validated['correct_option'];

            if (!array_key_exists($correctIndex, $options)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'correct_option' => 'Pilihan jawaban benar tidak valid.'
                    ]);
            }
        }

        DB::transaction(function () use ($request, $exam, $validated) {

            $question = $exam->questions()->create([
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'points' => $validated['points'],
                'explanation' => $validated['explanation'] ?? null,
                'sort_order' => $exam->questions()->count() + 1,
            ]);

            if ($request->question_type === 'multiple_choice') {

                foreach ($validated['options'] as $index => $optionText) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => ((int) $index === (int) $validated['correct_option']),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('teacher.courses.exams.questions', [
                'course' => $course->id,
                'exam' => $exam->id,
            ])
            ->with('success', 'Soal berhasil ditambahkan.');
    }


    /**
     * Form edit ujian.
     */
    public function teacherEdit(Course $course, CourseExam $exam)
    {
        $this->authorizeTeacher($course);
        abort_unless($exam->course_id == $course->id, 404);

        $view = 'dosen.courses.exams';

        return view(
            'lms.dosen.courses.exams.edit',
            compact('course', 'exam', 'view')
        );
    }

    /**
     * Update ujian.
     */
    public function teacherUpdate(Request $request, Course $course, CourseExam $exam)
    {
        $this->authorizeTeacher($course);
        abort_unless($exam->course_id == $course->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'required|integer|min:0',
            'is_required' => 'nullable|boolean',
            'shuffle_questions' => 'nullable|boolean',
            'shuffle_options' => 'nullable|boolean',
            'show_result' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $exam->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'passing_score' => $validated['passing_score'],
            'max_attempts' => $validated['max_attempts'],
            'is_required' => $request->boolean('is_required'),
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_options' => $request->boolean('shuffle_options'),
            'show_result' => $request->boolean('show_result'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('teacher.courses.exams.index', $course->id)
            ->with('success', 'Ujian berhasil diperbarui.');
    }

    /**
     * Hapus ujian.
     */
    public function teacherDestroy(Course $course, CourseExam $exam)
    {
        $this->authorizeTeacher($course);
        abort_unless($exam->course_id == $course->id, 404);

        if ($exam->attempts()->exists()) {
            return redirect()
                ->route('teacher.courses.exams.index', $course->id)
                ->with(
                    'error',
                    'Ujian tidak dapat dihapus karena sudah memiliki riwayat pengerjaan mahasiswa.'
                );
        }

        DB::transaction(function () use ($exam) {
            $exam->delete();
        });

        return redirect()
            ->route('teacher.courses.exams.index', $course->id)
            ->with('success', 'Ujian berhasil dihapus.');
    }


    /**
     * Form edit soal.
     */
    public function teacherEditQuestion(
        Course $course,
        CourseExam $exam,
        CourseExamQuestion $question
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);
        abort_unless($question->exam_id == $exam->id, 404);

        if ($question->answers()->exists()) {
            return redirect()
                ->route('teacher.courses.exams.questions', [$course->id, $exam->id])
                ->with('error', 'Soal tidak dapat diedit karena sudah pernah dijawab mahasiswa.');
        }

        $question->load('options');

        $view = 'dosen.courses.exams.questions';

        return view(
            'lms.dosen.courses.exams.questions.edit',
            compact('course', 'exam', 'question', 'view')
        );
    }

    /**
     * Update soal.
     */
    public function teacherUpdateQuestion(
        Request $request,
        Course $course,
        CourseExam $exam,
        CourseExamQuestion $question
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);
        abort_unless($question->exam_id == $exam->id, 404);

        if ($question->answers()->exists()) {
            return redirect()
                ->route('teacher.courses.exams.questions', [$course->id, $exam->id])
                ->with('error', 'Soal tidak dapat diubah karena sudah pernah dijawab mahasiswa.');
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'question_type' => 'required|in:multiple_choice,essay',
            'points' => 'required|numeric|min:0.01',
            'explanation' => 'nullable|string',
            'options' => 'required_if:question_type,multiple_choice|array|min:2',
            'options.*' => 'required_if:question_type,multiple_choice|string|max:1000',
            'correct_option' => 'required_if:question_type,multiple_choice|nullable|integer|min:0',
        ], [
            'options.min' => 'Pilihan jawaban minimal harus 2.',
            'correct_option.required_if' => 'Tentukan jawaban yang benar.',
        ]);

        if ($validated['question_type'] === 'multiple_choice') {
            $options = $validated['options'] ?? [];
            $correctIndex = (int) $validated['correct_option'];

            if (!array_key_exists($correctIndex, $options)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'correct_option' => 'Pilihan jawaban benar tidak valid.'
                    ]);
            }
        }

        DB::transaction(function () use ($request, $exam, $question, $validated) {

            $question->update([
                'question' => $validated['question'],
                'question_type' => $validated['question_type'],
                'points' => $validated['points'],
                'explanation' => $validated['explanation'] ?? null,
            ]);

            // Hapus pilihan lama sebelum membuat pilihan baru.
            $question->options()->delete();

            if ($validated['question_type'] === 'multiple_choice') {
                foreach ($validated['options'] as $index => $optionText) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => (
                            (int) $index === (int) $validated['correct_option']
                        ),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('teacher.courses.exams.questions', [$course->id, $exam->id])
            ->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Hapus soal.
     */
    public function teacherDestroyQuestion(
        Course $course,
        CourseExam $exam,
        CourseExamQuestion $question
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);
        abort_unless($question->exam_id == $exam->id, 404);

        if ($question->answers()->exists()) {
            return redirect()
                ->route('teacher.courses.exams.questions', [$course->id, $exam->id])
                ->with('error', 'Soal tidak dapat dihapus karena sudah memiliki jawaban mahasiswa.');
        }

        DB::transaction(function () use ($question) {
            $question->options()->delete();
            $question->delete();
        });

        return redirect()
            ->route('teacher.courses.exams.questions', [$course->id, $exam->id])
            ->with('success', 'Soal berhasil dihapus.');
    }



    /**
     * Daftar peserta yang sudah mengerjakan ujian kursus.
     */
    public function teacherAttempts(
        Course $course,
        CourseExam $exam
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);

        $exam->loadCount('questions');

        $attempts = CourseExamAttempt::query()
            ->where('exam_id', $exam->id)
            ->with([
                'studentAccount.customer',
            ])
            ->withCount([
                'answers',
                'answers as essay_answers_count' => function ($query) {
                    $query->whereHas('question', function ($q) {
                        $q->where('question_type', 'essay');
                    });
                },
            ])
            ->orderByDesc('submitted_at')
            ->paginate(15);

        $view = 'dosen.courses.exams';

        return view(
            'lms.dosen.courses.exams.results',
            compact('course', 'exam', 'attempts', 'view')
        );
    }


    /**
     * Detail jawaban peserta untuk diperiksa dosen.
     */
    public function teacherReviewAttempt(
        Course $course,
        CourseExam $exam,
        CourseExamAttempt $attempt
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);
        abort_unless($attempt->exam_id == $exam->id, 404);

        $exam->load([
            'questions.options',
        ]);

        $attempt->load([
            'studentAccount.customer',
            'answers.question',
            'answers.selectedOption',
        ]);

        $answers = $attempt->answers->keyBy('question_id');

        $totalPoints = $exam->questions->sum('points');

        $essayQuestions = $exam->questions
            ->where('question_type', 'essay');

        $view = 'dosen.courses.exams';

        return view(
            'lms.dosen.courses.exams.review',
            compact(
                'course',
                'exam',
                'attempt',
                'answers',
                'totalPoints',
                'essayQuestions',
                'view'
            )
        );
    }


    /**
     * Simpan penilaian jawaban esai dan hitung nilai akhir.
     */
    public function teacherGradeAttempt(
        Request $request,
        Course $course,
        CourseExam $exam,
        CourseExamAttempt $attempt
    ) {
        $this->authorizeTeacher($course);

        abort_unless($exam->course_id == $course->id, 404);
        abort_unless($attempt->exam_id == $exam->id, 404);

        if (!in_array($attempt->status, ['submitted', 'graded'], true)) {
            return back()->with(
                'error',
                'Ujian belum dikirim oleh peserta.'
            );
        }

        $validated = $request->validate([
            'scores' => 'nullable|array',
            'scores.*' => 'nullable|numeric|min:0',
            'feedback' => 'nullable|array',
            'feedback.*' => 'nullable|string|max:5000',
        ]);

        $result = DB::transaction(function () use (
            $exam,
            $attempt,
            $validated
        ) {
            $lockedAttempt = CourseExamAttempt::query()
                ->whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            $exam->load('questions.options');

            $questions = $exam->questions;

            $answers = CourseExamAnswer::query()
                ->where('attempt_id', $lockedAttempt->id)
                ->get()
                ->keyBy('question_id');

            $scores = $validated['scores'] ?? [];
            $feedback = $validated['feedback'] ?? [];

            // Pastikan semua penilaian yang dikirim hanya untuk soal esai.
            foreach ($scores as $questionId => $score) {
                $question = $questions->firstWhere(
                    'id',
                    (int) $questionId
                );

                abort_unless(
                    $question && $question->question_type === 'essay',
                    422,
                    'Soal yang dinilai tidak valid.'
                );

                if ($score !== null && (float) $score > (float) $question->points) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "scores.{$questionId}" =>
                        "Nilai maksimal soal ini adalah {$question->points}.",
                    ]);
                }
            }

            // Simpan nilai seluruh soal esai.
            foreach ($questions->where('question_type', 'essay') as $question) {
                $answer = $answers->get($question->id);

                if (!$answer) {
                    $answer = CourseExamAnswer::create([
                        'attempt_id' => $lockedAttempt->id,
                        'question_id' => $question->id,
                        'answer_text' => null,
                        'score' => 0,
                    ]);

                    $answers->put($question->id, $answer);
                }

                $answer->score = (float) (
                    $scores[$question->id] ?? 0
                );

                $answer->teacher_feedback =
                    $feedback[$question->id] ?? null;

                $answer->save();
            }

            // Hitung nilai pilihan ganda dan esai.
            $earnedPoints = 0;
            $totalPoints = 0;

            foreach ($questions as $question) {
                $totalPoints += (float) $question->points;

                $answer = $answers->get($question->id);

                if (!$answer) {
                    continue;
                }

                if ($question->question_type === 'multiple_choice') {
                    $correctOption = $question->options
                        ->firstWhere('is_correct', true);

                    $isCorrect = $correctOption
                        && (int) $answer->selected_option_id
                        === (int) $correctOption->id;

                    $score = $isCorrect
                        ? (float) $question->points
                        : 0;

                    $answer->score = $score;
                    $answer->save();

                    $earnedPoints += $score;
                } else {
                    $earnedPoints += (float) ($answer->score ?? 0);
                }
            }

            $finalScore = $totalPoints > 0
                ? round(($earnedPoints / $totalPoints) * 100, 2)
                : 0;

            $lockedAttempt->score = $finalScore;
            $lockedAttempt->is_passed =
                $finalScore >= (float) $exam->passing_score;
            $lockedAttempt->status = 'graded';
            $lockedAttempt->graded_at = now();
            $lockedAttempt->save();

            return $lockedAttempt;
        }, 3);

        return redirect()
            ->route('teacher.courses.exams.results.show', [
                'course' => $course->id,
                'exam' => $exam->id,
                'attempt' => $attempt->id,
            ])
            ->with(
                'success',
                'Penilaian berhasil disimpan. Nilai akhir: ' .
                    number_format((float) $result->score, 2) .
                    ' dan status: ' .
                    ($result->is_passed ? 'Lulus' : 'Tidak Lulus') . '.'
            );
    }
}
