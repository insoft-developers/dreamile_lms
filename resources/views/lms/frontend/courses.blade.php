@extends('lms.frontend.master')

@section('mcontent')

<main>

    <!-- ====== COURSE HEADER ====== -->
    <div class="course-header-area mt-160">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-8 col-12 d-flex align-items-center">

                    <div class="view-mode d-flex align-items-center">
                        <ul class="course-tab nav" id="myTab" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link active secondary-color p-tab-btn"
                                    id="s-p-list1-tab"
                                    data-toggle="tab"
                                    href="#s-p-list1"
                                    role="tab"
                                    aria-controls="s-p-list1"
                                    aria-selected="true"
                                    title="Grid">
                                    <i class="fas fa-th"></i>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link secondary-color p-tab-btn"
                                    id="s-p-list2-tab"
                                    data-toggle="tab"
                                    href="#s-p-list2"
                                    role="tab"
                                    aria-controls="s-p-list2"
                                    aria-selected="false"
                                    title="List">
                                    <i class="fas fa-list"></i>
                                </a>
                            </li>

                        </ul>
                    </div>

                    <div class="course-title">
                        <p class="mb-0">
                            Showing {{ $courses->firstItem() ?? 0 }}
                            - {{ $courses->lastItem() ?? 0 }}
                            of {{ $courses->total() }} Courses
                        </p>
                    </div>

                </div>

                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-4 col-12 d-flex align-items-center justify-content-sm-end">

                    <!-- FILTER CATEGORY -->
                    <div class="course-sort">
                        <form action="{{ url()->current() }}"
                            method="GET"
                            class="mb-10 course-filter">

                            <select name="category"
                                class="bg-transparent secondary-color border-0 pl-0 rounded-0"
                                onchange="this.form.submit()">

                                <option value="">Semua Kategori</option>

                                @foreach($categories as $category)
                                <option value="{{ $category->slug }}"
                                    {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach

                            </select>

                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <!-- ====== COURSE HEADER END ====== -->


    <!-- ====== COURSE TABS ====== -->
    <div class="course-tabs-area course-page-area pt-20 mb-170 over-hidden">
        <div class="container">
            <div class="course-page-content">

                <div class="single-course-tab-content tab-content" id="myTabContent">

                    <!-- =====================================
                         GRID VIEW
                    ====================================== -->
                    <div class="tab-pane show active"
                        id="s-p-list1"
                        role="tabpanel"
                        aria-labelledby="s-p-list1-tab">

                        <div class="row courses-tab-grid">

                            @forelse($courses as $course)

                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">

                                <div class="single-popular-course zoom-img-hover">

                                    <div class="position-relative">

                                        <div class="p-course-img over-hidden position-relative">

                                            <a href="{{ url('/lms/mahasiswa/courses/' . $course->slug) }}">

                                                <img class="w-100 img"
                                                    src="{{ $course->list_image
                                                            ? asset('storage/' . $course->list_image)
                                                            : ($course->thumbnail
                                                                ? asset('storage/' . $course->thumbnail)
                                                                : asset('template/lms/main-files/images/course/popular-course-img1.jpg')) }}"
                                                    alt="{{ $course->title }}"
                                                    loading="lazy">

                                            </a>

                                            <div class="pc-category z-index1 position-absolute">
                                                <span class="text-white f-500 theme-bg d-inline-block py-1 px-3">
                                                    {{ optional($course->category)->name ?? 'Umum' }}
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="popular-course-content-wrapper bg-white pt-25 pl-30 pr-30">

                                        <div class="single-popular-course-content primary-border-bottom pb-6">

                                            <h3>
                                                <a href="{{ url('/lms/mahasiswa/courses/' . $course->slug) }}">
                                                    {{ $course->title }}
                                                </a>
                                            </h3>

                                            <p class="admin mb-2">
                                                By
                                                <span class="theme-color f-500 d-inline-block">
                                                    {{ optional($course->teacher)->name ?? 'Dreamile Circle' }}
                                                </span>
                                            </p>

                                            <p>
                                                {{ \Illuminate\Support\Str::limit(strip_tags($course->description), 100) }}
                                            </p>

                                        </div>

                                        <div class="pc-info d-flex align-items-center justify-content-between pt-12 pb-15">

                                            <p class="pc-student mb-0">
                                                <span>
                                                    <i class="fal fa-clock"></i>
                                                </span>
                                                {{ $course->access_duration_months }} Bulan
                                            </p>

                                            <div class="pc-price">

                                                @if($course->price <= 0)

                                                    <span class="primary-color f-500 d-inline-block">
                                                    Gratis
                                                    </span>

                                                    @elseif($course->discount_price && $course->discount_price < $course->price)

                                                        <del>
                                                            Rp {{ number_format($course->price, 0, ',', '.') }}
                                                        </del>

                                                        <span class="primary-color f-500 d-inline-block">
                                                            Rp {{ number_format($course->discount_price, 0, ',', '.') }}
                                                        </span>

                                                        @else

                                                        <span class="primary-color f-500 d-inline-block">
                                                            Rp {{ number_format($course->price, 0, ',', '.') }}
                                                        </span>

                                                        @endif

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            @empty

                            <div class="col-12 text-center">
                                <div class="py-5">
                                    <h4>Belum Ada Kursus</h4>
                                    <p>Belum tersedia kursus untuk kategori ini.</p>
                                </div>
                            </div>

                            @endforelse

                        </div>
                    </div>


                    <!-- =====================================
                         LIST VIEW
                    ====================================== -->
                    <div class="tab-pane"
                        id="s-p-list2"
                        role="tabpanel"
                        aria-labelledby="s-p-list2-tab">

                        <div class="course-list-view course-tabs-area course-area">
                            <div class="courses-list-grid">

                                @forelse($courses as $course)

                                <div class="row single-course-list-wrapper zoom-img-hover align-items-center bg-white mb-50 mx-0">

                                    <!-- COURSE IMAGE -->
                                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12 pr-0 pl-0">

                                        <div class="p-course-img over-hidden position-relative">

                                            <a href="{{ url('/lms/mahasiswa/courses/' . $course->slug) }}">

                                                <img class="w-100 img"
                                                    src="{{ $course->list_image
                                                            ? asset('storage/' . $course->list_image)
                                                            : ($course->thumbnail
                                                                ? asset('storage/' . $course->thumbnail)
                                                                : asset('template/lms/main-files/images/course/popular-course-img1.jpg')) }}"
                                                    alt="{{ $course->title }}"
                                                    loading="lazy">

                                            </a>

                                        </div>

                                    </div>


                                    <!-- COURSE CONTENT -->
                                    <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12 pr-0 pl-0">

                                        <div class="popular-course-content bg-white pt-25 pb-10 pl-40 pr-30">

                                            <div class="popular-course-review d-flex align-items-center mb-12">

                                                <div class="pc-category z-index1 mr-20">
                                                    <span class="text-white f-500 theme-bg text-uppercase d-inline-block py-1 px-3">
                                                        {{ optional($course->category)->name ?? 'Umum' }}
                                                    </span>
                                                </div>

                                            </div>


                                            <div class="single-popular-course-content">

                                                <h3 class="mb-12">
                                                    <a href="{{ url('/lms/mahasiswa/courses/' . $course->slug) }}">
                                                        {{ $course->title }}
                                                    </a>
                                                </h3>

                                                <p class="admin mb-2">
                                                    By
                                                    <span class="theme-color f-500 d-inline-block pl-2">
                                                        {{ optional($course->teacher)->name ?? 'Dreamile Circle' }}
                                                    </span>
                                                </p>

                                                <p>
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($course->description), 180) }}
                                                </p>

                                            </div>


                                            <div class="pc-info d-sm-flex align-items-center justify-content-between pt-sm-2 pb-15">

                                                <div class="pc-info-left d-flex align-items-center">

                                                    <p class="admin mb-0">
                                                        <span>
                                                            <i class="fal fa-clock"></i>
                                                        </span>
                                                        {{ $course->access_duration_months }} Bulan Akses
                                                    </p>

                                                </div>


                                                <div class="pc-info-right d-flex align-items-center justify-content-between justify-content-sm-end">

                                                    <div class="pc-price ml-20">

                                                        @if($course->price <= 0)

                                                            <span class="primary-color f-500 d-inline-block">
                                                            Gratis
                                                            </span>

                                                            @elseif($course->discount_price && $course->discount_price < $course->price)

                                                                <del>
                                                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                                                </del>

                                                                <span class="primary-color f-500 d-inline-block">
                                                                    Rp {{ number_format($course->discount_price, 0, ',', '.') }}
                                                                </span>

                                                                @else

                                                                <span class="primary-color f-500 d-inline-block">
                                                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                                                </span>

                                                                @endif

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                @empty

                                <div class="text-center py-5">
                                    <h4>Belum Ada Kursus</h4>
                                    <p>Belum tersedia kursus untuk kategori ini.</p>
                                </div>

                                @endforelse

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>


        <!-- =====================================
             PAGINATION
        ====================================== -->
        @if($courses->hasPages())

        <div class="pagination-area mt-25 over-hidden">
            <div class="container-wrapper extra-padding-15">

                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                        <nav class="pagination-page" aria-label="Page navigation">

                            <ul class="pagination align-items-center justify-content-center">

                                {{-- Previous --}}
                                @if($courses->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-angle-left"></i>
                                    </span>
                                </li>
                                @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $courses->previousPageUrl() }}">
                                        <i class="fas fa-angle-left"></i>
                                    </a>
                                </li>
                                @endif


                                {{-- Page Numbers --}}
                                @foreach($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)

                                <li class="page-item {{ $courses->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>

                                @endforeach


                                {{-- Next --}}
                                @if($courses->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $courses->nextPageUrl() }}">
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
        </div>

        @endif

    </div>

</main>

<style>
    /* GRID: Judul kursus selalu menyediakan ruang 2 baris */
    .courses-tab-grid .single-popular-course-content h3 {
        line-height: 1.45;
        min-height: calc(1.45em * 2);
        max-height: calc(1.45em * 2);
        overflow: hidden;
    }

    .courses-tab-grid .single-popular-course-content h3 a {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
    }

    /* GRID: Deskripsi maksimal 3 baris */
    .courses-tab-grid .single-popular-course-content>p:not(.admin) {
        line-height: 1.5;
        min-height: calc(1.5em * 3);
        max-height: calc(1.5em * 3);
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        line-clamp: 3;
    }
</style>

@endsection