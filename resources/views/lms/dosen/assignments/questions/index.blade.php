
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

    .question-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0,0,0,.025);
    }

    .question-image {
        max-width: 150px;
        max-height: 100px;
        object-fit: contain;
        border-radius: 8px;
        margin-top: 8px;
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

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Soal</h4>
            <p class="text-muted mb-0">
                {{ $assignment->title }} |
                Kelas {{ $kelas->name }}
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ $assignment->type === 'assignment'
                ? route('teacher.tugas.index', $kelas->id)
                : route('teacher.ujian.index', $kelas->id) }}"
               class="btn btn-light">
                <i class="ri-arrow-left-line me-1"></i> Kembali
            </a>

            <a href="{{ route('teacher.assignment.questions.create', [
                $kelas->id,
                $assignment->id
            ]) }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Tambah Soal
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="question-card">

        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-bold mb-0">Soal {{ $assignment->title }}</h5>
            <span class="badge bg-primary">
                {{ $questions->total() }} Soal
            </span>
        </div>

        @forelse($questions as $index => $question)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <strong>
                            Soal {{ $questions->firstItem() + $index }}
                        </strong>

                        @if($question->type === 'multiple_choice')
                            <span class="badge bg-info ms-2">Pilihan Ganda</span>
                        @else
                            <span class="badge bg-secondary ms-2">Essay</span>
                        @endif

                        <span class="badge bg-warning text-dark ms-1">
                            {{ $question->points }} Poin
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('teacher.assignment.questions.edit', [
                            $kelas->id,
                            $assignment->id,
                            $question->id
                        ]) }}" class="btn btn-sm btn-warning">
                            <i class="ri-edit-line"></i>
                        </a>

                        <form method="POST"
                              action="{{ route('teacher.assignment.questions.destroy', [
                                  $kelas->id,
                                  $assignment->id,
                                  $question->id
                              ]) }}"
                              onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    {!! nl2br(e($question->question)) !!}
                </div>

                @if($question->question_image)
                    <div>
                        <img src="{{ asset('storage/' . $question->question_image) }}"
                             class="question-image"
                             alt="Gambar soal">
                    </div>
                @endif

                @if($question->type === 'multiple_choice')
                    <div class="mt-3">
                        @foreach(['A','B','C','D'] as $option)
                            <div class="mb-2">
                                <strong>{{ $option }}.</strong>
                                {{ $question->options[$option] ?? '-' }}

                                @if(!empty($question->option_images[$option]))
                                    <div>
                                        <img src="{{ asset('storage/' . $question->option_images[$option]) }}"
                                             class="question-image"
                                             alt="Gambar pilihan {{ $option }}">
                                    </div>
                                @endif

                                @if($question->correct_answer === $option)
                                    <span class="badge bg-success ms-2">
                                        Kunci Jawaban
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

        @empty
            <div class="text-center py-5">
                <i class="ri-question-answer-line fs-1 text-muted"></i>
                <h6 class="fw-bold mt-2">Belum Ada Soal</h6>
                <p class="text-muted">
                    Silakan tambahkan soal untuk tugas atau ujian ini.
                </p>
            </div>
        @endforelse

        <div class="d-flex justify-content-end mt-3">
            {{ $questions->links() }}
        </div>

    </div>
</div>
@endsection
