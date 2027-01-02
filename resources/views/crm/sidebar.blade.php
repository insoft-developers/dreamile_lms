@php

$isTeacher = Auth::guard('teacher')->check();

$currentUser = $isTeacher
? Auth::guard('teacher')->user()
: Auth::guard('web')->user();

$whatsappMenu = request()->is('chat');

$customerMenu =
request()->is('customer') ||
request()->is('customer/*') ||
request()->is('lead_source') ||
request()->is('lms/admin/kelas') ||
request()->is('lms/admin/kelas/*') ||
request()->is('lms/admin/mahasiswa') ||
request()->is('lms/admin/mahasiswa/*') ||
request()->is('lms/admin/materi') ||
request()->is('lms/admin/materi/*') ||

request()->is('lms/admin/tugas') ||
request()->is('lms/admin/tugas/*') ||

request()->is('lms/admin/ujian') ||
request()->is('lms/admin/ujian/*') ||

request()->is('teacher') ||
request()->is('teacher/*') ||
request()->is('lms/admin/jadwal') ||
request()->is('lms/admin/jadwal/*');



$settingMenu =
request()->is('company') ||
request()->is('branch') ||
request()->is('level');

$userMenu = request()->is('user');

$courseMenu =
request()->is('lms/admin/courses') ||
request()->is('lms/admin/courses/*')||
request()->is('lms/admin/course-categories') ||
request()->is('lms/admin/course-categories/*');


$reportMenu =
request()->is('lead_report') ||
request()->is('broadcast_report') ||
request()->is('broadcast_detail_report/*') ||
request()->is('followup_report') ||
request()->is('visit_report') ||
request()->is('admin_performance_report') ||
request()->is('agent_perform_report') ||
request()->is('first_response_time') ||
request()->is('first_response_time/*') ||
request()->is('message_report') ||
request()->is('message_detail_report/*');


$transactionMenu =
request()->is('lms/admin/pembelian') ||
request()->is('lms/admin/pembelian/*') ||
request()->is('lms/admin/verifikasi-pembayaran') ||
request()->is('lms/admin/pembayaran/*');



@endphp


<aside class="pe-app-sidebar" id="sidebar">

    <div class="pe-app-sidebar-logo px-6 d-flex align-items-center position-relative">

        <a href="{{ url('/') }}" class="d-flex align-items-end logo-main">
            <img height="45" width="45" class="logo-dark" alt="Dark Logo" src="{{ asset('images/logo_trans.png') }}">

            <img height="45" width="45" class="logo-light" alt="Light Logo"
                src="{{ asset('images/logo_trans.png') }}">
        </a>

        <h3 class="text-body-emphasis fw-bolder mb-0 ms-1">
            {{ $view == 'inbox' ? '' : 'LMS' }}
        </h3>

    </div>

    <nav class="pe-app-sidebar-menu nav nav-pills" data-simplebar id="sidebar-simplebar">

        <div class="d-flex align-items-start flex-column w-100">

            <ul class="pe-main-menu list-unstyled">

                @if($isTeacher)

                {{-- MENU DOSEN --}}
                <li class="pe-menu-title">Dashboard</li>

                <li class="pe-slide">
                    <a href="{{ route('teacher.dashboard') }}"
                        class="pe-nav-link {{ request()->is('teacher/dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Dashboard</span>
                    </a>
                </li>

                <li class="pe-menu-title">Learning Management</li>



                <li class="pe-slide">
                    <a href="{{ route('teacher.kelas') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.kelas*') ? 'active' : '' }}">
                        <i class="ri-book-2-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Kelas Saya</span>
                    </a>
                </li>


                <li class="pe-slide">
                    <a href="{{ route('teacher.mahasiswa') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.mahasiswa*') ? 'active' : '' }}">
                        <i class="ri-graduation-cap-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Mahasiswa Saya</span>
                    </a>
                </li>





                <li class="pe-slide">
                    <a href="{{ route('materi.classes') }}"
                        class="pe-nav-link {{ request()->routeIs('materi.*') ? 'active' : '' }}">
                        <i class="ri-book-open-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Materi Pembelajaran</span>
                    </a>
                </li>


                <li class="pe-slide">
                    <a href="{{ route('teacher.tugas') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.tugas*') ? 'active' : '' }}">
                        <i class="ri-file-list-3-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Tugas</span>
                    </a>
                </li>

                <li class="pe-slide">
                    <a href="{{ route('teacher.ujian') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.ujian*') ? 'active' : '' }}">
                        <i class="ri-survey-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Ujian</span>
                    </a>
                </li>

                <li class="pe-slide">
                    <a href="{{ route('teacher.courses.index') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.courses*') ? 'active' : '' }}">
                        <i class="ri-survey-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Kursus</span>
                    </a>
                </li>




                <li class="pe-slide">
                    <a href="{{ route('teacher.jadwal') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.jadwal*') ? 'active' : '' }}">
                        <i class="ri-calendar-schedule-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Jadwal Mengajar</span>
                    </a>
                </li>



                <li class="pe-slide">
                    <a href="{{ route('teacher.nilai') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.nilai*') ? 'active' : '' }}">
                        <i class="ri-bar-chart-box-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Nilai</span>
                    </a>
                </li>

                <li class="pe-slide">
                    <a href="{{ route('teacher.pengumuman') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.pengumuman*') ? 'active' : '' }}">
                        <i class="ri-megaphone-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Pengumuman</span>
                    </a>
                </li>



                <li class="pe-slide">
                    <a href="{{ route('online-meetings.classes') }}"
                        class="pe-nav-link {{ request()->routeIs('online-meetings.*') ? 'active' : '' }}">
                        <i class="ri-video-chat-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Pertemuan Online</span>
                    </a>
                </li>



                <li class="pe-menu-title">Account</li>
                <li class="pe-slide">
                    <a href="{{ route('teacher.profile') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.profile*') ? 'active' : '' }}">
                        <i class="ri-user-settings-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Profil Saya</span>
                    </a>
                </li>
                <li class="pe-slide">
                    <a href="{{ route('teacher.password') }}"
                        class="pe-nav-link {{ request()->routeIs('teacher.password*') ? 'active' : '' }}">
                        <i class="ri-lock-password-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Ubah Password</span>
                    </a>
                </li>

                @else

                {{-- MENU ADMIN CRM --}}

                <li class="pe-menu-title">Dashboard</li>

                <li class="pe-slide">
                    <a href="{{ url('/') }}"
                        class="pe-nav-link {{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Dashboards</span>
                    </a>
                </li>

                <li class="pe-menu-title">Main Menu</li>

                {{-- Students --}}
                <li class="pe-slide pe-has-sub">

                    <a href="#collapsePages"
                        class="pe-nav-link {{ $customerMenu ? 'active' : '' }}"
                        data-menu-toggle="collapsePages"
                        aria-expanded="{{ $customerMenu ? 'true' : 'false' }}"
                        aria-controls="collapsePages">

                        <i class="ri-customer-service-2-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Academics</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>



                    <ul class="pe-slide-menu sidebar-submenu {{ $customerMenu ? 'is-open' : '' }}"
                        id="collapsePages">

                        <li class="slide pe-nav-content1">
                            <a href="javascript:void(0)">Students</a>
                        </li>



                        @if (
                        Auth::guard('web')->check() &&
                        (int) Auth::guard('web')->user()->is_lms_admin === 1
                        )
                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.mahasiswa.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/mahasiswa') || request()->is('lms/admin/mahasiswa/*') ? 'active' : '' }}">
                                Mahasiswa
                            </a>
                        </li>
                        @endif

                        @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.kelas.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/kelas') || request()->is('lms/admin/kelas/*') ? 'active' : '' }}">
                                Kelas
                            </a>
                        </li>
                        @endif
                        @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ url('teacher') }}"
                                class="pe-nav-link {{ request()->is('teacher') ? 'active' : '' }}">
                                Teacher Data
                            </a>
                        </li>
                        @endif

                        @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.jadwal.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/jadwal') || request()->is('lms/admin/jadwal/*') ? 'active' : '' }}">
                                Jadwal Mengajar
                            </a>
                        </li>
                        @endif

                        @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.materi.monitoring') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/materi') ? 'active' : '' }}">
                                Materi Pembelajaran
                            </a>
                        </li>
                        @endif

                        @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.tugas.monitoring') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/tugas') ? 'active' : '' }}">
                                Tugas
                            </a>
                        </li>
                        @endif

                       @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_lms_admin == 1)

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.ujian.monitoring') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/ujian') ? 'active' : '' }}">
                                Ujian
                            </a>
                        </li>
                        @endif

                    </ul>
                </li>

                {{-- Courses --}}
                <li class="pe-slide pe-has-sub">

                    <a href="#collapseCourse"
                        class="pe-nav-link {{ $courseMenu ? 'active' : '' }}"
                        data-menu-toggle="collapseCourse" aria-expanded="{{ $courseMenu ? 'true' : 'false' }}" aria-controls="collapseCourse">

                        <i class="ri-book-open-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Courses</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>

                    <ul class="pe-slide-menu sidebar-submenu {{ $courseMenu ? 'is-open' : '' }}"
                        id="collapseCourse">

                        <li class="slide pe-nav-content1">
                            <a href="javascript:void(0)">Courses</a>
                        </li>
                        @if (
                        Auth::guard('web')->check() &&
                        (int) Auth::guard('web')->user()->is_lms_admin === 1
                        )

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.course-categories.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/course-categories') || request()->is('lms/admin/course-categories/*') ? 'active' : '' }}">
                                Course Category
                            </a>
                        </li>
                        @endif

                        @if (
                        Auth::guard('web')->check() &&
                        (int) Auth::guard('web')->user()->is_lms_admin === 1
                        )

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.courses.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/courses') || request()->is('lms/admin/courses/*') ? 'active' : '' }}">
                                Course Data
                            </a>
                        </li>

                        @endif

                    </ul>
                </li>


                {{-- TRANSAKSI LMS --}}
                @if (
                Auth::guard('web')->check() &&
                (int) Auth::guard('web')->user()->is_lms_admin === 1
                )
                <li class="pe-slide pe-has-sub">

                    <a href="#collapseTransaction"
                        class="pe-nav-link {{ $transactionMenu ? 'active' : '' }}"
                        data-menu-toggle="collapseTransaction"
                        aria-expanded="{{ $transactionMenu ? 'true' : 'false' }}"
                        aria-controls="collapseTransaction">

                        <i class="ri-shopping-bag-3-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Transaksi</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>

                    <ul class="pe-slide-menu sidebar-submenu {{ $transactionMenu ? 'is-open' : '' }}"
                        id="collapseTransaction">

                        <li class="slide pe-nav-content1">
                            <a href="javascript:void(0)">Transaksi Kursus</a>
                        </li>

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.pembelian.index') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/pembelian') || request()->is('lms/admin/pembelian/*') ? 'active' : '' }}">
                                Daftar Pembelian
                            </a>
                        </li>

                        <li class="pe-slide-item">
                            <a href="{{ route('lms.admin.pembayaran.verification') }}"
                                class="pe-nav-link {{ request()->is('lms/admin/verifikasi-pembayaran') || request()->is('lms/admin/pembayaran/*') ? 'active' : '' }}">
                                Verifikasi Pembayaran
                            </a>
                        </li>

                    </ul>
                </li>
                @endif



                {{-- Reports --}}
                <li class="pe-slide pe-has-sub">

                    <a href="#collapseBaseUI" class="pe-nav-link"
                        data-menu-toggle="collapseBaseUI" aria-expanded="{{ $reportMenu ? 'true' : 'false' }}" aria-controls="collapseBaseUI">

                        <i class="ri-file-chart-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Reports</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>

                    <ul class="pe-slide-menu sidebar-submenu {{ $reportMenu ? 'is-open' : '' }}"
                        id="collapseBaseUI">

                        <li class="slide pe-nav-content1">
                            <a href="javascript:void(0)">Reports</a>
                        </li>

                    </ul>
                </li>



                {{-- Settings --}}
                <li class="pe-slide pe-has-sub">

                    <a href="#collapseCharts"
                        class="pe-nav-link {{ $settingMenu ? 'active' : '' }}"
                        data-menu-toggle="collapseCharts" aria-expanded="{{ $settingMenu ? 'true' : 'false' }}" aria-controls="collapseCharts">

                        <i class="ri-settings-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Settings</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>

                    <ul class="pe-slide-menu sidebar-submenu {{ $settingMenu ? 'is-open' : '' }}"
                        id="collapseCharts">

                        <li class="slide pe-nav-content1">
                            <a href="#">Settings</a>
                        </li>

                    </ul>
                </li>

                @endif

                {{-- LOGOUT BERSAMA --}}
                <li class="pe-menu-title">Sign Out</li>

                <li class="pe-slide">
                    <a href="{{ route('logout') }}"
                        class="pe-nav-link"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                        <i class="ri-logout-circle-r-line pe-nav-icon"></i>
                        <span class="pe-nav-content">Sign out</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}"
                        method="POST" style="display:none;">
                        @csrf
                    </form>
                </li>

            </ul>


            <div style="margin-bottom:50px;"></div>

        </div>

    </nav>


    <style>
        /* Dropdown sidebar admin: dikendalikan satu mekanisme, bukan Bootstrap Collapse. */
        #sidebar .sidebar-submenu {
            display: none;
            height: auto !important;
            overflow: visible !important;
        }

        #sidebar .sidebar-submenu.is-open {
            display: block !important;
        }

        #sidebar [data-menu-toggle] {
            cursor: pointer;
        }
    </style>
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar || sidebar.dataset.menuToggleReady === '1') return;
            sidebar.dataset.menuToggleReady = '1';

            sidebar.addEventListener('click', function(event) {
                const trigger = event.target.closest('[data-menu-toggle]');
                if (!trigger || !sidebar.contains(trigger)) return;

                event.preventDefault();
                const targetId = trigger.getAttribute('data-menu-toggle');
                const submenu = document.getElementById(targetId);
                if (!submenu) return;

                const willOpen = !submenu.classList.contains('is-open');
                submenu.classList.toggle('is-open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        })();
    </script>

</aside>