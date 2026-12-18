
@extends('crm.master')

@section('content')
<style>
.lms-content {
    margin-left: 235px;
    width: calc(100% - 235px);
    padding: 90px 35px 40px;
    min-height: calc(100vh - 180px);
    box-sizing: border-box;
    position: relative;
}

@media(max-width:991px) {
    .lms-content {
        margin-left:0;
        width:100%;
        padding:90px 20px 30px;
    }
}

@media(max-width:576px) {
    .lms-content {
        padding:85px 12px 25px;
    }
}

.course-card {
    border:1px solid #e9edf3;
    border-radius:14px;
    background:#fff;
    overflow:hidden;
    height:100%;
    transition:.2s;
}

.course-card:hover {
    transform:translateY(-3px);
    box-shadow:0 8px 25px rgba(0,0,0,.06);
}

.course-image {
    width:100%;
    height:185px;
    object-fit:cover;
    background:#f1f5f9;
}

.course-body {
    padding:20px;
}

.course-category {
    display:inline-block;
    background:#eef2ff;
    color:#4f46e5;
    padding:5px 10px;
    border-radius:7px;
    font-size:12px;
    font-weight:600;
}

.course-stat {
    color:#64748b;
    font-size:13px;
}

.course-price {
    font-size:14px;
    font-weight:700;
    color:#334155;
}

.course-title {
    font-size:17px;
    font-weight:700;
    min-height:48px;
}

.course-description {
    color:#64748b;
    font-size:13px;
    min-height:40px;
}

</style>

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Kursus Saya</h3>
            <p class="text-muted mb-0">
                Daftar kursus yang Anda ampu
            </p>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $courses->total() }} Kursus
        </span>
    </div>

    <div class="row g-3">

        @forelse($courses as $course)

            <div class="col-xl-4 col-md-6">

                <div class="course-card">

                    @php
                        $image = $course->list_image
                            ?: ($course->thumbnail ?: $course->detail_image);
                    @endphp

                    @if($image)
                        <img
                            src="{{ asset('storage/' . $image) }}"
                            class="course-image"
                            alt="{{ $course->title }}"
                        >
                    @else
                        <div class="course-image d-flex align-items-center justify-content-center">
                            <i class="ri-book-open-line fs-1 text-muted"></i>
                        </div>
                    @endif

                    <div class="course-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="course-category">
                                {{ $course->category->name ?? 'Tanpa Kategori' }}
                            </span>

                            @if($course->status === 'published')
                                <span class="badge bg-success-subtle text-success">
                                    Published
                                </span>
                            @elseif($course->status === 'draft')
                                <span class="badge bg-warning-subtle text-warning">
                                    Draft
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Archived
                                </span>
                            @endif

                        </div>

                        <h5 class="course-title">
                            {{ $course->title }}
                        </h5>

                        <p class="course-description">
                            {{ \Illuminate\Support\Str::limit(strip_tags($course->description), 90) ?: 'Tidak ada deskripsi kursus.' }}
                        </p>

                        <div class="row g-2 mb-3">

                            <div class="col-6">
                                <div class="course-stat">
                                    <i class="ri-book-2-line"></i>
                                    Bab
                                </div>
                                <strong>{{ $course->sections_count }}</strong>
                            </div>

                            <div class="col-6">
                                <div class="course-stat">
                                    <i class="ri-bar-chart-line"></i>
                                    Level
                                </div>
                                <strong>{{ ucfirst($course->level) }}</strong>
                            </div>

                            <div class="col-6">
                                <div class="course-stat">
                                    <i class="ri-time-line"></i>
                                    Akses
                                </div>
                                <strong>{{ $course->access_duration_months }} Bulan</strong>
                            </div>

                            <div class="col-6">
                                <div class="course-stat">
                                    <i class="ri-money-dollar-circle-line"></i>
                                    Harga
                                </div>
                                <div class="course-price">
                                    Rp {{ number_format($course->effective_price, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>

                        <a href="{{ route('teacher.courses.show', $course->id) }}"
                           class="btn btn-primary w-100">
                            <i class="ri-settings-3-line me-1"></i>
                            Kelola Kursus
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="text-center bg-white rounded-3 border p-5">
                    <i class="ri-book-open-line fs-1 text-muted"></i>
                    <h5 class="mt-3">Belum Ada Kursus</h5>
                    <p class="text-muted mb-0">
                        Belum ada kursus yang ditugaskan kepada Anda.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $courses->links() }}
    </div>

</div>
@endsection
