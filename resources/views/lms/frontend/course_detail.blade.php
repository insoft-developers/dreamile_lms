@extends('lms.frontend.master')

@section('mcontent')


<style>
@media (max-width: 767px) {
    .course-details-info .my-btn {
        display: block !important;
        width: 100%;
        margin-top: 12px;
    }

    .course-details-info .my-btn .btn {
        display: block;
        width: 100%;
        text-align: center;
    }

    .course-details-info {
        flex-wrap: wrap;
    }
}

</style>


<main>


    <!-- ====== course-details-page-area-start================================ -->
    <div class="course-details-page-area mt-165 pb-135">
        <div class="container">
            <div class="row">
                <div class="col-xl-8  col-lg-8  col-md-12  col-sm-12 col-12">
                    <div class="course-details-page-content-wrapper pb-65">

                        <div class="course-details-content">
                            <div class="pc-category z-index1 mb-10">
                                <span class="text-white f-500 theme-bg text-uppercase d-inline-block">
                                    {{ $course->category?->name ?? 'Uncategorized' }}
                                </span>
                            </div>

                            <h2>
                                {{ $course->title }}
                            </h2>

                            <div class="course-details-info bg-white mt-22 mb-25 pl-15 pr-15 pt-15 pb-15 d-flex align-items-md-center align-items-end justify-content-between">
                                <div class="pc-info d-md-flex align-items-center">
                                    <div class="pc-info-left d-flex align-items-center mr-15">


                                    </div>

                                    <div class="popular-course-review d-flex align-items-center">
                                        <ul class="review-ratting mr-10">
                                            <li>
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <span>
                                                    <i class="fa fa-star"
                                                        style="{{ $i <= round($averageRating) ? '' : 'opacity:.3' }}">
                                                    </i>
                                                    </span>
                                                    @endfor
                                            </li>
                                        </ul>

                                        <div class="p-c-review">
                                            <p class="mb-0">{{ $totalReviews }} Review</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="pc-info-right d-flex align-items-center justify-content-between justify-content-sm-end">
                                    <div class="pc-price mr-15">
                                        @if ($course->effective_price > 0)

                                        @if ($course->discount_price && $course->discount_price < $course->price)
                                            <span style="
                color: #999;
                text-decoration: line-through !important;
                font-size: 13px;
                margin-right: 6px;
                display: inline-block;
            ">
                                                Rp{{ number_format($course->price, 0, ',', '.') }}
                                            </span>
                                            @endif

                                            <span class="primary-color f-500 d-inline-block">
                                                Rp{{ number_format($course->effective_price, 0, ',', '.') }}
                                            </span>

                                            @else
                                            <span class="primary-color f-500 d-inline-block">Gratis</span>
                                            @endif
                                    </div>

                                    <div class="my-btn d-block">
                                        @auth('student')
                                        <a href="{{ route('lms.mahasiswa.checkout.show', $course->slug) }}"
                                            class="btn theme-bg">
                                            Beli Sekarang
                                        </a>
                                        @else
                                        <a href="{{ route('lms.mahasiswa.login', ['redirect' => url()->current()]) }}"
                                            class="btn theme-bg">
                                            Login untuk Membeli
                                        </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="course-details-img mb-45 mr-0">
                            <img
                                class="w-100 img"
                                src="{{ $course->detail_image
            ? asset('storage/' . $course->detail_image)
            : ($course->thumbnail
                ? asset('storage/' . $course->thumbnail)
                : asset('/template/lms/main-files/images/course-details/course-details-img1.jpg')) }}"
                                alt="{{ $course->title }}">
                        </div>

                        <div class="row course-describe-wrapper">
                            <div class="col-xl-8  col-lg-7  col-md-8  col-sm- col- pr-xl-5 pr-lg-3 pr-md-4">
                                <div class="course-description-left">
                                    <h3>Description</h3>

                                    <div>
                                        {!! nl2br(e($course->description ?? 'Deskripsi course belum tersedia.')) !!}
                                    </div>
                                </div>
                            </div><!-- /col -->

                            <div class="col-xl-4  col-lg-5  col-md-4  col-sm- col- pl-md-0">
                                <div class="course-description-right mt-lg-1 text-center pl-20 pr-20 pt-20 pb-15">
                                    <h4 class="text-white text-capitalize mb-15">Course Details</h4>

                                    <ul>
                                        <li class="text-white position-relative d-flex justify-content-between">
                                            <span><span class="cd-icon"><i class="fal fa-copy"></i></span>Total Lecture</span>
                                            <span>{{ $totalLessons }}</span>
                                        </li>

                                        <li class="text-white position-relative d-flex justify-content-between">
                                            <span><span class="cd-icon"><i class="fal fa-clock"></i></span>Duration</span>
                                            <span>
                                                {{ floor($totalDuration / 60) }}h {{ $totalDuration % 60 }}m
                                            </span>
                                        </li>

                                        <li class="text-white position-relative d-flex justify-content-between">
                                            <span><span class="cd-icon"><i class="fal fa-layer-group"></i></span>Level</span>
                                            <span>{{ ucfirst($course->level) }}</span>
                                        </li>

                                        <li class="text-white position-relative d-flex justify-content-between">
                                            <span><span class="cd-icon"><i class="fal fa-calendar"></i></span>Release Date</span>
                                            <span>{{ $course->created_at?->format('d M Y') }}</span>
                                        </li>

                                        <li class="text-white position-relative d-flex justify-content-between">
                                            <span><span class="cd-icon"><i class="fal fa-globe"></i></span>Language</span>
                                            <span>{{ $course->language }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div><!-- /col -->
                        </div><!-- /course-describe-wrapper -->

                        @php
                        $learningItems = [];

                        if ($course->what_you_learn) {
                        $decoded = json_decode($course->what_you_learn, true);

                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $learningItems = $decoded;
                        } else {
                        $learningItems = preg_split('/\r\n|\r|\n/', $course->what_you_learn);
                        }
                        }

                        $learningItems = array_filter($learningItems);
                        @endphp

                        <div class="row course-describe-wrapper2 mt-25">
                            <div class="col-xl-12">
                                <div class="course-description-left">
                                    <h3 class="mb-20">What You Will Learn</h3>
                                </div>
                            </div>

                            <div class="col-xl-12">
                                <div class="course-description-list d-sm-flex mt-10">
                                    <ul class="pr-lg-5 pr-md-3">
                                        @foreach ($learningItems as $index => $item)
                                        @if ($index % 2 === 0)
                                        <li class="d-flex secondary-color">
                                            <span class="cd-icon primary-color pr-10">
                                                <i class="fas fa-angle-right"></i>
                                            </span>
                                            <p>{{ $item }}</p>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>

                                    <ul>
                                        @foreach ($learningItems as $index => $item)
                                        @if ($index % 2 !== 0)
                                        <li class="d-flex secondary-color">
                                            <span class="cd-icon primary-color pr-10">
                                                <i class="fas fa-angle-right"></i>
                                            </span>
                                            <p>{{ $item }}</p>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="faq-wrapper course-Curriculam-accordion mt-22">
                            <div class="cd-faq-title d-flex align-items-sm-center justify-content-between">
                                <h3>Curriculum</h3>

                                <span>
                                    {{ $totalLessons }} Lessons
                                    <span class="pl-10">
                                        {{ sprintf('%02d:%02d', floor($totalDuration / 60), $totalDuration % 60) }}
                                    </span>
                                </span>
                            </div>

                            <div class="accordion mt-10" id="accordion-course">
                                @forelse ($course->sections as $sectionIndex => $section)
                                @php
                                $sectionId = 'course-section-' . $section->id;
                                $sectionDuration = $section->lessons->sum('duration_minutes');
                                @endphp

                                <div class="card border-0 mb-2">
                                    <div class="card-header border-bottom-0 p-0"
                                        id="heading-{{ $sectionId }}">
                                        <h6 class="mb-0">
                                            <a href="#{{ $sectionId }}"
                                                class="btn btn-link main-color f-500 d-block text-left rounded-0 position-relative d-flex align-items-center justify-content-between {{ $sectionIndex === 0 ? '' : 'collapsed' }}"
                                                data-toggle="collapse"
                                                data-target="#{{ $sectionId }}"
                                                aria-expanded="{{ $sectionIndex === 0 ? 'true' : 'false' }}"
                                                aria-controls="{{ $sectionId }}">

                                                {{ $section->title }}

                                                <span>
                                                    {{ $section->lessons->count() }} Lessons
                                                    <span class="pl-10">
                                                        {{ sprintf('%02d:%02d', floor($sectionDuration / 60), $sectionDuration % 60) }}
                                                    </span>
                                                </span>
                                            </a>
                                        </h6>
                                    </div>

                                    <div class="collapse {{ $sectionIndex === 0 ? 'show' : '' }}"
                                        id="{{ $sectionId }}"
                                        aria-labelledby="heading-{{ $sectionId }}"
                                        data-parent="#accordion-course">

                                        <div class="card-body">
                                            <ul>
                                                @forelse ($section->lessons as $lesson)
                                                <li class="d-flex align-items-center justify-content-between">
                                                    <p class="mb-0">
                                                        <span class="ab-icon primary-color pr-1">
                                                            @if ($lesson->type === 'video')
                                                            <i class="fas fa-play"></i>
                                                            @elseif ($lesson->type === 'file')
                                                            <i class="far fa-file-archive"></i>
                                                            @else
                                                            <i class="far fa-file-alt"></i>
                                                            @endif
                                                        </span>

                                                        {{ $lesson->title }}
                                                    </p>

                                                    <p class="mb-0 text-right">
                                                        @if($lesson->is_preview)
                                                        <a href="{{ route('lms.mahasiswa.courses.preview', [
        'slug' => $course->slug,
        'lesson' => $lesson->id
    ]) }}">
                                                            <i class="fal fa-eye"></i> Preview
                                                        </a>
                                                        @else
                                                        <span>
                                                            <i class="fal fa-lock"></i> Terkunci
                                                        </span>
                                                        @endif

                                                        <span class="pl-10">
                                                            {{ $lesson->duration_minutes }} min
                                                        </span>
                                                    </p>
                                                </li>
                                                @empty
                                                <li>Belum ada materi pada section ini.</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <p>Materi course belum tersedia.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="course-details-ratting-area mt-65">
                            <h3 class="mb-20">Rating</h3>
                            <div class="course-details-ratting-wrapper pt-25 pb-25 pl-40 pr-35">
                                <div class="row align-items-center">
                                    <div class="col-xl-3  col-lg-3  col-md-3  col-sm-12 col-12 d-flex align-items-lg-start justify-content-center justify-content-md-start border-right">
                                        <div class="cd-ratting-left text-center mb-3 mb-md-0">
                                            <h6 class="text-uppercase f-600 mb-6">Avarage RAting</h6>
                                            <span class="cd-ratting-number f-500 line-height-1 d-block primary-color">4.0</span>
                                            <ul class="d-flex justify-content-center">
                                                <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                            </ul>
                                            <p class="mb-0">223 Vote</p>
                                        </div><!-- /cd-ratting-left -->
                                    </div><!-- /col -->
                                    <div class="col-xl-9  col-lg-9  col-md-9  col-sm-12 col-12">
                                        <div class="row align-items-center justify-content-center">
                                            <div class="col-xl-2  offset-xl-1 col-lg-3  col-md-3  col-sm-3 col-4 d-flex justify-content-end pl-0  pr-md-2 pr-lg-0">
                                                <ul class="cd-ratting-right">
                                                    <li>
                                                        <ul class="d-flex">
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                        </ul>
                                                    </li>

                                                    <li>
                                                        <ul class="d-flex">
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                        </ul>
                                                    </li>

                                                    <li>
                                                        <ul class="d-flex">
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                        </ul>
                                                    </li>

                                                    <li>
                                                        <ul class="d-flex">
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                        </ul>
                                                    </li>

                                                    <li>
                                                        <ul class="d-flex">
                                                            <li><span class="r-star-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                            <li><span class="r-star-light-color"><i class="fas fa-star"></i></span></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div><!-- /col -->
                                            <div class="col-xl-9  col-lg-9 col-md-9 col-sm-9 col-8 pl-0">
                                                <div id="skills" class="skill-wrapper pr-50 pl-lg-2">
                                                    <div class="skillbar clearfix " data-percent="87%">
                                                        <div class="skillbar-bar"></div>
                                                        <div class="skill-bar-percent">87%</div>
                                                    </div> <!-- End Skill Bar -->

                                                    <div class="skillbar clearfix " data-percent="09%">
                                                        <div class="skillbar-bar"></div>
                                                        <div class="skill-bar-percent">09%</div>
                                                    </div> <!-- End Skill Bar -->

                                                    <div class="skillbar clearfix " data-percent="02%">
                                                        <div class="skillbar-bar"></div>
                                                        <div class="skill-bar-percent">02%</div>
                                                    </div> <!-- End Skill Bar -->

                                                    <div class="skillbar clearfix " data-percent="01%">
                                                        <div class="skillbar-bar"></div>
                                                        <div class="skill-bar-percent">01%</div>
                                                    </div> <!-- End Skill Bar -->

                                                    <div class="skillbar clearfix mb-0" data-percent="01%">
                                                        <div class="skillbar-bar"></div>
                                                        <div class="skill-bar-percent">01%</div>
                                                    </div> <!-- End Skill Bar -->
                                                </div><!-- /skills -->
                                            </div><!-- /col -->
                                        </div><!-- /row -->
                                    </div><!-- /col -->
                                </div><!-- /row -->
                            </div><!-- /row -->
                        </div><!-- /course-details-ratting-area -->

                        <div class="review-comments-area mt-65">
                            <h3>Course Reviews ({{ $totalReviews }})</h3>

                            <div class="review-comments-are mt-20">
                                @forelse ($course->reviews as $review)
                                <div class="review-text mb-40">
                                    <div class="review-head d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-1">Peserta Course</h5>

                                            <ul class="review-ratting">
                                                <li>
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span>
                                                        <i class="fa fa-star"
                                                            style="{{ $i <= $review->rating ? '' : 'opacity:.3' }}">
                                                        </i>
                                                        </span>
                                                        @endfor
                                                </li>
                                            </ul>
                                        </div>

                                        <span>{{ $review->created_at?->format('d M Y') }}</span>
                                    </div>

                                    <div class="review-content mt-15">
                                        <p>{{ $review->review }}</p>
                                    </div>
                                </div>
                                @empty
                                <p>Belum ada review untuk course ini.</p>
                                @endforelse
                            </div>
                        </div>

                    </div><!-- /course-page2-tab-wrapper -->
                </div><!-- /col -->

                <div class="col-xl-4  col-lg-4  col-md-12  col-sm-12 col-12">
                    <div class="course-details-sidebar-wrapper mb-45 pl-xl-4">
                        <div class="row justify-content-center">
                            <div class="col-xl-12  col-lg-12  col-md-12  col-sm-12 col-12">
                                <div class="course-wish">
                                    <a href="cart.html" class="d-block main-color text-center bg-white w-100"><span class="primary-color pr-2"><i class="fas fa-heart"></i></span>Add to wishlist</a>
                                </div>
                            </div><!-- /col -->

                            <div class="col-xl-12 col-lg-12  col-md-12  col-sm-12 col-12">
                                <div class="sidebar-widget cd-sidebar bg-white about-instructor mt-45">
                                    <h4 class="sidebar-instructor-title sidebar-title mb-35 text-white text-center">
                                        About Instructor
                                    </h4>

                                    <div class="about-instructor-wrapper pl-30 pr-30 pb-30">
                                        <div class="text-center">
                                            <img
                                                class="rounded-circle"
                                                src="{{ $course->teacher?->photo_profile
                    ? asset('storage/' . $course->teacher->photo_profile)
                    : asset('/template/lms/main-files/images/course-page/course-list-author.jpg') }}"
                                                alt="{{ $course->teacher?->name }}"
                                                style="width:100px;height:100px;object-fit:cover;">

                                            <h4 class="mt-15">
                                                {{ $course->teacher?->name ?? 'Instruktur Dreamile' }}
                                            </h4>
                                        </div>

                                        <div class="about-instructor-content mt-20">
                                            <p>{{ $course->teacher?->bio ?? 'Informasi instruktur belum tersedia.' }}</p>

                                            @if ($course->teacher?->specialization)
                                            <p>
                                                <strong>Spesialisasi:</strong>
                                                {{ $course->teacher->specialization }}
                                            </p>
                                            @endif

                                            @if ($course->teacher?->education)
                                            <p>
                                                <strong>Pendidikan:</strong>
                                                {{ $course->teacher->education }}
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div><!-- /col -->


                            <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 col-12">
                                <div class="sidebar-widget cd-sidebar bg-white about-instructor mt-45">

                                    <h4 class="sidebar-instructor-title sidebar-title mb-35 text-white text-center">
                                        Course By Instructor
                                    </h4>

                                    <div class="about-instructor-wrapper pl-30 pr-30 pb-30">

                                        @forelse($instructorCourses as $item)
                                        <div class="recent-course-menu d-flex justify-content-between pb-22">

                                            <div class="rbm-img pr-15">
                                                <a href="{{ route('lms.mahasiswa.courses.show', $item->slug) }}"
                                                    class="d-inline-block">

                                                    <img
                                                        class="w-100 h-100"
                                                        src="{{ $item->list_image
                                    ? asset('storage/' . $item->list_image)
                                    : asset('template/lms/main-files/images/course-details/cd-course-img1.jpg') }}"
                                                        alt="{{ $item->title }}">

                                                </a>
                                            </div>

                                            <div class="rbm-text">

                                                <a href="{{ route('lms.mahasiswa.courses.show', $item->slug) }}"
                                                    class="d-block">

                                                    <h6 class="mt--5">
                                                        {{ $item->title }}
                                                    </h6>

                                                </a>

                                                <div class="menu-info d-flex align-items-center justify-content-between">

                                                    <div class="menu-pc-price">
                                                        <span class="primary-color f-500 d-inline-block">

                                                            @if($item->effective_price > 0)
                                                            Rp {{ number_format($item->effective_price, 0, ',', '.') }}
                                                            @else
                                                            Gratis
                                                            @endif

                                                        </span>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        @empty

                                        <div class="text-center py-3">
                                            <p class="mb-0">
                                                Belum ada course lainnya dari instruktur ini.
                                            </p>
                                        </div>

                                        @endforelse

                                    </div>

                                </div>
                            </div>


                            <div class="col-xl-12 col-lg-12 col-md-6 col-sm-12 col-12">
                                <div class="sidebar-widget cd-sidebar bg-white about-instructor mt-45">
                                    <h4 class="sidebar-instructor-title sidebar-title mb-35 text-white text-center">
                                        Featured Course
                                    </h4>

                                    <div class="about-instructor-wrapper pl-30 pr-30 pb-30">

                                        @forelse($featuredCourses as $item)
                                        <div class="recent-course-menu d-flex justify-content-between pb-22">

                                            <div class="rbm-img pr-15">
                                                <a href="{{ route('lms.mahasiswa.courses.show', $item->slug) }}"
                                                    class="d-inline-block">
                                                    <img
                                                        class="w-100 h-100"
                                                        src="{{ $item->list_image
                                    ? asset('storage/' . $item->list_image)
                                    : ($item->thumbnail
                                        ? asset('storage/' . $item->thumbnail)
                                        : asset('template/lms/main-files/images/course-details/cd-course-img4.jpg')) }}"
                                                        alt="{{ $item->title }}">
                                                </a>
                                            </div>

                                            <div class="rbm-text">
                                                <a href="{{ route('lms.mahasiswa.courses.show', $item->slug) }}"
                                                    class="d-block">
                                                    <h6 class="mt--5">
                                                        {{ $item->title }}
                                                    </h6>
                                                </a>

                                                <div class="menu-info d-flex align-items-center justify-content-between">
                                                    <div class="menu-pc-price">
                                                        <span class="primary-color f-500 d-inline-block">
                                                            @if($item->effective_price > 0)
                                                            Rp {{ number_format($item->effective_price, 0, ',', '.') }}
                                                            @else
                                                            Gratis
                                                            @endif
                                                        </span>
                                                    </div>

                                                    <p class="menu-pc-student mb-0">
                                                        <span>
                                                            <i class="fal fa-user"></i>
                                                        </span>
                                                        {{ $item->enrollments_count ?? 0 }}
                                                    </p>
                                                </div>
                                            </div>

                                        </div>
                                        @empty
                                        <p class="text-center mb-0">
                                            Belum ada featured course.
                                        </p>
                                        @endforelse

                                    </div>
                                </div>
                            </div>
                        </div><!-- /row -->
                    </div><!-- /course-filter-details -->
                </div><!-- /col -->
            </div><!-- /row -->

            <div class="row course-details-page-content-bottom">
                <div class="col-xl-8  col-lg-9  col-md-12  col-sm-12 col-12">

                    <div class="related-course-details mt-80">
                        <h3 class="mb-20">You Also Might Like</h3>

                        @forelse ($relatedCourses as $related)
                        <div class="single-course-related-wrapper mb-15 zoom-img-hover align-items-center bg-white pb-15 primary-border-bottom">
                            <div class="row align-items-center">
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-12 col-12">
                                    <div class="related-course-img over-hidden position-relative">
                                        <a href="{{ route('lms.mahasiswa.courses.show', $related->slug) }}">
                                            <img
                                                class="w-100 img"
                                                src="{{ $related->list_image
                                    ? asset('storage/' . $related->list_image)
                                    : ($related->thumbnail
                                        ? asset('storage/' . $related->thumbnail)
                                        : asset('/template/lms/main-files/images/course-details/related-curse-img1.jpg')) }}"
                                                alt="{{ $related->title }}">
                                        </a>
                                    </div>
                                </div>

                                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12 col-12 pl-xl-2 pl-lg-0">
                                    <div class="related-course-content bg-white">
                                        <div class="single-related-course-content">
                                            <h4 class="mb-12">
                                                <a href="{{ route('lms.mahasiswa.courses.show', $related->slug) }}">
                                                    {{ $related->title }}
                                                </a>
                                            </h4>

                                            <p class="mb-0">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($related->description), 150) }}
                                            </p>
                                        </div>

                                        <div class="related-details-info bg-white pt-15 d-flex align-items-sm-center align-items-end justify-content-between">
                                            <div class="pc-info">
                                                <p class="admin mb-0">
                                                    Oleh
                                                    <span class="theme-color f-500 pl-2">
                                                        {{ $related->teacher?->name ?? 'Instruktur Dreamile' }}
                                                    </span>
                                                </p>
                                            </div>

                                            <div class="pc-price ml-2">
                                                @if ($related->effective_price > 0)
                                                <span class="primary-color f-500">
                                                    Rp{{ number_format($related->effective_price, 0, ',', '.') }}
                                                </span>
                                                @else
                                                <span class="primary-color f-500">Gratis</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p>Belum ada course terkait.</p>
                        @endforelse
                    </div>
                </div><!-- /col -->
            </div><!-- /row -->
        </div><!-- /container -->
    </div><!-- /course-page2-tab-area -->
    <!-- course-area-end  -->

</main>

@endsection