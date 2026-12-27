@extends('lms.frontend.master')

@section('mcontent')

<style>
    .exam-detail-page {
        padding: 155px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .exam-detail-page .page-title {
        color: #263248;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .exam-detail-page .page-subtitle {
        color: #8490a3;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .exam-panel {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .exam-panel-header {
        padding: 22px 25px;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-panel-body {
        padding: 25px;
    }

    .exam-label {
        display: inline-block;
        background: #eef1ff;
        color: #4055b5;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .6px;
        padding: 7px 11px;
        border-radius: 6px;
        margin-bottom: 12px;
    }

    .exam-title {
        color: #263248;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .exam-description {
        color: #8490a3;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .exam-stat {
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 11px;
        padding: 19px 12px;
        height: 100%;
        text-align: center;
    }

    .exam-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 17px;
    }

    .exam-stat h4 {
        color: #263248;
        font-size: 22px;
        font-weight: 800;
        margin: 0;
    }

    .exam-stat p {
        color: #8490a3;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .exam-instruction {
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 11px;
        padding: 20px;
    }

    .exam-instruction h6 {
        color: #263248;
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 13px;
    }

    .exam-instruction ul {
        padding-left: 19px;
        margin: 0;
    }

    .exam-instruction li {
        color: #68758a;
        font-size: 13px;
        line-height: 1.9;
        margin-bottom: 4px;
    }

    .exam-history-title {
        color: #263248;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .exam-history-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        padding: 15px 17px;
        margin-bottom: 10px;
    }

    .exam-history-item strong {
        display: block;
        color: #263248;
        font-size: 13px;
    }

    .exam-history-item small {
        color: #8490a3;
        font-size: 12px;
    }

    .exam-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .exam-status.success {
        background: #e8f8f0;
        color: #15965c;
    }

    .exam-status.danger {
        background: #fff0f0;
        color: #d94b4b;
    }

    .exam-status.warning {
        background: #fff5e8;
        color: #d88a2c;
    }

    .exam-status.primary {
        background: #eef1ff;
        color: #4055b5;
    }

    .exam-btn {
        display: block;
        width: 100%;
        border: 0;
        text-align: center;
        background: #4055b5;
        color: #fff !important;
        padding: 14px 18px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none !important;
        transition: .2s;
        cursor: pointer;
    }

    .exam-btn:hover {
        background: #30449e;
    }

    .exam-btn-secondary {
        display: inline-block;
        color: #68758a !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        margin-top: 15px;
    }

    .exam-notice {
        border-radius: 9px;
        padding: 14px 16px;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    .exam-notice.info {
        background: #eef5ff;
        color: #3866a5;
        border: 1px solid #dceaff;
    }

    .exam-notice.warning {
        background: #fff7e9;
        color: #9b6a20;
        border: 1px solid #f6e6c8;
    }

    .exam-empty {
        text-align: center;
        padding: 22px;
        color: #8490a3;
        font-size: 13px;
        background: #f8f9fc;
        border-radius: 10px;
    }

    @media(max-width: 767px) {
        .exam-detail-page {
            padding-top: 115px;
        }

        .exam-detail-page .page-title {
            font-size: 21px;
        }

        .exam-panel-header,
        .exam-panel-body {
            padding: 19px;
        }

        .exam-title {
            font-size: 20px;
        }

        .exam-history-item {
            align-items: flex-start;
        }
    }

    @media (max-width: 767px) {
    .exam-detail-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}
</style>

<div class="container exam-detail-page">

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">

            <h3 class="page-title">Detail Ujian Course</h3>

            <p class="page-subtitle">
                Pelajari informasi dan ketentuan sebelum memulai ujian.
            </p>

            @if(session('error'))
            <div class="alert alert-warning">
                {{ session('error') }}
            </div>
            @endif

            @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
            @endif

            {{-- INFORMASI UTAMA --}}
            <div class="exam-panel">

                <div class="exam-panel-header">

                    <span class="exam-label">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        UJIAN COURSE
                    </span>

                    <h2 class="exam-title">
                        {{ $exam->title }}
                    </h2>

                    <p class="exam-description">
                        {{ $course->title }}
                    </p>

                    @if($exam->description)
                    <p class="exam-description mt-3">
                        {{ $exam->description }}
                    </p>
                    @endif

                </div>

                <div class="exam-panel-body">

                    {{-- STATISTIK UJIAN --}}
                    <div class="row mb-4">

                        <div class="col-6 col-md-3 mb-3">
                            <div class="exam-stat">
                                <div class="exam-stat-icon"
                                    style="background:#eef1ff;color:#4055b5;">
                                    <i class="fas fa-question-circle"></i>
                                </div>
                                <h4>{{ $exam->questions_count }}</h4>
                                <p>Jumlah Soal</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-3 mb-3">
                            <div class="exam-stat">
                                <div class="exam-stat-icon"
                                    style="background:#e8f8f0;color:#15965c;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h4>{{ $exam->duration_minutes }}</h4>
                                <p>Menit</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-3 mb-3">
                            <div class="exam-stat">
                                <div class="exam-stat-icon"
                                    style="background:#fff2e7;color:#e18a32;">
                                    <i class="fas fa-award"></i>
                                </div>
                                <h4>{{ number_format((float)$exam->passing_score, 0) }}%</h4>
                                <p>Nilai Kelulusan</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-3 mb-3">
                            <div class="exam-stat">
                                <div class="exam-stat-icon"
                                    style="background:#f2edff;color:#8055bd;">
                                    <i class="fas fa-redo"></i>
                                </div>
                                <h4>
                                    {{ $exam->max_attempts == 0 ? '∞' : $exam->max_attempts }}
                                </h4>
                                <p>Maks. Percobaan</p>
                            </div>
                        </div>

                    </div>

                    {{-- PETUNJUK --}}
                    <div class="exam-instruction">

                        <h6>
                            <i class="fas fa-info-circle mr-2"
                                style="color:#4055b5;"></i>
                            Petunjuk Pengerjaan
                        </h6>

                        <ul>
                            <li>Pastikan koneksi internet Anda stabil sebelum memulai ujian.</li>
                            <li>Waktu pengerjaan dimulai setelah Anda menekan tombol Mulai Ujian.</li>
                            <li>Jawaban akan disimpan selama proses pengerjaan.</li>
                            <li>Ujian akan berakhir ketika waktu pengerjaan habis.</li>
                            <li>Pastikan semua jawaban sudah diperiksa sebelum mengumpulkan ujian.</li>
                        </ul>

                    </div>

                </div>
            </div>

            {{-- RIWAYAT PERCOBAAN --}}
            <div class="exam-panel">

                <div class="exam-panel-body">

                    <h5 class="exam-history-title">
                        <i class="fas fa-history mr-2"
                            style="color:#4055b5;"></i>
                        Riwayat Percobaan
                    </h5>

                    @forelse($attempts as $attemptItem)

                    <div class="exam-history-item">

                        <div>
                            <strong>
                                Percobaan #{{ $attemptsUsed - $loop->index }}
                            </strong>

                            <small>
                                {{ $attemptItem->created_at->translatedFormat('d F Y, H:i') }}
                            </small>
                        </div>

                        <div>
                            @if($attemptItem->status === 'in_progress')
                            <span class="exam-status primary">
                                Sedang Dikerjakan
                            </span>

                            @elseif($attemptItem->status === 'submitted')
                            <span class="exam-status warning">
                                Menunggu Penilaian
                            </span>

                            @elseif($attemptItem->is_passed)
                            <span class="exam-status success">
                                Lulus
                            </span>

                            @else
                            <span class="exam-status danger">
                                Belum Lulus
                            </span>
                            @endif
                        </div>

                    </div>

                    @empty

                    <div class="exam-empty">
                        <i class="fas fa-clipboard-list mb-2"
                            style="font-size:25px;"></i>
                        <p class="mb-0">
                            Anda belum pernah mengikuti ujian ini.
                        </p>
                    </div>

                    @endforelse

                </div>
            </div>

            {{-- AKSI UJIAN --}}
            <div class="exam-panel">

                <div class="exam-panel-body">

                    @if($inProgressAttempt)

                    <div class="exam-notice info">
                        <strong>Ujian belum selesai.</strong><br>
                        Anda masih memiliki percobaan ujian yang sedang berlangsung.
                        Silakan lanjutkan pengerjaan.
                    </div>

                    <a href="{{ route('lms.mahasiswa.my-courses.exams.take', [
                            'slug' => $course->slug,
                            'attempt' => $inProgressAttempt->id
                        ]) }}"
                        class="exam-btn">

                        <i class="fas fa-play-circle mr-2"></i>
                        Lanjutkan Ujian

                    </a>

                    @elseif($canStart)

                    <div class="exam-notice info">
                        <strong>Anda siap mengikuti ujian?</strong><br>
                        Pastikan Anda sudah mempelajari seluruh materi sebelum memulai.
                        Setelah ujian dimulai, waktu pengerjaan akan langsung berjalan.
                    </div>

                    <form method="POST"
                        action="{{ route('lms.mahasiswa.my-courses.exams.start', [
                                  'slug' => $course->slug,
                                  'exam' => $exam->id
                              ]) }}">

                        @csrf

                        <button type="submit" class="exam-btn">
                            <i class="fas fa-play mr-2"></i>
                            Mulai Ujian
                        </button>

                    </form>

                    @else

                    <div class="exam-notice warning mb-0">
                        <strong>Kesempatan ujian telah habis.</strong><br>
                        Anda sudah menggunakan seluruh kesempatan yang tersedia.
                    </div>

                    @endif

                    <div class="text-center">
                        <a href="{{ route('lms.mahasiswa.my-courses.show', [
                            'slug' => $course->slug
                        ]) }}"
                            class="exam-btn-secondary">

                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali ke Pembelajaran

                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection