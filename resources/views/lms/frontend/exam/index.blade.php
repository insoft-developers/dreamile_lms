@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --exam-primary: #4055b5;
        --exam-primary-light: #eef1ff;
        --exam-text: #263248;
        --exam-muted: #8490a3;
        --exam-border: #e9edf4;
    }

    .exam-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .exam-page-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--exam-text);
        margin-bottom: 5px;
    }

    .exam-page-subtitle {
        font-size: 13px;
        color: var(--exam-muted);
        margin-bottom: 24px;
    }

    .exam-section {
        background: #fff;
        border: 1px solid var(--exam-border);
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 3px 15px rgba(30,45,80,.025);
        margin-bottom: 20px;
    }

    .exam-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .exam-section-heading h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--exam-text);
        margin: 0;
    }

    .exam-section-heading small {
        color: var(--exam-muted);
        font-size: 11px;
    }

    .exam-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .exam-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 19px;
        border: 1px solid var(--exam-border);
        border-radius: 12px;
        background: #fff;
        transition: all .2s ease;
        overflow: hidden;
    }

    .exam-card:hover {
        border-color: #cbd3fa;
        box-shadow: 0 8px 24px rgba(40,55,120,.07);
        transform: translateY(-2px);
    }

    .exam-card.available-card {
        border-left: 3px solid var(--exam-primary);
    }

    .exam-card.finished-card {
        background: #fcfcfd;
    }

    .exam-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg,#eef1ff,#e4e9ff);
        color: var(--exam-primary);
        border-radius: 13px;
        font-size: 22px;
    }

    .finished-card .exam-icon {
        background: #f0f2f5;
        color: #8992a2;
    }

    .exam-main {
        flex: 1;
        min-width: 0;
    }

    .exam-topline {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }

    .exam-title {
        color: var(--exam-text);
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        line-height: 1.5;
    }

    .exam-class {
        color: var(--exam-muted);
        font-size: 12px;
        margin-bottom: 13px;
    }

    .exam-class i {
        color: var(--exam-primary);
        margin-right: 5px;
    }

    .exam-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .exam-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        background: #f7f8fb;
        border: 1px solid #f0f2f6;
        border-radius: 7px;
        font-size: 11px;
        color: #657187;
    }

    .exam-meta-item i {
        color: var(--exam-primary);
    }

    .exam-schedule {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 18px;
        margin-top: 12px;
        color: var(--exam-muted);
        font-size: 11px;
    }

    .exam-schedule span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .exam-schedule i {
        color: #8b97ae;
    }

    .exam-action {
        min-width: 145px;
        text-align: right;
    }

    .exam-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 12px;
        white-space: nowrap;
    }

    .status-ready {
        color: #4055b5;
        background: #eef1ff;
    }

    .status-progress {
        color: #a66b0c;
        background: #fff4dc;
    }

    .status-finished {
        color: #218653;
        background: #e8f7ef;
    }

    .status-unavailable {
        color: #788294;
        background: #f0f2f5;
    }

    .exam-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 7px;
        background: var(--exam-primary);
        color: #fff !important;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
        white-space: nowrap;
    }

    .exam-button:hover {
        background: #30449e;
        color: #fff;
        box-shadow: 0 4px 12px rgba(64,85,181,.2);
    }

    .exam-button-outline {
        background: #fff;
        color: var(--exam-primary) !important;
        border: 1px solid #dce2fa;
    }

    .exam-button-outline:hover {
        background: var(--exam-primary);
        color: #fff !important;
    }

    .exam-empty {
        text-align: center;
        padding: 40px 15px;
        color: var(--exam-muted);
    }

    .exam-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #f3f5fa;
        color: #a5afc0;
        font-size: 25px;
    }

    .exam-empty h6 {
        color: var(--exam-text);
        font-weight: 700;
        font-size: 14px;
    }

    @media(max-width:767px) {
        .exam-dashboard {
            padding: 110px 0 35px;
        }

        .exam-section {
            padding: 13px;
        }

        .exam-card {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
        }

        .exam-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            font-size: 18px;
        }

        .exam-main {
            width: calc(100% - 56px);
            flex: none;
        }

        .exam-title {
            font-size: 14px;
        }

        .exam-meta {
            gap: 6px;
        }

        .exam-meta-item {
            padding: 6px 8px;
            font-size: 10px;
        }

        .exam-action {
            width: 100%;
            min-width: 0;
            text-align: left;
            padding-left: 56px;
        }

        .exam-section-heading {
            align-items: flex-start;
        }
    }

       @media (max-width: 767px) {
    .exam-dashboard {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
</style>

<div class="container exam-dashboard">

    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <h4 class="exam-page-title">Ujian Saya</h4>

            <p class="exam-page-subtitle">
                Kelola dan ikuti ujian dari kelas pembelajaran Anda.
            </p>

            @php
                $availableExams = $exams->getCollection()->filter(function ($exam) {
                    $attempt = $exam->student_attempt;

                    if ($attempt && $attempt->status === 'in_progress') {
                        return true;
                    }

                    if ($attempt && $attempt->status === 'submitted') {
                        return false;
                    }

                    return (!$exam->start_at || now()->gte($exam->start_at))
                        && (!$exam->end_at || now()->lte($exam->end_at));
                });

                $finishedExams = $exams->getCollection()->reject(function ($exam) use ($availableExams) {
                    return $availableExams->contains('id', $exam->id);
                });
            @endphp

            {{-- UJIAN TERSEDIA --}}
            <div class="exam-section">

                <div class="exam-section-heading">
                    <h5>
                        <i class="fas fa-calendar-check mr-2" style="color:#4055b5;"></i>
                        Ujian Tersedia
                    </h5>

                    <small>{{ $availableExams->count() }} ujian</small>
                </div>

                <div class="exam-list">

                    @forelse($availableExams as $exam)

                        @php
                            $attempt = $exam->student_attempt;
                            $canStart = !$exam->start_at || now()->gte($exam->start_at);
                        @endphp

                        <article class="exam-card available-card">

                            <div class="exam-icon">
                                <i class="fas fa-file-signature"></i>
                            </div>

                            <div class="exam-main">

                                <div class="exam-topline">
                                    <h5 class="exam-title">{{ $exam->title }}</h5>
                                </div>

                                <div class="exam-class">
                                    <i class="fas fa-book-open"></i>
                                    {{ $exam->kelas->name ?? 'Kelas' }}
                                </div>

                                <div class="exam-meta">

                                    <span class="exam-meta-item">
                                        <i class="far fa-question-circle"></i>
                                        {{ $exam->questions_count }} Soal
                                    </span>

                                    <span class="exam-meta-item">
                                        <i class="far fa-clock"></i>
                                        {{ $exam->duration_minutes }} Menit
                                    </span>

                                    <span class="exam-meta-item">
                                        <i class="fas fa-redo"></i>
                                        {{ $exam->max_attempts }} Percobaan
                                    </span>

                                </div>

                                <div class="exam-schedule">

                                    @if($exam->start_at)
                                        <span>
                                            <i class="far fa-calendar-alt"></i>
                                            Mulai {{ $exam->start_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif

                                    @if($exam->end_at)
                                        <span>
                                            <i class="far fa-calendar-check"></i>
                                            Berakhir {{ $exam->end_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif

                                </div>

                            </div>

                            <div class="exam-action">

                                @if($attempt && $attempt->status === 'in_progress')

                                    <div>
                                        <span class="exam-status status-progress">
                                            <i class="fas fa-hourglass-half"></i>
                                            Sedang Dikerjakan
                                        </span>
                                    </div>

                                    <a href="{{ route('lms.mahasiswa.ujian.take', $attempt->id) }}"
                                       class="exam-button">
                                        Lanjutkan <i class="fas fa-arrow-right"></i>
                                    </a>

                                @elseif($exam->questions_count > 0)

                                    <div>
                                        <span class="exam-status status-ready">
                                            <i class="fas fa-check-circle"></i>
                                            Tersedia
                                        </span>
                                    </div>

                                    <a href="{{ route('lms.mahasiswa.ujian.show', $exam->id) }}"
                                       class="exam-button">
                                        Detail Ujian <i class="fas fa-arrow-right"></i>
                                    </a>

                                @else

                                    <div>
                                        <span class="exam-status status-unavailable">
                                            Belum Siap
                                        </span>
                                    </div>

                                    <small class="text-muted">Soal belum tersedia</small>

                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="exam-empty">
                            <div class="exam-empty-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <h6>Belum Ada Ujian Tersedia</h6>
                            <p class="mb-0">
                                Ujian yang dapat Anda ikuti akan muncul di sini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            {{-- UJIAN SELESAI / TIDAK TERSEDIA --}}
            <div class="exam-section">

                <div class="exam-section-heading">
                    <h5>
                        <i class="fas fa-history mr-2" style="color:#8993a7;"></i>
                        Riwayat dan Ujian Lainnya
                    </h5>

                    <small>{{ $finishedExams->count() }} ujian</small>
                </div>

                <div class="exam-list">

                    @forelse($finishedExams as $exam)

                        @php
                            $attempt = $exam->student_attempt;
                            $notStarted = $exam->start_at && now()->lt($exam->start_at);
                            $expired = $exam->end_at && now()->gt($exam->end_at);
                        @endphp

                        <article class="exam-card finished-card">

                            <div class="exam-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            <div class="exam-main">

                                <h5 class="exam-title">{{ $exam->title }}</h5>

                                <div class="exam-class">
                                    <i class="fas fa-book-open"></i>
                                    {{ $exam->kelas->name ?? 'Kelas' }}
                                </div>

                                <div class="exam-meta">

                                    <span class="exam-meta-item">
                                        <i class="far fa-question-circle"></i>
                                        {{ $exam->questions_count }} Soal
                                    </span>

                                    <span class="exam-meta-item">
                                        <i class="far fa-clock"></i>
                                        {{ $exam->duration_minutes }} Menit
                                    </span>

                                    <span class="exam-meta-item">
                                        <i class="fas fa-redo"></i>
                                        {{ $exam->max_attempts }} Percobaan
                                    </span>

                                </div>

                                <div class="exam-schedule">

                                    @if($exam->start_at)
                                        <span>
                                            <i class="far fa-calendar-alt"></i>
                                            Mulai {{ $exam->start_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif

                                    @if($exam->end_at)
                                        <span>
                                            <i class="far fa-calendar-check"></i>
                                            Berakhir {{ $exam->end_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif

                                </div>

                            </div>

                            <div class="exam-action">

                                @if($attempt && $attempt->status === 'submitted')

                                    <div>
                                        <span class="exam-status status-finished">
                                            <i class="fas fa-check-circle"></i>
                                            Dikumpulkan
                                        </span>
                                    </div>

                                    @if($exam->show_result)
                                        <a href="{{ route('lms.mahasiswa.ujian.result', $attempt->id) }}"
                                           class="exam-button exam-button-outline">
                                            Lihat Hasil
                                        </a>
                                    @else
                                        <small class="text-muted">Hasil belum tersedia</small>
                                    @endif

                                @elseif($notStarted)

                                    <span class="exam-status status-unavailable">
                                        Belum Dimulai
                                    </span>

                                @elseif($expired)

                                    <span class="exam-status status-unavailable">
                                        Waktu Berakhir
                                    </span>

                                @else

                                    <span class="exam-status status-unavailable">
                                        Tidak Tersedia
                                    </span>

                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="exam-empty">
                            <div class="exam-empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h6>Belum Ada Riwayat Ujian</h6>
                            <p class="mb-0">
                                Riwayat ujian Anda akan ditampilkan di sini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="mt-3">
                {{ $exams->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
