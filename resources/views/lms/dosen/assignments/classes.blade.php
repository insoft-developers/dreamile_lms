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

    .teacher-class-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        width: 100%;
    }

    .teacher-class-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
        min-width: 0;
        overflow: hidden;
    }

    .class-cover {
        width: 100%;
        aspect-ratio: 370 / 200;
        object-fit: cover;
        display: block;
    }

    .class-card-body {
        padding: 20px 22px 24px;
    }

    .teacher-class-card h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 14px 0 10px;
    }

    .teacher-class-card .class-info {
        color: #7b8494;
        font-size: 13px;
        line-height: 1.6;
    }

    .teacher-class-card .btn {
        width: 100%;
        margin-top: 18px;
    }

    @media(max-width:1200px) {
        .teacher-class-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:767px) {
        .teacher-class-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="lms-content">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">{{ $judul }}</h4>
        <p class="text-muted mb-0">
            Pilih kelas untuk mengelola {{ strtolower($judul) }} pembelajaran.
        </p>
    </div>

    @if($kelas->count() > 0)

        <div class="teacher-class-grid">

            @foreach($kelas as $item)

                <div class="teacher-class-card">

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

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">
                                {{ $item->code }}
                            </span>

                            @if($item->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </div>

                        <h5>{{ $item->name }}</h5>

                        <p class="class-info mb-3">
                            {{ $item->description ?: 'Tidak ada deskripsi kelas.' }}
                        </p>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="class-info">
                                Jumlah {{ $judul }}
                            </span>

                            <strong>{{ $item->assignments_count }}</strong>
                        </div>

                        <div class="class-info">
                            {{ $item->semester ?: '-' }}
                            @if($item->academic_year)
                                | {{ $item->academic_year }}
                            @endif
                        </div>

                        <a href="{{ $type === 'assignment'
                            ? route('teacher.tugas.index', $item->id)
                            : route('teacher.ujian.index', $item->id) }}"
                           class="btn btn-primary">

                            <i class="ri-file-list-3-line me-1"></i>
                            Kelola {{ $judul }}

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="card">
            <div class="card-body text-center py-5">
                <i class="ri-book-open-line fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">Belum Ada Kelas</h5>

                <p class="text-muted mb-0">
                    Saat ini belum ada kelas aktif yang ditugaskan kepada Anda.
                </p>
            </div>
        </div>

    @endif

</div>

@endsection
