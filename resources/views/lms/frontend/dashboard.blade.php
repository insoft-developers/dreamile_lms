@extends('lms.frontend.master')

@section('mcontent')


<style>
    :root {
        --dc-primary: #4055b5;
        --dc-primary-light: #eef1ff;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
        --dc-bg: #f7f8fc;
    }

    .student-dashboard {
        padding: 165px 0 60px;
        /* background: var(--dc-bg); */
        min-height: 100vh;
    }

    /* MAIN CONTENT */
    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .025);
    }

    .student-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        background: linear-gradient(115deg, #eef1ff, #f5f6ff);
        border: 1px solid #e2e7ff;
        padding: 30px;
        overflow: hidden;
        position: relative;
        color: var(--dc-text);
    }

    .student-welcome h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #263248 !important;
    }

    .student-welcome p {
        font-size: 13px;
        color: #647084 !important;
        margin: 0;
        line-height: 1.7;
    }

    .welcome-icon {
        width: 75px;
        height: 75px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: rgba(255, 255, 255, .15);
        font-size: 34px;
        color: #fff;
    }

    .student-section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .student-section-description {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 20px;
    }

    /* STATISTICS */
    .student-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        min-height: 105px;
    }

    .student-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .stat-blue {
        background: #eef1ff;
        color: #4055b5;
    }

    .stat-green {
        background: #e9f8f0;
        color: #27a66b;
    }

    .stat-orange {
        background: #fff4e7;
        color: #e99a36;
    }

    .student-stat h4 {
        margin: 0;
        font-size: 23px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .student-stat p {
        margin: 4px 0 0;
        color: var(--dc-muted);
        font-size: 12px;
    }

    /* QUICK ACCESS */
    .student-quick-link {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid var(--dc-border);
        border-radius: 10px;
        text-decoration: none !important;
        color: var(--dc-text);
        transition: all .2s ease;
        height: 100%;
    }

    .student-quick-link:hover {
        border-color: #cbd3fa;
        background: #fafbff;
        transform: translateY(-2px);
        color: var(--dc-primary);
    }

    .quick-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .student-quick-link strong {
        display: block;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .student-quick-link small {
        color: var(--dc-muted);
        font-size: 11px;
    }

    /* EMPTY ACTIVITY */
    .student-empty {
        text-align: center;
        padding: 35px 15px;
    }

    .student-empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        background: #f3f5fb;
        color: #aab2c2;
        font-size: 25px;
    }

    .student-empty h6 {
        font-size: 14px;
        font-weight: 600;
        color: var(--dc-text);
    }

    .student-empty p {
        font-size: 12px;
        color: var(--dc-muted);
    }

    .student-primary-btn {
        background: var(--dc-primary);
        color: #fff !important;
        border-radius: 7px;
        padding: 10px 19px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-block;
    }

    .student-primary-btn:hover {
        background: #30449e;
    }


    /* PENGUMUMAN DASHBOARD */
    .dashboard-announcement {
        display: flex;
        gap: 14px;
        padding: 15px 0;
        border-bottom: 1px solid var(--dc-border);
    }

    .dashboard-announcement:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .dashboard-announcement-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        font-size: 17px;
    }

    .dashboard-announcement-title {
        color: var(--dc-text);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .dashboard-announcement-title:hover {
        color: var(--dc-primary);
    }

    .dashboard-announcement-info {
        color: var(--dc-muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .dashboard-announcement-content {
        color: #647084;
        font-size: 12px;
        margin-top: 6px;
        line-height: 1.6;
    }

    .announcement-new-badge {
        display: inline-block;
        background: #fff1e8;
        color: #e47b35;
        font-size: 9px;
        font-weight: 700;
        padding: 3px 7px;
        border-radius: 4px;
        margin-left: 6px;
    }


    @media(max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .student-welcome {
            padding: 22px;
        }

        .student-welcome h4 {
            font-size: 17px;
        }

        .welcome-icon {
            width: 55px;
            height: 55px;
            font-size: 25px;
        }

        .student-content-card {
            padding: 18px;
        }

        .student-stat {
            min-height: 85px;
        }
    }

    @media (max-width: 767px) {
        .student-dashboard>.row>.col-lg-9 {
            padding-left: 25px !important;
            padding-right: 25px !important;
        }
    }
</style>



<div class="container student-dashboard">

    <div class="row">


        @include('lms.frontend.partials.sidebar')



        {{-- MAIN CONTENT --}}
        <div class="col-lg-9">

            {{-- WELCOME --}}
            <div class="student-content-card student-welcome">

                <div>
                    <h4>
                        Selamat datang, {{ $student->display_name }}!
                    </h4>

                    <p>
                        Selamat belajar di Dreamile International.<br>
                        Terus tingkatkan pengetahuan dan kemampuan Anda.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>

            </div>


            {{-- PENGUMUMAN TERBARU --}}
            <div class="student-content-card">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="student-section-title mb-0">
                        <i class="fas fa-bullhorn mr-2"
                            style="color:var(--dc-primary)"></i>
                        Pengumuman Terbaru
                    </h5>

                    <a href="{{ route('lms.mahasiswa.pengumuman.index') }}"
                        style="font-size:11px;color:var(--dc-primary);font-weight:600;">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <p class="student-section-description">
                    Informasi terbaru dari dosen Anda.
                </p>

                @forelse($announcements as $announcement)

                <div class="dashboard-announcement">

                    <div class="dashboard-announcement-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>

                    <div class="flex-grow-1">

                        <a href="{{ route('lms.mahasiswa.pengumuman.show', $announcement->id) }}"
                            class="dashboard-announcement-title">

                            {{ $announcement->title }}

                        </a>

                        @if(!$announcement->is_read)
                        <span class="announcement-new-badge">BARU</span>
                        @endif

                        <div class="dashboard-announcement-info">
                            <i class="fas fa-user mr-1"></i>
                            {{ $announcement->teacher->name ?? 'Dosen' }}

                            <span class="mx-2">•</span>

                            <i class="far fa-calendar-alt mr-1"></i>
                            {{ $announcement->published_at
                        ? \Carbon\Carbon::parse($announcement->published_at)->translatedFormat('d F Y')
                        : '-' }}
                        </div>

                        <div class="dashboard-announcement-content">
                            {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 120) }}
                        </div>

                    </div>

                </div>

                @empty

                <div class="student-empty py-3">
                    <div class="student-empty-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <h6>Belum Ada Pengumuman</h6>
                    <p>Pengumuman dari dosen akan muncul di sini.</p>
                </div>

                @endforelse

            </div>



            {{-- STATISTIK --}}
            <div class="mb-4">



                <div class="row">

                    <div class="col-md-4 col-12 mb-3">

                        <div class="student-content-card student-stat mb-0">

                            <div class="student-stat-icon stat-blue">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <h4>{{ $coursesFollowed }}</h4>
                            <p>Kursus Diikuti</p>

                        </div>

                    </div>

                    <div class="col-md-4 col-12 mb-3">

                        <div class="student-content-card student-stat mb-0">

                            <div class="student-stat-icon stat-green">
                                <i class="fas fa-check-circle"></i>
                            </div>

                            <div>
                                <h4>{{ $coursesCompleted }}</h4>
                                <p>Kursus Selesai</p>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-12 mb-3">

                        <div class="student-content-card student-stat mb-0">

                            <div class="student-stat-icon stat-orange">
                                <i class="fas fa-certificate"></i>
                            </div>

                            <div>
                                <h4>{{ $certificatesCount }}</h4>
                                <p>Sertifikat</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- AKSES CEPAT --}}
            <div class="student-content-card">

                <h5 class="student-section-title">Akses Cepat</h5>

                <p class="student-section-description">
                    Akses fitur pembelajaran dengan mudah.
                </p>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <a href="{{ route('lms.mahasiswa.courses') }}"
                            class="student-quick-link">

                            <div class="quick-icon">
                                <i class="fas fa-search"></i>
                            </div>

                            <div>
                                <strong>Jelajahi Kursus</strong>
                                <small>Temukan kursus yang tersedia</small>
                            </div>

                        </a>

                    </div>

                    <div class="col-md-6 mb-3">

                        <a href="{{ route('lms.mahasiswa.tugas.index') }}" class="student-quick-link">

                            <div class="quick-icon">
                                <i class="fas fa-tasks"></i>
                            </div>

                            <div>
                                <strong>Tugas Saya</strong>
                                <small>Lihat tugas dan tenggat waktu</small>
                            </div>

                        </a>

                    </div>

                    <div class="col-md-6 mb-3">

                        <a href="{{ route('lms.mahasiswa.ujian.index') }}" class="student-quick-link">

                            <div class="quick-icon">
                                <i class="fas fa-pencil-alt"></i>
                            </div>

                            <div>
                                <strong>Ujian</strong>
                                <small>Akses ujian dan evaluasi</small>
                            </div>

                        </a>

                    </div>

                    <div class="col-md-6 mb-3">

                        <a href="{{ route('lms.mahasiswa.jadwal.index') }}" class="student-quick-link">

                            <div class="quick-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <div>
                                <strong>Jadwal Kuliah</strong>
                                <small>Lihat jadwal pertemuan</small>
                            </div>

                        </a>

                    </div>

                </div>

            </div>



            {{-- AKTIVITAS BELAJAR --}}
            <div class="student-content-card">

                <h5 class="student-section-title">
                    <i class="fas fa-history mr-2"
                        style="color:var(--dc-primary)"></i>
                    Aktivitas Belajar Terakhir
                </h5>

                <p class="student-section-description">
                    Riwayat aktivitas pembelajaran Anda.
                </p>

                @forelse($activities as $activity)

                <div class="dashboard-announcement">

                    <div class="dashboard-announcement-icon">
                        @if($activity['type'] === 'assignment')
                        <i class="fas fa-tasks"></i>
                        @else
                        <i class="fas fa-pencil-alt"></i>
                        @endif
                    </div>

                    <div class="flex-grow-1">

                        <strong class="dashboard-announcement-title">
                            {{ $activity['title'] }}
                        </strong>

                        <div class="dashboard-announcement-info">
                            {{ $activity['description'] }}

                            <span class="mx-2">•</span>

                            {{ \Carbon\Carbon::parse($activity['date'])->translatedFormat('d F Y, H:i') }}
                        </div>

                        <div class="dashboard-announcement-content">
                            Status:

                            @if($activity['status'] === 'submitted')
                            <span style="color:#27a66b;font-weight:600;">
                                Sudah dikumpulkan
                            </span>
                            @elseif($activity['status'] === 'in_progress')
                            <span style="color:#e99a36;font-weight:600;">
                                Sedang dikerjakan
                            </span>
                            @else
                            <span style="color:var(--dc-muted);font-weight:600;">
                                {{ ucfirst(str_replace('_', ' ', $activity['status'])) }}
                            </span>
                            @endif
                        </div>

                    </div>

                </div>

                @empty

                <div class="student-empty">

                    <div class="student-empty-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>

                    <h6>Belum Ada Aktivitas Belajar</h6>

                    <p>
                        Aktivitas tugas dan ujian Anda akan ditampilkan di sini.
                        Mulailah dengan memilih kursus atau mengerjakan tugas.
                    </p>

                    <a href="{{ route('lms.mahasiswa.courses') }}"
                        class="student-primary-btn">

                        <i class="fas fa-search mr-1"></i>
                        Jelajahi Kursus

                    </a>

                </div>

                @endforelse

            </div>


        </div>

    </div>

</div>

@endsection