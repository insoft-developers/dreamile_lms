<?php

namespace App\Http\Controllers\LMS;

use App\Http\Controllers\Controller;
use App\Models\DcAssignment;
use App\Models\DcAssignmentAttempt;
use App\Models\DcAssignmentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentAssignmentController extends Controller
{
    private function student()
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);
        abort_unless($student->account_type === 'student', 403);
        abort_unless($student->customer_id, 403);

        return $student;
    }

    private function activeClassIds($student)
    {
        return DB::table('dc_class_students')
            ->join('dc_classes', 'dc_classes.id', '=', 'dc_class_students.class_id')
            ->where('dc_class_students.customer_id', $student->customer_id)
            ->where('dc_class_students.status', 'active')
            ->where('dc_classes.is_active', 1)
            ->pluck('dc_class_students.class_id');
    }

    private function findAssignment($id, $student)
    {
        $classIds = $this->activeClassIds($student);

        return DcAssignment::with('questions')
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->findOrFail($id);
    }

    public function index()
    {
        $student = $this->student();
        $classIds = $this->activeClassIds($student);

        $assignments = DcAssignment::with('kelas')
            ->whereIn('class_id', $classIds)
            ->where('is_published', 1)
            ->orderByDesc('deadline_at')
            ->paginate(12);

        $attempts = DcAssignmentAttempt::where(
            'customer_id',
            $student->customer_id
        )
            ->get()
            ->groupBy('assignment_id');

        return view('lms.frontend.tugas.index', compact(
            'student',
            'assignments',
            'attempts'
        ));
    }

    public function show($id)
    {
        $student = $this->student();
        $assignment = $this->findAssignment($id, $student);

        $attempt = DcAssignmentAttempt::where('assignment_id', $assignment->id)
            ->where('customer_id', $student->customer_id)
            ->orderByDesc('attempt_number')
            ->first();

        $answers = collect();

        if ($attempt) {
            $answers = DcAssignmentAnswer::with('files')
                ->where('attempt_id', $attempt->id)
                ->get()
                ->keyBy('question_id');
        }

        $canStart = $this->canStartAttempt($assignment, $student);

        return view('lms.frontend.tugas.show', compact(
            'student',
            'assignment',
            'attempt',
            'answers',
            'canStart'
        ));
    }

    private function canStartAttempt($assignment, $student): bool
    {
        if (
            $assignment->start_at &&
            now()->lt($assignment->start_at)
        ) {
            return false;
        }

        if (
            $assignment->deadline_at &&
            now()->gt($assignment->deadline_at)
        ) {
            return false;
        }

        $attemptCount = DcAssignmentAttempt::where(
            'assignment_id',
            $assignment->id
        )
            ->where('customer_id', $student->customer_id)
            ->count();

        if ($attemptCount === 0) {
            return true;
        }

        if (!$assignment->allow_resubmission) {
            return false;
        }

        if (
            $assignment->max_attempts !== null &&
            $attemptCount >= $assignment->max_attempts
        ) {
            return false;
        }

        return true;
    }

    public function start($id)
    {
        $student = $this->student();
        $assignment = $this->findAssignment($id, $student);

        $attempt = DB::transaction(function () use ($assignment, $student) {

            $existing = DcAssignmentAttempt::where(
                'assignment_id',
                $assignment->id
            )
                ->where('customer_id', $student->customer_id)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            if (!$this->canStartAttempt($assignment, $student)) {
                throw ValidationException::withMessages([
                    'assignment' => 'Tugas tidak dapat dimulai atau batas percobaan sudah tercapai.',
                ]);
            }

            $attemptNumber = DcAssignmentAttempt::where(
                'assignment_id',
                $assignment->id
            )
                ->where('customer_id', $student->customer_id)
                ->lockForUpdate()
                ->count() + 1;

            return DcAssignmentAttempt::create([
                'assignment_id' => $assignment->id,
                'customer_id' => $student->customer_id,
                'attempt_number' => $attemptNumber,
                'status' => 'in_progress',
                'started_at' => now(),
                'is_late' => false,
            ]);
        });

        return redirect()->route('lms.mahasiswa.tugas.show', $assignment->id)
            ->with('success', 'Percobaan pengerjaan berhasil dimulai.');
    }

    public function saveAnswer(Request $request, $id)
    {
        $student = $this->student();
        $assignment = $this->findAssignment($id, $student);

        $validated = $request->validate([
            'attempt_id' => ['required', 'integer'],
            'question_id' => ['required', 'integer'],
            'answer_text' => ['nullable', 'string'],
            'answer_image' => ['nullable', 'image', 'max:5120'],
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'max:10240'],
        ]);

        $attempt = DcAssignmentAttempt::where('id', $validated['attempt_id'])
            ->where('assignment_id', $assignment->id)
            ->where('customer_id', $student->customer_id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $question = $assignment->questions()
            ->where('id', $validated['question_id'])
            ->firstOrFail();

        DB::transaction(function () use (
            $request,
            $validated,
            $attempt,
            $question
        ) {
            $answer = DcAssignmentAnswer::updateOrCreate(
                [
                    'question_id' => $question->id,
                    'attempt_id' => $attempt->id,
                ],
                [
                    'customer_id' => $attempt->customer_id,
                    'answer_text' => $validated['answer_text'] ?? null,
                ]
            );

            if ($request->hasFile('answer_image')) {
                $path = $request->file('answer_image')
                    ->store('assignments/answers', 'public');

                $answer->update([
                    'answer_image' => $path,
                ]);
            }

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store(
                        'assignments/answers',
                        'public'
                    );

                    $answer->files()->create([
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }
        });

        // return back()->with('success', 'Jawaban berhasil disimpan.');
        return redirect(
            route('lms.mahasiswa.tugas.show', $id) .
                '#question-' . $question->id
        )->with('success', 'Jawaban berhasil disimpan.');
    }

    public function submit($id)
    {
        $student = $this->student();
        $assignment = $this->findAssignment($id, $student);

        DB::transaction(function () use ($assignment, $student) {

            $attempt = DcAssignmentAttempt::where(
                'assignment_id',
                $assignment->id
            )
                ->where('customer_id', $student->customer_id)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->firstOrFail();

            $answeredCount = DcAssignmentAnswer::where(
                'attempt_id',
                $attempt->id
            )->count();

            $questionCount = $assignment->questions()->count();

            if ($answeredCount < $questionCount) {
                throw ValidationException::withMessages([
                    'answers' => 'Masih ada soal yang belum dijawab.',
                ]);
            }

            $attempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'is_late' => $assignment->deadline_at
                    ? now()->gt($assignment->deadline_at)
                    : false,
            ]);
        });

        return redirect()
            ->route('lms.mahasiswa.tugas.history', $assignment->id)
            ->with('success', 'Tugas berhasil dikirim.');
    }

    public function history($id)
    {
        $student = $this->student();
        $assignment = $this->findAssignment($id, $student);

        $attempts = DcAssignmentAttempt::with([
            'answers.question',
            'answers.files',
        ])
            ->where('assignment_id', $assignment->id)
            ->where('customer_id', $student->customer_id)
            ->orderByDesc('attempt_number')
            ->get();

        return view('lms.frontend.tugas.history', compact(
            'student',
            'assignment',
            'attempts'
        ));
    }
}
