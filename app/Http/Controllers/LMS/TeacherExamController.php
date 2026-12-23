<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcClass;
use App\Models\DcExam;
use App\Models\DcExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherExamController extends Controller
{
    private function teacher()
    {
        $teacher = Auth::guard('teacher')->user();

        abort_unless($teacher && $teacher->is_active, 403);

        return $teacher;
    }

    private function authorizeClass(DcClass $kelas, $teacher): void
    {
        abort_unless($kelas->teacher_id == $teacher->id, 403);
    }

    public function classes()
    {
        $teacher = $this->teacher();

        $classes = DcClass::where('teacher_id', $teacher->id)
            ->where('is_active', 1)
            ->withCount('exams')
            ->withCount('students')
            ->orderBy('name')
            ->get();

        $view = 'lms.dosen.ujian.classes';

        return view('lms.dosen.ujian.classes', compact(
            'classes',
            'view'
        ));
    }

    public function index(DcClass $kelas)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $exams = DcExam::where('class_id', $kelas->id)
            ->where('teacher_id', $teacher->id)
            ->withCount('questions')
            ->latest()
            ->get();

        $view = 'lms.dosen.ujian.index';

        return view('lms.dosen.ujian.index', compact(
            'kelas',
            'exams',
            'view'
        ));
    }

    public function create(DcClass $kelas)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $view = 'lms.dosen.ujian.form';

        return view('lms.dosen.ujian.form', [
            'kelas' => $kelas,
            'exam' => new DcExam(),
            'view' => $view,
        ]);
    }

    public function store(Request $request, DcClass $kelas)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        $data = $this->validateExam($request);

        DcExam::create(array_merge($data, [
            'class_id' => $kelas->id,
            'teacher_id' => $teacher->id,
        ]));

        return redirect()
            ->route('teacher.ujian.index', $kelas->id)
            ->with('success', 'Ujian berhasil dibuat.');
    }

    public function edit(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id,
            404
        );

        $view = 'lms.dosen.ujian.form';

        return view('lms.dosen.ujian.form', compact(
            'kelas',
            'exam',
            'view'
        ));
    }

    public function update(Request $request, DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id,
            404
        );

        $exam->update($this->validateExam($request));

        return redirect()
            ->route('teacher.ujian.index', $kelas->id)
            ->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id,
            404
        );

        abort_if(
            $exam->attempts()->exists(),
            403,
            'Ujian tidak dapat dihapus karena sudah memiliki riwayat pengerjaan siswa.'
        );

        $exam->delete();

        return back()->with('success', 'Ujian berhasil dihapus.');
    }

    public function toggle(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id,
            404
        );

        $exam->update([
            'is_published' => !$exam->is_published,
        ]);

        return back()->with('success', 'Status publikasi ujian diperbarui.');
    }


    /**
     * DAFTAR HASIL UJIAN
     */
    public function results(DcClass $kelas, DcExam $exam)
    {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id,
            404
        );

        $attempts = DcExamAttempt::where('exam_id', $exam->id)
            ->where('status', 'submitted')
            ->with([
                'customer',
                'answers.question',
            ])
            ->latest('finished_at')
            ->get();

        $view = 'lms.dosen.ujian.result';

        return view($view, compact(
            'kelas',
            'exam',
            'attempts',
            'view'
        ));
    }

    /**
     * DETAIL HASIL UJIAN MAHASISWA
     */
    public function detail(
        DcClass $kelas,
        DcExam $exam,
        DcExamAttempt $attempt
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id &&
                $attempt->exam_id == $exam->id &&
                $attempt->status === 'submitted',
            404
        );

        $attempt->load([
            'customer',
            'answers.question',
        ]);

        // Ambil semua soal ujian, termasuk soal yang tidak dijawab.
        $questions = \App\Models\DcExamQuestion::where('exam_id', $exam->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Pasangkan setiap soal dengan jawaban mahasiswa.
        $answers = $attempt->answers->keyBy('question_id');

        $view = 'lms.dosen.ujian.detail';

        return view($view, compact(
            'kelas',
            'exam',
            'attempt',
            'questions',
            'answers',
            'view'
        ));
    }


    /**
     * HALAMAN KOREKSI JAWABAN ESAI
     */
    public function grade(
        DcClass $kelas,
        DcExam $exam,
        DcExamAttempt $attempt
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id &&
                $attempt->exam_id == $exam->id,
            404
        );

        abort_unless(
            $attempt->status === 'submitted',
            403,
            'Ujian belum dikumpulkan oleh siswa.'
        );

        $attempt->load([
            'customer',
            'answers.question',
        ]);

        $answers = $attempt->answers
            ->filter(function ($answer) {
                return $answer->question &&
                    $answer->question->type === 'essay';
            })
            ->sortBy('question.sort_order');

        $view = 'lms.dosen.ujian.grade';

        return view($view, compact(
            'kelas',
            'exam',
            'attempt',
            'answers',
            'view'
        ));
    }


    /**
     * SIMPAN NILAI ESAI
     */
    public function saveGrade(
        Request $request,
        DcClass $kelas,
        DcExam $exam,
        DcExamAttempt $attempt
    ) {
        $teacher = $this->teacher();

        $this->authorizeClass($kelas, $teacher);

        abort_unless(
            $exam->class_id == $kelas->id &&
                $exam->teacher_id == $teacher->id &&
                $attempt->exam_id == $exam->id,
            404
        );

        abort_unless(
            $attempt->status === 'submitted',
            403,
            'Ujian belum dikumpulkan oleh siswa.'
        );

        $data = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*.score' => [
                'required',
                'numeric',
                'min:0',
            ],
            'answers.*.teacher_feedback' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($data, $attempt) {

            foreach ($data['answers'] as $answerId => $grade) {

                $answer = $attempt->answers()
                    ->with('question')
                    ->where('id', $answerId)
                    ->firstOrFail();

                abort_unless(
                    $answer->question &&
                        $answer->question->type === 'essay',
                    422
                );

                $score = (float) $grade['score'];
                $maxPoints = (float) $answer->question->points;

                if ($score > $maxPoints) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "answers.$answerId.score" =>
                        "Nilai tidak boleh melebihi {$maxPoints} poin.",
                    ]);
                }

                $answer->update([
                    'score' => $score,
                    'teacher_feedback' =>
                    $grade['teacher_feedback'] ?? null,
                ]);
            }

            // Hitung ulang nilai seluruh jawaban.
            // Nilai pilihan ganda tetap dipertahankan.
            $allAnswers = $attempt->answers()->get();

            $totalScore = 0;

            foreach ($allAnswers as $answer) {
                $totalScore += (float) ($answer->score ?? 0);
            }

            $attempt->update([
                'total_score' => $totalScore,
            ]);
        });

        return redirect()
            ->route('teacher.ujian.grade', [
                $kelas->id,
                $exam->id,
                $attempt->id,
            ])
            ->with('success', 'Nilai esai berhasil disimpan.');
    }


    private function validateExam(Request $request): array
    {
        $request->merge([
            'shuffle_questions' => $request->boolean('shuffle_questions'),
            'shuffle_options'   => $request->boolean('shuffle_options'),
            'show_result'       => $request->boolean('show_result'),
            'is_published'      => $request->boolean('is_published'),
        ]);

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'start_at' => ['nullable', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1'],
            'max_score' => ['required', 'numeric', 'min:0'],
            'passing_score' => ['required', 'numeric', 'min:0', 'lte:max_score'],
            'shuffle_questions' => ['required', 'boolean'],
            'shuffle_options' => ['required', 'boolean'],
            'show_result' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}
