@extends('lms.frontend.master')
@section('mcontent')

<main>
    <div class="news-details-page-area news-details-page1 mt-165 pb-165">
        <div class="container">

            <div class="news-details-page-content single-news-page">

                {{-- Gambar berita --}}
                <div class="news-page-img">
                    <img
                        class="w-100 img"
                        src="{{ $news->detail_image
                            ? asset('storage/' . $news->detail_image)
                            : asset('/template/lms/main-files/images/news/news-details-img.jpg') }}"
                        alt="{{ $news->title }}">
                </div>

                <div class="single-news-page-content pl-60 pr-60 pt-50 pb-55 mb-70">

                    {{-- Kategori --}}
                    <span class="f-500 primary-color text-uppercase d-inline-block mb-6 mr-20">
                        {{ $news->category }}
                    </span>

                    {{-- Judul --}}
                    <h3 class="mb-30">
                        {{ $news->title }}
                    </h3>

                    {{-- Informasi berita --}}
                    <div class="news-page-info-wrapper d-flex align-items-center mb-22">
                        <ul class="news-page-info">
                            <li class="text-uppercase f-500 mr-20 d-inline-block">
                                <span class="primary-color pr-1">
                                    <i class="fal fa-folder-open"></i>
                                </span>
                                {{ $news->category }}
                            </li>

                            <li class="text-uppercase f-500 mr-20 d-inline-block">
                                <span class="primary-color pr-1">
                                    <i class="fal fa-user"></i>
                                </span>
                                {{ $news->author_name ?: 'Admin Dreamile Circle' }}
                            </li>

                            <li class="text-uppercase f-500 mr-20 d-inline-block">
                                <span class="primary-color pr-1">
                                    <i class="fal fa-calendar-alt"></i>
                                </span>
                                {{ $news->published_at
                                    ? $news->published_at->translatedFormat('d F Y')
                                    : '' }}
                            </li>
                        </ul>
                    </div>

                    {{-- Ringkasan --}}
                    @if($news->excerpt)
                        <p class="mb-22">
                            {{ $news->excerpt }}
                        </p>
                    @endif

                    {{-- Isi berita --}}
                    <div class="news-detail-content">
                        {!! $news->content !!}
                    </div>

                    {{-- Footer berita --}}
                    <div class="blog-page-footer pt-1 d-md-flex align-items-center justify-content-between">

                        <div class="modal-tags popular-tag d-sm-flex align-items-center pt-25">
                            <ul>
                                <li class="secondary-color d-inline-block primary-border2 ml-0">
                                    {{ $news->category }}
                                </li>
                            </ul>
                        </div>

                        {{-- Share --}}
                        <div class="blog-page-social-link d-flex align-items-center justify-content-xl-end mt-25">
                            <span class="d-block text-uppercase pr-1 f-500 mb-0">
                                Share :
                            </span>

                            <ul class="social-link text-md-right">

                                <li class="d-inline-block">
                                    <a class="facebook-color text-center pl-10 d-inline-block transition-3"
                                       href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    <a class="twitter-color text-center pl-10 d-inline-block transition-3"
                                       href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news->title) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    <a class="linkedin-color text-center pl-10 d-inline-block transition-3"
                                       href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    <a class="text-center pl-10 d-inline-block transition-3"
                                       href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->fullUrl()) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

@endsection