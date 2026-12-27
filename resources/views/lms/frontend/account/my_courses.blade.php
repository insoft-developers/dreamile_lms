@extends('lms.frontend.master')

@section('mcontent')

<style>
    .mycourses-page {
        padding: 155px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .mycourses-page .page-title {
        color: #263248;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .mycourses-page .page-subtitle {
        color: #8490a3;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .mc-stat {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
    }

    .mc-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .mc-stat h4 {
        font-size: 23px;
        font-weight: 800;
        margin: 0;
        color: #263248;
    }

    .mc-stat p {
        color: #8490a3;
        font-size: 12px;
        margin: 3px 0 0;
    }

    .mc-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        transition: .25s;
    }

    .mc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(30, 45, 80, .08);
    }

    .mc-thumbnail {
        height: 190px;
        background: #eef1f7;
        overflow: hidden;
        position: relative;
    }

    .mc-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mc-thumbnail-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aab3c4;
        font-size: 45px;
    }

    .mc-card-body {
        padding: 20px;
    }

    .mc-category {
        font-size: 11px;
        font-weight: 700;
        color: #4055b5;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .mc-card h5 {
        color: #263248;
        font-size: 17px;
        font-weight: 750;
        line-height: 1.45;
        margin: 9px 0;
        min-height: 48px;
    }

    .mc-meta {
        color: #8490a3;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .mc-progress {
        height: 6px;
        background: #edf0f5;
        border-radius: 10px;
        overflow: hidden;
        margin: 15px 0 8px;
    }

    .mc-progress span {
        display: block;
        height: 100%;
        background: #4055b5;
        width: 0;
    }

    .mc-access {
        font-size: 12px;
        color: #8490a3;
        margin-bottom: 17px;
    }

    .mc-btn {
        display: block;
        text-align: center;
        background: #4055b5;
        color: #fff !important;
        padding: 11px 15px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s;
    }

    .mc-btn:hover {
        background: #30449e;
    }

    .mc-btn.disabled {
        background: #aab1c1;
        pointer-events: none;
    }

    .mc-empty {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        text-align: center;
        padding: 65px 20px;
    }

    .mc-empty i {
        font-size: 55px;
        color: #c4cada;
        margin-bottom: 18px;
    }

    .mc-empty h5 {
        font-weight: 750;
        color: #263248;
    }

    .mc-empty p {
        color: #8490a3;
        font-size: 13px;
    }

    @media(max-width: 767px) {
        .mycourses-page {
            padding-top: 115px;
        }

        .mycourses-page .page-title {
            font-size: 21px;
        }

        .mc-thumbnail {
            height: 175px;
        }
    }

    @media (max-width: 767px) {
    .mycourses-page > .row > .col-lg-9 {
        padding-left: 25px !important;
        padding-right: 25px !important;
    }
</style>

<div class="container mycourses-page">
    <div class="row">

        {{-- SIDEBAR KIRI --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT KANAN --}}
        <div class="col-lg-9">

            <h3 class="page-title">Kursus Saya</h3>
            <p class="page-subtitle">
                Semua kursus yang telah Anda miliki dan dapat dipelajari.
            </p>

            @if(session('error'))
            <div class="alert alert-warning">
                {{ session('error') }}
            </div>
            @endif

            {{-- STATISTIK --}}
            <div class="row mb-4">

                <div class="col-md-4 mb-3">
                    <div class="mc-stat">
                        <div class="mc-stat-icon"
                            style="background:#eef1ff;color:#4055b5;">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <h4>{{ $totalCourses }}</h4>
                            <p>Total Kursus Dibeli</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="mc-stat">
                        <div class="mc-stat-icon"
                            style="background:#e8f8f0;color:#15965c;">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <div>
                            <h4>{{ $activeCourses }}</h4>
                            <p>Kursus Aktif</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="mc-stat">
                        <div class="mc-stat-icon"
                            style="background:#fff2e7;color:#e18a32;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4>{{ $expiredCourses }}</h4>
                            <p>Kursus Kedaluwarsa</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- DAFTAR KURSUS --}}
            <div class="row">

                @forelse($enrollments as $enrollment)

                @php
                $course = $enrollment->course;

                $isActive = $enrollment->status === 'active'
                && (
                !$enrollment->expires_at ||
                $enrollment->expires_at->isFuture()
                );

                $thumbnail = $course->thumbnail
                ? asset('storage/' . $course->thumbnail)
                : null;
                @endphp

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="mc-card">

                        <div class="mc-thumbnail">

                            @if($thumbnail)
                            <img src="{{ $thumbnail }}"
                                alt="{{ $course->title }}">
                            @else
                            <div class="mc-thumbnail-placeholder">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            @endif

                        </div>

                        <div class="mc-card-body">

                            <div class="d-flex justify-content-between
                                    align-items-center">

                                <span class="mc-category">
                                    {{ $course->category->name ?? 'Kursus' }}
                                </span>

                                @if($isActive)
                                <span class="badge badge-success">
                                    Aktif
                                </span>
                                @else
                                <span class="badge badge-secondary">
                                    Kedaluwarsa
                                </span>
                                @endif

                            </div>

                            <h5>{{ $course->title }}</h5>

                            <div class="mc-meta">
                                <i class="fas fa-user-tie mr-1"></i>
                                {{ $course->teacher->name ?? 'Dreamile Circle' }}
                            </div>

                            <div class="mc-meta">
                                <i class="fas fa-book-open mr-1"></i>
                                {{ $course->sections->sum(fn($section) => $section->lessons->count()) }}
                                Materi Pembelajaran
                            </div>

                            <div class="mc-progress">
                                <span></span>
                            </div>

                            <div class="mc-access">
                                @if($enrollment->expires_at)
                                <i class="far fa-calendar-alt mr-1"></i>
                                Akses sampai
                                {{ $enrollment->expires_at->translatedFormat('d F Y') }}
                                @else
                                <i class="fas fa-infinity mr-1"></i>
                                Akses tanpa batas waktu
                                @endif
                            </div>

                            @if($isActive)
                            <a href="{{ route('lms.mahasiswa.my-courses.show', $course->slug) }}"
                                class="mc-btn">
                                Mulai Belajar
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                            @else
                            <span class="mc-btn disabled">
                                Akses Tidak Aktif
                            </span>
                            @endif

                        </div>

                    </div>

                </div>

                @empty

                <div class="col-12">
                    <div class="mc-empty">
                        <i class="fas fa-book-open"></i>
                        <h5>Anda Belum Memiliki Kursus</h5>
                        <p>
                            Silakan pilih kursus yang tersedia dan mulai perjalanan belajar Anda.
                        </p>

                        <a href="{{ route('lms.mahasiswa.courses') }}"
                            class="mc-btn"
                            style="display:inline-block;padding:12px 25px;">
                            Jelajahi Katalog Kursus
                        </a>
                    </div>
                </div>

                @endforelse

            </div>

            <div class="mt-3">
                {{ $enrollments->links() }}
            </div>

        </div>



    </div>
</div>

@endsection