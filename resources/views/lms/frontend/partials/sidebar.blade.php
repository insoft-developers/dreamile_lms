<style>
    :root {
        --dc-primary: #4055b5;
        --dc-primary-light: #eef1ff;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
    }



    .student-sidebar,
    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 22px 16px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .student-sidebar {
        position: sticky;
        top: 25px;
    }

    .student-profile {
        text-align: center;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--dc-border);
        margin-bottom: 20px;
    }

    .student-avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 10px;
        overflow: hidden;
    }

    .student-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .student-profile h5 {
        font-size: 14px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 4px;
    }

    .student-profile small {
        font-size: 11px;
        color: var(--dc-muted);
    }

    .student-menu-section {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #a0a9b8;
        margin: 20px 0 8px 10px;
        text-transform: uppercase;
    }

    .student-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .student-menu li {
        list-style: none;
    }


    .student-menu a {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 14px;
        color: #647084;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 5px;
        transition: .2s;
    }

    .student-menu a.active,
    .student-menu a:hover {
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        font-weight: 700;
    }

    .student-menu a i {
        width: 19px;
        text-align: center;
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
        padding: 11px;
        border-radius: 8px;
        text-align: left;
        font-size: 13px;
        cursor: pointer;
        transition: .2s;
    }

    .student-logout:hover {
        background: #ffe1e1;
    }

    @media(max-width: 991px) {
        .student-sidebar {
            position: static;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 991px) {
        .student-sidebar {
            display: none !important;
        }

        .mobile-student-menu .student-sidebar {
            display: block !important;
        }
    }
</style>







@php
$sidebarAccount = auth('student')->user();
$isGeneralAccount = $sidebarAccount?->account_type === 'general';

if ($isGeneralAccount) {
$sidebarPhoto = $sidebarAccount->photo_profile
? asset('storage/' . $sidebarAccount->photo_profile)
: null;
} else {
$sidebarPhoto = $sidebarAccount?->customer?->photo
? asset('storage/' . $sidebarAccount->customer->photo)
: null;
}
@endphp



{{-- SIDEBAR --}}
<div class="col-lg-3">
    <div class="student-sidebar">

        {{-- PROFILE --}}
        <div class="student-profile">
            <div class="student-avatar">
                @if($sidebarPhoto)
                <img src="{{ $sidebarPhoto }}" alt="Foto Profil">
                @else
                {{ strtoupper(substr($sidebarAccount->display_name ?? 'M', 0, 1)) }}
                @endif
            </div>

            <h5>{{ $sidebarAccount->display_name }}</h5>
            <small>{{ $sidebarAccount->email }}</small>

            @if($isGeneralAccount)
            <div class="mt-2">
                <span class="badge badge-primary">Pengguna Umum</span>
            </div>
            @endif
        </div>

        {{-- MENU UTAMA --}}
        <div class="student-menu-section">Menu Utama</div>

        <ul class="student-menu">
            <li>
                <a href="{{ $isGeneralAccount
                    ? route('lms.mahasiswa.general.dashboard')
                    : route('lms.mahasiswa.dashboard') }}"
                    class="{{ request()->routeIs(
                        $isGeneralAccount
                            ? 'lms.mahasiswa.general.dashboard'
                            : 'lms.mahasiswa.dashboard'
                    ) ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    Dashboard
                </a>
            </li>
        </ul>

        {{-- PEMBELAJARAN --}}
        <div class="student-menu-section">Pembelajaran</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.courses') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.courses*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i>
                    Katalog Kursus
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.my-courses.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.my-courses.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i>
                    Kursus Saya
                </a>
            </li>
        </ul>


        @if($isGeneralAccount)

        <div class="student-menu-section">Layanan Saya</div>

        <ul class="student-menu">


            <li>
                <a href="{{ route('lms.mahasiswa.certificates.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.certificates.*') ? 'active' : '' }}">
                    <i class="fas fa-certificate"></i>
                    Sertifikat
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.pembelian.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.pembelian.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    Riwayat Pembelian
                </a>
            </li>
        </ul>

        @endif


        {{-- MENU KHUSUS MAHASISWA --}}
        @if(!$isGeneralAccount)

        {{-- PEMBELAJARAN AKADEMIK --}}
        <div class="student-menu-section">Akademik</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.materi.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.materi.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    Materi Pembelajaran
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.jadwal.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.jadwal.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    Jadwal Kuliah
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.pertemuan-online.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.pertemuan-online.*') ? 'active' : '' }}">
                    <i class="fas fa-video"></i>
                    Pertemuan Online
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.pengumuman.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.pengumuman.*') ? 'active' : '' }}">
                    <i class="fas fa-bullhorn"></i>
                    <span>Pengumuman</span>
                </a>
            </li>
        </ul>

        {{-- EVALUASI --}}
        <div class="student-menu-section">Evaluasi Akademik</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.tugas.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.tugas.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    Tugas Saya
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.ujian.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.ujian.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    Ujian
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.nilai.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    Nilai
                </a>
            </li>



            <li>
                <a href="{{ route('lms.mahasiswa.certificates.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.certificates.*') ? 'active' : '' }}">
                    <i class="fas fa-certificate"></i>
                    Sertifikat
                </a>
            </li>
        </ul>


        {{-- RIWAYAT TRANSAKSI MAHASISWA --}}
        <div class="student-menu-section">Transaksi</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.pembelian.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.pembelian.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    Riwayat Pembelian
                </a>
            </li>
        </ul>


        {{-- AKUN MAHASISWA --}}
        <div class="student-menu-section">Akun Saya</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.profile') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.profile', 'lms.mahasiswa.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    Profil Saya
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.password.edit') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.password.*') ? 'active' : '' }}">
                    <i class="fas fa-key"></i>
                    Ubah Password
                </a>
            </li>
        </ul>

        @endif

        @if($isGeneralAccount)

        <div class="student-menu-section">Akun Saya</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.profile') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.profile', 'lms.mahasiswa.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    Profil Saya
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.password.edit') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.password.*') ? 'active' : '' }}">
                    <i class="fas fa-key"></i>
                    Ubah Password
                </a>
            </li>
        </ul>

        @endif

        @if(!$isGeneralAccount)
        {{-- LANDING PAGE MAHASISWA --}}
        <div class="student-menu-section">Profil Profesional</div>

        <ul class="student-menu">
            <li>
                <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.landing-page.*') ? 'active' : '' }}">
                    <i class="fas fa-globe"></i>
                    Landing Page
                </a>
            </li>
        </ul>
        @endif



        {{-- LOGOUT --}}
        <div class="student-sidebar-footer">
            <form method="POST"
                action="{{ route('lms.mahasiswa.logout') }}"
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