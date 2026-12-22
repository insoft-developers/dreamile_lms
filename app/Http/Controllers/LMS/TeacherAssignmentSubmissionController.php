<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAssignment;
use App\Models\DcAssignmentAttempt;
use App\Models\DcClass;
use Illuminate\Support\Facades\Auth;

use App\Models\DcAssignmentQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherAssignmentSubmissionController extends Controller
{
    public function index(DcClass $kelas, DcAssignment $assignment)
    {

        $view = 'dosen-nilai';
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id,
            403,
            'Anda tidak memiliki akses ke kelas ini.'
        );

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id,
            404
        );

        $students = $kelas->activeStudents()
            ->with('customer')
            ->get();

        $attempts = DcAssignmentAttempt::with('customer')
            ->where('assignment_id', $assignment->id)
            ->orderByDesc('attempt_number')
            ->orderByDesc('id')
            ->get()
            ->groupBy('customer_id');

        $submissions = $students->map(function ($student) use ($attempts) {

            $studentAttempts = $attempts->get($student->customer_id);

            $attempt = $studentAttempts
                ? $studentAttempts->first()
                : null;

            return [
                'student' => $student,
                'attempt' => $attempt,
                'status' => $attempt
                    ? $attempt->status
                    : 'not_submitted',
            ];
        });

        $totalStudents = $students->count();

        $submittedCount = $submissions->filter(function ($item) {
            return in_array($item['status'], [
                'submitted',
                'revision_requested',
                'graded',
            ]);
        })->count();

        $gradedCount = $submissions->where('status', 'graded')->count();

        $notSubmittedCount = $totalStudents - $submittedCount;

        return view('lms.dosen.assignments.submissions', compact(
            'kelas',
            'assignment',
            'submissions',
            'totalStudents',
            'submittedCount',
            'gradedCount',
            'notSubmittedCount',
            'view',
        ));
    }



    public function show(DcClass $kelas, DcAssignment $assignment, DcAssignmentAttempt $attempt)
    {

        $view = 'dosen-review';
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id,
            403
        );

        abort_unless(
            (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                (int) $attempt->assignment_id === (int) $assignment->id,
            404
        );

        abort_unless(
            in_array($attempt->status, ['submitted', 'revision_requested', 'graded']),
            403,
            'Jawaban belum dikirim oleh mahasiswa.'
        );

        $attempt->load([
            'customer',
            'answers.question',
            'answers.files',
        ]);

        $questions = $assignment->questions()
            ->orderBy('sort_order')
            ->get();

        $answers = $attempt->answers->keyBy('question_id');

        return view('lms.dosen.assignments.review', compact(
            'kelas',
            'assignment',
            'attempt',
            'questions',
            'answers',
            'view',
        ));
    }


    public function checkAnswer(
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentAttempt $attempt,
        DcAssignmentQuestion $question
    ) {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id &&
                (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                (int) $attempt->assignment_id === (int) $assignment->id &&
                (int) $question->assignment_id === (int) $assignment->id,
            404
        );

        abort_unless(
            in_array($attempt->status, ['submitted', 'revision_requested']),
            403,
            'Percobaan ini tidak dapat diperiksa.'
        );

        abort_unless(
            $question->type === 'multiple_choice',
            422,
            'Soal ini bukan pilihan ganda.'
        );

        $answer = $attempt->answers()
            ->where('question_id', $question->id)
            ->firstOrFail();

        $isCorrect = strtoupper(trim((string) $answer->answer_text))
            === strtoupper(trim((string) $question->correct_answer));

        $score = $isCorrect ? (float) $question->points : 0;

        $answer->update([
            'score' => $score,
        ]);

        return redirect()
            ->route('teacher.tugas.submissions.show', [
                $kelas->id,
                $assignment->id,
                $attempt->id,
            ])
            ->with(
                'success',
                $isCorrect
                    ? 'Jawaban benar. Nilai berhasil diberikan.'
                    : 'Jawaban salah. Nilai 0 diberikan.'
            );
    }



    public function checkAllAnswers(
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentAttempt $attempt
    ) {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id &&
                (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                (int) $attempt->assignment_id === (int) $assignment->id,
            404
        );

        abort_unless(
            in_array($attempt->status, ['submitted', 'revision_requested']),
            403
        );

        DB::transaction(function () use ($assignment, $attempt) {

            $questions = $assignment->questions()
                ->where('type', 'multiple_choice')
                ->get();

            foreach ($questions as $question) {

                $answer = $attempt->answers()
                    ->where('question_id', $question->id)
                    ->first();

                if (!$answer) {
                    continue;
                }

                $isCorrect = strtoupper(trim((string) $answer->answer_text))
                    === strtoupper(trim((string) $question->correct_answer));

                $answer->update([
                    'score' => $isCorrect ? $question->points : 0,
                ]);
            }
        });

        return redirect()
            ->route('teacher.tugas.submissions.show', [
                $kelas->id,
                $assignment->id,
                $attempt->id,
            ])
            ->with('success', 'Semua soal pilihan ganda berhasil diperiksa.');
    }



    public function grade(
        Request $request,
        DcClass $kelas,
        DcAssignment $assignment,
        DcAssignmentAttempt $attempt
    ) {


        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        abort_unless(
            (int) $kelas->teacher_id === (int) $teacher->id &&
                (int) $assignment->class_id === (int) $kelas->id &&
                (int) $assignment->teacher_id === (int) $teacher->id &&
                (int) $attempt->assignment_id === (int) $assignment->id,
            404
        );

        abort_unless(
            in_array($attempt->status, ['submitted', 'revision_requested']),
            403,
            'Percobaan ini tidak dapat dinilai.'
        );

        $validated = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'numeric', 'min:0'],
            'feedback' => ['nullable', 'array'],
            'feedback.*' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $assignment,
            $attempt,
            $validated
        ) {
            $questions = $assignment->questions()->get();

            foreach ($questions as $question) {
                if ($question->type !== 'essay') {
                    continue;
                }

                $answer = $attempt->answers()
                    ->where('question_id', $question->id)
                    ->first();

                if (!$answer) {
                    throw ValidationException::withMessages([
                        'scores' => 'Jawaban essay mahasiswa tidak ditemukan.',
                    ]);
                }

                if (!array_key_exists($question->id, $validated['scores'])) {
                    throw ValidationException::withMessages([
                        'scores' => 'Masih ada essay yang belum diberi nilai.',
                    ]);
                }

                $score = (float) $validated['scores'][$question->id];

                if ($score > (float) $question->points) {
                    throw ValidationException::withMessages([
                        'scores' => 'Nilai tidak boleh melebihi poin maksimal soal.',
                    ]);
                }

                $answer->update([
                    'score' => $score,
                    'teacher_feedback' =>
                    $validated['feedback'][$question->id] ?? null,
                ]);
            }

            // Semua pilihan ganda harus sudah diperiksa.
            $multipleChoiceQuestions = $questions->where(
                'type',
                'multiple_choice'
            );

            foreach ($multipleChoiceQuestions as $question) {
                $answer = $attempt->answers()
                    ->where('question_id', $question->id)
                    ->first();

                if (!$answer || $answer->score === null) {
                    throw ValidationException::withMessages([
                        'scores' => 'Periksa semua soal pilihan ganda terlebih dahulu.',
                    ]);
                }
            }

            // Pastikan semua soal memiliki nilai.
            $allAnswers = $attempt->answers()
                ->whereIn('question_id', $questions->pluck('id'))
                ->get();

            foreach ($questions as $question) {
                $answer = $allAnswers->firstWhere(
                    'question_id',
                    $question->id
                );

                if (!$answer || $answer->score === null) {
                    throw ValidationException::withMessages([
                        'scores' => 'Masih ada soal yang belum dinilai.',
                    ]);
                }
            }

            $totalScore = $allAnswers->sum(
                fn($answer) => (float) $answer->score
            );

            $attempt->update([
                'total_score' => $totalScore,
                'status' => 'graded',
                'graded_at' => now(),
            ]);
        });

        return redirect()
            ->route('teacher.tugas.submissions.show', [
                $kelas->id,
                $assignment->id,
                $attempt->id,
            ])
            ->with('success', 'Penilaian berhasil disimpan.');
    }
}
