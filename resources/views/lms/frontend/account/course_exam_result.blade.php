@extends('lms.frontend.master')

@section('mcontent')

@php
    $showResult = (bool) $exam->show_result;
    $isPending = $attempt->status === 'submitted';
    $isGraded = $attempt->status === 'graded';

    $resultVisible = $showResult && $isGraded;

    $isPassed = $isGraded && (bool) $attempt->is_passed;

    $totalQuestions = $exam->questions()->count();
    $answeredQuestions = $attempt->answers()->count();

    if ($isPending) {
        $statusTitle = 'Menunggu Penilaian';
        $statusDescription = 'Jawaban ujian Anda telah dikumpulkan. Dosen sedang melakukan pemeriksaan jawaban esai.';
        $statusIcon = 'fa-hourglass-half';
        $statusClass = 'pending';
    } elseif ($resultVisible && $isPassed) {
        $statusTitle = 'Selamat, Anda Lulus!';
        $statusDescription = 'Anda telah memenuhi nilai minimum untuk menyelesaikan ujian ini.';
        $statusIcon = 'fa-check-circle';
        $statusClass = 'passed';
    } elseif ($resultVisible && !$isPassed) {
        $statusTitle = 'Belum Lulus';
        $statusDescription = 'Nilai Anda belum mencapai nilai minimum kelulusan. Silakan pelajari kembali materi kursus.';
        $statusIcon = 'fa-times-circle';
        $statusClass = 'failed';
    } else {
        $statusTitle = 'Ujian Selesai';
        $statusDescription = 'Jawaban Anda telah dikumpulkan. Hasil ujian belum ditampilkan.';
        $statusIcon = 'fa-check-circle';
        $statusClass = 'pending';
    }
@endphp

<style>
    .exam-result-page {
        padding: 145px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .result-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .result-hero {
        text-align: center;
        padding: 42px 25px 35px;
        border-bottom: 1px solid #edf0f5;
    }

    .result-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 31px;
    }

    .result-icon.passed {
        color: #16834a;
        background: #eaf7ef;
    }

    .result-icon.failed {
        color: #dc2626;
        background: #fff0f0;
    }

    .result-icon.pending {
        color: #4055b5;
        background: #f0f2ff;
    }

    .result-title {
        color: #263248;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .result-description {
        color: #8490a3;
        font-size: 14px;
        line-height: 1.7;
        max-width: 550px;
        margin: 0 auto;
    }

    .result-body {
        padding: 28px;
    }

    .result-course {
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .result-exam-name {
        color: #263248;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 22px;
    }

    .score-panel {
        background: #f7f8fc;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        margin-bottom: 25px;
    }

    .score-label {
        color: #8490a3;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .score-value {
        color: #4055b5;
        font-size: 43px;
        font-weight: 800;
        line-height: 1.4;
        margin: 5px 0;
    }

    .score-unit {
        color: #8490a3;
        font-size: 13px;
    }

    .result-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 25px;
    }

    .result-stat {
        padding: 17px 12px;
        border: 1px solid #edf0f5;
        border-radius: 11px;
        text-align: center;
    }

    .result-stat-value {
        color: #263248;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .result-stat-label {
        color: #8490a3;
        font-size: 11px;
    }

    .result-info {
        background: #f0f2ff;
        border: 1px solid #dfe3ff;
        color: #4055b5;
        padding: 15px 17px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 22px;
    }

    .result-info.warning {
        background: #fff8ed;
        border-color: #ffe6bd;
        color: #a16207;
    }

    .result-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 20px;
        border-top: 1px solid #edf0f5;
    }

    .btn-result {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        transition: .2s;
    }

    .btn-result-primary {
        background: #4055b5;
        color: #fff;
    }

    .btn-result-primary:hover {
        background: #33469e;
        color: #fff;
    }

    .btn-result-secondary {
        background: #f0f2f6;
        color: #596579;
    }

    .btn-result-secondary:hover {
        background: #e6e9ef;
        color: #263248;
    }

    @media(max-width: 767px) {
        .exam-result-page {
            padding: 110px 0 35px;
        }

        .result-hero {
            padding: 32px 18px;
        }

        .result-body {
            padding: 20px;
        }

        .result-title {
            font-size: 21px;
        }

        .result-stats {
            grid-template-columns: 1fr;
        }

        .score-value {
            font-size: 36px;
        }
    }

    @media (max-width: 767px) {
    .exam-result-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}
</style>

<div class="container exam-result-page">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <div class="result-card">

                {{-- STATUS UJIAN --}}
                <div class="result-hero">

                    <div class="result-icon {{ $statusClass }}">
                        <i class="fas {{ $statusIcon }}"></i>
                    </div>

                    <h2 class="result-title">
                        {{ $statusTitle }}
                    </h2>

                    <p class="result-description">
                        {{ $statusDescription }}
                    </p>

                </div>

                <div class="result-body">

                    <div class="result-course">
                        {{ $course->title }}
                    </div>

                    <div class="result-exam-name">
                        {{ $exam->title }}
                    </div>

                    {{-- NILAI --}}
                    @if($resultVisible)

                        <div class="score-panel">
                            <div class="score-label">
                                Nilai Ujian Anda
                            </div>

                            <div class="score-value">
                                {{ number_format((float) $attempt->score, 2) }}
                            </div>

                            <div class="score-unit">
                                Nilai minimum kelulusan:
                                {{ number_format((float) $exam->passing_score, 2) }}
                            </div>
                        </div>

                    @elseif($isPending)

                        <div class="result-info warning">
                            <i class="fas fa-info-circle"></i>
                            Ujian Anda mengandung soal esai yang memerlukan
                            penilaian dosen. Nilai akhir dan status kelulusan
                            akan tersedia setelah proses penilaian selesai.
                        </div>

                    @else

                        <div class="result-info">
                            <i class="fas fa-info-circle"></i>
                            Ujian telah selesai dikumpulkan. Informasi nilai
                            tidak ditampilkan untuk ujian ini.
                        </div>

                    @endif

                    {{-- RINGKASAN --}}
                    <div class="result-stats">

                        <div class="result-stat">
                            <div class="result-stat-value">
                                {{ $totalQuestions }}
                            </div>
                            <div class="result-stat-label">
                                Jumlah Soal
                            </div>
                        </div>

                        <div class="result-stat">
                            <div class="result-stat-value">
                                {{ $answeredQuestions }}
                            </div>
                            <div class="result-stat-label">
                                Jawaban Tersimpan
                            </div>
                        </div>

                        <div class="result-stat">
                            <div class="result-stat-value">
                                {{ $attempt->submitted_at
                                    ? $attempt->submitted_at->format('d/m/Y H:i')
                                    : '-' }}
                            </div>
                            <div class="result-stat-label">
                                Waktu Pengumpulan
                            </div>
                        </div>

                    </div>

                    {{-- INFORMASI KELULUSAN --}}
                    @if($resultVisible && $isPassed)

                        <div class="result-info">
                            <i class="fas fa-check-circle"></i>
                            Selamat! Anda telah lulus ujian ini.
                            Pastikan seluruh materi kursus juga telah
                            diselesaikan untuk memenuhi persyaratan sertifikat.
                        </div>

                    @elseif($resultVisible && !$isPassed)

                        <div class="result-info warning">
                            <i class="fas fa-book-open"></i>
                            Silakan pelajari kembali materi kursus dan
                            perhatikan kesempatan ujian yang masih tersedia.
                        </div>

                    @endif

                    {{-- TOMBOL --}}
                    <div class="result-actions">

                        <a
                            href="{{ route('lms.mahasiswa.my-courses.show', [
                                'slug' => $course->slug
                            ]) }}"
                            class="btn-result btn-result-primary"
                        >
                            <i class="fas fa-book-open"></i>
                            Kembali ke Kursus
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
