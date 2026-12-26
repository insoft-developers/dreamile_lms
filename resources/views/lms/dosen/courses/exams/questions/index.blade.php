@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 50px;
        min-height: calc(100vh - 80px);
        box-sizing: border-box;
    }

    .question-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        padding: 20px;
        margin-bottom: 14px;
    }

    .question-number {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #eef2ff;
        color: #4f46e5;
        font-weight: 700;
        flex-shrink: 0;
    }

    .question-option {
        padding: 9px 12px;
        background: #f8fafc;
        border-radius: 8px;
        margin-top: 7px;
        font-size: 13px;
    }

    .empty-content {
        text-align: center;
        padding: 45px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #fff;
        color: #64748b;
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
</style>

<div class="lms-content">

    <div class="mb-4">

        <a href="{{ route('teacher.courses.exams.index', $course->id) }}"
            class="text-decoration-none text-muted small">
            <i class="ri-arrow-left-line"></i> Kembali ke Daftar Ujian
        </a>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <div>
                <h3 class="fw-bold mb-1">Kelola Soal</h3>
                <p class="text-muted mb-0">{{ $exam->title }}</p>
            </div>

            <a href="{{ route('teacher.courses.exams.questions.create', [$course->id, $exam->id]) }}"
                class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Tambah Soal
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="ri-error-warning-line me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex flex-wrap gap-3 mb-3 text-muted small">
        <span>
            <i class="ri-question-line"></i>
            {{ $exam->questions->count() }} Soal
        </span>

        <span>
            <i class="ri-time-line"></i>
            {{ $exam->duration_minutes }} Menit
        </span>

        <span>
            <i class="ri-check-line"></i>
            Nilai lulus {{ number_format((float)$exam->passing_score, 0) }}
        </span>
    </div>

    @forelse($exam->questions as $index => $question)

        <div class="question-card">

            <div class="d-flex gap-3">

                <div class="question-number">
                    {{ $index + 1 }}
                </div>

                <div class="flex-grow-1">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <div class="fw-bold">
                            {{ $question->question }}
                        </div>

                        <span class="badge bg-primary-subtle text-primary">
                            {{ number_format((float)$question->points, 2) }} poin
                        </span>

                    </div>

                    <div class="small text-muted mt-2 mb-3">
                        @if($question->question_type === 'multiple_choice')
                            <span class="badge bg-info-subtle text-info">Pilihan Ganda</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Esai</span>
                        @endif
                    </div>

                    @foreach($question->options as $option)

                        <div class="question-option d-flex align-items-center gap-2">

                            @if($option->is_correct)
                                <i class="ri-checkbox-circle-fill text-success"></i>
                            @else
                                <i class="ri-circle-line text-muted"></i>
                            @endif

                            {{ $option->option_text }}

                            @if($option->is_correct)
                                <span class="badge bg-success-subtle text-success ms-auto">
                                    Jawaban benar
                                </span>
                            @endif

                        </div>

                    @endforeach

                    @if($question->explanation)
                        <div class="small text-muted mt-3">
                            <strong>Pembahasan:</strong>
                            {{ $question->explanation }}
                        </div>
                    @endif

                    <hr class="my-3">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('teacher.courses.exams.questions.edit', [$course->id, $exam->id, $question->id]) }}"
                            class="btn btn-sm btn-outline-primary">
                            <i class="ri-edit-line me-1"></i> Edit
                        </a>

                        <form method="POST"
                            action="{{ route('teacher.courses.exams.questions.destroy', [$course->id, $exam->id, $question->id]) }}"
                            onsubmit="return confirm('Yakin ingin menghapus soal ini? Pilihan jawabannya juga akan dihapus.');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="ri-delete-bin-line me-1"></i> Hapus
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="empty-content">
            <i class="ri-questionnaire-line fs-1"></i>
            <h5 class="fw-bold mt-3">Belum Ada Soal</h5>
            <p class="mb-3">Mulai tambahkan soal untuk ujian ini.</p>

            <a href="{{ route('teacher.courses.exams.questions.create', [$course->id, $exam->id]) }}"
                class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Tambah Soal Pertama
            </a>
        </div>

    @endforelse

</div>

@endsection