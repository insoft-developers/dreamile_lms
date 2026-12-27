@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --dc-primary: #4055b5;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
    }

    .student-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(30,45,80,.035);
    }

    .student-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .student-page-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
    }

    .attempt-card {
        border: 1px solid var(--dc-border);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .attempt-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .attempt-info {
        font-size: 12px;
        color: var(--dc-muted);
        margin-top: 7px;
    }

    .score-panel {
        background: #f4f6ff;
        border: 1px solid #e6eaff;
        border-radius: 10px;
        padding: 18px;
        margin-top: 20px;
    }

    .score-number {
        font-size: 38px;
        font-weight: 800;
        color: var(--dc-primary);
        line-height: 1.2;
    }

    .stat-box {
        background: #f8f9fc;
        border-radius: 8px;
        padding: 13px;
        height: 100%;
    }

    .stat-number {
        font-size: 22px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .answer-item {
        background: #f8f9fc;
        border-radius: 8px;
        padding: 15px;
        margin-top: 12px;
        font-size: 13px;
        border: 1px solid #f0f1f5;
    }

    .answer-question {
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 10px;
    }

    .answer-text {
        color: #566174;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .answer-result {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #e7eaf0;
    }

    .answer-image {
        max-width: 100%;
        max-height: 250px;
        border-radius: 8px;
        margin-top: 10px;
    }

    .btn-primary-custom {
        background: var(--dc-primary);
        color: #fff;
        border: 0;
        padding: 10px 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary-custom:hover {
        background: #30449e;
        color: #fff;
    }

    .answer-correct {
        color: #159447;
        font-weight: 600;
    }

    .answer-wrong {
        color: #dc3545;
        font-weight: 600;
    }

    @media(max-width:767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .student-content-card {
            padding: 18px;
        }

        .attempt-card {
            padding: 15px;
        }
    }

    @media (max-width: 767px) {
        .student-dashboard {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }

    
</style>

<div class="container student-dashboard">

    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <h4 class="student-page-title">
                Riwayat & Hasil Penilaian Tugas
            </h4>

            <p class="student-page-subtitle">
                {{ $assignment->title }}
            </p>

            <div class="student-content-card">

                @forelse($attempts as $attempt)

                    @php
                        $isGraded = $attempt->status === 'graded';

                        $statusColors = [
                            'in_progress' => 'warning',
                            'submitted' => 'primary',
                            'revision_requested' => 'danger',
                            'graded' => 'success',
                        ];

                        $statusLabels = [
                            'in_progress' => 'Sedang dikerjakan',
                            'submitted' => 'Menunggu penilaian',
                            'revision_requested' => 'Perlu revisi',
                            'graded' => 'Sudah dinilai',
                        ];

                        $answers = $attempt->answers ?? collect();

                        $multipleChoiceAnswers = $answers->filter(function ($answer) {
                            return $answer->question &&
                                $answer->question->type === 'multiple_choice';
                        });

                        $correctCount = $multipleChoiceAnswers->filter(function ($answer) {
                            return $answer->score !== null && (float) $answer->score > 0;
                        })->count();

                        $wrongCount = $multipleChoiceAnswers->filter(function ($answer) {
                            return $answer->score !== null && (float) $answer->score <= 0;
                        })->count();

                        $ungradedCount = $multipleChoiceAnswers->filter(function ($answer) {
                            return $answer->score === null;
                        })->count();
                    @endphp

                    <div class="attempt-card">

                        {{-- INFORMASI PERCOBAAN --}}
                        <div class="d-flex justify-content-between flex-wrap">

                            <div>
                                <div class="attempt-title">
                                    Percobaan ke-{{ $attempt->attempt_number }}
                                </div>

                                <div class="attempt-info">
                                    Mulai:
                                    {{ $attempt->started_at
                                        ? $attempt->started_at->format('d M Y H:i')
                                        : '-' }}
                                </div>

                                <div class="attempt-info">
                                    Dikumpulkan:
                                    {{ $attempt->submitted_at
                                        ? $attempt->submitted_at->format('d M Y H:i')
                                        : 'Belum dikumpulkan' }}
                                </div>
                            </div>

                            <div class="mt-2">

                                <span class="badge bg-{{ $statusColors[$attempt->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$attempt->status] ?? ucfirst($attempt->status) }}
                                </span>

                                @if($attempt->is_late)
                                    <span class="badge bg-danger">
                                        Terlambat
                                    </span>
                                @endif

                            </div>

                        </div>

                        {{-- RINGKASAN NILAI --}}
                        @if($isGraded && $attempt->total_score !== null)

                            <div class="score-panel">

                                <div class="row align-items-center">

                                    <div class="col-md-5">

                                        <small class="text-muted">
                                            Nilai Akhir
                                        </small>

                                        <div class="score-number">
                                            {{ number_format((float) $attempt->total_score, 2, '.', '') }}
                                        </div>

                                        <small class="text-muted">
                                            dari 100
                                        </small>

                                    </div>

                                    <div class="col-md-7 mt-3 mt-md-0">

                                        <div class="row">

                                            <div class="col-4">
                                                <div class="stat-box">
                                                    <small class="text-muted">
                                                        Benar
                                                    </small>
                                                    <div class="stat-number text-success">
                                                        {{ $correctCount }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="stat-box">
                                                    <small class="text-muted">
                                                        Salah
                                                    </small>
                                                    <div class="stat-number text-danger">
                                                        {{ $wrongCount }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-4">
                                                <div class="stat-box">
                                                    <small class="text-muted">
                                                        Belum
                                                    </small>
                                                    <div class="stat-number">
                                                        {{ $ungradedCount }}
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @elseif($attempt->status === 'submitted')

                            <div class="alert alert-info mt-3 mb-0">
                                <i class="fas fa-clock me-1"></i>
                                Jawaban sudah dikumpulkan. Nilai akan ditampilkan setelah dosen selesai melakukan pemeriksaan.
                            </div>

                        @elseif($attempt->status === 'revision_requested')

                            <div class="alert alert-warning mt-3 mb-0">
                                <strong>Perlu revisi.</strong><br>
                                Silakan perhatikan catatan dosen di bawah ini.
                            </div>

                        @endif

                        {{-- FEEDBACK UMUM DOSEN --}}
                        @if($attempt->teacher_feedback)

                            <div class="alert alert-info mt-3 mb-0">

                                <strong>
                                    <i class="fas fa-comment-dots me-1"></i>
                                    Catatan Dosen
                                </strong>

                                <div class="mt-1">
                                    {{ $attempt->teacher_feedback }}
                                </div>

                            </div>

                        @endif

                        {{-- DETAIL JAWABAN --}}
                        @if($answers->count())

                            <hr class="my-4">

                            <strong style="font-size:14px">
                                Detail Jawaban dan Penilaian
                            </strong>

                            @foreach($answers as $answer)

                                @php
                                    $question = $answer->question;

                                    $isMultipleChoice = $question &&
                                        $question->type === 'multiple_choice';

                                    $isCorrect = $answer->score !== null &&
                                        (float) $answer->score > 0;

                                    $studentAnswer = strtoupper(trim((string) $answer->answer_text));

                                    $options = $question && is_array($question->options)
                                        ? $question->options
                                        : [];
                                @endphp

                                <div class="answer-item">

                                    {{-- PERTANYAAN --}}
                                    <div class="answer-question">

                                        {{ $loop->iteration }}.
                                        {{ $question->question ?? 'Pertanyaan tidak tersedia' }}

                                    </div>

                                    {{-- GAMBAR SOAL --}}
                                    @if($question && $question->question_image)

                                        <div>
                                            <a href="{{ asset('storage/'.$question->question_image) }}"
                                                target="_blank">

                                                <img src="{{ asset('storage/'.$question->question_image) }}"
                                                    class="answer-image">

                                            </a>
                                        </div>

                                    @endif

                                    {{-- JAWABAN --}}
                                    <div class="answer-text mt-2">

                                        @if($answer->answer_text)
                                            {{ $answer->answer_text }}
                                        @else
                                            <span class="text-muted">
                                                Tidak ada jawaban teks.
                                            </span>
                                        @endif

                                    </div>

                                    {{-- HASIL PILIHAN GANDA --}}
                                    @if($isMultipleChoice)

                                        <div class="answer-result">

                                            @if($isGraded && $answer->score !== null)

                                                @if($isCorrect)

                                                    <div class="answer-correct">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Jawaban Benar
                                                    </div>

                                                @else

                                                    <div class="answer-wrong">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Jawaban Salah
                                                    </div>

                                                @endif

                                                @if($question->correct_answer)

                                                    <div class="mt-2 text-muted">
                                                        Kunci Jawaban:
                                                        <strong>
                                                            {{ strtoupper($question->correct_answer) }}
                                                        </strong>
                                                    </div>

                                                @endif

                                            @elseif(!$isGraded)

                                                <span class="text-muted">
                                                    Belum diperiksa.
                                                </span>

                                            @endif

                                        </div>

                                    @endif

                                    {{-- GAMBAR JAWABAN --}}
                                    @if($answer->answer_image)

                                        <div class="mt-2">

                                            <a href="{{ asset('storage/'.$answer->answer_image) }}"
                                                target="_blank">

                                                <img src="{{ asset('storage/'.$answer->answer_image) }}"
                                                    class="answer-image">

                                            </a>

                                        </div>

                                    @endif

                                    {{-- FILE LAMPIRAN --}}
                                    @if($answer->files && $answer->files->count())

                                        <div class="mt-3">

                                            @foreach($answer->files as $file)

                                                <div class="mb-1">

                                                    <a href="{{ asset('storage/'.$file->file_path) }}"
                                                        target="_blank">

                                                        <i class="fas fa-paperclip me-1"></i>
                                                        {{ $file->original_name }}

                                                    </a>

                                                </div>

                                            @endforeach

                                        </div>

                                    @endif

                                    {{-- NILAI --}}
                                    @if($isGraded && $answer->score !== null)

                                        <div class="answer-result">

                                            <strong>
                                                Nilai:
                                                {{ number_format((float) $answer->score, 2, ',', '.') }}
                                            </strong>

                                            @if($question)
                                                <span class="text-muted">
                                                    / {{ number_format((float) $question->points, 2, ',', '.') }}
                                                </span>
                                            @endif

                                        </div>

                                    @endif

                                    {{-- FEEDBACK DOSEN --}}
                                    @if($answer->teacher_feedback)

                                        <div class="mt-2 text-muted">

                                            <i class="fas fa-comment-dots me-1"></i>
                                            <strong>Catatan Dosen:</strong>

                                            {{ $answer->teacher_feedback }}

                                        </div>

                                    @endif

                                </div>

                            @endforeach

                        @else

                            <div class="alert alert-light mt-3">
                                Belum ada jawaban yang tersimpan.
                            </div>

                        @endif

                    </div>

                @empty

                    <div class="text-center py-5">

                        <i class="fas fa-history"
                            style="font-size:40px;color:#8490a3"></i>

                        <h5 class="mt-3">
                            Belum Ada Riwayat
                        </h5>

                        <p class="text-muted">
                            Anda belum memiliki riwayat pengerjaan tugas ini.
                        </p>

                    </div>

                @endforelse

                <div class="mt-4">

                    <a href="{{ route('lms.mahasiswa.tugas.show', $assignment->id) }}"
                        class="btn-primary-custom">

                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Tugas

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
