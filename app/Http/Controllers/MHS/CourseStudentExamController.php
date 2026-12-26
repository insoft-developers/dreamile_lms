<?php

namespace App\Http\Controllers\MHS;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseExam;
use App\Models\CourseExamAttempt;
use App\Models\CourseExamAnswer;
use App\Models\CourseExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseStudentExamController extends Controller
{
    /**
     * Mendapatkan akun student/general yang sedang login.
     */
    private function student()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        return $student;
    }

    /**
     * Memastikan akun memiliki akses aktif ke kursus.
     */
    private function activeEnrollment($student, Course $course)
    {
        return CourseEnrollment::query()
            ->where('student_account_id', $student->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->firstOrFail();
    }

    /**
     * Mendapatkan kursus dan ujian yang valid.
     */
    private function findExam($slug, $examId)
    {
        $student = $this->student();

        $course = Course::where('slug', $slug)->firstOrFail();

        $this->activeEnrollment($student, $course);

        $exam = CourseExam::query()
            ->where('id', $examId)
            ->where('course_id', $course->id)
            ->where('is_published', true)
            ->withCount('questions')
            ->firstOrFail();

        return [$student, $course, $exam];
    }

    /**
     * Detail ujian sebelum dimulai.
     */
    public function show($slug, $exam)
    {
        [$student, $course, $exam] = $this->findExam(
            $slug,
            $exam
        );

        $attempts = CourseExamAttempt::query()
            ->where('exam_id', $exam->id)
            ->where('student_account_id', $student->id)
            ->orderByDesc('id')
            ->get();

        $inProgressAttempt = $attempts->firstWhere(
            'status',
            'in_progress'
        );

        $latestAttempt = $attempts->first();

        $attemptsUsed = $attempts->count();

        $maxAttempts = (int) $exam->max_attempts;

        $remainingAttempts = $maxAttempts === 0
            ? null
            : max(0, $maxAttempts - $attemptsUsed);

        $canStart = !$inProgressAttempt
            && (
                $maxAttempts === 0
                || $attemptsUsed < $maxAttempts
            );

        return view(
            'lms.frontend.account.course_exam_show',
            compact(
                'student',
                'course',
                'exam',
                'attempts',
                'inProgressAttempt',
                'latestAttempt',
                'attemptsUsed',
                'remainingAttempts',
                'canStart'
            )
        );
    }

    /**
     * Memulai ujian.
     */
    public function start(Request $request, $slug, $exam)
    {
        [$student, $course, $exam] = $this->findExam(
            $slug,
            $exam
        );

        $attempt = DB::transaction(function () use (
            $student,
            $exam
        ) {
            $existingAttempts = CourseExamAttempt::query()
                ->where('exam_id', $exam->id)
                ->where('student_account_id', $student->id)
                ->lockForUpdate()
                ->get();

            // Jika masih ada ujian berjalan, lanjutkan.
            $inProgress = $existingAttempts->firstWhere(
                'status',
                'in_progress'
            );

            if ($inProgress) {
                return $inProgress;
            }

            $maxAttempts = (int) $exam->max_attempts;

            if (
                $maxAttempts > 0
                && $existingAttempts->count() >= $maxAttempts
            ) {
                abort(403, 'Kesempatan ujian telah habis.');
            }

            $questions = $exam->questions()
                ->get();

            abort_if(
                $questions->isEmpty(),
                422,
                'Ujian belum memiliki soal.'
            );

            $startedAt = now();

            return CourseExamAttempt::create([
                'exam_id' => $exam->id,
                'student_account_id' => $student->id,
                'status' => 'in_progress',
                'started_at' => $startedAt,
                'expires_at' => $startedAt->copy()->addMinutes(
                    $exam->duration_minutes
                ),
            ]);
        }, 3);

        return redirect()->route(
            'lms.mahasiswa.my-courses.exams.take',
            [
                'slug' => $course->slug,
                'attempt' => $attempt->id,
            ]
        );
    }

    /**
     * Halaman pengerjaan ujian.
     */
    public function take($slug, $attempt)
    {
        $student = $this->student();

        $course = Course::where('slug', $slug)
            ->firstOrFail();

        $this->activeEnrollment($student, $course);

        $attempt = CourseExamAttempt::query()
            ->where('id', $attempt)
            ->where('student_account_id', $student->id)
            ->with('exam')
            ->firstOrFail();

        $exam = $attempt->exam;

        abort_unless(
            $exam->course_id == $course->id
                && $exam->is_published,
            404
        );

        if ($attempt->status !== 'in_progress') {
            return redirect()->route(
                'lms.mahasiswa.my-courses.exams.result',
                [
                    'slug' => $slug,
                    'attempt' => $attempt->id,
                ]
            );
        }

        if (!$attempt->expires_at || now()->gte($attempt->expires_at)) {
            $this->finalizeAttempt($attempt);

            return redirect()->route(
                'lms.mahasiswa.my-courses.exams.result',
                [
                    'slug' => $slug,
                    'attempt' => $attempt->id,
                ]
            )->with('info', 'Waktu ujian telah berakhir.');
        }

        $questions = $exam->questions()
            ->with([
                'options' => function ($query) {
                    $query->select([
                        'id',
                        'question_id',
                        'option_text',
                        'sort_order',
                    ])->orderBy('sort_order');
                },
            ])
            ->get();

        $answers = $attempt->answers()
            ->get()
            ->keyBy('question_id');

        return view(
            'lms.frontend.account.course_exam_take',
            compact(
                'student',
                'course',
                'exam',
                'attempt',
                'questions',
                'answers'
            )
        );
    }

    /**
     * Menyimpan jawaban mahasiswa.
     */
    public function saveAnswer(
        Request $request,
        $slug,
        $attempt
    ) {
        $student = $this->student();

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_option_id' => [
                'nullable',
                'integer',
            ],
            'answer_text' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        $result = DB::transaction(function () use (
            $student,
            $attempt,
            $validated
        ) {
            $attempt = CourseExamAttempt::query()
                ->where('id', $attempt)
                ->where('student_account_id', $student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->activeEnrollment($student, $attempt->exam->course);

            abort_unless(
                $attempt->exam->course->slug === request()->route('slug'),
                404
            );

            if ($attempt->status !== 'in_progress') {
                return [
                    'success' => false,
                    'message' => 'Ujian sudah tidak aktif.',
                ];
            }

            if (
                !$attempt->expires_at
                || now()->gte($attempt->expires_at)
            ) {
                $this->finalizeAttempt($attempt);

                return [
                    'success' => false,
                    'message' => 'Waktu ujian telah berakhir.',
                    'finished' => true,
                ];
            }

            $question = CourseExamQuestion::query()
                ->where('id', $validated['question_id'])
                ->where('exam_id', $attempt->exam_id)
                ->firstOrFail();

            $selectedOptionId = null;
            $answerText = null;

            if ($question->question_type === 'multiple_choice') {
                if (!empty($validated['selected_option_id'])) {
                    $option = $question->options()
                        ->where(
                            'id',
                            $validated['selected_option_id']
                        )
                        ->firstOrFail();

                    $selectedOptionId = $option->id;
                }
            } elseif ($question->question_type === 'essay') {
                $answerText = $validated['answer_text'] ?? null;
            }

            CourseExamAnswer::updateOrCreate(
                [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'selected_option_id' => $selectedOptionId,
                    'answer_text' => $answerText,
                    'answered_at' => now(),
                ]
            );

            return [
                'success' => true,
                'message' => 'Jawaban berhasil disimpan.',
            ];
        }, 3);

        return response()->json($result);
    }

    /**
     * Mengumpulkan ujian.
     */
    public function submit(Request $request, $slug, $attempt)
    {
        $student = $this->student();

        $course = Course::where('slug', $slug)
            ->firstOrFail();

        $this->activeEnrollment($student, $course);

        $attempt = CourseExamAttempt::query()
            ->where('id', $attempt)
            ->where('student_account_id', $student->id)
            ->with('exam')
            ->firstOrFail();

        abort_unless(
            $attempt->exam->course_id == $course->id,
            404
        );

        if ($attempt->status === 'in_progress') {
            $this->finalizeAttempt($attempt);
        }

        return redirect()->route(
            'lms.mahasiswa.my-courses.exams.result',
            [
                'slug' => $slug,
                'attempt' => $attempt->id,
            ]
        )->with('success', 'Ujian berhasil dikumpulkan.');
    }

    /**
     * Hasil ujian.
     */
    public function result($slug, $attempt)
    {
        $student = $this->student();

        $course = Course::where('slug', $slug)
            ->firstOrFail();

        $this->activeEnrollment($student, $course);

        $attempt = CourseExamAttempt::query()
            ->where('id', $attempt)
            ->where('student_account_id', $student->id)
            ->with([
                'exam',
                'answers.question',
                'answers.selectedOption',
            ])
            ->firstOrFail();

        abort_unless(
            $attempt->exam->course_id == $course->id,
            404
        );

        $exam = $attempt->exam;

        $isGraded = $attempt->status === 'graded';

        $isPassed = $isGraded && (bool) $attempt->is_passed;

        return view(
            'lms.frontend.account.course_exam_result',
            compact(
                'student',
                'course',
                'exam',
                'attempt',
                'isGraded',
                'isPassed'
            )
        );
    }

    /**
     * Finalisasi dan penilaian otomatis pilihan ganda.
     */

    private function finalizeAttempt(CourseExamAttempt $attempt)
    {
        return DB::transaction(function () use ($attempt) {

            $attempt = CourseExamAttempt::query()
                ->where('id', $attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status !== 'in_progress') {
                return $attempt;
            }

            $exam = CourseExam::with('questions')
                ->findOrFail($attempt->exam_id);

            $answers = CourseExamAnswer::query()
                ->where('attempt_id', $attempt->id)
                ->with('question')
                ->get();

            $totalPossiblePoints = $exam->questions->sum('points');

            // Deteksi dari seluruh soal, bukan hanya jawaban siswa.
            $hasEssay = $exam->questions->contains(
                'question_type',
                'essay'
            );

            $earnedPoints = 0;

            foreach ($answers as $answer) {
                $question = $answer->question;

                if (!$question) {
                    continue;
                }

                if ($question->question_type === 'multiple_choice') {

                    $correctOption = $question->options()
                        ->where('is_correct', true)
                        ->first();

                    $isCorrect = $correctOption
                        && (int) $answer->selected_option_id
                        === (int) $correctOption->id;

                    $score = $isCorrect
                        ? (float) $question->points
                        : 0;

                    $answer->score = $score;
                    $answer->save();

                    $earnedPoints += $score;
                } elseif ($question->question_type === 'essay') {

                    // Menunggu penilaian dosen.
                    $answer->score = null;
                    $answer->save();
                }
            }

            $score = $totalPossiblePoints > 0
                ? round(
                    ($earnedPoints / $totalPossiblePoints) * 100,
                    2
                )
                : 0;

            $now = now();

            $attempt->submitted_at = $now;
            $attempt->score = $score;

            if ($hasEssay) {
                $attempt->status = 'submitted';
                $attempt->is_passed = false;
            } else {
                $attempt->status = 'graded';
                $attempt->graded_at = $now;
                $attempt->is_passed =
                    $score >= (float) $exam->passing_score;
            }

            $attempt->save();

            return $attempt;
        }, 3);
    }
}
