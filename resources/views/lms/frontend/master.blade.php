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
                                <!-- <div class="mobile-menu"></div> -->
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
    <div class="side-mobile-menu white-bg pt-10 pb-30 pl-35 pr-30 pb-100">
        <div class="d-fle justify-content-between w-100">
            <div class="close-icon d-inline-block float-right clear-both mt-15 mb-10">
                <a href="javascript:void(0);"><span class="icon-clear theme-color"><i class="fa fa-times"></i></span></a>
            </div>
        </div>
        <div class="side-menu-search header-search-content mt-80 pr-15">
            <form action="#" class="position-relative">
                <input class="w-100 rounded-0 pb-2" type="text" placeholder="Type Keyword...">
                <a class="position-absolute right-0 top-0 dark-black-color d-block" href="#"><i class="fas fa-search"></i></a>
            </form>
        </div>

        <div class="mobile-menu mt-50 w-100"></div>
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
            <h6 class="f-500 mb-0 d-inline-block pr-2">Call Us</h6>
            <a class="theme-color f-700" href="tell:+8801234567890">+8801234567890</a>
        </div><!-- /mobile phone area -->

        <!-- mobile subscribe area -->
        <div class="mobile-subscribe pb-55">
            <h6 class="mb-1">Subscribe to Our Newsletter</h6>
            <form action="#">
                <div class="subscribe-info mt-15 position-relative">
                    <input class="sub-name w-100 primary-border2 pl-20 pt-15 pb-15 pr-10 secondary-color rounded-0" type="email" name="email" id="m-email" placeholder="Submit email">
                    <span class="secondary-color d-inline-block position-absolute pointer"><i class="far fa-envelope"></i></span>
                </div>
            </form>
        </div>

    </div><!-- /side-mobile-menu -->
    <div class="body-overlay"></div>


    <!-- header-search-details start -->
    <div class="header-search-details text-center white-bg pt-50 pb-50 pl-10 pr-10">
        <div class="close-icon position-absolute top-0 right-0 mx-4 my-3">
            <a href="javascript:void(0);" class="secondary-color"><i class="fa fa-times"></i></a>
        </div>
        <div class="header-search-content">
            <h3 class="mt-5 pt-5 pb-50">Search</h3>
            <form action="#" class="header-search-form position-absolute">
                <input class="w-100 rounded-0 pb-20" type="text" placeholder="Type Keyword...">
                <a class="position-absolute right-0 top-0 dark-black-color d-block" href="#"><i class="fas fa-search"></i></a>
            </form>
        </div>
    </div>
    <!-- header-search-details end -->

    <!-- header extra info end  -->
    <div class="header-search-details text-center white-bg pt-55 pl-60 pr-60">
        <div class="close-icon float-right">
            <a href="javascript:void(0);" class="dark-black-color"><i class="fa fa-times"></i></a>
        </div>
        <div class="header-search-content container mt-100">
            <h3 class="f-700 pb-50">Search</h3>
            <form action="#" class="position-relative mt-200">
                <input class="w-100 rounded-0 pb-20" type="text" placeholder="Type Keyword...">
                <a class="position-absolute right-0 top-0 dark-black-color d-block" href="#"><i class="fas fa-search"></i></a>
            </form>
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
                                    Jl. Sumatera No. 67 Sananwetan - Kota Blitar<br>0811-3666-896</p>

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
                                            <a href="about.html" class="position-relative d-inline-block mb-1">Beranda</a>
                                        </li>
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-1">Kursus</a>
                                        </li>

                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-2">Berita</a>
                                        </li>
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-2">Kontak</a>
                                        </li>
                                    </ul>
                                    <ul class="pl-65">
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-1">Tentang</a>
                                        </li>
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-1">Lowongan Kerja</a>
                                        </li>
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-2">FAQ</a>
                                        </li>
                                        <li>
                                            <a href="about.html" class="position-relative d-inline-block mb-2">Komunitas</a>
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
                                        <a href="about.html" class="secondary-color d-inline-block">Syarat &amp; Ketentuan</a>
                                    </li>
                                    <li class="d-inline-block pl-45 mb-20">
                                        <a href="about.html" class="secondary-color d-inline-block">Privasi</a>
                                    </li>
                                    <li class="d-inline-block pl-45 mb-20">
                                        <a href="about.html" class="secondary-color d-inline-block">Refund</a>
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