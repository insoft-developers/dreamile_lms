<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Dreamile – Portal Mahasiswa </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Place favicon.ico in the root directory -->
        <link rel="shortcut icon" href="{{ asset('/images/dlogo.png') }}" type="image/x-icon">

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

                                            <li><a href="about.html">Tentang</a></li>
                                            <li><a href="about.html">Kursus</a></li>
                                            <li><a href="about.html">Berita</a></li>
                                            <li><a href="about.html">Komunitas</a></li>
                                            <li><a href="about.html">Kontak</a></li>

                                         
                                        </ul>
                                    </nav>
                                </div><!-- /main-menu -->
                            </div><!-- /col -->
                            <div class="col-xl-2 col-lg-3 col-md-6 col-sm-4 col-4 pl-lg-0">
                                <div class="header-right d-flex align-items-center justify-content-end">
                                    <ul class="header-login mr-15 d-none d-sm-block">
                                        <li>
                                            <a class="d-inline-block main-color" href="login.html" data-toggle="tooltip" data-selector="true" data-placement="bottom" title="Login / Register">
                                            LOGIN</a>
                                        </li>
                                    </ul><!-- /header-login -->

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
   

        <main>
            <!-- ======slider-area-start=========================================== -->
            <div class="slider-area home2 home4 over-hidden">
                <div class="single-slider slider-height4 d-flex align-items-center position-relative">
                    <div class="home2-slider-bg position-absolute right-0 bg-no-repeat bg-cover z-index-1 d-none" data-background="{{ asset('/template/lms/main-files') }}/images/hero/home2-hero-img.jpg"></div><!-- home4 slider bg -->

                    <div class="container">
                        <div class="row">

                            <div class="col-xl-5  col-lg-5  col-md-5  col-sm-12 col-12 d-flex align-items-center pr-lg-0">
                                <div class="slider-content slider-content">

                                    <span class="theme-color text-uppercase f-500 d-block mb-6" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">Learn with Larna</span>
                                    <h1 class="mb-30 text-capitalize" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">Start Learning <span class="f-700">Web Design</span> in <span class="f-700">Larna</span> Today</h1>

                                    <p data-aos="fade-right" data-aos-duration="2000">Nullam at elemntesque auctor dui. Donec non nunc im veniam, quis nostrud exercitation</p>

                                    <div class="home4-hero-bottom d-flex align-items-center justify-content-center justify-content-md-start pt-18">
                                        <div class="home4-btn1 transition5 mr-30">
                                            <a href="login.html" class="btn text-uppercase f-500 text-white transition5">Sign Up</a>
                                        </div><!-- /btn -->

                                        <div class="video-player-btn d-flex align-items-center z-index11">
                                            <a data-fancybox="" href="https://youtu.be/nqye02H_H6I" class="d-flex align-items-center">
                                                <div class="video-play-wrap position-relative d-inline-block">
                                                    <div class="video-mark">
                                                        <div class="wave-pulse wave-pulse-1"></div>
                                                        <div class="wave-pulse wave-pulse-2"></div>
                                                    </div>
                                                    <div class="video-play position-relative text-center theme-bg d-inline-block white-color">
                                                        <i class="fas fa-play"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        </div><!-- /video-player-btn -->
                                    </div>

                                </div>
                            </div><!-- /col -->

                            <div class="col-xl-7 col-lg-7  col-md-7  col-sm-12 col-12">
                                <div class="home4-slider-img mt-140">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/hero/home4-hero-img.png" alt="">
                                </div>
                            </div><!-- /col -->

                        </div><!-- /row -->
                    </div><!-- /container -->

                    <div class="hm4-slider-bg-circle-shape position-absolute rounded-circle d-none d-md-inline-block"></div>
                    <div class="hm4-slider-bg-circle-shape2 position-absolute rounded-circle bounce-animate2 d-none d-lg-inline-block"></div>

                    <div class="hm4-slider-dotted position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-dotted.png" alt="">
                    </div><!-- /dotted -->

                    <div class="hm4-slider-shape1 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape1.png" alt="">
                    </div><!-- /hm2-slider-shape -->
                    <div class="hm4-slider-shape2 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape2.png" alt="">
                    </div><!-- /hm2-slider-shape -->
                    <div class="hm4-slider-shape3 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape3.png" alt="">
                    </div><!-- /hm2-slider-shape -->
                    <div class="hm4-slider-shape4 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape4.png" alt="">
                    </div><!-- /hm2-slider-shape -->
                    <div class="hm4-slider-shape5 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape5.png" alt="">
                    </div><!-- /hm2-slider-shape -->
                    <div class="hm4-slider-shape6 position-absolute z-index-1 d-none d-lg-inline-block">
                        <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-slider-shape6.png" alt="">
                    </div><!-- /hm2-slider-shape -->


                </div>
            </div>
            <!-- slider-area-end  -->




            <!-- ====== intro-area-start=============================================== -->
            <div class="intro-area home4 mt-145 mb-100 over-hidden">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-7 col-md-10 col-sm-12 col-12">
                            <div class="title text-center">
                                <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">We are awesome</span>
                                <h2 class="mb-30"><span class="f-700">22 Years</span> Experience in  <span class="f-700">Education</span> and <span class="f-700">Teaching</span></h2>
                                <p class="pb-30">Nullam at elementum odque auctor dui. Donec non nunc sodales massa finibus impe tomaer majhe keu rdiet.</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="row single-intro-service-wrapper pt-65 pb-35 justify-content-center">
                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-12 col-12">
                            <div class="single-intro-content text-center white-bg transition5 mb-30 tilt">
                                <div class="intro-ser-icon d-inline-block text-center mb-40  transition5">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-intro-icon1.png" alt="icon1">
                                </div><!-- /intro ser-icon -->
                                <div class="intro-service-text">
                                    <h6 class="mb-22">Learn Everything</h6>
                                    <p>Pore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud ullamo labo papris nisi uea</p>
                                    <a href="product-details.html" class="pt-20 d-block text-uppercase primary-color f-500">Read More</a>
                                </div>
                            </div><!-- /single-service-content -->
                        </div><!-- /col -->

                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-12 col-12">
                            <div class="single-intro-content text-center white-bg transition5 mb-30 tilt">
                                <div class="intro-ser-icon d-inline-block text-center mb-40  transition5">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-intro-icon2.png" alt="icon2">
                                </div><!-- /intro ser-icon -->
                                <div class="intro-service-text">
                                    <h6 class="mb-22">Top Quality Education</h6>
                                    <p>Pore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud ullamo labo papris nisi uea</p>
                                    <a href="product-details.html" class="pt-20 d-block text-uppercase primary-color f-500">Read More</a>
                                </div>
                            </div><!-- /single-service-content -->
                        </div><!-- /col -->

                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-12 col-12">
                            <div class="single-intro-content text-center white-bg transition5 mb-30 tilt">
                                <div class="intro-ser-icon d-inline-block text-center mb-40  transition5">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-intro-icon3.png" alt="icon3">
                                </div><!-- /intro ser-icon -->
                                <div class="intro-service-text">
                                    <h6 class="mb-22">Get Certified</h6>
                                    <p>Pore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud ullamo labo papris nisi uea</p>
                                    <a href="product-details.html" class="pt-20 d-block text-uppercase primary-color f-500">Read More</a>
                                </div>
                            </div><!-- /single-service-content -->
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
            <!-- intro-area-end  -->



            <!-- ====== course-category-area-start
            ==================================================== -->
            <div class="home4-category-bg bg-no-repeat" data-background="{{ asset('/template/lms/main-files') }}/images/bg/home4-course-bg.png">
                <div class="home4-course-category-area home4-course-category-padding over-hidden">
                    <div class="course-category-wrapper position-relative">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-lg-8  col-md-10  col-sm-12 col-12">
                                    <div class="title mb-6 text-center">
                                        <h2 class="mb-30">Pick A <span class="f-700">Course</span> By <span class="f-700">Category</span></h2>
                                        <p class="mb-0">Nullam at elementum oditesque auctor dui. Donec non nunc sodales massa finibus imperdiet.</p>
                                    </div><!-- /title -->
                                </div><!-- /col -->
                            </div><!-- /row -->

                            <div class="row course-category mt-105 grid">
                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg1 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img1.jpg" alt="course-image01">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Programming</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">22 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->
                                
                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg2 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img2.jpg" alt="course-image02">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Development</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">28 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg3 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img3.jpg" alt="course-image03">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Health</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">11 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg4 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img4.jpg" alt="course-image04">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Interior</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">22 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1200">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg5 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img5.jpg" alt="course-image05">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Design</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">22 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg6 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img6.jpg" alt="course-image06">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Music</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">42 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->      
                        
                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg8 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img8.jpg" alt="course-image08">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Business</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">22 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                                    <div class="hm4-single-course-category hm4-s-course-cat-bg7 position-relative over-hidden mb-30">
                                        <div class="single-img">
                                            <img class="w-100" src="{{ asset('/template/lms/main-files') }}/images/course/home4-course-category-img7.jpg" alt="course-image07">
                                        </div>
                                        <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">
                                            <h3>
                                                <a class="text-white text-uppercase" href="course.html">Photography</a>
                                            </h3>
                                            <span class="text-white mb-2 d-block text-uppercase">15 Course</span>
                                        </div>
                                    </div><!-- /single-course-category -->
                                </div><!-- /col -->

                            </div><!-- /row -->

                        </div><!-- /container -->
                    </div><!-- /course-category-wrapper -->
                </div>
                <!-- course-category-area-end -->

            </div><!-- /home4-intro-and-category-bg -->



            <!-- ====== popular-course-area-start=========================================== -->
            <div class="popular-course-area home4 pt-150 pb-120 position-relative">
                <div class="container">
                    <div class="row justify-content-md-between justify-content-center align-items-end">
                        <div class="col-xl-6 col-lg-7  col-md-9  col-sm-10 col-12">
                            <div class="title text-center text-md-left">
                                <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Start Learning today</span>
                                <h2 class="mb-30">Check Our <span class="f-700">Recent</span> Courses</h2>
                                <p class="mb-0">At the Learna Education users can learn lots of things from real  hoyto kokno ar fera expert</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                        <div class="col-xl-6 col-lg-5  col-md-3  col-sm-10 col-12 text-center text-md-right mt-25">
                            <div class="btn-2 mb-md-1 mb-5 mt--20 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                <a href="course.html" class="main-color d-inline-block position-relative f-500 text-uppercase">View All Course</a>
                            </div><!-- /btn-2 -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="home3-popular-course mt-110 mb-40 row justify-content-center">
                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">

                            <div class="position-relative">
                                <div class="p-course-img over-hidden position-relative">
                                    <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img1.jpg" alt="course-image01">

                                    <div class="pc-category z-index1 position-absolute">
                                        <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Softweare</span>
                                    </div><!-- /pc-category  -->
                                </div><!-- /p-course img -->

                                <div class="pc-author-img z-index1 position-absolute">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img1.jpg" alt="">
                                </div><!-- /author-img -->
                            </div>

                            <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                <div class="popular-course-review d-flex align-items-center mb-1">
                                    <ul class="review-ratting mr-10">
                                        <li>
                                            <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                        </li>
                                    </ul><!-- /review-ratting -->
                                    <div class="p-c-review">
                                        <p class="mb-0">243 Review</p>
                                    </div><!-- /p-c-review -->
                                </div><!-- /popular-course-review -->

                                <div class="single-popular-course-content primary-border-bottom pb-6">
                                    <h3>
                                        <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                    </h3>
                                    <p class="admin mb-2">
                                        By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                    </p>
                                    <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                </div><!-- /course-content -->

                                <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                    <p class="pc-student mb-0">
                                        <span><i class="fal fa-user"></i></span>
                                        3584
                                    </p>
                                    <div class="pc-price">
                                        <span class="primary-color f-500 d-inline-block">$199</span>
                                    </div>
                                </div>
                            </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->

                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">
                
                                <div class="position-relative">
                                    <div class="p-course-img over-hidden position-relative">
                                        <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img2.jpg" alt="course-image01">
    
                                        <div class="pc-category z-index1 position-absolute">
                                            <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Softweare</span>
                                        </div><!-- /pc-category  -->
                                    </div><!-- /p-course img -->
                                    
                                    <div class="pc-author-img z-index1 position-absolute">
                                        <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img2.jpg" alt="">
                                    </div><!-- /author-img -->
                                </div>

                                <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                    <div class="popular-course-review d-flex align-items-center mb-1">
                                        <ul class="review-ratting mr-10">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->
                                        <div class="p-c-review">
                                            <p class="mb-0">243 Review</p>
                                        </div><!-- /p-c-review -->
                                    </div><!-- /popular-course-review -->

                                    <div class="single-popular-course-content primary-border-bottom bg-white pb-6">
                                        <h3>
                                            <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                        </h3>
                                        <p class="admin mb-2">
                                            By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                        </p>
                                        <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                    </div><!-- /course-content -->

                                    <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                        <p class="pc-student mb-0">
                                            <span><i class="fal fa-user"></i></span>
                                            3584
                                        </p>
                                        <div class="pc-price">
                                            <span class="primary-color f-500 d-inline-block">$199</span>
                                        </div>
                                    </div>
                                </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->

                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">
                                
                            <div class="position-relative">
                                <div class="p-course-img over-hidden position-relative">
                                    <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img3.jpg" alt="course-image01">

                                    <div class="pc-category z-index1 position-absolute">
                                        <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Softweare</span>
                                    </div><!-- /pc-category  -->
                                </div><!-- /p-course img -->
                                
                                <div class="pc-author-img z-index1 position-absolute">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img3.jpg" alt="">
                                </div><!-- /author-img -->
                            </div>

                            <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                <div class="popular-course-review d-flex align-items-center mb-1">
                                    <ul class="review-ratting mr-10">
                                        <li>
                                            <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                        </li>
                                    </ul><!-- /review-ratting -->
                                    <div class="p-c-review">
                                        <p class="mb-0">243 Review</p>
                                    </div><!-- /p-c-review -->
                                </div><!-- /popular-course-review -->

                                <div class="single-popular-course-content primary-border-bottom bg-white pb-6">
                                    <h3>
                                        <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                    </h3>
                                    <p class="admin mb-2">
                                        By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                    </p>
                                    <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                </div><!-- /course-content -->

                                <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                    <p class="pc-student mb-0">
                                        <span><i class="fal fa-user"></i></span>
                                        3584
                                    </p>
                                    <div class="pc-price">
                                        <span class="primary-color f-500 d-inline-block">$199</span>
                                    </div>
                                </div>
                            </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->

                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">

                                <div class="position-relative">
                                    <div class="p-course-img over-hidden position-relative z-index-1">
                                        <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img4.jpg" alt="course-image01">
    
                                        <div class="pc-category z-index1 position-absolute">
                                            <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Software</span>
                                        </div><!-- /pc-category  -->
                                    </div><!-- /p-course img -->
                                    
                                    <div class="pc-author-img z-index1 position-absolute">
                                        <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img1.jpg" alt="">
                                    </div><!-- /author-img -->
                                </div>

                                <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                    <div class="popular-course-review d-flex align-items-center mb-1">
                                        <ul class="review-ratting mr-10">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->
                                        <div class="p-c-review">
                                            <p class="mb-0">243 Review</p>
                                        </div><!-- /p-c-review -->
                                    </div><!-- /popular-course-review -->

                                    <div class="single-popular-course-content primary-border-bottom bg-white pb-6">
                                        <h3>
                                            <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                        </h3>
                                        <p class="admin mb-2">
                                            By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                        </p>
                                        <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                    </div><!-- /course-content -->

                                    <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                        <p class="pc-student mb-0">
                                            <span><i class="fal fa-user"></i></span>
                                            3584
                                        </p>
                                        <div class="pc-price">
                                            <span class="primary-color f-500 d-inline-block">$199</span>
                                        </div>
                                    </div>
                                </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->

                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">

                                <div class="position-relative">
                                    <div class="p-course-img over-hidden position-relative">
                                        <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img5.jpg" alt="course-image01">
    
                                        <div class="pc-category z-index1 position-absolute">
                                            <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Softweare</span>
                                        </div><!-- /pc-category  -->
                                    </div><!-- /p-course img -->
                                    
                                    <div class="pc-author-img z-index1 position-absolute">
                                        <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img1.jpg" alt="">
                                    </div><!-- /author-img -->
                                </div>

                                <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                    <div class="popular-course-review d-flex align-items-center mb-1">
                                        <ul class="review-ratting mr-10">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->
                                        <div class="p-c-review">
                                            <p class="mb-0">243 Review</p>
                                        </div><!-- /p-c-review -->
                                    </div><!-- /popular-course-review -->

                                    <div class="single-popular-course-content primary-border-bottom bg-white pb-6">
                                        <h3>
                                            <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                        </h3>
                                        <p class="admin mb-2">
                                            By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                        </p>
                                        <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                    </div><!-- /course-content -->

                                    <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                        <p class="pc-student mb-0">
                                            <span><i class="fal fa-user"></i></span>
                                            3584
                                        </p>
                                        <div class="pc-price">
                                            <span class="primary-color f-500 d-inline-block">$199</span>
                                        </div>
                                    </div>
                                </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->

                        <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                            <div class="single-popular-course zoom-img-hover">

                                <div class="position-relative">
                                    <div class="p-course-img over-hidden position-relative">
                                        <img class="w-100 img" src="{{ asset('/template/lms/main-files') }}/images/course/popular-course-img6.jpg" alt="course-image01">
    
                                        <div class="pc-category z-index1 position-absolute">
                                            <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">Softweare</span>
                                        </div><!-- /pc-category  -->
                                    </div><!-- /p-course img -->
                                    
                                    <div class="pc-author-img z-index1 position-absolute">
                                        <img src="{{ asset('/template/lms/main-files') }}/images/course/course-author-img3.jpg" alt="">
                                    </div><!-- /author-img -->
                                </div>

                                <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                    <div class="popular-course-review d-flex align-items-center mb-1">
                                        <ul class="review-ratting mr-10">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->
                                        <div class="p-c-review">
                                            <p class="mb-0">243 Review</p>
                                        </div><!-- /p-c-review -->
                                    </div><!-- /popular-course-review -->

                                    <div class="single-popular-course-content primary-border-bottom bg-white pb-6">
                                        <h3>
                                            <a href="course-details.html">Design for the web with Abobe Illustrator and photoshop</a>
                                        </h3>
                                        <p class="admin mb-2">
                                            By <span class="theme-color f-500 d-inline-block">Cristofer Neilson</span>
                                        </p>
                                        <p>At torem ipsum conse icing elit, sed do eiusmod tempor iur onre dol ...</p>
                                    </div><!-- /course-content -->

                                    <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                        <p class="pc-student mb-0">
                                            <span><i class="fal fa-user"></i></span>
                                            3584
                                        </p>
                                        <div class="pc-price">
                                            <span class="primary-color f-500 d-inline-block">$199</span>
                                        </div>
                                    </div>
                                </div><!-- /popular-course-content-wrapper -->

                            </div><!-- /single-course -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                </div><!-- /container -->

                <div class="hm4-pc-shape1 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-course-shape1.png" alt="">
                </div><!-- shape -->
                <div class="hm4-pc-shape2 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-course-shape2.png" alt="">
                </div><!-- shape -->
                <div class="hm4-pc-shape3 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-course-shape3.png" alt="">
                </div><!-- shape -->
                <div class="hm4-pc-shape4 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-course-shape4.png" alt="">
                </div><!-- shape -->
                <div class="hm4-pc-shape5 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-course-shape5.png" alt="">
                </div><!-- shape -->

            </div>
            <!-- popular-course-area-end -->


            <!-- ====== about-area-start=========================================== -->
            <div class="about-area home4 position-relative over-hidden pb-0">
                <div class="about-bg position-absolute h-100 w-100 bg-no-repeat bg-cover" data-background="{{ asset('/template/lms/main-files') }}/images/bg/home4-about-bg.png"></div>
                <div class="container">
                    <div class="row home4-about-wrapper pt-95 pb-165 align-items-end justify-content-center">

                        <div class="col-xl-5 col-lg-6  col-md-11  col-sm-12 col-12" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">
                            <div class="home4-about-img-wrapper position-relative pr-70">
                                <div class="home4-about-img-bg position-absolute z-index-1">
                                    <img class="border-0" src="{{ asset('/template/lms/main-files') }}/images/about/home4-about-dots.png" alt="">
                                </div>
                                <div class="hm4-about-img1 tilt position-absolute z-index-1">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/about/home4-about-img1.jpg" class="mr-3" alt="">
                                </div>
                                <div class="hm4-about-img2 tilt text-right position-relative">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/about/home4-about-img2.jpg" alt="">
                                </div>
                            </div>
                        </div><!-- /col -->
                        
                        <div class="col-xl-6 offset-xl-1 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-left" data-aos-duration="2000" data-aos-delay="150">
                            <div class="about-content home4-about-content pt-80 pb-90 title2 pl-0 pr-xl-5">
                                <span class="text-uppercase theme-color f-500 mb-2 d-block">Growup Your Skill</span>
                                <h2 class="mb-30">Learn Anything You Want Today</h2>
                                <p class="pb-10">Dunt ut labore et dolore ma gna aliquaim ad minim vul koreo laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate.</p>
                                <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim</p>
                                <div class="home4-btn1 transition5 mt-55">
                                    <a href="login.html" class="btn text-white text-uppercase f-500 transition5">Sign Up</a>
                                </div><!-- /btn -->
                            </div><!-- /about-content -->
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->

                <div class="hm4-about-shape1 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape1.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape2 position-absolute d-none d-lg-inline-block">
                <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape2.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape3 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape3.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape4 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape4.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape5 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape5.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape6 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape6.png" alt="">
                </div><!-- /hm4-about-shape -->
                <div class="hm4-about-shape7 position-absolute d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-about-shape7.png" alt="">
                </div><!-- /hm4-about-shape -->

            </div>
            <!-- about-area -end -->



            <!-- ====== home4-feature-area-start=========================================== -->
            <div class="home4-feature-area home4 home4-feature-margin-top position-relative over-hidden">

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-7 col-md-10 col-sm-12 col-12">
                            <div class="title text-center">
                                <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">We are awesome</span>
                                <h2 class="mb-30"><span class="f-700">World Class</span> Educatoin for <span class="f-700">Everyone</span></h2>
                                <p class="pb-0 mb-0">Nullam at elementum odque auctor dui. Donec non nunc sodales massa finibus impe tomaer majhe keu rdiet.</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="row home4-feature1 mt-100 align-items-center justify-content-center flex-column-reverse flex-lg-row">

                        <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                            <div class="home4-feature-content">
                                <div class="hm4-feature-icon mb-40">
                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon1.jpg" alt="">
                                </div>
                                <h3 class="mb-25 mt--20">Award winning course management</h3>
                                <p>Ampor incididunt ut labore et dolore magna aliqua. Ut enim ad minim Lorem ipsum dolor sit amet, consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore conse ctetur adipisicing elit, sed do eiusmod tempor.</p>
                            </div><!-- /home4-feature-content -->
                        </div><!-- /col -->

                        <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
                            <div class="home4-feature-img pl-90">
                                <img src="{{ asset('/template/lms/main-files') }}/images/feature/home4-feature-img1.png" alt="feature-image1">
                            </div><!-- /home4-feature-img -->
                        </div><!-- /col -->
                    </div><!-- /row home4-feature1 -->

                    <div class="row home4-feature2 mt-100 align-items-center justify-content-center">
                        <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1000">
                            <div class="home4-feature-img hm4-right-f-img mr-0 pr-90">
                                <img src="{{ asset('/template/lms/main-files') }}/images/feature/hm4-feature-img2.png" alt="feature-image2">
                            </div><!-- /home4-feature-img -->
                        </div><!-- /col -->

                        <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                            <div class="home4-feature-content">
                                <div class="hm4-feature-icon mb-40">
                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon2.jpg" alt="">
                                </div>
                                <h3 class="mb-25 mt--20">Learn anything from anywhere anytime</h3>
                                <p>Ampor incididunt ut labore et dolore magna aliqua. Ut enim ad minim Lorem ipsum dolor sit amet, consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore conse ctetur adipisicing elit, sed do eiusmod tempor.</p>
                            </div><!-- /home4-feature-content -->
                        </div><!-- /col -->
                    </div><!-- /row home4-feature1 -->

                    <div class="row home4-feature3 mt-100 align-items-center justify-content-center flex-column-reverse flex-lg-row">

                        <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                            <div class="home4-feature-content">
                                <div class="hm4-feature-icon mb-40">
                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon3.jpg" alt="">
                                </div>
                                <h3 class="mb-25 mt--20">Certification for solid developemnt of your career</h3>
                                <p>Ampor incididunt ut labore et dolore magna aliqua. Ut enim ad minim Lorem ipsum dolor sit amet, consectetur adipisicing elit sed do eiusmod tempor incididunt ut labore et dolore conse ctetur adipisicing elit, sed do eiusmod tempor.</p>
                            </div><!-- /home4-feature-content -->
                        </div><!-- /col -->

                        <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
                            <div class="home4-feature-img pl-90">
                                <img src="{{ asset('/template/lms/main-files') }}/images/feature/hm4-feature-img3.png" alt="feature-image3">
                            </div><!-- /home4-feature-img -->
                        </div><!-- /col -->
                    </div><!-- /row home4-feature1 -->
                </div><!-- /container -->

                <div class="hm4-feature-shape1 rounded-circle position- z-index-1 d-none d-lg-inline-block"></div><!-- /hm4-feature-shape -->
                <div class="hm4-feature-shape2 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-feature-shape1.png" alt="">
                </div><!-- /hm4-feature-shape -->

            </div>
            <!-- home4-feature-area -end -->



            <!-- ====== home4-facts-area-start=========================================== -->
            <div class="home4-facts-area home4-facts-bg position-relative over-hidden bg-no-repeat mx-auto mt-140 mb-170" data-background="{{ asset('/template/lms/main-files') }}/images/bg/home4-fact-bg.png">

                <div class="community-area position-relative mt-90 mb-150">
                    <div class="position-absolute community-person1 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img1.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person2 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img2.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person3 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img3.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person4 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img4.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person5 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img5.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person6 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img6.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person7 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img7.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person8 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img8.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person9 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img9.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person10 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img10.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person11 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img11.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img12.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person14 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img14.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person15 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img15.jpg" alt="">
                    </div>
                    <div class="position-absolute community-person16 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                        <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/fact/home4-fact-img16.jpg" alt="">
                    </div>

                    <div class="hm4-community-shape-circle1 position-absolute rounded-circle heartbeat2 d-none d-lg-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle2 position-absolute rounded-circle heartbeat2 d-none d-md-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle3 position-absolute rounded-circle heartbeat22 d-none d-md-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle4 position-absolute rounded-circle heartbeat2 d-none d-md-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle5 position-absolute rounded-circle heartbeat2 d-none d-lg-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle6 position-absolute rounded-circle heartbeat2 d-none d-md-inline-block"></div><!-- shape circle -->
                    <div class="hm4-community-shape-circle7 position-absolute rounded-circle heartbeat22 d-none d-md-inline-block"></div><!-- shape circle -->
                </div><!-- /community-area -->

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-7 col-md-10 col-sm-12 col-12">
                            <div class="title text-center">
                                <h2 class="mb-30">Join Over <span class="f-700">5 Million</span> Students</h2>
                                <p class="pb-30">Nullam at elementum odque auctor dui. Donec non nunc sodales massa finibus impe tomaer majhe keu rdiet.</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="row home4-fact-wrapper mt-50 justify-content-center">
                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                            <div class="home4-single-fact hm4-fact1 text-center mb-30 tilt">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="main-color f-500 d-inline-block counter">1068</span>
                                </div>
                                <h5 class="secondary-color mt-2 f-400">Online Courses</h5>
                            </div> <!-- /single-fact -->
                        </div><!-- /col -->

                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                            <div class="home4-single-fact hm4-fact2 text-center mb-30 tilt">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="main-color f-500 d-inline-block counter">225</span>
                                </div>
                                <h5 class="secondary-color mt-2 f-400">Total Instructor</h5>
                            </div> <!-- /single-fact -->
                        </div><!-- /col -->

                        <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                            <div class="home4-single-fact hm4-fact3 text-center mb-30 tilt">
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="main-color f-500 d-inline-block counter">500</span>
                                    <span class="per main-color d-inline-block f-700">K</span>
                                </div>
                                <h5 class="secondary-color mt-2 f-400">Students Worldwide</h5>
                            </div> <!-- /single-fact -->
                        </div><!-- /col -->


                    </div><!-- /row -->
                </div><!-- /container -->

                <div class="hm2-facts-shape1 position-absolute">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm2-fact-shape1.png" alt="">
                </div><!-- shape -->
                <div class="hm2-facts-shape2 position-absolute">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm2-fact-shape2.png" alt="">
                </div><!-- shape -->

            </div>
            <!-- home4-facts-area -end -->

                        
            <!-- ====== banner-area-start 
            =================================================== -->
            <div class="banner-area home4">
                <div class="home4-banner-bg primary-overlay bg-no-repeat bg-cover position-relative" data-background="{{ asset('/template/lms/main-files') }}/images/bg/home4-banner-bg-style.png">
                    <div class="container">
                        <div class="home4-banner-wrapper pt-170 pb-180 transition3">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-xl-10 col-lg-9 col-md-10 col-sm-12 col-12">
                                    <div class="banner-content title text-center">
                                        <h2 class="text-white mb-0">Don’t Waste Your Time. Take Admission in Larna Today and Start Learning Anything You Love from Anywhere!</h2>
                                        <div class="home4-banner-btn text-center mt-60">
                                            <div class="home4-btn2">
                                                <a href="contact.html" class="btn text-white f-500 text-uppercase">sign up</a>
                                            </div><!-- /my-btn -->
                                        </div><!-- /work-banner-content -->
                                    </div><!-- /work-banner-content -->
                                </div><!-- /col -->
                            </div><!-- /row -->
                        </div><!-- /banner-wrapper -->
                    </div><!-- /container -->
                </div><!-- home4-banner-bg -->
            </div>
            <!-- banner-area-end  -->


            <!-- ====== instructor-area-start=============================================== -->
            <div class="home4-instructor-area home4 position-relative z-index1 mt-175">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-lg-7 col-md-10 col-sm-12 col-12">
                            <div class="title text-center">
                                <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Our Instructors</span>
                                <h2 class="mb-30"><span class="f-700">Highly Skilled</span> in Real Life</h2>
                                <p class="pb-0 mb-0">At the Learna Education users can learn lots of things from real  hoyto kokno ar fera expert</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="home4-instructor-wrapper pt-80 pb-35">
                        <div class="row justify-content-center">
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 mt-55">
                                <div class="single-home4-instructor hm4-ins-margin-bottom position-relative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img1.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-bg1 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Bruce</span> Wayne</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 mt-55">
                                <div class="single-home4-instructor hm4-ins-margin-bottom position-relative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img2.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-bg2 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Diana</span> Prince</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 mt-55">
                                <div class="single-home4-instructor hm4-ins-margin-bottom position-relative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img3.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-bg3 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Selina</span> Kyle</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 mt-55">
                                <div class="single-home4-instructor hm4-ins-margin-bottom position-relative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img4.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-bg4 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Peter</span> Parker</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 home4-instructor-wrapper2 mt-55">
                                <div class="single-home4-instructor position-relaative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img5.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-content2 hm4-instructor-bg5 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Tony</span> Stark</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 home4-instructor-wrapper2 mt-55">
                                <div class="single-home4-instructor position-relaative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img6.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-content2 hm4-instructor-bg6 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Steve</span> Rogers</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 home4-instructor-wrapper2 mt-55">
                                <div class="single-home4-instructor position-relaative mb-25">
                                    <div class="home4-instructor-img position-absolute text-center z-index1">
                                        <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img7.jpg" alt="image-instructor01">
                                    </div>
                                    <div class="home4-instructor-content hm4-instructor-content2 hm4-instructor-bg7 transition5 text-center pl-25 pt-155 pb-25 pr-25">  
                                        <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">Clark</span> Kent</h4>
                                        <p class="mb-1 text-white">Photographer</p>
                                        <span class="text-white d-block">12 Course</span>
                                    </div><!-- /home4-instructor-info -->
                                </div><!-- /single-home4-instructor -->
                            </div><!-- /col -->
                        </div><!-- /row -->
                    </div>

                    <div class="row">
                        <div class="col-12 text-center">
                            <div class="btn-2 mb-md-1 mb-5 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                <a href="instructor-details.html" class="main-color d-inline-block position-relative f-500 text-uppercase">All Instructors</a>
                            </div><!-- /btn-2 -->
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->


                <div class="hm4-instructor-shape1 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-instructor-shape1.png" alt="">
                </div><!-- hm4-instructor-shape -->
                <div class="hm4-instructor-shape2 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-instructor-shape2.png" alt="">
                </div><!-- hm4-instructor-shape -->
                <div class="hm4-instructor-shape3 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-instructor-shape3.png" alt="">
                </div><!-- hm4-instructor-shape -->
                <div class="hm4-instructor-shape5 position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-instructor-shape5.png" alt="">
                </div><!-- hm4-instructor-shape -->
                <div class="hm4-instructor-shape4 heartbeat rounded-circle position-absolute z-index-1 d-none d-lg-inline-block"></div><!-- hm4-instructor-shape -->
            </div>
            <!-- home4-instructor-area-end  -->



            <!-- ====== testimonial-area-start=========================================== -->
            <div class="testimonial-area home4-testimonial-area home4-testimonial-margin-top home4 position-relative over-hidden">
                <div class="home4-testimonial-bg pb-150 bg-no-repeat bg-cover mx-auto" data-background="{{ asset('/template/lms/main-files') }}/images/bg/hm4-testimonial-dotted.png">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-xl-6 col-lg-7 col-md-10 col-sm-12 col-12">
                                <div class="title text-center">
                                    <h2 class="mb-30">What Our <span class="f-700">Studets</span> Say</h2>
                                    <p class="pb-30">Nullam at elementum odque auctor dui. Donec non nunc sodales massa finibus impe tomaer majhe keu rdiet.</p>
                                </div><!-- /title -->
                            </div><!-- /col -->
                        </div><!-- /row -->

                        <div class="testimonial-wrapper testimonial-wrapper4 pt-65">
                            <div class="row testimonial-active4"> 
                                <div class="col-xl-4 col-lg-4 col-md-6  col-sm-12 col-12">
                                    <div class="single-testimonial bg-white text-center pt-60 pb-60 pl-40 pr-40 mb-20 transition5">
                                        <div class="quit d-inline-block mb-22">
                                            <img src="{{ asset('/template/lms/main-files') }}/images/testimonial/quote-icon.png" alt="icon">
                                        </div><!-- /quit -->

                                        <h3 class="mb-12">High Quality Education</h3>
                                        <p>At the Training ExLorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incidid</p>

                                        <ul class="review-ratting mt-25">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->

                                        <div class="testi-info mt-30 d-flex align-items-center justify-content-center">
                                            <div class="d-flex">
                                                <div class="testi-avatar pr-20 rounded-circle">
                                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/testimonial/hm3-author-img2.jpg" alt="image">
                                                </div><!-- /testi-avatar -->
                                                <div class="avatar-info text-left">
                                                    <h6 class="f-500 text-uppercase mb-0">Thomas Anderson</h6>
                                                    <p class="mb-0">Web Developer</p>
                                                </div>
                                            </div><!-- /testi-info -->
                                        </div>
                                    </div><!-- /single-testimonial -->
                                </div><!-- /col -->

                                <div class="col-xl-4 col-lg-4 col-md-6  col-sm-12 col-12">
                                    <div class="single-testimonial bg-white text-center pt-60 pb-60 pl-40 pr-40 mb-20 transition5">
                                        <div class="quit d-inline-block mb-22">
                                            <img src="{{ asset('/template/lms/main-files') }}/images/testimonial/quote-icon.png" alt="icon">
                                        </div><!-- /quit -->

                                        <h3 class="mb-12">Very Helpful Service</h3>
                                        <p>At the Training ExLorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incidid</p>

                                        <ul class="review-ratting mt-25">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->

                                        <div class="testi-info mt-30 d-flex align-items-center justify-content-center">
                                            <div class="d-flex">
                                                <div class="testi-avatar pr-20 rounded-circle">
                                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/testimonial/hm3-author-img3.jpg" alt="image">
                                                </div><!-- /testi-avatar -->
                                                <div class="avatar-info text-left">
                                                    <h6 class="f-500 text-uppercase mb-0">Thomas Anderson</h6>
                                                    <p class="mb-0">Web Developer</p>
                                                </div>
                                            </div><!-- /testi-info -->
                                        </div>
                                    </div><!-- /single-testimonial -->
                                </div><!-- /col -->

                                <div class="col-xl-4 col-lg-4 col-md-6  col-sm-12 col-12">
                                    <div class="single-testimonial bg-white text-center pt-60 pb-60 pl-40 pr-40 mb-20 transition5">
                                        <div class="quit d-inline-block mb-22">
                                            <img src="{{ asset('/template/lms/main-files') }}/images/testimonial/quote-icon.png" alt="icon">
                                        </div><!-- /quit -->

                                        <h3 class="mb-12">High Quality Education</h3>
                                        <p>At the Training ExLorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incidid</p>

                                        <ul class="review-ratting mt-25">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->

                                        <div class="testi-info mt-30 d-flex align-items-center justify-content-center">
                                            <div class="d-flex">
                                                <div class="testi-avatar pr-20 rounded-circle">
                                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/testimonial/hm3-author-img2.jpg" alt="image">
                                                </div><!-- /testi-avatar -->
                                                <div class="avatar-info text-left">
                                                    <h6 class="f-500 text-uppercase mb-0">Thomas Anderson</h6>
                                                    <p class="mb-0">Web Developer</p>
                                                </div>
                                            </div><!-- /testi-info -->
                                        </div>
                                    </div><!-- /single-testimonial -->
                                </div><!-- /col -->

                                <div class="col-xl-4 col-lg-4 col-md-6  col-sm-12 col-12">
                                    <div class="single-testimonial bg-white text-center pt-60 pb-60 pl-40 pr-40 mb-20 transition5">
                                        <div class="quit d-inline-block mb-22">
                                            <img src="{{ asset('/template/lms/main-files') }}/images/testimonial/quote-icon.png" alt="icon">
                                        </div><!-- /quit -->

                                        <h3 class="mb-12">Very Helpful Service</h3>
                                        <p>At the Training ExLorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incidid</p>

                                        <ul class="review-ratting mt-25">
                                            <li>
                                                <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span>
                                            </li>
                                        </ul><!-- /review-ratting -->

                                        <div class="testi-info mt-30 d-flex align-items-center justify-content-center">
                                            <div class="d-flex">
                                                <div class="testi-avatar pr-20 rounded-circle">
                                                    <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/testimonial/hm3-author-img3.jpg" alt="image">
                                                </div><!-- /testi-avatar -->
                                                <div class="avatar-info text-left">
                                                    <h6 class="f-500 text-uppercase mb-0">Thomas Anderson</h6>
                                                    <p class="mb-0">Web Developer</p>
                                                </div>
                                            </div><!-- /testi-info -->
                                        </div>
                                    </div><!-- /single-testimonial -->
                                </div><!-- /col -->

                            </div><!-- /row -->
                        </div><!-- /testimonial-wrapper -->
                    </div><!-- /container -->
                </div><!-- /testimonial bg -->

                <div class="hm4-testimonial-shape-circle rounded-circle position-absolute heartbeat2 d-none d-lg-inline-block"></div>
            </div>
            <!-- testimonial-area -end -->




            <!-- ====== news-area-start
            ==================================================== -->
            <div class="news-area home4 position-relative over-hidden pt-170 pb-150 ">
                <div class="container">
                    <div class="row justify-content-md-between justify-content-center align-items-end">
                        <div class="col-xl-6 col-lg-6  col-md-7  col-sm-10 col-12">
                            <div class="title text-center text-md-left">
                                <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">News & Events</span>
                                <h2 class="mb-30">Our Latest <span class="f-700">Updates</span></h2>
                                <p class="mb-0">At the Learna Education users can learn lots of things from real  hoyto kokno ar fera expert</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                        <div class="col-xl-6 col-lg-6  col-md-5  col-sm-10 col-12 text-center text-md-right">
                            <div class="btn-2 mb-md-1 mb-5 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                <a href="course-details.html" class="main-color d-inline-block position-relative f-500 text-uppercase">View All Updates</a>
                            </div><!-- /btn-2 -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="row news-wrapper justify-content-center mt-115">

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                            <div class="single-news-wrapper position-relative transition5 zoom-img-hover over-hidden transition5 d-flex align-items-center mb-30">

                                <div class="home4-news-img w-100 position-relative transition5">
                                    <img class="img w-100" src="{{ asset('/template/lms/main-files') }}/images/news/home4-news-img1.jpg" alt="news-images01">
                                </div>

                                <div class="home4-news-content position-absolute transition5 z-index1 w-100 bottom-0 pl-35 pr-35 pb-35 pt-40">

                                    <span class="text-white text-uppercase f-500 d-block mb-12">Evnets</span>
                                    <h3 class="text-white mb-12">
                                        <a href="news-details.html">Design and develop ment for the web and internet using</a>
                                    </h3>

                                    <div class="home4-news-date">
                                        <span class="text-white d-block">15 June 2020</span>
                                    </div>

                                </div><!-- /single-news -->
                            </div><!-- /row -->
                        </div><!-- /col -->

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1500">
                            <div class="single-news-wrapper position-relative transition5 zoom-img-hover over-hidden transition5 d-flex align-items-center mb-30">

                                <div class="home4-news-img w-100 position-relative transition5">
                                    <img class="img w-100" src="{{ asset('/template/lms/main-files') }}/images/news/home4-news-img2.jpg" alt="news-images02">
                                </div>

                                <div class="home4-news-content position-absolute transition5 z-index1 w-100 bottom-0 pl-35 pr-35 pb-35 pt-40">

                                    <span class="text-white text-uppercase f-500 d-block mb-12">news</span>
                                    <h3 class="text-white mb-12">
                                        <a href="news-details.html">Design and develop ment for the web and internet using</a>
                                    </h3>

                                    <div class="home4-news-date">
                                        <span class="text-white d-block">15 June 2020</span>
                                    </div>

                                </div><!-- /single-news -->
                            </div><!-- /row -->
                        </div><!-- /col -->

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="1800">
                            <div class="single-news-wrapper position-relative transition5 zoom-img-hover over-hidden transition5 d-flex align-items-center mb-30">

                                <div class="home4-news-img w-100 position-relative transition5">
                                    <img class="img w-100" src="{{ asset('/template/lms/main-files') }}/images/news/home4-news-img3.jpg" alt="news-images03">
                                </div>

                                <div class="home4-news-content position-absolute transition5 z-index1 w-100 bottom-0 pl-35 pr-35 pb-35 pt-40">

                                    <span class="text-white text-uppercase f-500 d-block mb-12">story</span>
                                    <h3 class="text-white mb-12">
                                        <a href="news-details.html">Design and develop ment for the web and internet using</a>
                                    </h3>

                                    <div class="home4-news-date">
                                        <span class="text-white d-block">15 June 2020</span>
                                    </div>

                                </div><!-- /single-news -->
                            </div><!-- /row -->
                        </div><!-- /col -->

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2000">
                            <div class="single-news-wrapper position-relative transition5 zoom-img-hover over-hidden transition5 d-flex align-items-center mb-30">

                                <div class="home4-news-img w-100 position-relative transition5">
                                    <img class="img w-100" src="{{ asset('/template/lms/main-files') }}/images/news/home4-news-img4.jpg" alt="news-images04">
                                </div>

                                <div class="home4-news-content position-absolute transition5 z-index1 w-100 bottom-0 pl-35 pr-35 pb-35 pt-40">

                                    <span class="text-white text-uppercase f-500 d-block mb-12">Evnets</span>
                                    <h3 class="text-white mb-12">
                                        <a href="news-details.html">Design and develop ment for the web and internet using</a>
                                    </h3>

                                    <div class="home4-news-date">
                                        <span class="text-white d-block">15 June 2020</span>
                                    </div>

                                </div><!-- /single-news -->
                            </div><!-- /row -->
                        </div><!-- /col -->

                    </div><!-- /row -->
                </div><!-- /container -->
                <div class="hm4-news-shape position-absolute z-index-1 d-none d-lg-inline-block">
                    <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-news-shape1.png" alt="">
                </div>
            </div>
            <!-- news-area-end -->

        </main>

        <!-- ====== footer-area-start ============================================ -->
        <footer> 
            <div class="footer-area home4-footer-bg home2 pt-100 pb-60">

                <div class="brand-area over-hidden">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12  col-lg-12  col-md-12  col-sm-12 col-12">
                                <div class="row align-items-center justify-content-between">
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo1.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo2.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo3.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo4.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo5.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                    <div class="col-xl-2  col-lg-2  col-md-4  col-sm-4 col-4">
                                        <div class="single-brand mb-30 d-block">
                                            <img class="d-inline-block" src="{{ asset('/template/lms/main-files') }}/images/brand/brand-logo6.png" alt="image">
                                        </div>
                                    </div><!-- /col -->
                                </div><!-- /row -->
                            </div><!-- /col -->
                        </div><!-- /row -->
                    </div><!-- /container -->
                </div><!-- /brand-area  -->

                <div class="footer-top home4 pt-120 pb-70">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-4  col-lg-4  col-md-12  col-sm-12 col-12">
                                <div class="footer-widget f-about pb-30">
                                    
                                    <div class="f-logo text-left mb-35">
                                        <img src="{{ asset('/images/dr_logo.png') }}" alt="larna">
                                    </div><!-- /f-logo -->

                                    <p>Aexerc itation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in repr henderit in volu ptate velit esse cillum dolore </p>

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
                                                <a href="about.html" class="position-relative d-inline-block mb-1">All Courses</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-1">Instructors</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-2">Premium Plans</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-2">Blogs</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-2">Resourses</a>
                                            </li>
                                        </ul>
                                        <ul class="pl-65">
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-1">About Us</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-1">Careers</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-2">FAQ & Help</a>
                                            </li>
                                            <li>
                                                <a href="about.html" class="position-relative d-inline-block mb-2">Certificate</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!-- /col -->
                            <div class="col-xl-3  col-lg-3  col-md-5  col-sm-6 col-12 px-lg-0">
                                <div class="home4-footer-img">
                                    <img src="{{ asset('/template/lms/main-files') }}/images/footer/home4-footer-img.png" alt="footer-image">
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
                                            <a href="https://themeforest.net/user/ethemestudio/portfolio" class="c-theme main-color f-500">eThemeStudio</a>  ©  2023
                                        </p>
                                    </div>
                                </div><!-- /col -->
                                <div class="col-xl-6  col-lg-7  col-md-12  col-sm-12 col-12">
                                    <ul class="useful-link text-center text-lg-right mt-20">
                                        <li class="d-inline-block mb-20">
                                            <a href="about.html" class="secondary-color d-inline-block">Terms &amp; Condition</a>
                                        </li>
                                        <li class="d-inline-block pl-45 mb-20">
                                            <a href="about.html" class="secondary-color d-inline-block">Privacy</a>
                                        </li>
                                        <li class="d-inline-block pl-45 mb-20">
                                            <a href="about.html" class="secondary-color d-inline-block">Cookes</a>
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