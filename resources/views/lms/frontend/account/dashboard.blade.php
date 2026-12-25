@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --dc-primary: #4055b5;
        --dc-primary-light: #eef1ff;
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
        padding: 22px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
        margin-bottom: 20px;
    }

    .student-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .student-page-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 22px;
    }

    .account-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 24px;
        background: linear-gradient(115deg, #eef1ff, #f8f9ff);
        border: 1px solid #e2e7ff;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .account-welcome h5 {
        font-size: 17px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 7px;
    }

    .account-welcome p {
        font-size: 12px;
        color: #647084;
        line-height: 1.7;
        margin: 0;
    }

    .welcome-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff;
        color: var(--dc-primary);
        font-size: 25px;
    }

    .account-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .account-stat {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid var(--dc-border);
        border-radius: 11px;
        min-width: 0;
    }

    .account-stat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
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

    .account-stat h4 {
        font-size: 21px;
        font-weight: 700;
        color: var(--dc-text);
        margin: 0;
    }

    .account-stat p {
        font-size: 11px;
        color: var(--dc-muted);
        margin: 3px 0 0;
    }

    .section-heading {
        font-size: 15px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .section-description {
        font-size: 11px;
        color: var(--dc-muted);
        margin-bottom: 18px;
    }

    .account-menu-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .account-menu-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        border: 1px solid var(--dc-border);
        border-radius: 10px;
        text-decoration: none !important;
        transition: .2s;
        min-width: 0;
    }

    .account-menu-item:hover {
        border-color: #cbd3fa;
        background: #fafbff;
        transform: translateY(-2px);
    }

    .account-menu-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        border-radius: 9px;
        font-size: 17px;
    }

    .account-menu-item strong {
        display: block;
        font-size: 12px;
        color: var(--dc-text);
        margin-bottom: 4px;
    }

    .account-menu-item small {
        display: block;
        font-size: 10px;
        color: var(--dc-muted);
        line-height: 1.5;
    }

    .empty-state {
        text-align: center;
        padding: 35px 15px;
        color: var(--dc-muted);
    }

    .empty-state i {
        font-size: 32px;
        margin-bottom: 13px;
        color: #b8c0d0;
    }

    .empty-state h6 {
        font-size: 13px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .empty-state p {
        font-size: 11px;
        margin-bottom: 15px;
    }

    .account-primary-btn {
        display: inline-block;
        background: var(--dc-primary);
        color: #fff !important;
        border-radius: 7px;
        padding: 9px 15px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .account-primary-btn:hover {
        background: #30449e;
    }

    @media(max-width: 991px) {
        .student-sidebar {
            position: static;
            margin-bottom: 20px;
        }
    }

    @media(max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .account-stat-grid {
            grid-template-columns: 1fr;
        }

        .account-menu-grid {
            grid-template-columns: 1fr;
        }

        .student-content-card {
            padding: 16px;
        }

        .account-welcome {
            padding: 18px;
        }

        .account-welcome h5 {
            font-size: 15px;
        }
    }


    /* Layout sidebar dan content */
    .student-dashboard>.row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
    }

    .student-dashboard>.row>.col-lg-3 {
        flex: 0 0 25%;
        max-width: 25%;
    }

    .student-dashboard>.row>.col-lg-9 {
        flex: 0 0 75%;
        max-width: 75%;
    }

    @media(max-width: 991px) {

        .student-dashboard>.row>.col-lg-3,
        .student-dashboard>.row>.col-lg-9 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>

<div class="container student-dashboard">
    <div class="row">

        {{-- SIDEBAR --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT --}}
        <div class="col-lg-9">

            <h4 class="student-page-title">Dashboard</h4>

            <p class="student-page-subtitle">
                Ringkasan akun dan aktivitas pembelajaran Anda.
            </p>

            {{-- WELCOME --}}
            <div class="account-welcome">
                <div>
                    <h5>Selamat datang, {{ $student->name }}!</h5>
                    <p>
                        Selamat belajar di Dreamile Circle.<br>
                        Temukan berbagai kursus untuk meningkatkan
                        pengetahuan dan kemampuan Anda.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="account-stat-grid">

                <div class="account-stat">
                    <div class="account-stat-icon stat-blue">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h4>0</h4>
                        <p>Kursus Dibeli</p>
                    </div>
                </div>

                <div class="account-stat">
                    <div class="account-stat-icon stat-green">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div>
                        <h4>0</h4>
                        <p>Kursus Aktif</p>
                    </div>
                </div>

                <div class="account-stat">
                    <div class="account-stat-icon stat-orange">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div>
                        <h4>0</h4>
                        <p>Sertifikat</p>
                    </div>
                </div>

            </div>

            {{-- MENU --}}
            <div class="student-content-card">

                <h5 class="section-heading">Akses Cepat</h5>

                <p class="section-description">
                    Akses berbagai fitur akun dan pembelajaran Anda.
                </p>

                <div class="account-menu-grid">

                    <a href="{{ route('lms.mahasiswa.courses') }}"
                        class="account-menu-item">
                        <div class="account-menu-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <div>
                            <strong>Katalog Kursus</strong>
                            <small>Jelajahi dan temukan kursus pilihan.</small>
                        </div>
                    </a>

                    <a href="#"
                        class="account-menu-item">
                        <div class="account-menu-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <strong>Kursus Saya</strong>
                            <small>Akses kursus yang sudah Anda beli.</small>
                        </div>
                    </a>

                    <a href="#"
                        class="account-menu-item">
                        <div class="account-menu-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <strong>Profil Saya</strong>
                            <small>Kelola informasi akun Anda.</small>
                        </div>
                    </a>

                    <a href="{{ route('lms.mahasiswa.courses') }}"
                        class="account-menu-item">
                        <div class="account-menu-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div>
                            <strong>Beli Kursus</strong>
                            <small>Mulai belajar dengan kursus pilihan.</small>
                        </div>
                    </a>

                </div>
            </div>

            {{-- AKTIVITAS --}}
            <div class="student-content-card">

                <h5 class="section-heading">
                    <i class="fas fa-history mr-1"
                        style="color:var(--dc-primary)"></i>
                    Aktivitas Terakhir
                </h5>

                <p class="section-description">
                    Riwayat pembelian dan aktivitas pembelajaran Anda.
                </p>

                <div class="empty-state">
                    <i class="fas fa-book-reader d-block"></i>

                    <h6>Belum Ada Aktivitas</h6>

                    <p>
                        Riwayat pembelian dan pembelajaran
                        Anda akan ditampilkan di sini.
                    </p>

                    <a href="{{ route('lms.mahasiswa.courses') }}"
                        class="account-primary-btn">
                        <i class="fas fa-search mr-1"></i>
                        Jelajahi Kursus
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection