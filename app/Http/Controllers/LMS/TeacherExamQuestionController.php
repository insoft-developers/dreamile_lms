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

    /**
     * Kunci seluruh pengelolaan soal jika sudah ada siswa
     * yang mulai mengerjakan ujian.
     */
    private function ensureQuestionsUnlocked(DcExam $exam): void
    {
        abort_if(
            $exam->attempts()->exists(),
            403,
            'Soal ujian sudah dikunci karena terdapat siswa yang telah mulai mengerjakan ujian.'
        );
    }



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
        $this->ensureQuestionsUnlocked($exam);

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
        $this->ensureQuestionsUnlocked($exam);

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
        $this->ensureQuestionsUnlocked($exam);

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
        $this->ensureQuestionsUnlocked($exam);

        abort_unless(
            (int) $question->exam_id === (int) $exam->id,
            404
        );

        // Validasi data
        $validated = $this->validateQuestion($request, $question);

        // Simpan referensi gambar lama
        $oldFiles = [];

        if ($question->question_image) {
            $oldFiles[] = $question->question_image;
        }

        if (!empty($question->option_images)) {
            foreach ($question->option_images as $image) {
                if ($image) {
                    $oldFiles[] = $image;
                }
            }
        }

        // Menampung gambar baru yang berhasil diupload
        $newFiles = [];

        try {
            // Pertahankan gambar pertanyaan lama
            $questionImage = $question->question_image;

            // Upload gambar pertanyaan baru jika ada
            if ($request->hasFile('question_image')) {
                $questionImage = $request->file('question_image')
                    ->store('lms/exams/questions', 'public');

                if (!$questionImage) {
                    throw new \RuntimeException(
                        'Gagal mengupload gambar pertanyaan.'
                    );
                }

                $newFiles[] = $questionImage;
            }

            $options = null;
            $optionImages = null;
            $correctAnswer = null;

            if ($validated['type'] === 'multiple_choice') {
                $options = $request->input('options', []);

                // Pertahankan gambar pilihan yang lama
                $optionImages = $question->option_images ?? [];

                foreach (['A', 'B', 'C', 'D'] as $option) {
                    if ($request->hasFile("option_images.$option")) {
                        $newImage = $request
                            ->file("option_images.$option")
                            ->store('lms/exams/options', 'public');

                        if (!$newImage) {
                            throw new \RuntimeException(
                                "Gagal mengupload gambar pilihan $option."
                            );
                        }

                        $newFiles[] = $newImage;

                        // Ganti gambar lama dengan gambar baru
                        $optionImages[$option] = $newImage;
                    }
                }

                $correctAnswer = $validated['correct_answer'];
            }

            // Update database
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
        } catch (\Throwable $e) {

            // Jika proses gagal, hapus gambar baru
            foreach ($newFiles as $file) {
                Storage::disk('public')->delete($file);
            }

            throw $e;
        }

        // Ambil referensi gambar yang masih digunakan
        $currentFiles = [];

        if ($questionImage) {
            $currentFiles[] = $questionImage;
        }

        if (!empty($optionImages)) {
            foreach ($optionImages as $image) {
                if ($image) {
                    $currentFiles[] = $image;
                }
            }
        }

        // Hapus gambar lama yang sudah tidak digunakan
        $filesToDelete = array_diff(
            array_unique($oldFiles),
            array_unique($currentFiles)
        );

        foreach ($filesToDelete as $file) {
            Storage::disk('public')->delete($file);
        }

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
        $this->ensureQuestionsUnlocked($exam);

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


    private function validateQuestion(Request $request, ?DcExamQuestion $question = null): array
    {
        $rules = [
            'type' => 'required|in:multiple_choice,essay',
            'question' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'points' => 'required|numeric|min:0.01',
            'sort_order' => 'nullable|integer|min:0',
        ];

        // Validasi pilihan ganda
        if ($request->input('type') === 'multiple_choice') {
            $rules['options'] = 'required|array';
            $rules['correct_answer'] = 'required|in:A,B,C,D';

            foreach (['A', 'B', 'C', 'D'] as $option) {
                $rules["options.$option"] = 'nullable|string|max:2000';

                $rules["option_images.$option"] =
                    'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
            }
        }

        $validated = $request->validate($rules);

        // Validasi pertanyaan harus memiliki teks atau gambar
        $questionText = trim($request->input('question', ''));

        $hasQuestionText = $questionText !== '';
        $hasNewQuestionImage = $request->hasFile('question_image');

        $hasOldQuestionImage = $question &&
            !empty($question->question_image);

        if (
            !$hasQuestionText &&
            !$hasNewQuestionImage &&
            !$hasOldQuestionImage
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'question' => 'Pertanyaan wajib diisi dengan teks atau gambar.',
            ]);
        }

        // Validasi pilihan ganda
        if ($validated['type'] === 'multiple_choice') {
            $oldImages = $question->option_images ?? [];

            // Semua pilihan A, B, C, D wajib terisi
            foreach (['A', 'B', 'C', 'D'] as $option) {
                $text = trim(
                    $request->input("options.$option", '')
                );

                $hasText = $text !== '';

                $hasNewImage = $request->hasFile(
                    "option_images.$option"
                );

                $hasOldImage = !empty($oldImages[$option]);

                if (!$hasText && !$hasNewImage && !$hasOldImage) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "options.$option" =>
                        "Pilihan jawaban $option wajib diisi dengan teks atau gambar.",
                    ]);
                }
            }

            // Jawaban benar wajib menunjuk pilihan yang terisi
            $correct = $validated['correct_answer'];

            $correctText = trim(
                $request->input("options.$correct", '')
            );

            $correctHasNewImage = $request->hasFile(
                "option_images.$correct"
            );

            $correctHasOldImage = !empty($oldImages[$correct]);

            if (
                $correctText === '' &&
                !$correctHasNewImage &&
                !$correctHasOldImage
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'correct_answer' =>
                    'Pilihan jawaban yang benar harus memiliki teks atau gambar.',
                ]);
            }
        }

        return $validated;
    }
}
