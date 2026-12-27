@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
        background: #f8fafc;
    }

    .review-header {
        margin-bottom: 25px;
    }

    .review-title {
        font-size: 23px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .review-subtitle {
        font-size: 14px;
        color: #64748b;
    }

    .review-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 23px;
        margin-bottom: 18px;
    }

    .student-info {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        font-size: 13px;
        color: #64748b;
    }

    .student-info strong {
        display: block;
        color: #1e293b;
        font-size: 14px;
        margin-top: 4px;
    }

    .question-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .question-number {
        font-size: 12px;
        font-weight: 700;
        color: #4055b5;
        margin-bottom: 10px;
    }

    .question-text {
        font-size: 15px;
        line-height: 1.7;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 17px;
    }

    .option-item {
        padding: 12px 14px;
        border: 1px solid #e9edf3;
        border-radius: 9px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #475569;
    }

    .option-correct {
        border-color: #86efac;
        background: #f0fdf4;
        color: #166534;
    }

    .option-selected {
        border-color: #93c5fd;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .answer-box {
        background: #f8fafc;
        border: 1px solid #e9edf3;
        padding: 15px;
        border-radius: 9px;
        font-size: 14px;
        line-height: 1.7;
        color: #334155;
        min-height: 70px;
        white-space: pre-wrap;
    }

    .grading-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 7px;
    }

    .grading-input {
        width: 100%;
        border: 1px solid #dbe1ea;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 14px;
        outline: none;
    }

    .grading-input:focus {
        border-color: #4055b5;
        box-shadow: 0 0 0 3px rgba(64,85,181,.08);
    }

    .question-meta {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 15px;
    }

    .btn-primary-custom {
        background: #4055b5;
        border: none;
        color: #fff;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-primary-custom:hover {
        background: #33449a;
        color: #fff;
    }

    .score-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .score-number {
        font-size: 27px;
        font-weight: 800;
        color: #4055b5;
    }

    @media(max-width: 768px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }

        .review-card,
        .question-card {
            padding: 16px;
        }
    }
</style>

<div class="lms-content">

    <div class="review-header">
        <a href="{{ route('teacher.courses.exams.results', [
            'course' => $course->id,
            'exam' => $exam->id,
        ]) }}" class="btn btn-light border btn-sm mb-3">
            <i class="ri-arrow-left-line"></i> Kembali ke Hasil Ujian
        </a>

        <div class="review-title">Detail Jawaban Peserta</div>

        <div class="review-subtitle">
            {{ $exam->title }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="review-card">

        <div class="student-info">

            <div>
                Nama Peserta
                <strong>
                    {{ $attempt->studentAccount?->display_name ?? 'Pengguna LMS' }}
                </strong>
            </div>

            <div>
                Email
                <strong>
                    {{ $attempt->studentAccount?->email ?? '-' }}
                </strong>
            </div>

            <div>
                Mulai Ujian
                <strong>
                    {{ $attempt->started_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

            <div>
                Dikirim
                <strong>
                    {{ $attempt->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

    </div>

    @if($attempt->status === 'graded')

        <div class="review-card">
            <div class="score-summary">
                <div>
                    <div class="text-muted small">Nilai Akhir</div>
                    <div class="score-number">
                        {{ number_format((float) $attempt->score, 2) }}
                    </div>
                    <small class="text-muted">
                        Passing score: {{ $exam->passing_score }}
                    </small>
                </div>

                <div>
                    @if($attempt->is_passed)
                        <span class="badge bg-success p-2">LULUS</span>
                    @else
                        <span class="badge bg-danger p-2">TIDAK LULUS</span>
                    @endif
                </div>
            </div>
        </div>

    @endif

    <form method="POST"
          action="{{ route('teacher.courses.exams.results.grade', [
              'course' => $course->id,
              'exam' => $exam->id,
              'attempt' => $attempt->id,
          ]) }}">

        @csrf

        @foreach($exam->questions as $index => $question)

            @php
                $answer = $answers->get($question->id);

                $selectedOption = $answer?->selectedOption;

                $correctOption = $question->options
                    ->firstWhere('is_correct', true);
            @endphp

            <div class="question-card">

                <div class="question-number">
                    SOAL {{ $index + 1 }}
                    <span class="float-end">
                        {{ $question->question_type === 'essay' ? 'ESAI' : 'PILIHAN GANDA' }}
                    </span>
                </div>

                <div class="question-text">
                    {{ $question->question }}
                </div>

                <div class="question-meta">
                    Bobot soal: {{ $question->points }} poin
                </div>

                @if($question->question_type === 'multiple_choice')

                    @foreach($question->options as $option)

                        @php
                            $isSelected = $selectedOption
                                && $selectedOption->id == $option->id;

                            $isCorrect = $option->is_correct;
                        @endphp

                        <div class="option-item
                            {{ $isCorrect ? 'option-correct' : '' }}
                            {{ $isSelected && !$isCorrect ? 'option-selected' : '' }}">

                            <div class="d-flex justify-content-between gap-2">

                                <span>
                                    {{ $option->option_text }}
                                </span>

                                <span>
                                    @if($isCorrect)
                                        <strong><i class="ri-check-line"></i> Kunci Jawaban</strong>
                                    @endif

                                    @if($isSelected)
                                        <strong>Jawaban Peserta</strong>
                                    @endif
                                </span>

                            </div>

                        </div>

                    @endforeach

                    <div class="mt-3">
                        <strong class="small">Hasil:</strong>

                        @if($answer && $correctOption && $answer->selected_option_id == $correctOption->id)
                            <span class="text-success small fw-bold">Benar</span>
                        @else
                            <span class="text-danger small fw-bold">Salah / Tidak Dijawab</span>
                        @endif
                    </div>

                    <div class="mt-2 small text-muted">
                        Nilai:
                        <strong>{{ number_format((float) ($answer?->score ?? 0), 2) }}</strong>
                        / {{ $question->points }}
                    </div>

                @else

                    <div class="mb-3">
                        <label class="grading-label">Jawaban Peserta</label>

                        <div class="answer-box">{{ $answer?->answer_text ?: 'Peserta tidak memberikan jawaban.' }}</div>
                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="grading-label">
                                Nilai Esai (Maks. {{ $question->points }})
                            </label>

                            <input
                                type="number"
                                name="scores[{{ $question->id }}]"
                                class="grading-input"
                                min="0"
                                max="{{ $question->points }}"
                                step="0.01"
                                value="{{ old('scores.'.$question->id, $answer?->score ?? 0) }}"
                                required
                            >

                            @error('scores.'.$question->id)
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="grading-label">
                                Catatan / Feedback Dosen
                            </label>

                            <textarea
                                name="feedback[{{ $question->id }}]"
                                class="grading-input"
                                rows="3"
                                placeholder="Berikan catatan untuk jawaban peserta..."
                            >{{ old('feedback.'.$question->id, $answer?->teacher_feedback) }}</textarea>
                        </div>

                    </div>

                @endif

            </div>

        @endforeach

        @if($essayQuestions->count() > 0)

            <div class="review-card">

                <h5 class="fw-bold mb-2">Simpan Penilaian</h5>

                <p class="text-muted small">
                    Pastikan seluruh nilai esai sudah diperiksa.
                    Setelah disimpan, sistem akan menghitung nilai akhir
                    berdasarkan seluruh bobot soal dan menentukan kelulusan.
                </p>

                <button type="submit" class="btn-primary-custom">
                    <i class="ri-save-line"></i>
                    Simpan Penilaian dan Hitung Nilai Akhir
                </button>

            </div>

        @else

            <div class="review-card">
                <div class="text-success fw-bold">
                    <i class="ri-check-double-line"></i>
                    Ujian ini tidak memiliki soal esai.
                </div>

                <p class="text-muted small mb-0 mt-2">
                    Nilai pilihan ganda telah dihitung otomatis oleh sistem.
                </p>
            </div>

        @endif

    </form>

</div>

@endsection
