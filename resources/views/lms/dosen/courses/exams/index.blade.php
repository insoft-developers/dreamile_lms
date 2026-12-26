@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 80px);
        box-sizing: border-box;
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

    .exam-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 15px;
    }

    .exam-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 16px;
    }

    .exam-meta {
        font-size: 13px;
        color: #64748b;
    }

    .empty-content {
        text-align: center;
        padding: 45px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        color: #64748b;
        background: #fff;
    }
</style>

<div class="lms-content">

    <div class="mb-4">

        <a href="{{ route('teacher.courses.show', $course->id) }}"
            class="text-decoration-none text-muted small">
            <i class="ri-arrow-left-line"></i>
            Kembali ke Detail Kursus
        </a>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <div>
                <h3 class="fw-bold mb-1">Ujian Kursus</h3>
                <p class="text-muted mb-0">{{ $course->title }}</p>
            </div>

            <a href="{{ route('teacher.courses.exams.create', $course->id) }}"
                class="btn btn-primary">
                <i class="ri-add-line me-1"></i>
                Tambah Ujian
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @forelse($exams as $exam)

        <div class="exam-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div class="flex-grow-1">

                    <div class="exam-title mb-2">
                        {{ $exam->title }}
                    </div>

                    <div class="exam-meta mb-3">
                        {{ $exam->questions_count }} Soal
                        · {{ $exam->duration_minutes }} Menit
                        · Nilai lulus {{ number_format((float) $exam->passing_score, 0) }}
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        @if($exam->is_published)
                            <span class="badge bg-success-subtle text-success">
                                Published
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">
                                Draft
                            </span>
                        @endif

                        @if($exam->is_required)
                            <span class="badge bg-primary-subtle text-primary">
                                Wajib untuk Sertifikat
                            </span>
                        @else
                            <span class="badge bg-light text-secondary">
                                Tidak wajib
                            </span>
                        @endif

                    </div>

                </div>

            </div>

            @if($exam->description)
                <p class="text-muted small mt-3 mb-0">
                    {{ $exam->description }}
                </p>
            @endif

            <div class="mt-3 pt-3 border-top d-flex flex-wrap gap-2">

                <a href="{{ route('teacher.courses.exams.questions', [$course->id, $exam->id]) }}"
                    class="btn btn-sm btn-outline-primary">
                    <i class="ri-questionnaire-line me-1"></i>
                    Kelola Soal
                </a>

                <a href="{{ route('teacher.courses.exams.edit', [$course->id, $exam->id]) }}"
                    class="btn btn-sm btn-outline-warning">
                    <i class="ri-edit-line me-1"></i>
                    Edit Ujian
                </a>

                <form action="{{ route('teacher.courses.exams.destroy', [$course->id, $exam->id]) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus ujian ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="ri-delete-bin-line me-1"></i>
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="empty-content">

            <i class="ri-file-list-3-line fs-1"></i>

            <h5 class="fw-bold mt-3">Belum Ada Ujian</h5>

            <p class="mb-0">
                Belum ada ujian yang dibuat untuk kursus ini.
            </p>

        </div>

    @endforelse

    <div class="mt-3">
        {{ $exams->links() }}
    </div>

</div>

@endsection
