<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcExam;
use App\Models\DcExamAttempt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\DcClassStudent;
use App\Models\DcExamAnswer;
use App\Models\DcExamQuestion;
use App\Models\DcExamViolation;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StudentExamController extends Controller
{
    /**
     * Mendapatkan siswa yang sedang login.
     */
    private function student()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);
        abort_unless($student->account_type === 'student', 403);
        abort_unless($student->customer_id, 403);

        return $student;
    }

    /**
     * Daftar ujian siswa.
     */

    public function index()
    {
        $student = $this->student();
        $customerId = $student->customer_id;


        $now = now();

        $exams = DcExam::query()
            ->select([
                'id',
                'class_id',
                'title',
                'description',
                'start_at',
                'end_at',
                'duration_minutes',
                'max_attempts',
                'max_score',
                'passing_score',
                'show_result',
            ])
            ->where('is_published', true)
            ->whereHas('kelas.activeStudents', function ($query) use ($customerId) {
                $query->where('customer_id', $customerId);
            })
            ->with('kelas:id,name')
            ->withCount('questions')

            // Ujian yang belum berakhir berada di atas.
            ->orderByRaw(
                'CASE WHEN end_at IS NULL OR end_at >= ? THEN 0 ELSE 1 END ASC',
                [$now]
            )

            // Jadwal terbaru berada di atas dalam setiap kelompok.
            ->orderByDesc('start_at')
            ->orderByDesc('id')
            ->paginate(15);


        // Ambil attempt siswa untuk semua ujian pada halaman ini.
        $attempts = DcExamAttempt::query()
            ->where('customer_id', $customerId)
            ->whereIn('exam_id', $exams->getCollection()->pluck('id'))
            ->orderByDesc('attempt_number')
            ->get()
            ->unique('exam_id')
            ->keyBy('exam_id');

        // Tempelkan attempt ke masing-masing ujian tanpa query tambahan.
        $exams->getCollection()->transform(function ($exam) use ($attempts) {
            $exam->student_attempt = $attempts->get($exam->id);
            return $exam;
        });

        return view('lms.frontend.exam.index', compact('exams', 'student'));
    }


    public function show($id)
    {
        $student = $this->student();

        $exam = DcExam::query()
            ->where('id', $id)
            ->where('is_published', true)
            ->whereHas('kelas.activeStudents', function ($query) use ($student) {
                $query->where('customer_id', $student->customer_id);
            })
            ->with([
                'kelas:id,name',
                'teacher:id,name',
            ])
            ->withCount('questions')
            ->firstOrFail();

        $attempt = DcExamAttempt::query()
            ->where('exam_id', $exam->id)
            ->where('customer_id', $student->customer_id)
            ->orderByDesc('attempt_number')
            ->first();

        return view('lms.frontend.exam.show', compact(
            'exam',
            'attempt',
            'student'
        ));
    }

    public function start($id)
    {
        $student = $this->student();
        $customerId = $student->customer_id;

        $attempt = DB::transaction(function () use ($id, $customerId) {

            // Ambil ujian yang dipublikasikan
            $exam = DcExam::query()
                ->where('id', $id)
                ->where('is_published', true)
                ->firstOrFail();

            // Kunci keanggotaan siswa agar request start bersamaan
            // dari siswa yang sama tidak membuat attempt ganda.
            $enrollment = DcClassStudent::query()
                ->where('class_id', $exam->class_id)
                ->where('customer_id', $customerId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$enrollment) {
                abort(403, 'Anda tidak terdaftar aktif di kelas ini.');
            }

            $now = now();

            // Periksa jadwal ujian
            if ($exam->start_at && $now->lt($exam->start_at)) {
                throw ValidationException::withMessages([
                    'exam' => 'Ujian belum dimulai.',
                ]);
            }

            if ($exam->end_at && $now->gt($exam->end_at)) {
                throw ValidationException::withMessages([
                    'exam' => 'Waktu ujian telah berakhir.',
                ]);
            }

            // Jika masih ada attempt aktif, lanjutkan attempt tersebut.
            $existingAttempt = DcExamAttempt::query()
                ->where('exam_id', $exam->id)
                ->where('customer_id', $customerId)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->first();

            if ($existingAttempt) {
                if (
                    !$existingAttempt->expires_at ||
                    $now->gte($existingAttempt->expires_at)
                ) {
                    // Finalisasi attempt dan hitung nilai pilihan ganda.
                    $this->finalizeAttempt($existingAttempt, $now);
                } else {
                    // Attempt masih aktif, lanjutkan ujian sebelumnya.
                    return $existingAttempt;
                }
            }

            // Hitung jumlah attempt yang sudah pernah dibuat.
            $attemptCount = DcExamAttempt::query()
                ->where('exam_id', $exam->id)
                ->where('customer_id', $customerId)
                ->count();

            if ($attemptCount >= $exam->max_attempts) {
                throw ValidationException::withMessages([
                    'exam' => 'Batas maksimal percobaan ujian telah tercapai.',
                ]);
            }

            // Buat attempt baru.
            return DcExamAttempt::create([
                'exam_id' => $exam->id,
                'customer_id' => $customerId,
                'attempt_number' => $attemptCount + 1,
                'started_at' => $now,
                'expires_at' => $now->copy()->addMinutes(
                    $exam->duration_minutes
                ),
                'status' => 'in_progress',
            ]);
        }, 3);

        return redirect()->route('lms.mahasiswa.ujian.take', $attempt->id);
    }


    public function take($attemptId)
    {
        $student = $this->student();

        $attempt = DcExamAttempt::query()
            ->where('id', $attemptId)
            ->where('customer_id', $student->customer_id)
            ->where('status', 'in_progress')
            ->with('exam')
            ->firstOrFail();

        $now = now();

        // Periksa batas waktu berdasarkan server.
        // Periksa batas waktu berdasarkan server.
        if (!$attempt->expires_at || $now->gte($attempt->expires_at)) {

            // Finalisasi attempt dan hitung nilai otomatis.
            $this->finalizeAttempt($attempt, $now);

            return redirect()->route(
                'lms.mahasiswa.ujian.result',
                $attempt->id
            );
        }

        $exam = $attempt->exam;

        // Ambil ID soal saja untuk menentukan urutan.
        $questionIds = DcExamQuestion::query()
            ->where('exam_id', $exam->id)
            ->orderBy('sort_order')
            ->pluck('id')
            ->toArray();

        if (empty($questionIds)) {
            abort(404, 'Soal ujian belum tersedia.');
        }

        // Simpan urutan soal hanya sekali.
        if (empty($attempt->question_order)) {
            if ($exam->shuffle_questions) {
                shuffle($questionIds);
            }

            $attempt->question_order = $questionIds;
            $attempt->save();
        }

        $questionOrder = $attempt->question_order;

        // Ambil soal berdasarkan urutan yang tersimpan.
        $questions = DcExamQuestion::query()
            ->where('exam_id', $exam->id)
            ->whereIn('id', $questionOrder)
            ->get()
            ->keyBy('id');

        // Susun kembali sesuai urutan attempt.
        $orderedQuestions = collect($questionOrder)
            ->map(fn($id) => $questions->get($id))
            ->filter()
            ->values();

        // Siapkan urutan opsi secara konsisten.
        $optionOrder = $attempt->option_order ?? [];

        foreach ($orderedQuestions as $question) {
            if ($question->type !== 'multiple_choice') {
                continue;
            }

            $questionId = (string) $question->id;

            if (!isset($optionOrder[$questionId])) {
                $keys = array_keys($question->options ?? []);

                if ($exam->shuffle_options) {
                    shuffle($keys);
                }

                $optionOrder[$questionId] = $keys;
            }
        }

        if ($attempt->option_order !== $optionOrder) {
            $attempt->option_order = $optionOrder;
            $attempt->save();
        }

        // Jangan pernah mengirim correct_answer ke browser.
        $questionsForStudent = $orderedQuestions->map(function ($question) use ($optionOrder) {
            $options = $question->options ?? [];
            $images = $question->option_images ?? [];

            $orderedOptions = [];

            foreach ($optionOrder[(string) $question->id] ?? array_keys($options) as $key) {
                if (!array_key_exists($key, $options)) {
                    continue;
                }

                $orderedOptions[] = [
                    'key' => $key,
                    'text' => $options[$key],
                    'image' => $images[$key] ?? null,
                ];
            }

            return [
                'id' => $question->id,
                'type' => $question->type,
                'question' => $question->question,
                'question_image' => $question->question_image,
                'options' => $orderedOptions,
                'points' => $question->points,
            ];
        });

        // Ambil jawaban siswa.
        $answers = $attempt->answers()
            ->get(['id', 'question_id', 'answer_text'])
            ->keyBy('question_id');

        return view('lms.frontend.exam.take', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questions' => $questionsForStudent,
            'answers' => $answers,
        ]);
    }



    public function saveAnswer(Request $request, $attemptId)
    {
        $student = $this->student();

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'answer' => ['nullable', 'string', 'max:10000'],
        ]);

        $result = DB::transaction(function () use (
            $attemptId,
            $student,
            $validated
        ) {
            $attempt = DcExamAttempt::query()
                ->where('id', $attemptId)
                ->where('customer_id', $student->customer_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status !== 'in_progress') {
                return [
                    'success' => false,
                    'message' => 'Ujian sudah tidak aktif.',
                    'finished' => true,
                ];
            }

            $now = now();

            if (!$attempt->expires_at || $now->gte($attempt->expires_at)) {
                $totalScore = $this->finalizeAttempt($attempt, $now);

                return [
                    'success' => false,
                    'message' => 'Waktu ujian telah berakhir.',
                    'finished' => true,
                    'expired' => true,
                    'total_score' => $totalScore,
                ];
            }

            $question = DcExamQuestion::query()
                ->where('id', $validated['question_id'])
                ->where('exam_id', $attempt->exam_id)
                ->firstOrFail();

            DcExamAnswer::updateOrCreate(
                [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'customer_id' => $student->customer_id,
                    'answer_text' => $validated['answer'] ?? null,
                ]
            );

            return [
                'success' => true,
                'message' => 'Jawaban tersimpan.',
                'finished' => false,
                'saved_at' => $now->toDateTimeString(),
            ];
        }, 3);

        return response()->json(
            $result,
            !empty($result['expired']) ? 422 : 200
        );
    }


    public function violation(Request $request, $attemptId)
    {
        $student = $this->student();

        $validated = $request->validate([
            'type' => [
                'required',
                'string',
                'in:tab_hidden,window_blur,fullscreen_exit,page_unload',
            ],
        ]);

        $result = DB::transaction(function () use (
            $attemptId,
            $student,
            $validated
        ) {
            $attempt = DcExamAttempt::query()
                ->where('id', $attemptId)
                ->where('customer_id', $student->customer_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status !== 'in_progress') {
                return [
                    'success' => false,
                    'message' => 'Ujian sudah tidak aktif.',
                    'finished' => true,
                ];
            }

            $now = now();

            // Jika waktu habis, langsung finalisasi ujian.
            if (!$attempt->expires_at || $now->gte($attempt->expires_at)) {

                $totalScore = $this->finalizeAttempt($attempt, $now);

                return [
                    'success' => true,
                    'message' => 'Waktu ujian telah berakhir.',
                    'finished' => true,
                    'auto_submit' => true,
                    'total_score' => $totalScore,
                ];
            }

            // Catat pelanggaran.
            DcExamViolation::create([
                'attempt_id' => $attempt->id,
                'type' => $validated['type'],
                'metadata' => [
                    'recorded_at' => $now->toDateTimeString(),
                ],
            ]);

            $totalViolations = DcExamViolation::query()
                ->where('attempt_id', $attempt->id)
                ->count();

            // Pelanggaran ketiga: langsung kumpulkan di server.
            if ($totalViolations >= 3) {

                $totalScore = $this->finalizeAttempt($attempt, $now);

                return [
                    'success' => true,
                    'message' => 'Ujian dikumpulkan otomatis karena mencapai batas pelanggaran.',
                    'finished' => true,
                    'auto_submit' => true,
                    'violations' => $totalViolations,
                    'total_score' => $totalScore,
                ];
            }

            return [
                'success' => true,
                'message' => 'Pelanggaran berhasil dicatat.',
                'finished' => false,
                'violations' => $totalViolations,
                'remaining' => max(0, 3 - $totalViolations),
                'auto_submit' => false,
            ];
        }, 3);

        return response()->json($result);
    }




    public function submit($attemptId)
    {
        $student = $this->student();

        $result = DB::transaction(function () use ($attemptId, $student) {

            $attempt = DcExamAttempt::query()
                ->where('id', $attemptId)
                ->where('customer_id', $student->customer_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($attempt->status !== 'in_progress') {
                return [
                    'success' => false,
                    'message' => 'Ujian sudah pernah dikumpulkan.',
                    'finished' => true,
                ];
            }

            $now = now();

            $totalScore = $this->finalizeAttempt($attempt, $now);

            return [
                'success' => true,
                'message' => 'Ujian berhasil dikumpulkan.',
                'finished' => true,
                'total_score' => $totalScore,
            ];
        }, 3);

        return response()->json($result);
    }



    public function result($attemptId)
    {
        $student = $this->student();

        $attempt = DcExamAttempt::query()
            ->where('id', $attemptId)
            ->where('customer_id', $student->customer_id)
            ->where('status', 'submitted')
            ->with([
                'exam:id,title,description,max_score,passing_score,show_result',
            ])
            ->firstOrFail();

        $exam = $attempt->exam;

        // Jika dosen belum mengizinkan hasil ditampilkan.
        if (!$attempt->exam->show_result) {
            return view('lms.frontend.exam.result-hidden', compact('attempt'));
        }

        $answers = DcExamAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->with([
                'question:id,question,type,points',
            ])
            ->orderBy('question_id')
            ->get();

        $essayCount = $answers->filter(function ($answer) {
            return $answer->question?->type === 'essay';
        })->count();

        $ungradedEssayCount = $answers->filter(function ($answer) {
            return $answer->question?->type === 'essay'
                && $answer->score === null;
        })->count();

        $totalScore = $attempt->total_score;

        return view('lms.frontend.exam.result', compact(
            'attempt',
            'answers',
            'essayCount',
            'ungradedEssayCount',
            'totalScore',
            'exam'
        ));
    }


    private function finalizeAttempt(DcExamAttempt $attempt, $now = null)
    {
        $now = $now ?? now();

        $finishedAt = $attempt->expires_at && $now->gte($attempt->expires_at)
            ? $attempt->expires_at
            : $now;

        $answers = DcExamAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->with([
                'question:id,exam_id,type,correct_answer,points',
            ])
            ->get();

        $totalScore = 0;

        foreach ($answers as $answer) {
            $question = $answer->question;

            if (!$question || $question->exam_id != $attempt->exam_id) {
                continue;
            }

            if ($question->type === 'multiple_choice') {
                $isCorrect = strtoupper(trim((string) $answer->answer_text))
                    === strtoupper(trim((string) $question->correct_answer));

                $score = $isCorrect ? (float) $question->points : 0;

                $answer->score = $score;
                $totalScore += $score;
            } else {
                // Essay menunggu penilaian dosen.
                $answer->score = null;
            }

            $answer->submitted_at = $finishedAt;
            $answer->save();
        }

        $attempt->update([
            'status' => 'submitted',
            'finished_at' => $finishedAt,
            'total_score' => round($totalScore, 2),
        ]);

        return round($totalScore, 2);
    }
}
