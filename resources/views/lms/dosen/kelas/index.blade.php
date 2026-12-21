@extends('crm.master')

@section('content')
<style>
    .class-card {
        border: 1px solid #e9edf3;
        border-radius: 14px;
        background: #fff;
        padding: 0;
        height: 100%;
        transition: .2s;
        overflow: hidden;
    }

    .class-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
    }

    .class-cover {
        width: 100%;
        aspect-ratio: 370 / 240;
        object-fit: cover;
        display: block;
    }

    .class-card-body {
        padding: 22px;
    }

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
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }

    .class-card {
        border: 1px solid #e9edf3;
        border-radius: 14px;
        background: #fff;
        padding: 22px;
        height: 100%;
        transition: .2s;
    }

    .class-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
    }

    .class-code {
        display: inline-block;
        background: #eef2ff;
        color: #4f46e5;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .class-stat {
        color: #64748b;
        font-size: 13px;
    }
</style>

<div class="lms-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Kelas Saya</h3>
            <p class="text-muted mb-0">Daftar kelas yang Anda ampu</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $kelas->total() }} Kelas
        </span>
    </div>

    <div class="row g-3">
        @forelse($kelas as $item)
        <div class="col-xl-4 col-md-6">
            <div class="class-card">

                {{-- Cover Kelas --}}
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}"
                    alt="{{ $item->name }}"
                    class="class-cover">
                @else
                <div class="class-cover d-flex align-items-center justify-content-center bg-light">
                    <i class="ri-image-line fs-1 text-muted"></i>
                </div>
                @endif

                <div class="class-card-body">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="class-code">{{ $item->code }}</span>

                        @if($item->is_active)
                        <span class="badge bg-success-subtle text-success">Aktif</span>
                        @else
                        <span class="badge bg-secondary-subtle text-secondary">Tidak Aktif</span>
                        @endif
                    </div>

                    <h5 class="fw-bold mb-2">{{ $item->name }}</h5>

                    <p class="text-muted small mb-3">
                        {{ $item->description ?: 'Tidak ada deskripsi kelas.' }}
                    </p>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="class-stat">
                                <i class="ri-user-line"></i>
                                Mahasiswa
                            </div>
                            <strong>{{ $item->students_count }} / {{ $item->quota }}</strong>
                        </div>

                        <div class="col-6">
                            <div class="class-stat">
                                <i class="ri-calendar-line"></i>
                                Semester
                            </div>
                            <strong>{{ $item->semester ?: '-' }}</strong>
                        </div>

                        <div class="col-6">
                            <div class="class-stat">Tahun Akademik</div>
                            <strong>{{ $item->academic_year ?: '-' }}</strong>
                        </div>

                        <div class="col-6">
                            <div class="class-stat">Tugas / Ujian</div>
                            <strong>{{ $item->assignments_count }} / {{ $item->exams_count }}</strong>
                        </div>
                    </div>

                    <a href="{{ route('teacher.kelas.show', $item->id) }}"
                        class="btn btn-primary w-100">
                        <i class="ri-eye-line me-1"></i>
                        Lihat Detail Kelas
                    </a>

                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center bg-white rounded-3 border p-5">
                <i class="ri-book-open-line fs-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Kelas</h5>
                <p class="text-muted mb-0">
                    Saat ini belum ada kelas yang ditugaskan kepada Anda.
                </p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $kelas->links() }}
    </div>
</div>
@endsection