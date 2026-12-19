@extends('lms.frontend.master')
@section('mcontent')

    <main>
        <!-- ======slider-area-start=========================================== -->
        <div class="slider-area home2 home4 over-hidden">
            <div class="single-slider slider-height4 d-flex align-items-center position-relative">
                <div class="home2-slider-bg position-absolute right-0 bg-no-repeat bg-cover z-index-1 d-none" data-background="{{ asset('/template/lms/main-files') }}/images/hero/home2-hero-img.jpg"></div><!-- home4 slider bg -->

                <div class="container">
                    <div class="row">

                        <div class="col-xl-5  col-lg-5  col-md-5  col-sm-12 col-12 d-flex align-items-center pr-lg-0">
                            <div class="slider-content slider-content">

                                <span class="theme-color text-uppercase f-500 d-block mb-6" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">Dreamile International</span>
                                <h1 class="mb-30 text-capitalize" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">Kunci Untuk <span class="f-700">Meraih</span> Masa <span class="f-700">Depan</span> Gemilang</h1>

                                <p data-aos="fade-right" data-aos-duration="2000">Wujudkan pengalaman belajar yang lebih mudah dan interaktif kapan saja dan di mana saja bersama Dreamile International</p>

                                <div class="home4-hero-bottom d-flex align-items-center justify-content-center justify-content-md-start pt-18">
                                    <div class="home4-btn1 transition5 mr-30">
                                        <a href="login.html" class="btn text-uppercase f-500 text-white transition5">Daftar</a>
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
                                <img src="{{ asset('/template/lms') }}/images/dreamile-hero.png" alt="">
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
                            <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Tentang Dreamile International</span>
                            <h2 class="mb-30"><span class="f-700">Membangun </span> Generasi Cerdas <span class="f-700">Kreatif</span> dan <span class="f-700">Berprestasi</span></h2>
                            <p class="pb-30">Dreamile International hadir sebagai platform pembelajaran digital yang mendukung proses pendidikan dan pengembangan potensi diri. Kami menghadirkan pengalaman belajar yang interaktif, akses materi pembelajaran, serta ruang kolaborasi antara dosen dan mahasiswa untuk menciptakan masa depan yang lebih baik.</p>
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
                                <h6 class="mb-22">Belajar Tanpa Batas</h6>
                                <p>Akses materi pembelajaran kapan saja, di mana saja. Pelajari berbagai materi perkuliahan dengan mudah melalui platform digital.</p>
                                <a href="#" class="pt-20 d-block text-uppercase primary-color f-500">Selanjutnya</a>
                            </div>
                        </div><!-- /single-service-content -->
                    </div><!-- /col -->

                    <div class="col-xl-4  col-lg-4  col-md-4  col-sm-12 col-12">
                        <div class="single-intro-content text-center white-bg transition5 mb-30 tilt">
                            <div class="intro-ser-icon d-inline-block text-center mb-40  transition5">
                                <img src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-intro-icon2.png" alt="icon2">
                            </div><!-- /intro ser-icon -->
                            <div class="intro-service-text">
                                <h6 class="mb-22">Pendidikan Berkualitas</h6>
                                <p>Dukung proses belajar mengajar yang lebih efektif melalui materi digital, video pembelajaran, tugas, dan evaluasi akademik.</p>
                                <a href="product-details.html" class="pt-20 d-block text-uppercase primary-color f-500">Selanjutnya</a>
                            </div>
                        </div><!-- /single-service-content -->
                    </div><!-- /col -->

                    <div class="col-xl-4  col-lg-4  col-md-4  col-sm-12 col-12">
                        <div class="single-intro-content text-center white-bg transition5 mb-30 tilt">
                            <div class="intro-ser-icon d-inline-block text-center mb-40  transition5">
                                <img src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-intro-icon3.png" alt="icon3">
                            </div><!-- /intro ser-icon -->
                            <div class="intro-service-text">
                                <h6 class="mb-22">Raih Prestasi Akademik</h6>
                                <p>Pantau perkembangan belajar, ikuti ujian, selesaikan tugas, dan raih pencapaian terbaik dalam perjalanan pendidikan Anda.</p>
                                <a href="product-details.html" class="pt-20 d-block text-uppercase primary-color f-500">Selanjutnya</a>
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
                                    <h2 class="mb-30">Jelajahi <span class="f-700">Kursus</span> Berdasarkan <span class="f-700">Kategori</span></h2>
                                    <p class="mb-0">Temukan berbagai bidang kursus sesuai minat dan kebutuhan Anda. Pilih kategori kursus untuk memperluas wawasan, meningkatkan kompetensi, dan mengembangkan potensi diri bersama Dreamile International.</p>
                                </div><!-- /title -->
                            </div><!-- /col -->
                        </div><!-- /row -->


                        <div class="row course-category mt-105 grid">

                            @php
                            // Urutan class mengikuti desain template asli
                            $bgOrder = [1, 2, 3, 4, 5, 6, 8, 7];
                            @endphp

                            @forelse($courseCategories as $category)

                            @php
                            $bgNumber = $bgOrder[$loop->index % count($bgOrder)];

                            $image = $category->image
                            ? asset('storage/' . $category->image)
                            : asset('/template/lms/main-files/images/course/home4-course-category-img1.jpg');
                            @endphp

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12 grid-item"
                                data-aos="fade-up"
                                data-aos-duration="{{ 1000 + (($loop->index % 3) * 200) }}">

                                <div class="hm4-single-course-category hm4-s-course-cat-bg{{ $bgNumber }} position-relative over-hidden mb-30">

                                    <div class="single-img">
                                        <img class="w-100"
                                            src="{{ $image }}"
                                            alt="{{ $category->name }}">
                                    </div>

                                    <div class="hm4-course-category-content position-absolute left-0 bottom-0 pb-20 pt-10 pl-30 pr-30 z-index1 transition5">

                                        <h3>
                                            <a class="text-white text-uppercase"
                                                href="{{ url('/lms/mahasiswa/courses?category=' . $category->slug) }}">
                                                {{ $category->name }}
                                            </a>
                                        </h3>

                                        <span class="text-white mb-2 d-block text-uppercase">
                                            {{ $category->courses->count() ?? 0 }} KURSUS
                                        </span>

                                    </div>

                                </div>

                            </div>

                            @empty

                            <div class="col-12 text-center">
                                <p>Belum ada kategori kursus tersedia.</p>
                            </div>

                            @endforelse

                        </div>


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
                            <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Mulai Perjalanan Belajarmu Hari Ini</span>
                            <h2 class="mb-30">Temukan

                                <span class="f-700">Berbagai Program Pembelajaran</span> Terbaru
                            </h2>
                            <p class="mb-0">Tingkatkan pengetahuan, kembangkan keterampilan, dan raih potensi terbaikmu bersama Dreamile International. Pelajari berbagai bidang ilmu melalui materi berkualitas dan bimbingan dari dosen serta para praktisi berpengalaman.</p>
                        </div><!-- /title -->
                    </div><!-- /col -->
                    <div class="col-xl-6 col-lg-5  col-md-3  col-sm-10 col-12 text-center text-md-right mt-25">
                        <div class="btn-2 mb-md-1 mb-5 mt--20 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                            <a href="{{ url('/lms/mahasiswa/courses') }}" class="main-color d-inline-block position-relative f-500 text-uppercase">Lihat Semua Kursus</a>
                        </div><!-- /btn-2 -->
                    </div><!-- /col -->
                </div><!-- /row -->

                <div class="home3-popular-course mt-110 mb-40 row justify-content-center">

                    @foreach($courses as $course)
                    <div class="col-xl-4 col-lg-4  col-md-6 col-sm-12 col-12">
                        <div class="single-popular-course zoom-img-hover">

                            <div class="position-relative">
                                <div class="p-course-img over-hidden position-relative">
                                    <img class="w-100 img" src="{{ asset('storage') }}/{{ $course->thumbnail }}" alt="course-image01">

                                    <div class="pc-category z-index1 position-absolute">
                                        <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">{{ optional($course->category)->name ?? '' }}</span>
                                    </div><!-- /pc-category  -->
                                </div><!-- /p-course img -->
                                <div class="pc-author-img z-index1 position-absolute">
                                    @if(!empty(optional($course->teacher)->photo_profile))
                                    <img
                                        src="{{ asset('storage/' . $course->teacher->photo_profile) }}"
                                        alt="{{ $course->teacher->name }}"
                                        width="60"
                                        height="60"
                                        style="width:60px; height:60px; object-fit:cover; border-radius:50%;">
                                    @else
                                    <img
                                        src="{{ asset('/template/lms/main-files/images/course/course-author-img1.jpg') }}"
                                        alt="Course Author"
                                        width="60"
                                        height="60"
                                        style="width:60px; height:60px; object-fit:cover; border-radius:50%;">
                                    @endif
                                </div>
                            </div>

                            <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">
                                <div class="popular-course-review d-flex align-items-center mb-1">
                                    <ul class="review-ratting mr-10">
                                        <li>
                                            <span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span><span><i class="fa fa-star"></i></span> <span><i class="fa fa-star"></i></span>
                                        </li>
                                    </ul><!-- /review-ratting -->
                                    <div class="p-c-review">
                                        <p class="mb-0">- Review</p>
                                    </div><!-- /p-c-review -->
                                </div><!-- /popular-course-review -->

                                <div class="single-popular-course-content primary-border-bottom pb-6">
                                    <h3>
                                        <a href="{{ route('lms.mahasiswa.courses.show', $course->slug) }}">{{ $course->title ?? '' }}</a>
                                    </h3>
                                    <p class="admin mb-2">
                                        By <span class="theme-color f-500 d-inline-block">{{ optional($course->teacher)->name ?? '' }}</span>
                                    </p>
                                    <p>{{ Str::limit($course->description, 100, ' ...') }}</p>
                                </div><!-- /course-content -->

                                <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">
                                    <p class="pc-student mb-0">
                                        <span><i class="fal fa-user"></i></span>
                                        -
                                    </p>
                                    <div class="pc-price text-end">
                                        @if($course->discount_price !== null && $course->discount_price < $course->price)
                                            <div class="course-old-price">
                                                Rp {{ number_format($course->price, 0, ',', '.') }}
                                            </div>

                                            <div class="course-final-price">
                                                Rp {{ number_format($course->discount_price, 0, ',', '.') }}
                                            </div>
                                            @else
                                            <div class="course-final-price">
                                                Rp {{ number_format($course->price, 0, ',', '.') }}
                                            </div>
                                            @endif
                                    </div>
                                </div>
                            </div><!-- /popular-course-content-wrapper -->

                        </div><!-- /single-course -->
                    </div><!-- /col -->

                    @endforeach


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
                                <img src="{{ asset('storage/lms/homepage/growup1.webp') }}" class="mr-3" alt="">
                            </div>
                            <div class="hm4-about-img2 tilt text-right position-relative">
                                <img src="{{ asset('storage/lms/homepage/growup2.webp') }}" class="mr-3" alt="">
                            </div>
                        </div>
                    </div><!-- /col -->

                    <div class="col-xl-6 offset-xl-1 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-left" data-aos-duration="2000" data-aos-delay="150">
                        <div class="about-content home4-about-content pt-80 pb-90 title2 pl-0 pr-xl-5">
                            <span class="text-uppercase theme-color f-500 mb-2 d-block">Tingkatkan Kualitas Dirimu</span>
                            <h2 class="mb-30">Belajar, Berkembang, dan Raih Masa Depan yang Lebih Baik</h2>
                            <p class="pb-10">Temukan berbagai program pembelajaran yang dirancang untuk meningkatkan pengetahuan, keterampilan, dan kompetensi Anda. Belajar dari para pengajar berpengalaman melalui materi interaktif dan pembelajaran yang fleksibel, kapan saja dan di mana saja.

                                Dreamile International hadir sebagai ruang belajar dan pengembangan diri untuk membantu Anda meraih potensi terbaik dan mempersiapkan masa depan yang lebih gemilang.</p>
                            <div class="home4-btn1 transition5 mt-55">
                                <a href="login.html" class="btn text-white text-uppercase f-500 transition5">Daftar</a>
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
                            <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Mengapa Memilih Kami</span>
                            <h2 class="mb-30"><span class="f-700">Wujudkan Potensi</span> Terbaik <span class="f-700">Bersama Dreamile International</span></h2>
                            <p class="pb-0 mb-0">Dreamile menghadirkan pengalaman belajar yang berkualitas melalui program pembelajaran terarah, materi yang relevan, dan pengajar berpengalaman. Kami berkomitmen membantu setiap peserta meningkatkan pengetahuan, mengembangkan keterampilan, serta mempersiapkan diri untuk meraih masa depan yang lebih baik.</p>
                        </div><!-- /title -->
                    </div><!-- /col -->
                </div><!-- /row -->

                <div class="row home4-feature1 mt-100 align-items-center justify-content-center flex-column-reverse flex-lg-row">

                    <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                        <div class="home4-feature-content">
                            <div class="hm4-feature-icon mb-40">
                                <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon1.jpg" alt="">
                            </div>
                            <h3 class="mb-25 mt--20">Program Pembelajaran Berkualitas</h3>
                            <p>Nikmati pengalaman belajar yang dirancang secara terarah dan berkualitas. Dreamile Circle menghadirkan materi pembelajaran yang relevan, metode belajar interaktif, serta bimbingan dari pengajar berpengalaman untuk membantu Anda meningkatkan pengetahuan dan keterampilan.</p>
                        </div><!-- /home4-feature-content -->
                    </div><!-- /col -->

                    <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
                        <div class="home4-feature-img pl-90">
                            <img src="{{ asset('storage/lms/homepage/why1.png') }}" alt="feature-image1">
                        </div><!-- /home4-feature-img -->
                    </div><!-- /col -->
                </div><!-- /row home4-feature1 -->

                <div class="row home4-feature2 mt-100 align-items-center justify-content-center">
                    <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1000">
                        <div class="home4-feature-img hm4-right-f-img mr-0 pr-90">
                            <img src="{{ asset('storage/lms/homepage/why2.png') }}" alt="feature-image2">
                        </div><!-- /home4-feature-img -->
                    </div><!-- /col -->

                    <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                        <div class="home4-feature-content">
                            <div class="hm4-feature-icon mb-40">
                                <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon2.jpg" alt="">
                            </div>
                            <h3 class="mb-25 mt--20">Belajar Tanpa Batas, Kapan Saja dan Di Mana Saja</h3>
                            <p>Dreamile Circle memberikan kemudahan bagi Anda untuk mengakses berbagai materi pembelajaran secara fleksibel. Kembangkan pengetahuan dan keterampilan melalui pembelajaran online yang dapat diikuti kapan saja dan dari mana saja. Dengan materi berkualitas dan bimbingan pengajar berpengalaman, perjalanan belajar Anda menjadi lebih mudah, efektif, dan menyenangkan.</p>
                        </div><!-- /home4-feature-content -->
                    </div><!-- /col -->
                </div><!-- /row home4-feature1 -->

                <div class="row home4-feature3 mt-100 align-items-center justify-content-center flex-column-reverse flex-lg-row">

                    <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12 pr-lg-0">
                        <div class="home4-feature-content">
                            <div class="hm4-feature-icon mb-40">
                                <img class="rounded-circle" src="{{ asset('/template/lms/main-files') }}/images/icon/hm4-feature-icon3.jpg" alt="">
                            </div>
                            <h3 class="mb-25 mt--20">Sertifikasi untuk Mendukung Karier Profesional</h3>
                            <p>Tingkatkan nilai dan daya saing Anda melalui program pembelajaran yang dilengkapi sertifikat sebagai bukti pencapaian kompetensi. Dreamile Circle membantu Anda mengembangkan keahlian, memperluas peluang karier, dan membangun kepercayaan diri untuk menghadapi tantangan dunia profesional.</p>
                        </div><!-- /home4-feature-content -->
                    </div><!-- /col -->

                    <div class="col-xl-6 col-lg-6  col-md-9  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
                        <div class="home4-feature-img pl-90">
                            <img src="{{ asset('storage/lms/homepage/why3.png') }}" alt="feature-image3">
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
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu1.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person2 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu2.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person3 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu3.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person4 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu4.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person5 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu5.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person6 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu6.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person7 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu7.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person8 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu8.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person9 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu9.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person10 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu10.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person11 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu11.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person12 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu12.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person14 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu14.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person15 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu15.jpg') }}" alt="">
                </div>
                <div class="position-absolute community-person16 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2500">
                    <img class="rounded-circle" src="{{ asset('storage/lms/homepage/stu16.jpg') }}" alt="">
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
                            <h2 class="mb-30">Bergabunglah Bersama <span class="f-700">5 Jutaan</span> Peserta Dreamile</h2>
                            <p class="pb-30">Jadilah bagian dari komunitas pembelajar Dreamile Circle. Tingkatkan pengetahuan, kembangkan keterampilan, dan raih peluang baru melalui berbagai program pembelajaran berkualitas yang dirancang untuk mendukung kesuksesan masa depan Anda.</p>
                        </div><!-- /title -->
                    </div><!-- /col -->
                </div><!-- /row -->

                <div class="row home4-fact-wrapper mt-50 justify-content-center">
                    <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                        <div class="home4-single-fact hm4-fact1 text-center mb-30 tilt">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="main-color f-500 d-inline-block counter">1068</span>
                            </div>
                            <h5 class="secondary-color mt-2 f-400">Kursus Online</h5>
                        </div> <!-- /single-fact -->
                    </div><!-- /col -->

                    <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                        <div class="home4-single-fact hm4-fact2 text-center mb-30 tilt">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="main-color f-500 d-inline-block counter">225</span>
                            </div>
                            <h5 class="secondary-color mt-2 f-400">Pengajar</h5>
                        </div> <!-- /single-fact -->
                    </div><!-- /col -->

                    <div class="col-xl-4  col-lg-4  col-md-4  col-sm-4 col-12 justify-content-center">
                        <div class="home4-single-fact hm4-fact3 text-center mb-30 tilt">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="main-color f-500 d-inline-block counter">500</span>
                                <span class="per main-color d-inline-block f-700">K</span>
                            </div>
                            <h5 class="secondary-color mt-2 f-400">Siswa</h5>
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
                                    <h2 class="text-white mb-0">Jangan Tunda Kesempatan untuk Berkembang! Bergabunglah bersama Dreamile International hari ini dan mulailah perjalanan belajar Anda.</h2>
                                    <div class="home4-banner-btn text-center mt-60">
                                        <div class="home4-btn2">
                                            <a href="contact.html" class="btn text-white f-500 text-uppercase">Daftar</a>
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
                            <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Instruktur Kami</span>
                            <h2 class="mb-30"><span class="f-700">Dibimbing oleh Pengajar </span> Berpengalaman dan Profesional</h2>
                            <p class="pb-0 mb-0">Belajar bersama para pengajar Dreamile Circle yang memiliki keahlian, pengalaman, dan kompetensi di bidangnya masing-masing. Dapatkan wawasan praktis, pengetahuan yang relevan, serta bimbingan berkualitas untuk membantu Anda mengembangkan potensi dan mencapai tujuan karier.</p>
                        </div><!-- /title -->
                    </div><!-- /col -->
                </div><!-- /row -->

                <div class="home4-instructor-wrapper pt-80 pb-35">
                    <div class="row justify-content-center">
                        @foreach($teachers as $teacher)
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-9 mt-55">
                            <div class="single-home4-instructor hm4-ins-margin-bottom position-relative mb-25">
                                <div class="home4-instructor-img position-absolute text-center z-index1">
                                    <!-- <img class="rounded-circle transition5" src="{{ asset('/template/lms/main-files') }}/images/instructor/instructor-img1.jpg" alt="image-instructor01"> -->

                                    <img class="rounded-circle transition5" src="{{ asset('storage') }}/{{ $teacher->photo_profile }}" alt="image-instructor01">
                                </div>
                                <div class="home4-instructor-content hm4-instructor-bg1 transition5 text-center pl-25 pt-155 pb-25 pr-25">
                                    <h4 class="f-500 text-white text-uppercase mb-1"><span class="f-700 d-inline-block">{{ $teacher->name ?? '' }}</span></h4>
                                    <p class="mb-1 text-white">{{ $teacher->specialization ?? '' }}</p>
                                    <span class="text-white d-block">{{ $teacher->courses->count() ?? 0 }} Course</span>
                                </div><!-- /home4-instructor-info -->
                            </div><!-- /single-home4-instructor -->
                        </div><!-- /col -->

                        @endforeach
                    </div><!-- /row -->
                </div>

                <div class="row">
                    <div class="col-12 text-center">
                        <div class="btn-2 mb-md-1 mb-5 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                            <a href="instructor-details.html" class="main-color d-inline-block position-relative f-500 text-uppercase">Semua Instruktur</a>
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
                                <h2 class="mb-30">Apa Kata Mereka tentang <span class="f-700">Dreamile </span></h2>
                                <p class="pb-30">Simak pengalaman dan cerita inspiratif dari para peserta yang telah mengikuti program pembelajaran Dreamile Circle. Setiap perjalanan adalah bukti semangat untuk terus belajar, mengembangkan kemampuan, dan meraih masa depan yang lebih baik.</p>
                            </div><!-- /title -->
                        </div><!-- /col -->
                    </div><!-- /row -->

                    <div class="testimonial-wrapper testimonial-wrapper4 pt-65">
                        <div class="row testimonial-active4">

                            @php
                            $testimoni = ['1','2', '3', '4', '5', '6'];
                            @endphp

                            @foreach($testimoni as $ts)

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
                            @endforeach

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
                            <span class="sub-title theme-color f-500 text-uppercase d-block mb-15">Berita & Kegiatan</span>
                            <h2 class="mb-30">Informasi dan Aktivitas Terbaru <span class="f-700">Dreamile</span></h2>
                            <p class="mb-0">Ikuti berbagai informasi terbaru seputar dunia pendidikan, kegiatan pembelajaran, program pengembangan keterampilan, serta berbagai aktivitas menarik di Dreamile International.</p>
                        </div><!-- /title -->
                    </div><!-- /col -->
                    <div class="col-xl-6 col-lg-6  col-md-5  col-sm-10 col-12 text-center text-md-right">
                        <div class="btn-2 mb-md-1 mb-5 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                            <a href="{{ url('/lms/mahasiswa/berita') }}" class="main-color d-inline-block position-relative f-500 text-uppercase">Lihat Semua Berita</a>
                        </div><!-- /btn-2 -->
                    </div><!-- /col -->
                </div><!-- /row -->

                <div class="row news-wrapper justify-content-center mt-115">

                    @foreach($recentNews as $news)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 aos-init aos-animate"
                        data-aos="fade-up" data-aos-duration="1000">

                        <div class="single-news-wrapper position-relative transition5 zoom-img-hover over-hidden transition5 d-flex align-items-center mb-30">

                            {{-- GAMBAR THUMBNAIL --}}
                            <div class="home4-news-img w-100 position-relative transition5">
                                <img
                                    class="img w-100"
                                    src="{{ $news->thumbnail_image
                        ? asset('storage/' . $news->thumbnail_image)
                        : asset('/template/lms/main-files/images/news/home4-news-img1.jpg') }}"
                                    alt="{{ $news->title }}"
                                    loading="lazy">
                            </div>

                            {{-- KONTEN BERITA --}}
                            <div class="home4-news-content position-absolute transition5 z-index1 w-100 bottom-0 pl-35 pr-35 pb-35 pt-40">

                                <span class="text-white text-uppercase f-500 d-block mb-12">
                                    {{ $news->category }}
                                </span>

                                <h3 class="text-white mb-12">
                                    <a href="{{ url('/lms/mahasiswa/berita/'.$news->slug) }}">
                                        {{ \Illuminate\Support\Str::limit($news->title, 40, '...') }}
                                    </a>
                                </h3>

                                <div class="home4-news-date">
                                    <span class="text-white d-block">
                                        {{ $news->published_at
                            ? \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y')
                            : '' }}
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>
                    @endforeach

                </div><!-- /row -->
            </div><!-- /container -->
            <div class="hm4-news-shape position-absolute z-index-1 d-none d-lg-inline-block">
                <img src="{{ asset('/template/lms/main-files') }}/images/shape/hm4-news-shape1.png" alt="">
            </div>
        </div>
        <!-- news-area-end -->

    </main>

@endsection
