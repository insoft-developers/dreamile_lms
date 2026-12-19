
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
        /*background: var(--dc-bg);*/
        min-height: 100vh;
    }

    /* SIDEBAR */
    .student-sidebar {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 14px;
        padding: 22px 16px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
        position: sticky;
        top: 25px;
    }

    .student-profile {
        text-align: center;
        padding-bottom: 22px;
        border-bottom: 1px solid var(--dc-border);
        margin-bottom: 20px;
    }

    .student-avatar {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        font-weight: 700;
        margin: 0 auto 12px;
        overflow: hidden;
        border: 3px solid #f3f4ff;
    }

    .student-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .student-profile h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 4px;
    }

    .student-profile small {
        font-size: 12px;
        color: var(--dc-muted);
        word-break: break-word;
    }

    .student-menu-section {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #a0a9b8;
        margin: 22px 0 9px 12px;
        text-transform: uppercase;
    }

    .student-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .student-menu li {
        margin-bottom: 4px;
    }

    .student-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 13px;
        color: #647084;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all .2s ease;
    }

    .student-menu a i {
        width: 19px;
        text-align: center;
        font-size: 15px;
    }

    .student-menu a:hover,
    .student-menu a.active {
        background: var(--dc-primary-light);
        color: var(--dc-primary);
    }

    .student-menu a.active {
        font-weight: 700;
    }

    .student-sidebar-footer {
        border-top: 1px solid var(--dc-border);
        margin-top: 20px;
        padding-top: 17px;
    }

    .student-logout {
        width: 100%;
        border: 0;
        background: #fff1f1;
        color: #dc5252;
        padding: 11px 13px;
        text-align: left;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
        cursor: pointer;
    }

    .student-logout:hover {
        background: #dc5252;
        color: #fff;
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
        background: linear-gradient(115deg, #4055b5, #6679d2);
        color: #fff;
        border: 0;
        padding: 30px;
        overflow: hidden;
        position: relative;
    }

    .student-welcome h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #fff;
    }

    .student-welcome p {
        font-size: 13px;
        color: rgba(255,255,255,.85);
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
        background: rgba(255,255,255,.15);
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

    @media(max-width: 991px) {
        .student-sidebar {
            position: static;
            margin-bottom: 22px;
        }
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
</style>


<div class="container student-dashboard">

    <div class="row">

        {{-- SIDEBAR --}}
        <div class="col-lg-3">

            <div class="student-sidebar">

                {{-- PROFILE --}}
                <div class="student-profile">

                    <div class="student-avatar">

                        @if(!empty($student->photo_profile))
                            <img src="{{ asset('storage/'.$student->photo_profile) }}"
                                 alt="Foto Profil">
                        @else
                            {{ strtoupper(substr($student->display_name ?? 'M', 0, 1)) }}
                        @endif

                    </div>

                    <h5>{{ $student->display_name }}</h5>

                    <small>{{ $student->email }}</small>

                </div>


                {{-- MENU UTAMA --}}
                <div class="student-menu-section">Menu Utama</div>

                <ul class="student-menu">

                    <li>
                        <a href="{{ route('lms.mahasiswa.dashboard') }}" class="active">
                            <i class="fas fa-th-large"></i>
                            Dashboard
                        </a>
                    </li>

                </ul>


                {{-- PEMBELAJARAN --}}
                <div class="student-menu-section">Pembelajaran</div>

                <ul class="student-menu">

                    <li>
                        <a href="{{ route('lms.mahasiswa.courses') }}">
                            <i class="fas fa-book"></i>
                            Katalog Kursus
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-graduation-cap"></i>
                            Kursus Saya
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-book-open"></i>
                            Materi Pembelajaran
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-calendar-alt"></i>
                            Jadwal Kuliah
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-video"></i>
                            Pertemuan Online
                        </a>
                    </li>

                </ul>


                {{-- EVALUASI --}}
                <div class="student-menu-section">Evaluasi Akademik</div>

                <ul class="student-menu">

                    <li>
                        <a href="#">
                            <i class="fas fa-file-alt"></i>
                            Tugas Saya
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-pencil-alt"></i>
                            Ujian
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-chart-bar"></i>
                            Nilai
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-certificate"></i>
                            Sertifikat
                        </a>
                    </li>

                </ul>


                {{-- AKUN --}}
                <div class="student-menu-section">Akun Saya</div>

                <ul class="student-menu">

                    <li>
                        <a href="#">
                            <i class="fas fa-user"></i>
                            Profil Saya
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fas fa-lock"></i>
                            Ubah Password
                        </a>
                    </li>

                </ul>


                {{-- LOGOUT --}}
                <div class="student-sidebar-footer">

                    <form method="POST" action="{{ route('lms.mahasiswa.logout') }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin logout?')">

                        @csrf

                        <button type="submit" class="student-logout">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Keluar dari Akun
                        </button>

                    </form>

                </div>

            </div>

        </div>


        {{-- MAIN CONTENT --}}
        <div class="col-lg-9">

            {{-- WELCOME --}}
            <div class="student-content-card student-welcome">

                <div>
                    <h4>
                        Selamat datang, {{ $student->display_name }}!
                    </h4>

                    <p>
                        Selamat belajar di Dreamile Circle.<br>
                        Terus tingkatkan pengetahuan dan kemampuan Anda.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>

            </div>


            {{-- STATISTIK --}}
            <div class="mb-4">

                <h5 class="student-section-title">Ringkasan Pembelajaran</h5>

                <p class="student-section-description">
                    Informasi aktivitas akademik Anda.
                </p>

                <div class="row">

                    <div class="col-md-4 col-12 mb-3">

                        <div class="student-content-card student-stat mb-0">

                            <div class="student-stat-icon stat-blue">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <div>
                                <h4>0</h4>
                                <p>Kursus Diikuti</p>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-12 mb-3">

                        <div class="student-content-card student-stat mb-0">

                            <div class="student-stat-icon stat-green">
                                <i class="fas fa-check-circle"></i>
                            </div>

                            <div>
                                <h4>0</h4>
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
                                <h4>0</h4>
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

                        <a href="#" class="student-quick-link">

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

                        <a href="#" class="student-quick-link">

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

                        <a href="#" class="student-quick-link">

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

                <div class="student-empty">

                    <div class="student-empty-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>

                    <h6>Belum Ada Aktivitas Belajar</h6>

                    <p>
                        Aktivitas pembelajaran Anda akan ditampilkan di sini.
                        Mulailah dengan memilih kursus yang tersedia.
                    </p>

                    <a href="{{ route('lms.mahasiswa.courses') }}"
                       class="student-primary-btn">

                        <i class="fas fa-search mr-1"></i>
                        Jelajahi Kursus

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
