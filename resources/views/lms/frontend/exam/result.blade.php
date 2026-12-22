
@extends('lms.frontend.master')

@section('mcontent')

@php
    $totalScore = (float) ($attempt->total_score ?? 0);
    $maxScore = (float) ($exam->max_score ?? 100);
    $passingScore = (float) ($exam->passing_score ?? 70);

    $percentage = $maxScore > 0
        ? min(100, ($totalScore / $maxScore) * 100)
        : 0;

    $passed = $totalScore >= $passingScore;

    $essayCount = $answers->filter(function ($answer) {
        return $answer->question && $answer->question->type === 'essay';
    })->count();

    $ungradedEssay = $answers->filter(function ($answer) {
        return $answer->question
            && $answer->question->type === 'essay'
            && $answer->score === null;
    })->count();

    $duration = $attempt->started_at && $attempt->finished_at
        ? $attempt->started_at->diff($attempt->finished_at)->format('%H jam %I menit %S detik')
        : '-';
@endphp

<style>
    .exam-result-page {
        background: #f5f7fb;
        min-height: 100vh;
        padding: 155px 0 60px;
        color: #263248;
    }

    .result-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 35px;
        margin-bottom: 20px;
    }

    .result-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        font-size: 30px;
        background: #e9f7ef;
        color: #218653;
    }

    .result-title {
        font-size: 23px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 8px;
    }

    .result-description {
        text-align: center;
        color: #8490a3;
        font-size: 13px;
        line-height: 1.7;
    }

    .result-score {
        text-align: center;
        margin: 30px 0;
    }

    .result-score strong {
        display: block;
        font-size: 48px;
        font-weight: 800;
        color: #4055b5;
        line-height: 1.2;
    }

    .result-score span {
        font-size: 12px;
        color: #8490a3;
    }

    .result-status {
        display: inline-block;
        padding: 7px 18px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 12px;
    }

    .status-passed {
        color: #218653;
        background: #e9f7ef;
    }

    .status-failed {
        color: #c34c4c;
        background: #fff0f0;
    }

    .result-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 13px;
        margin-top: 25px;
    }

    .result-stat {
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        padding: 17px;
        text-align: center;
    }

    .result-stat strong {
        display: block;
        font-size: 18px;
        font-weight: 800;
        color: #4055b5;
        margin-bottom: 4px;
    }

    .result-stat span {
        color: #8490a3;
        font-size: 11px;
    }

    .result-section-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .answer-review {
        border: 1px solid #edf0f5;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 12px;
    }

    .answer-review h6 {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .answer-review p {
        font-size: 12px;
        color: #657187;
        margin-bottom: 7px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .answer-score {
        font-size: 11px;
        font-weight: 700;
        color: #4055b5;
    }

    .result-note {
        background: #eef1ff;
        border: 1px solid #dfe5ff;
        color: #4055b5;
        border-radius: 9px;
        padding: 15px;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 20px;
    }

    .result-back {
        display: inline-block;
        background: #4055b5;
        color: #fff !important;
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        margin-top: 20px;
    }

    @media(max-width: 767px) {
        .exam-result-page {
            padding-top: 105px;
        }

        .result-card {
            padding: 22px 16px;
        }

        .result-stats {
            grid-template-columns: 1fr;
        }

        .result-score strong {
            font-size: 40px;
        }
    }
</style>

<div class="exam-result-page">
    <div class="container">

        {{-- HASIL TIDAK DITAMPILKAN --}}
        @if(!$exam->show_result)

            <div class="result-card text-center">

                <div class="result-icon">
                    <i class="fas fa-check"></i>
                </div>

                <div class="result-title">
                    Ujian Berhasil Dikumpulkan
                </div>

                <div class="result-description">
                    Jawaban ujian Anda telah diterima oleh sistem.
                    Terima kasih telah mengikuti ujian.
                </div>

                <div class="result-note">
                    <i class="fas fa-info-circle mr-1"></i>
                    Hasil ujian belum dapat ditampilkan.
                    Silakan hubungi dosen pengampu atau tunggu pengumuman nilai.
                </div>

                <a href="{{ route('lms.mahasiswa.ujian.index') }}" class="result-back">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali ke Daftar Ujian
                </a>

            </div>

        @else

            {{-- RINGKASAN HASIL --}}
            <div class="result-card">

                <div class="result-icon">
                    <i class="fas fa-award"></i>
                </div>

                <div class="result-title">
                    Ujian Selesai
                </div>

                <div class="result-description">
                    {{ $exam->title }}<br>
                    {{ $exam->kelas->name ?? 'Kelas' }}
                </div>

                <div class="result-score">

                    <strong>
                        {{ number_format($totalScore, 2, ',', '.') }}
                    </strong>

                    <span>
                        Nilai Anda
                    </span>

                    @if($ungradedEssay > 0)
                        <div class="result-status status-failed">
                            Menunggu penilaian essay
                        </div>
                    @else
                        <div class="result-status {{ $passed ? 'status-passed' : 'status-failed' }}">
                            {{ $passed ? 'LULUS' : 'BELUM LULUS' }}
                        </div>
                    @endif

                </div>

                <div class="result-stats">

                    <div class="result-stat">
                        <strong>{{ $answers->count() }}</strong>
                        <span>Jawaban tersimpan</span>
                    </div>

                    <div class="result-stat">
                        <strong>{{ $essayCount }}</strong>
                        <span>Soal essay</span>
                    </div>

                    <div class="result-stat">
                        <strong>{{ $duration }}</strong>
                        <span>Durasi pengerjaan</span>
                    </div>

                </div>

                @if($ungradedEssay > 0)
                    <div class="result-note">
                        <i class="fas fa-clock mr-1"></i>
                        Terdapat {{ $ungradedEssay }} jawaban essay yang belum dinilai dosen.
                        Nilai akhir Anda masih dapat berubah setelah proses penilaian selesai.
                    </div>
                @endif

                <div class="text-center">
                    <a href="{{ route('lms.mahasiswa.ujian.index') }}" class="result-back">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Daftar Ujian
                    </a>
                </div>

            </div>

            {{-- RINCIAN JAWABAN --}}
            <div class="result-card">

                <div class="result-section-title">
                    Rincian Jawaban
                </div>

                @forelse($answers as $index => $answer)

                    <div class="answer-review">

                        <h6>
                            Soal {{ $index + 1 }}
                        </h6>

                        <p>
                            {{ $answer->question->question ?? 'Soal tidak tersedia' }}
                        </p>

                        <p>
                            <strong>Jawaban Anda:</strong><br>
                            {{ $answer->answer_text ?: 'Tidak dijawab' }}
                        </p>

                        @if($answer->question && $answer->question->type === 'essay')

                            @if($answer->score !== null)
                                <div class="answer-score">
                                    Nilai: {{ number_format((float) $answer->score, 2, ',', '.') }}
                                </div>
                            @else
                                <div class="answer-score">
                                    Menunggu penilaian dosen
                                </div>
                            @endif

                        @else

                            <div class="answer-score">
                                Nilai: {{ $answer->score !== null ? number_format((float) $answer->score, 2, ',', '.') : 'Belum tersedia' }}
                            </div>

                        @endif

                        @if($answer->teacher_feedback)
                            <div class="result-note">
                                <strong>Catatan dosen:</strong><br>
                                {{ $answer->teacher_feedback }}
                            </div>
                        @endif

                    </div>

                @empty

                    <p class="text-muted text-center">
                        Belum ada rincian jawaban.
                    </p>

                @endforelse

            </div>

        @endif

    </div>
</div>

@endsection
