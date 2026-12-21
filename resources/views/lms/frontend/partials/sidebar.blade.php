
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
                <a href="{{ route('lms.mahasiswa.dashboard') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.dashboard') ? 'active' : '' }}">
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
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.kursus.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i>
                    Kursus Saya
                </a>
            </li>

            <li>
                <a href="{{ route('lms.mahasiswa.materi.index') }}"
                    class="{{ request()->routeIs('lms.mahasiswa.materi.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    Materi Pembelajaran
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.jadwal.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    Jadwal Kuliah
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.pertemuan.*') ? 'active' : '' }}">
                    <i class="fas fa-video"></i>
                    Pertemuan Online
                </a>
            </li>

        </ul>

        {{-- EVALUASI --}}
        <div class="student-menu-section">Evaluasi Akademik</div>

        <ul class="student-menu">

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.tugas.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    Tugas Saya
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.ujian.*') ? 'active' : '' }}">
                    <i class="fas fa-pencil-alt"></i>
                    Ujian
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    Nilai
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.sertifikat.*') ? 'active' : '' }}">
                    <i class="fas fa-certificate"></i>
                    Sertifikat
                </a>
            </li>

        </ul>

        {{-- AKUN --}}
        <div class="student-menu-section">Akun Saya</div>

        <ul class="student-menu">

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.profil.*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    Profil Saya
                </a>
            </li>

            <li>
                <a href="#"
                    class="{{ request()->routeIs('lms.mahasiswa.password.*') ? 'active' : '' }}">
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