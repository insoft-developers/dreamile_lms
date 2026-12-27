@extends('lms.frontend.master')
@section('mcontent')

<main>



    <!-- ====== about-area-start=========================================== -->
    <div class="about-page2-area pt-150 pb-70 position-relative over-hidden">
        <div class="container">
            <div class="row justify-content-center flex-column-reverse flex-lg-row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-left" data-aos-duration="2000" data-aos-delay="150">
                    <div class="about-page-content title2 pb-20">
                        <h2 class="mb-25">Tentang Dreamile International</h2>
                        <p class="mb-40">Dreamile Internatonal adalah institusi pendidikan yang berkomitmen menghadirkan pembelajaran berkualitas dan inovatif.
                            Kami percaya bahwa setiap individu memiliki potensi untuk berkembang dan meraih masa depan yang lebih baik.
                            Melalui metode pembelajaran modern, kami mendorong kreativitas, keterampilan, dan pengembangan karakter.
                            Dengan dukungan teknologi digital, pengalaman belajar menjadi lebih fleksibel, interaktif, dan mudah diakses.
                            Kami membangun lingkungan pendidikan yang inspiratif, kolaboratif, dan berorientasi pada masa depan.
                            Dreamile International, membentuk generasi unggul yang siap bersaing dan berkontribusi di tingkat global.</p>
                            @if(!Auth::guard('student')->check())
                        <div class="my-btn full-btn transition5 d-block">
                            <a href="#" class="btn theme-bg transition5">Daftar Sekarang</a>
                        </div><!-- /btn -->
                        @endif
                    </div><!-- /about-content -->
                </div><!-- /col -->

                <div class="col-xl-5 offset-xl-1 col-lg-5 offset-lg-0 col-md-8 offset-md-1  col-sm-10 col-10" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="150">
                    <div class="about-page-img-wrapper position-relative">
                        <div class="about-page2-img1 tilt z-index-1">
                            <img class="w-100 mr-3" src="{{ asset('/template/lms') }}/images/dri1.webp" alt="">
                        </div>
                        <div class="about-page2-img2 tilt text-right position-absolute">
                            <img style="width: 210px;height:210px;object-fit: cover;" src="{{ asset('/template/lms') }}/images/dri2.webp" alt="">
                        </div>
                    </div>
                </div><!-- /col -->

            </div><!-- /row -->
        </div><!-- /container -->

    </div>
    <!-- about-area -end -->


    <!-- ====== facts-area-start=========================================== -->
    <div class="facts-area about-page-fact position-relative over-hidden">
        <div class="about-page2-fact-bg position-absolute w-100 h-100 z-index-1 "></div>
        <div class="container about-page-fact-wrapper pt-60 pb-120">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9 col-md-10 col-sm-12 col-12">
                    <div class="title text-center mb-50">
                        <h2 class="text-white mb-30"><span class="f-700">10+ Tahun</span> Pengalaman dalam bidang <span class="f-700">Pendidikan</span> dan <span class="f-700">Mengajar</span></h2>

                    </div><!-- /title -->
                </div><!-- /col -->
            </div><!-- /row -->

            <div class="row justify-content-center">
                <div class="col-xl-3  col-lg-3  col-md-6  col-sm-6 col-12 justify-content-center">
                    <div class="home3-single-fact text-center mb-40 tilt">
                        <div class="fact-icon mb-25">
                            <img src="{{ asset('/template/lms/main-files') }}/images/icon/about-fact-icon1.png" alt="">
                        </div><!-- /fact-icon -->
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="text-white f-500 d-inline-block counter">1000</span>
                            <span class="per text-white d-inline-block f-700">+</span>
                        </div>
                        <p class="text-white text-center mb-0">Kursus Online</p>
                    </div> <!-- /single-fact -->
                </div><!-- /col -->

                <div class="col-xl-3  col-lg-3  col-md-6  col-sm-6 col-12 ">
                    <div class="home3-single-fact text-center tilt">
                        <div class="fact-icon mb-25">
                            <img src="{{ asset('/template/lms/main-files') }}/images/icon/about-fact-icon3.png" alt="">
                        </div><!-- /fact-icon -->
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="text-white f-500 d-inline-block counter">50000</span>
                            <span class="per text-white d-inline-block f-700">+</span>
                        </div>
                        <p class="text-white text-center mb-0">Mahasiswa</p>
                    </div> <!-- /single-fact -->
                </div><!-- /col -->

                <div class="col-xl-3  col-lg-3  col-md-6  col-sm-6 col-12">
                    <div class="home3-single-fact text-center tilt">
                        <div class="fact-icon mb-25">
                            <img src="{{ asset('/template/lms/main-files') }}/images/icon/about-fact-icon1.png" alt="">
                        </div><!-- /fact-icon -->
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="text-white f-500 d-inline-block counter">350</span>
                            <span class="per text-white d-inline-block f-700">+</span>
                        </div>
                        <p class="text-white text-center mb-0">Pengajar Ahli</p>
                    </div> <!-- /single-fact -->
                </div><!-- /col -->

                <div class="col-xl-3  col-lg-3  col-md-6  col-sm-6 col-12 ">
                    <div class="home3-single-fact text-center tilt">
                        <div class="fact-icon mb-25">
                            <img src="{{ asset('/template/lms/main-files') }}/images/icon/about-fact-icon4.png" alt="">
                        </div><!-- /fact-icon -->
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="text-white f-500 d-inline-block counter">10000</span>
                            <span class="per text-white d-inline-block f-700">+</span>
                        </div>
                        <p class="text-white text-center mb-0">Jam Konten</p>
                    </div> <!-- /single-fact -->
                </div><!-- /col -->
            </div><!-- /row -->
        </div><!-- /container -->
    </div>
    <!-- facts-area -end -->



    <!-- ====== about-feature-area-start=========================================== -->
    <div class="about-feature-area position-relative over-hidden pt-190">

        <div class="container">

            <div class="row about-feature1 mb-175 align-items-center justify-content-center">
                <div class="col-xl-5 col-lg-5  col-md-8  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-feature-img-wrapper text-center position-relative">
                        <div class="about-feature-img position-relative d-inline-block pl-25">
                            <img class="rounded-circle" src="{{ asset('/template/lms') }}/images/visi.png" alt="feature-image1">

                            <div class="about-feature-img-shape2 position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/about-page/about-feature-img-shape2.png" alt="">
                            </div><!-- /img-shape2 -->
                            <div class="about-feature-img-shape1 position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/about-page/about-feature-img-shape1.png" alt="">
                            </div><!-- /img-shape1 -->
                            <div class="about-feature-dotted position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-dotted.png" alt="">
                            </div>
                        </div><!-- /about-feature-img -->

                        <div class="about-feature-shape1 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape1.png" alt="">
                        </div><!-- /about-feature-shape -->
                        <div class="about-feature-shape2 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape2.png" alt="">
                        </div><!-- /about-feature-shape -->
                        <div class="about-feature-shape3 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape3.png" alt="">
                        </div><!-- /about-feature-shape -->
                    </div><!-- /about-feature-img-wrapper -->
                </div><!-- /col -->

                <div class="col-xl-6 offset-xl-1 col-lg-7 col-md-12 col-sm-12 col-12">
                    <div class="about-feature-content title2">
                        <span class="primary-color d-block f-500 mb-6 text-uppercase">Visi Kami</span>
                        <h3 class="mb-30">Menjadikan Indonesia Sebagai Pusat Pendidikan Hospitality Dunia</h3>

                    </div><!-- /home4-feature-content -->
                </div><!-- /col -->
            </div><!-- /row about-feature1 -->

            <div class="row about-feature2 align-items-center justify-content-center flex-column-reverse flex-lg-row">

                <div class="col-xl-6 col-lg-7 col-md-12 col-sm-12 col-12">
                    <div class="about-feature-content afc-left title2">
                        <span class="primary-color d-block f-500 mb-6 text-uppercase">Misi Kami</span>

                        <p class="mb-20">Memberikan pendidikan hospitality bertaraf internasional yang berkualitas tinggi, mencetak lulusan yang kompeten dan siap bersaing di industri perhotelan global, serta berkontribusi pada pengembangan pariwisata Indonesia</p>
                        <p>Menjadi pusat unggulan dalam pengembangan kurikulum dan metode pembelajaran hospitality yang inovatif, serta membekali mahasiswa dengan keterampilan praktis yang dibutuhkan oleh industri
                        </p>
                        <p>Menjembatani kesenjangan antara dunia pendidikan dan industri perhotelan, serta menciptakan lulusan yang siap bekerja dan memberikan nilai tambah bagi perusahaan</p>
                        <p>Membangun jaringan kerjasama yang kuat dengan industri perhotelan nasional dan internasional untuk mendukung pengembangan karir lulusan</p>
                        <p>Melestarikan dan mempromosikan budaya Indonesia melalui pendidikan hospitality, serta berkontribusi pada pembangunan ekonomi yang berkelanjutan

</p>

                    </div><!-- /home4-feature-content -->
                </div><!-- /col -->

                <div class="col-xl-5 offset-xl-1 col-lg-5  col-md-8  col-sm-12 col-12 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-feature-img-wrapper text-center position-relative text-right">
                        <div class="about-feature-img position-relative d-inline-block pr-25">
                            <img class="rounded-circle" src="{{ asset('/template/lms') }}/images/misi.png" alt="feature-image1">

                            <div class="about-feature-img-shape2 position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/about-page/about-feature-img-shape2.png" alt="">
                            </div><!-- /img-shape2 -->
                            <div class="about-feature-img-shape1 position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/about-page/about-feature-img-shape1.png" alt="">
                            </div><!-- /img-shape1 -->
                            <div class="about-feature2-dotted position-absolute z-index-1">
                                <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-dotted.png" alt="">
                            </div>
                        </div><!-- /about-feature-img -->

                        <div class="about-feature-shape4 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape4.png" alt="">
                        </div><!-- /about-feature-shape -->
                        <div class="about-feature-shape5 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape5.png" alt="">
                        </div><!-- /about-feature-shape -->
                        <div class="about-feature-shape6 position-absolute z-index-1 d-none d-md-inline-block">
                            <img src="{{ asset('/template/lms/main-files') }}/images/shape/about-feature-shape2.png" alt="">
                        </div><!-- /about-feature-shape -->
                    </div><!-- /about-feature-img-wrapper -->
                </div><!-- /col -->
            </div><!-- /row about-feature2 -->

        </div><!-- /container -->

    </div>
    <!-- about-feature-area -end -->





</main>
@endsection