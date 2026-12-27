@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --exam-primary: #4055b5;
        --exam-light: #eef1ff;
        --exam-text: #263248;
        --exam-muted: #8490a3;
        --exam-border: #e9edf4;
    }

    .exam-detail-page {
        padding: 165px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .exam-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--exam-muted);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
    }

    .exam-back:hover {
        color: var(--exam-primary);
    }

    .exam-detail-card {
        background: #fff;
        border: 1px solid var(--exam-border);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(30,45,80,.035);
    }

    .exam-detail-header {
        padding: 30px;
        background: linear-gradient(120deg,#4055b5,#6275cc);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .exam-detail-header:after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -100px;
    }

    .exam-header-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 13px;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .exam-detail-header h3 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #fff;
    }

    .exam-detail-header p {
        font-size: 13px;
        color: rgba(255,255,255,.8);
        margin: 0;
    }

    .exam-detail-body {
        padding: 28px;
    }

    .exam-section-title {
        color: var(--exam-text);
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .exam-stat-grid {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 12px;
        margin-bottom: 28px;
    }

    .exam-stat {
        padding: 17px 12px;
        background: #f8f9fc;
        border: 1px solid var(--exam-border);
        border-radius: 10px;
        text-align: center;
    }

    .exam-stat i {
        display: block;
        color: var(--exam-primary);
        font-size: 19px;
        margin-bottom: 9px;
    }

    .exam-stat strong {
        display: block;
        font-size: 18px;
        color: var(--exam-text);
        font-weight: 700;
    }

    .exam-stat span {
        display: block;
        font-size: 11px;
        color: var(--exam-muted);
        margin-top: 3px;
    }

    .exam-info-box {
        border: 1px solid var(--exam-border);
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 23px;
    }

    .exam-info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f2f6;
        font-size: 12px;
    }

    .exam-info-row:last-child {
        border-bottom: none;
    }

    .exam-info-label {
        color: var(--exam-muted);
    }

    .exam-info-value {
        color: var(--exam-text);
        font-weight: 600;
        text-align: right;
    }

    .exam-description {
        font-size: 13px;
        line-height: 1.8;
        color: #657187;
        margin-bottom: 25px;
    }

    .exam-rules {
        padding: 18px;
        background: #f8f9fc;
        border: 1px solid var(--exam-border);
        border-radius: 10px;
        margin-bottom: 25px;
    }

    .exam-rules h6 {
        color: var(--exam-text);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 13px;
    }

    .exam-rules ul {
        padding-left: 19px;
        margin: 0;
    }

    .exam-rules li {
        color: #657187;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 5px;
    }

    .exam-warning {
        display: flex;
        gap: 11px;
        padding: 14px;
        background: #fff8e8;
        border: 1px solid #f5e5bd;
        border-radius: 9px;
        color: #936719;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 22px;
    }

    .exam-warning i {
        font-size: 17px;
        margin-top: 2px;
    }

    .exam-start-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: var(--exam-primary);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .exam-start-button:hover {
        background: #30449e;
        box-shadow: 0 5px 15px rgba(64,85,181,.2);
    }

    .exam-start-button:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .exam-note {
        text-align: center;
        font-size: 11px;
        color: var(--exam-muted);
        margin-top: 12px;
    }

    @media(max-width:767px) {
        .exam-detail-page {
            padding: 110px 0 35px;
        }

        .exam-detail-header {
            padding: 23px;
        }

        .exam-detail-header h3 {
            font-size: 19px;
        }

        .exam-detail-body {
            padding: 18px;
        }

        .exam-stat-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

       @media (max-width: 767px) {
    .exam-detail-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
</style>

<div class="container exam-detail-page">

    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <a href="{{ route('lms.mahasiswa.ujian.index') }}" class="exam-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke daftar ujian
            </a>

            <div class="exam-detail-card">

                {{-- HEADER --}}
                <div class="exam-detail-header">

                    <div class="exam-header-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>

                    <h3>{{ $exam->title }}</h3>

                    <p>
                        <i class="fas fa-book-open mr-1"></i>
                        {{ $exam->kelas->name ?? 'Kelas' }}
                    </p>

                </div>

                <div class="exam-detail-body">

                    {{-- STATISTIK --}}
                    <h5 class="exam-section-title">Informasi Ujian</h5>

                    <div class="exam-stat-grid">

                        <div class="exam-stat">
                            <i class="fas fa-question-circle"></i>
                            <strong>{{ $exam->questions_count }}</strong>
                            <span>Jumlah Soal</span>
                        </div>

                        <div class="exam-stat">
                            <i class="fas fa-clock"></i>
                            <strong>{{ $exam->duration_minutes }}</strong>
                            <span>Menit</span>
                        </div>

                        <div class="exam-stat">
                            <i class="fas fa-redo"></i>
                            <strong>{{ $exam->max_attempts }}</strong>
                            <span>Percobaan</span>
                        </div>

                        <div class="exam-stat">
                            <i class="fas fa-star"></i>
                            <strong>{{ number_format((float) $exam->max_score, 0) }}</strong>
                            <span>Nilai Maksimal</span>
                        </div>

                    </div>

                    {{-- JADWAL --}}
                    <h5 class="exam-section-title">Jadwal Pelaksanaan</h5>

                    <div class="exam-info-box">

                        <div class="exam-info-row">
                            <span class="exam-info-label">
                                <i class="far fa-calendar-alt mr-2"></i>
                                Waktu Mulai
                            </span>

                            <span class="exam-info-value">
                                {{ $exam->start_at ? $exam->start_at->format('d M Y, H:i') : 'Tidak ditentukan' }}
                            </span>
                        </div>

                        <div class="exam-info-row">
                            <span class="exam-info-label">
                                <i class="far fa-calendar-check mr-2"></i>
                                Batas Akhir
                            </span>

                            <span class="exam-info-value">
                                {{ $exam->end_at ? $exam->end_at->format('d M Y, H:i') : 'Tidak ditentukan' }}
                            </span>
                        </div>

                        <div class="exam-info-row">
                            <span class="exam-info-label">
                                <i class="fas fa-graduation-cap mr-2"></i>
                                Kelas
                            </span>

                            <span class="exam-info-value">
                                {{ $exam->kelas->name ?? '-' }}
                            </span>
                        </div>

                    </div>

                    {{-- DESKRIPSI --}}
                    @if($exam->description)

                        <h5 class="exam-section-title">Petunjuk Ujian</h5>

                        <div class="exam-description">
                            {!! nl2br(e($exam->description)) !!}
                        </div>

                    @endif

                    {{-- ATURAN --}}
                    <div class="exam-rules">

                        <h6>
                            <i class="fas fa-clipboard-check mr-2"
                               style="color:#4055b5;"></i>
                            Peraturan Ujian
                        </h6>

                        <ul>
                            <li>Pastikan koneksi internet dan perangkat Anda dalam kondisi baik.</li>
                            <li>Waktu ujian mulai dihitung setelah Anda menekan tombol Mulai Ujian.</li>
                            <li>Jawaban akan disimpan secara otomatis selama ujian berlangsung.</li>
                            <li>Jangan menutup halaman atau berpindah tab selama ujian berlangsung.</li>
                            <li>Jika waktu habis, ujian akan dikumpulkan secara otomatis.</li>
                            <li>Pastikan seluruh jawaban telah diperiksa sebelum mengumpulkan ujian.</li>
                        </ul>

                    </div>

                    <div class="exam-warning">
                        <i class="fas fa-exclamation-triangle"></i>

                        <div>
                            <strong>Perhatian!</strong><br>
                            Setelah ujian dimulai, waktu terus berjalan.
                            Pastikan Anda siap sebelum memulai ujian.
                        </div>
                    </div>

                    {{-- TOMBOL MULAI --}}
                    @if($attempt && $attempt->status === 'in_progress')

                        <a href="{{ route('lms.mahasiswa.ujian.take', $attempt->id) }}"
                           class="exam-start-button">
                            <i class="fas fa-play"></i>
                            Lanjutkan Ujian
                        </a>

                    @else

                        <form method="POST"
                              action="{{ route('lms.mahasiswa.ujian.start', $exam->id) }}">

                            @csrf

                            <button type="submit"
                                    class="exam-start-button"
                                    @if($exam->questions_count < 1) disabled @endif>

                                <i class="fas fa-play-circle"></i>
                                Mulai Ujian Sekarang

                            </button>

                        </form>

                    @endif

                    <div class="exam-note">
                        Dengan memulai ujian, Anda menyatakan siap mengikuti seluruh peraturan ujian.
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
