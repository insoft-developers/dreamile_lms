@extends('lms.frontend.master')
@section('mcontent')


<main>


<!-- ====== news-page-area-start================================ -->
<div class="news-page-area news-page2 mt-165 pb-165">
    <div class="container">
        <div class="row">
            <div class="col-xl-8  col-lg-8  col-md-12  col-sm-12 col-12">
                <div class="news-page-content-wrapper">
                    @foreach($news as $n)
                        <div class="single-course-list-wrapper zoom-img-hover align-items-center bg-white mb-60 mr-0 pr-15">
                            <div class="row align-items-center">

                                <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12 px-lg-1 pl-0 pr-0">
                                    <div class="p-course-img over-hidden position-relative mr-0">
                                        <img
                                            class="w-100 img"
                                            src="{{ $n->list_image
                                                ? asset('storage/' . $n->list_image)
                                                : asset('/template/lms/main-files/images/news-page/news-page2-img1.jpg') }}"
                                            alt="{{ $n->title }}"
                                            loading="lazy">
                                    </div>
                                </div>

                                <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12 pr-0 pl-0">
                                    <div class="popular-course-content bg-white pl-30 pr-35">

                                        <div class="pn-category z-index1 mr-20 mb-1">
                                            <span class="f-500 primary-color text-uppercase d-inline-block">
                                                {{ $n->category }}
                                            </span>
                                        </div>

                                        <div class="single-popular-course-content">
                                            <h3 class="mb-15">
                                                <a href="{{ url('/lms/mahasiswa/berita/'.$n->slug) }}">
                                                    {{ $n->title }}
                                                </a>
                                            </h3>

                                            <p>
                                                {{ \Illuminate\Support\Str::limit($n->excerpt, 120, '...') }}
                                            </p>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mt-md-1">
                                            <div class="news2-btn">
                                                <a href="{{ url('/lms/mahasiswa/berita/'.$n->slug) }}" class="theme-color">
                                                    Selengkapnya..
                                                    <span class="pl-1">
                                                        <i class="fal fa-long-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>

                                            <span class="d-block secondary-color3">
                                                {{ $n->published_at
                                                    ? $n->published_at->translatedFormat('d F Y')
                                                    : '' }}
                                            </span>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach

                  
                </div><!-- /news-page-content-wrapper -->
            </div><!-- /col -->

           
            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="course-details-sidebar-wrapper news-page-sidebar mt-1 mt-md-3 mt-lg-0 mb-45 pl-xl-4">
                    <div class="row justify-content-center">

                        {{-- Recent News --}}
                        <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 col-12">
                            <div class="sidebar-widget cd-sidebar bg-white about-instructor mt-45">

                                <h4 class="sidebar-instructor-title sidebar-title mb-35 text-white text-center">
                                    Berita Terbaru
                                </h4>

                                <div class="about-instructor-wrapper pl-30 pr-30 pb-35">

                                    @forelse($recentNews as $recent)
                                        <div class="recent-course-menu d-flex justify-content-between pb-22">

                                            <div class="rbm-img pr-15">
                                                <a href="{{ url('/lms/mahasiswa/berita/'.$recent->slug) }}" class="d-inline-block">
                                                    <img
                                                        class="w-100 h-100"
                                                        src="{{ $recent->thumbnail_image
                                                            ? asset('storage/' . $recent->thumbnail_image)
                                                            : asset('/template/lms/main-files/images/news/home4-news-img1.jpg') }}"
                                                        alt="{{ $recent->title }}">
                                                </a>
                                            </div>

                                            <div class="rbm-text">
                                                <h6 class="mt--5">
                                                    <a href="{{ url('/lms/mahasiswa/berita/'.$recent->slug) }}">
                                                        {{ \Illuminate\Support\Str::limit($recent->title, 55) }}
                                                    </a>
                                                </h6>

                                                <div class="menu-info">
                                                    <span class="primary-color f-500 d-inline-block">
                                                        {{ $recent->published_at
                                                            ? $recent->published_at->translatedFormat('d M Y')
                                                            : '' }}
                                                    </span>
                                                </div>
                                            </div>

                                        </div>
                                    @empty
                                        <p>Belum ada berita lainnya.</p>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 col-12">
                            <div class="sidebar-widget cd-sidebar bg-white about-instructor mt-45">

                                <h4 class="sidebar-instructor-title sidebar-title mb-30 text-white text-center">
                                    Kategori Berita
                                </h4>

                                <div class="about-instructor-wrapper pl-30 pr-30 pb-25">
                                <ul>
                                    @forelse($categories as $cat)
                                        <li class="mb-10 f-500">
                                            <a href="{{ route('lms.mahasiswa.news.category', $cat) }}"
                                               class="{{ isset($category) && $category == $cat ? 'primary-color' : '' }}">
                                                {{ $cat }}
                                            </a>
                                        </li>
                                    @empty
                                        <li>Belum ada kategori.</li>
                                    @endforelse
                                </ul>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div><!-- /row -->


        <div class="row">
            <div class="col-xl-8 col-lg-8  col-md-12  col-sm-12 col-12">
            <!-- ====== pagination-area-start================================ -->
         @if ($news->hasPages())
            <div class="pagination-area mt-25 over-hidden">
                <div class="row justify-content-center">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 d-flex justify-content-center">

                        <nav class="pagination-page" aria-label="Page navigation">
                            <ul class="pagination align-items-center">

                                {{-- Previous --}}
                                @if ($news->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-angle-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $news->previousPageUrl() }}">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                @endif

                                {{-- Nomor halaman --}}
                                @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                                    <li class="page-item {{ $news->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @endforeach

                                {{-- Next --}}
                                @if ($news->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $news->nextPageUrl() }}">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-angle-right"></i>
                                        </span>
                                    </li>
                                @endif

                            </ul>
                        </nav>

                    </div>
                </div>
            </div>
        @endif
            <!-- pagination-area-end -->
            </div><!-- /col -->
        </div><!-- /row -->


    </div><!-- /container -->
</div><!-- /course-page2-tab-area -->



</main>

@endsection

