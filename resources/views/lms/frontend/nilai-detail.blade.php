
@extends('lms.frontend.master')

@section('mcontent')

@php
    $isAssignment = $jenis === 'tugas';

    $item = $isAssignment
        ? $attempt->assignment
        : $attempt->exam;

    $answers = $attempt->answers
        ->sortBy(fn ($answer) => $answer->question?->sort_order ?? 0);

    $totalScore = $attempt->total_score ?? 0;
    $maxScore = $item->max_score ?? 0;
@endphp

<style>
    .grade-detail-page {
        padding: 165px 0 60px;
        min-height: 100vh;
        background: #f7f8fc;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 22px;
        box-shadow: 0 5px 20px rgba(30, 45, 80, .035);
    }

    .detail-heading {
        color: #263248;
        font-weight: 700;
        font-size: 21px;
        margin-bottom: 8px;
    }

    .detail-muted {
        color: #7b8497;
        font-size: 13px;
    }

    .score-box {
        background: #f0f3ff;
        border: 1px solid #e2e8ff;
        border-radius: 14px;
        padding: 22px;
        text-align: center;
    }

    .score-value {
        color: #4055b5;
        font-size: 36px;
        font-weight: 800;
        line-height: 1.2;
    }

    .question-card {
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .question-number {
        color: #4055b5;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .question-text {
        color: #263248;
        font-weight: 600;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .answer-box {
        background: #f8f9fc;
        border-radius: 10px;
        padding: 16px;
        margin-top: 12px;
    }

    .answer-label {
        color: #7b8497;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .answer-content {
        color: #344054;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .question-score {
        color: #4055b5;
        font-weight: 700;
        font-size: 14px;
    }

    .teacher-feedback {
        background: #fff9ed;
        border: 1px solid #f5e8c9;
        border-radius: 10px;
        padding: 14px;
        margin-top: 14px;
    }

    .teacher-feedback .answer-label {
        color: #a16b14;
    }

    .detail-image {
        max-width: 100%;
        max-height: 320px;
        border-radius: 10px;
        margin-top: 12px;
        object-fit: contain;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #4055b5;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .back-link:hover {
        color: #263b91;
    }

    @media(max-width: 767px) {
        .grade-detail-page {
            padding-top: 130px;
        }

        .detail-card {
            padding: 18px;
        }

        .score-value {
            font-size: 30px;
        }
    }
</style>

<div class="grade-detail-page">
    <div class="container">
        <div class="row">

            @include('lms.frontend.partials.sidebar')

            <div class="col-lg-9">

                <a href="{{ route('lms.mahasiswa.nilai.index') }}"
                   class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Rekap Nilai
                </a>

                {{-- Informasi nilai --}}
                <div class="detail-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="detail-muted mb-2">
                                {{ $isAssignment ? 'NILAI TUGAS' : 'NILAI UJIAN' }}
                            </div>

                            <h3 class="detail-heading">
                                {{ $item->title ?? 'Tidak ada judul' }}
                            </h3>

                            <div class="detail-muted mb-1">
                                <i class="fas fa-book mr-1"></i>
                                {{ $item->kelas->name ?? '-' }}
                            </div>

                            <div class="detail-muted mb-1">
                                <i class="fas fa-user-tie mr-1"></i>
                                {{ $item->teacher->name ?? '-' }}
                            </div>

                            <div class="detail-muted">
                                <i class="far fa-calendar-alt mr-1"></i>
                                @if($isAssignment)
                                    {{ $attempt->submitted_at?->format('d M Y H:i') ?? '-' }}
                                @else
                                    {{ $attempt->finished_at?->format('d M Y H:i') ?? '-' }}
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">
                            <div class="score-box">
                                <div class="detail-muted mb-2">
                                    NILAI AKHIR
                                </div>

                                <div class="score-value">
                                    {{ number_format((float) $totalScore, 2) }}
                                </div>

                                <div class="detail-muted mt-2">
                                    Maksimal {{ number_format((float) $maxScore, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Daftar jawaban --}}
                <div class="detail-card">
                    <h4 class="detail-heading">
                        Detail Jawaban
                    </h4>

                    <p class="detail-muted mb-4">
                        Berikut adalah soal dan jawaban yang telah Anda kirimkan.
                    </p>

                    @forelse($answers as $index => $answer)

                        @php
                            $question = $answer->question;
                        @endphp

                        @if($question)
                            <div class="question-card">

                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="question-number">
                                        SOAL {{ $index + 1 }}
                                    </div>

                                    <div class="question-score">
                                        {{ number_format((float) ($answer->score ?? 0), 2) }}
                                        /
                                        {{ number_format((float) ($question->points ?? 0), 2) }}
                                    </div>
                                </div>

                                <div class="question-text">
                                    {!! nl2br(e($question->question)) !!}
                                </div>

                                @if($question->question_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($question->question_image) }}"
                                        class="detail-image"
                                        alt="Gambar soal"
                                    >
                                @endif

                                @if(is_array($question->options) && count($question->options))
                                    <div class="answer-box">
                                        <div class="answer-label">
                                            Pilihan Jawaban
                                        </div>

                                        @foreach($question->options as $key => $option)
                                            <div class="answer-content mb-2">
                                                <strong>{{ is_string($key) ? $key : ($loop->iteration) . '.' }}</strong>
                                                {{ is_array($option) ? ($option['text'] ?? json_encode($option)) : $option }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="answer-box">
                                    <div class="answer-label">
                                        Jawaban Anda
                                    </div>

                                    <div class="answer-content">
                                        @if(filled($answer->answer_text))
                                            {{ $answer->answer_text }}
                                        @else
                                            <span class="text-muted">
                                                Tidak ada jawaban teks.
                                            </span>
                                        @endif
                                    </div>

                                    @if($answer->answer_image)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($answer->answer_image) }}"
                                            class="detail-image"
                                            alt="Gambar jawaban"
                                        >
                                    @endif
                                </div>

                                @if(filled($answer->teacher_feedback))
                                    <div class="teacher-feedback">
                                        <div class="answer-label">
                                            <i class="fas fa-comment-dots mr-1"></i>
                                            Feedback Dosen
                                        </div>

                                        <div class="answer-content">
                                            {{ $answer->teacher_feedback }}
                                        </div>
                                    </div>
                                @endif

                            </div>
                        @endif

                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">
                                Belum ada detail jawaban yang dapat ditampilkan.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Feedback umum tugas --}}
                @if($isAssignment && filled($attempt->teacher_feedback))
                    <div class="detail-card">
                        <h4 class="detail-heading">
                            <i class="fas fa-comment-dots mr-2"></i>
                            Catatan Dosen
                        </h4>

                        <p class="mb-0" style="color:#596579; line-height:1.8;">
                            {{ $attempt->teacher_feedback }}
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection
