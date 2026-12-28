<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Dreamile – Portal Mahasiswa </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->

    <link rel="shortcut icon" href="{{ asset('images') }}/logo_trans.png">

    <!-- All css here -->
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/aos.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/animate.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/slick.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/meanmenu.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/all-animations.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/default.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('/template/lms/main-files') }}/css/responsive.css">

    <style>
        .pc-price {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            min-width: 125px;
        }

        .course-old-price {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
            line-height: 18px;
        }

        .course-final-price {
            font-size: 19px;
            font-weight: 600;
            color: #00b89c;
            line-height: 25px;
            white-space: nowrap;
        }

        .recent-course-menu {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
        }

        .recent-course-menu .rbm-img {
            width: 60px;
            height: 60px;
            min-width: 60px;
            flex: 0 0 60px;
            overflow: hidden;
            margin-right: 0;
        }

        .recent-course-menu .rbm-img img {
            width: 60px !important;
            height: 60px !important;
            object-fit: cover;
            display: block;
            border-radius: 4px;
        }

        .recent-course-menu .rbm-text {
            flex: 1;
            min-width: 0;
        }

        .recent-course-menu .rbm-text h6 {
            margin-top: 0;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .home4-footer-img img {
            width: auto !important;
            height: 300px !important;
            object-fit: cover !important;
        }

        /* Sidebar mahasiswa di dalam mobile drawer */
        .mobile-student-menu .col-lg-3 {
            width: 100%;
            max-width: 100%;
            flex: 0 0 100%;
            padding: 0;
        }

        .mobile-student-menu .student-sidebar {
            position: static;
            width: 100%;
            border: none;
            box-shadow: none;
            padding: 10px 0;
            margin: 0;
        }

        .mobile-student-menu .student-profile {
            padding-bottom: 20px;
        }

        .mobile-student-menu .student-menu a {
            padding: 12px 13px;
            font-size: 13px;
        }

        .mobile-student-menu .student-menu-section {
            margin-top: 22px;
        }

        /* Global placeholder mahasiswa */
        .student-dashboard input::placeholder,
        .student-dashboard textarea::placeholder {
            font-size: 12px !important;
            color: #a0a8b5;
            opacity: 1;
        }

        .student-dashboard input::-webkit-input-placeholder,
        .student-dashboard textarea::-webkit-input-placeholder {
            font-size: 12px !important;
        }

        .student-dashboard input::-moz-placeholder,
        .student-dashboard textarea::-moz-placeholder {
            font-size: 12px !important;
        }
    </style>
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <!--  ====== preloader=============================================  -->
    <div id="preloader">
        <div id="loading">
            <div id="loading-center">
                <div id="loading-center-absolute">
                    <div class="object" id="object_one"></div>
                    <div class="object" id="object_two"></div>
                    <div class="object" id="object_three"></div>
                </div>
            </div>
        </div>
    </div><!-- /preloader -->

    <!--  ====== header-area-start=======================================  -->
    <header>
        <div id="header-sticky" class="transparent-header header-area home2 home4 white-color-header">
            <div class="header">
                <div class="container-wrapper">
                    <div class="row align-items-center justify-content-between position-relative">
                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-5 col-6">
                            <div class="logo">
                                <a href="{{ url('/lms/mahasiswa') }}" class="d-block"><img src="{{ asset('/images/dr_logo.png') }}" alt="Larna"></a>
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-6 col-lg-7 col-md-1 col-sm-1 col-1 pl-lg-4 d-none d-lg-flex position-static">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul class="d-block">
                                        <li class="full-mega-menu-position"><a class="active" href="{{ url('/lms/mahasiswa') }}">Beranda</a>
                                        </li>

                                        <li><a href="{{ url('/lms/mahasiswa/about') }}">Tentang</a></li>
                                        <li><a href="{{ url('/lms/mahasiswa/courses') }}">Kursus</a></li>
                                        <li><a href="{{ url('/lms/mahasiswa/berita') }}">Berita</a></li>
                                        <li><a href="{{ url('/lms/mahasiswa/contact') }}">Kontak</a></li>
                                        <div class="d-lg-none">

                                            <div style="margin-top: 20px;"></div>
                                            @if(Auth::guard('student')->check())
                                            <li><a href="{{ Auth::guard('student')->user()->account_type === 'general'
            ? route('lms.mahasiswa.general.dashboard')
            : route('lms.mahasiswa.dashboard') }}">Dashboard</a></li>
                                            @else
                                            <li><a href="{{ route('lms.mahasiswa.login')}}">Login</a></li>
                                            <li><a href="{{ route('lms.mahasiswa.register')}}">Daftar</a></li>
                                            @endif
                                        </div>



                                    </ul>
                                </nav>


                            </div><!-- /main-menu -->
                        </div><!-- /col -->
                        <div class="col-xl-2 col-lg-3 col-md-6 col-sm-4 col-4 pl-lg-0">
                            <div class="header-right d-flex align-items-center justify-content-end">

                                <ul class="header-login mr-15 d-none d-sm-block">
                                    <li>
                                        @if(Auth::guard('student')->check())
                                        <a class="d-inline-block main-color"
                                            href="{{ Auth::guard('student')->user()->account_type === 'general'
            ? route('lms.mahasiswa.general.dashboard')
            : route('lms.mahasiswa.dashboard') }}"
                                            title="Dashboard">
                                            DASHBOARD
                                        </a>

                                        @else
                                        <a class="d-inline-block main-color"
                                            href="{{ route('lms.mahasiswa.login') }}"
                                            data-toggle="tooltip"
                                            data-selector="true"
                                            data-placement="bottom"
                                            title="Login">
                                            LOGIN
                                        </a>
                                        <span style="margin-left: 10px;"></span>

                                        <a href="{{ route('lms.mahasiswa.register') }}"
                                            class="btn btn-primary btn-sm ml-2"
                                            style="border-radius: 6px; padding: 7px 16px; font-weight: 600;">
                                            DAFTAR
                                        </a>
                                        @endif
                                    </li>
                                </ul>


                                <div class="my-btn d-none d-sm-block">

                                </div><!-- /Sign Up -->



                                <div class="d-block d-sm-none pl-20">
                                    <a class="mobile-menubar theme-color" href="javascript:void(0);"><i class="far fa-bars"></i></a>
                                </div><!-- /mobile-menubar -->
                            </div><!-- /header-right -->
                        </div><!-- /col -->
                        <div class="col-xl-2  col-lg-2  col-md-3  col-sm-1 col-12 d-none d-sm-block d-lg-none d-xl-block">
                            <div class="header-right-right-content text-right d-flex align-items-center justify-content-end">

                                <ul class="social-link d-none d-md-block">
                                    <li class="d-inline-block">
                                        <a class="facebook-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="twitter-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="youtube-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-youtube"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="instagram-color text-center d-inline-block transition-3" href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul><!-- social-link -->
                                <div class="d-block d-lg-none pl-3">
                                    <a class="mobile-menubar theme-color" href="javascript:void(0);"><i class="far fa-bars"></i></a>
                                </div><!-- /mobile-menubar -->
                            </div><!-- /header-right-left-content -->
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
        </div><!-- /header-bottom -->
    </header>
    <!--  header-area-end  -->


    <!--  ====== header extra info start================================== -->
    <!-- side-mobile-menu start -->


    <!-- side-mobile-menu start -->

    <div class="side-mobile-menu white-bg pt-10 pb-30 pl-35 pr-30 pb-100">
        <div class="d-fle justify-content-between w-100">
            <div class="close-icon d-inline-block float-right clear-both mt-15 mb-10">
                <a href="javascript:void(0);"><span class="icon-clear theme-color"><i class="fa fa-times"></i></span></a>
            </div>
        </div>

        @if(Auth::guard('student')->check())

        {{-- MENU MAHASISWA YANG SUDAH LOGIN --}}
        <div class="mobile-student-menu mt-30 w-100">
            @include('lms.frontend.partials.msidebar')
        </div>

        @else

        {{-- MENU PUBLIK --}}
        <div class="mobile-menu mt-50 w-100"></div>

        @endif
        <ul class="social-link pt-85 clear-both">
            <li class="d-inline-block">
                <a class="facebook-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-facebook-f"></i></a>
            </li>
            <li class="d-inline-block">
                <a class="twitter-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-twitter"></i></a>
            </li>
            <li class="d-inline-block">
                <a class="google-plus-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-google-plus-g"></i></a>
            </li>
            <li class="d-inline-block">
                <a class="linked-in-color text-center d-inline-block transition-3" href="#"><i class="fab fa-linkedin-in"></i></a>
            </li>
        </ul><!-- social-link -->

        <!-- mobile phone area -->
        <div class="mobile-phone-contact phone-contact mt-30 mb-30">
            <h6 class="f-500 mb-0 d-inline-block pr-2">Hubungi Kami</h6>
            <a class="theme-color f-700" href="tell:+8801234567890">0811-3666-896</a>
        </div><!-- /mobile phone area -->

        <!-- mobile subscribe area -->


    </div><!-- /side-mobile-menu -->
    <div class="body-overlay"></div>




    <!-- header extra info end  -->
    <div class="header-search-details text-center white-bg pt-55 pl-60 pr-60">
        <div class="close-icon float-right">
            <a href="javascript:void(0);" class="dark-black-color"><i class="fa fa-times"></i></a>
        </div>

    </div>
    <!-- header-search-details end -->

    <!-- header extra info end  -->
    @yield('mcontent')


    <!-- ====== footer-area-start ============================================ -->
    <footer>
        <div class="footer-area home4-footer-bg home2 pt-50 pb-60">
            <div class="footer-top home4 pt-120 pb-70">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4  col-lg-4  col-md-12  col-sm-12 col-12">
                            <div class="footer-widget f-about pb-30">

                                <div class="f-logo text-left mb-35">
                                    <img src="{{ asset('/images/dr_logo.png') }}" alt="larna">
                                </div><!-- /f-logo -->

                                <p>
                                    Jl. Sumatera No. 67 Sananwetan<br>Kota Blitar - Jawa Timur<br>0811-3666-896</p>

                                <ul class="social-link mt-15">
                                    <li class="d-inline-block">
                                        <a class="facebook-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="twitter-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="google-plus-color text-center pr-15 d-inline-block transition-3" href="#"><i class="fab fa-google-plus-g"></i></a>
                                    </li>
                                    <li class="d-inline-block">
                                        <a class="linked-in-color text-center d-inline-block transition-3" href="#"><i class="fab fa-linkedin-in"></i></a>
                                    </li>
                                </ul><!-- social-link -->
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-4 offset-lg-1  col-lg-4  col-md-7  col-sm-6 col-12">
                            <div class="footer-widget f-info pb-30 pr-20 mt-15">
                                <h6 class="text-uppercase f-500 mb-30">Important links</h6>
                                <div class="d-flex">
                                    <ul>
                                        <li>
                                            <a href="{{ url('/lms/mahasiswa') }}" class="position-relative d-inline-block mb-1">Beranda</a>
                                        </li>
                                        <li>
                                            <a href="{{ url('/lms/mahasiswa/courses') }}" class="position-relative d-inline-block mb-1">Kursus</a>
                                        </li>

                                        <li>
                                            <a href="{{ url('/lms/mahasiswa/berita') }}" class="position-relative d-inline-block mb-2">Berita</a>
                                        </li>
                                        <li>
                                            <a href="{{ url('/lms/mahasiswa/contact') }}" class="position-relative d-inline-block mb-2">Kontak</a>
                                        </li>
                                    </ul>
                                    <ul class="pl-65">
                                        <li>
                                            <a href="{{ url('/lms/mahasiswa/about') }}" class="position-relative d-inline-block mb-1">Tentang</a>
                                        </li>
                                        <li>
                                            <a href="#" class="position-relative d-inline-block mb-1">Lowongan Kerja</a>
                                        </li>
                                        <li>
                                            <a href="#" class="position-relative d-inline-block mb-2">FAQ</a>
                                        </li>
                                        <li>
                                            <a href="#" class="position-relative d-inline-block mb-2">Komunitas</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-3  col-lg-3  col-md-5  col-sm-6 col-12 px-lg-0">
                            <div class="home4-footer-img">
                                <img src="{{ asset('storage/lms/homepage/dfooter.png') }}" alt="footer-image">
                            </div>
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="copyright-area mt-22">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-xl-6  col-lg-5  col-md-12  col-sm-12 col-12">
                                <div class="copyright-text text-center text-lg-left mt-20 mb-20">
                                    <p class="mb-0">All rights reserved
                                        <a href="https://kampusdreamile.com" class="c-theme main-color f-500">Dreamile International</a> © 2026
                                    </p>
                                </div>
                            </div><!-- /col -->
                            <div class="col-xl-6  col-lg-7  col-md-12  col-sm-12 col-12">
                                <ul class="useful-link text-center text-lg-right mt-20">
                                    <li class="d-inline-block mb-20">
                                        <a href="#" class="secondary-color d-inline-block">Syarat &amp; Ketentuan</a>
                                    </li>
                                    <li class="d-inline-block pl-45 mb-20">
                                        <a href="#" class="secondary-color d-inline-block">Privasi</a>
                                    </li>
                                    <li class="d-inline-block pl-45 mb-20">
                                        <a href="#" class="secondary-color d-inline-block">Refund</a>
                                    </li>
                                </ul><!-- social -->
                            </div><!-- /col -->
                        </div>
                    </div><!-- /copyright-area -->
                </div><!-- /container -->
            </div>
        </div>
    </footer>


    <!-- back top -->
    <div id="scroll" class="scroll-up">
        <div class="top text-center"><span class="white-bg theme-color d-block"><i class="fa fa-arrow-alt-up"></i></span></div>
    </div>


    <!-- All js here -->
    <script src="{{ asset('/template/lms/main-files') }}/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/popper.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/jquery.nice-select.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/isotope.pkgd.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/image-loaded.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/jquery.fancybox.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/waypoint.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/counterup-min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/slick.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/tilt.jquery.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/countdown.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/aos.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/plugins.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/jquery.meanmenu.min.js"></script>
    <script src="{{ asset('/template/lms/main-files') }}/js/main.js"></script>
</body>

</html>