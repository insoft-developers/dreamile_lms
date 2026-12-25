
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
        padding: 20px 24px 24px;
    }

    .teacher-class-card h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 12px 0;
    }

    .teacher-class-card .class-info {
        color: #7b8494;
        font-size: 13px;
    }

    .teacher-class-card .btn {
        width: 100%;
        margin-top: 18px;
    }

    .grade-stat {
        background: #f7f9fc;
        border-radius: 9px;
        padding: 12px;
        text-align: center;
        flex: 1;
    }

    .grade-stat strong {
        display: block;
        font-size: 20px;
        color: #263248;
    }

    .grade-stat span {
        font-size: 12px;
        color: #7b8494;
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

        .class-card-body {
            padding: 18px;
        }
    }
</style>

<div class="lms-content">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Rekap Nilai</h4>
        <p class="text-muted mb-0">
            Pilih kelas untuk melihat dan memantau hasil penilaian siswa.
        </p>
    </div>

    @if($classes->count() > 0)

    <div class="teacher-class-grid">

        @foreach($classes as $kelas)
        <div class="teacher-class-card">

            {{-- Cover Kelas --}}
            @if($kelas->image)
                <img src="{{ asset('storage/' . $kelas->image) }}"
                     alt="{{ $kelas->name }}"
                     class="class-cover">
            @else
                <div class="class-cover d-flex align-items-center justify-content-center bg-light">
                    <i class="ri-bar-chart-box-line fs-1 text-muted"></i>
                </div>
            @endif

            <div class="class-card-body">

                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">
                        {{ $kelas->code }}
                    </span>

                    @if($kelas->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </div>

                <h5>{{ $kelas->name }}</h5>

                <p class="class-info mb-3">
                    {{ $kelas->description ?: 'Tidak ada deskripsi kelas.' }}
                </p>

                <div class="d-flex gap-2 mb-3">

                    <div class="grade-stat">
                        <strong>{{ $kelas->active_students_count }}</strong>
                        <span>Siswa Aktif</span>
                    </div>

                    <div class="grade-stat">
                        <strong>{{ $kelas->assignments_count }}</strong>
                        <span>Tugas</span>
                    </div>

                    <div class="grade-stat">
                        <strong>{{ $kelas->exams_count }}</strong>
                        <span>Ujian</span>
                    </div>

                </div>

                <div class="class-info">
                    {{ $kelas->semester ?: '-' }}
                    @if($kelas->academic_year)
                        | {{ $kelas->academic_year }}
                    @endif
                </div>

                <a href="{{ route('teacher.nilai.index', $kelas->id) }}"
                   class="btn btn-primary">
                    <i class="ri-bar-chart-box-line me-1"></i>
                    Lihat Rekap Nilai
                </a>

            </div>
        </div>
        @endforeach

    </div>

    @else

    <div class="card">
        <div class="card-body text-center py-5">
            <i class="ri-bar-chart-box-line fs-1 text-muted"></i>
            <h5 class="fw-bold mt-3">Belum Ada Kelas</h5>
            <p class="text-muted mb-0">
                Saat ini belum ada kelas yang ditugaskan kepada Anda.
            </p>
        </div>
    </div>

    @endif

</div>
@endsection
