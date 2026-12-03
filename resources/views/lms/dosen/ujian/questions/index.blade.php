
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

    .option-item {
        padding: 10px 12px;
        border: 1px solid #edf0f4;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .option-correct {
        background: #f0fdf4;
        border-color: #bbf7d0;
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

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Soal Ujian</h4>
            <p class="text-muted mb-0">
                {{ $exam->title }} |
                Kelas {{ $kelas->name }}
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('teacher.ujian.index', $kelas->id) }}"
               class="btn btn-light">
                <i class="ri-arrow-left-line me-1"></i>
                Kembali
            </a>

            <a href="{{ route('teacher.ujian.questions.create', [
                $kelas->id,
                $exam->id
            ]) }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i>
                Tambah Soal
            </a>
        </div>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI UJIAN --}}
    <div class="question-card mb-4">
        <div class="row">
            <div class="col-md-5 mb-3 mb-md-0">
                <small class="text-muted">Nama Ujian</small>
                <h6 class="fw-bold mb-0">{{ $exam->title }}</h6>
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <small class="text-muted">Kelas</small>
                <h6 class="fw-bold mb-0">{{ $kelas->name }}</h6>
            </div>

            <div class="col-md-2 mb-3 mb-md-0">
                <small class="text-muted">Total Soal</small>
                <h6 class="fw-bold mb-0">{{ $questions->total() }} Soal</h6>
            </div>

            <div class="col-md-2">
                <small class="text-muted">Durasi</small>
                <h6 class="fw-bold mb-0">
                    {{ $exam->duration_minutes }} Menit
                </h6>
            </div>
        </div>
    </div>

    {{-- DAFTAR SOAL --}}
    <div class="question-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Pertanyaan</h5>

            <span class="badge bg-primary">
                {{ $questions->total() }} Soal
            </span>
        </div>

        @forelse($questions as $index => $question)

            <div class="border rounded p-3 mb-3">

                {{-- JUDUL DAN AKSI --}}
                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <strong>
                            Soal {{ $questions->firstItem() + $index }}
                        </strong>

                        @if($question->type === 'multiple_choice')
                            <span class="badge bg-info ms-2">
                                Pilihan Ganda
                            </span>
                        @else
                            <span class="badge bg-secondary ms-2">
                                Essay
                            </span>
                        @endif

                        <span class="badge bg-warning text-dark ms-1">
                            {{ $question->points }} Poin
                        </span>
                    </div>

                    <div class="d-flex gap-2">

                        {{-- EDIT --}}
                        <a href="{{ route('teacher.ujian.questions.edit', [
                            $kelas->id,
                            $exam->id,
                            $question->id
                        ]) }}"
                           class="btn btn-sm btn-warning"
                           title="Edit Soal">
                            <i class="ri-edit-line"></i>
                        </a>

                        {{-- HAPUS --}}
                        <form method="POST"
                              action="{{ route('teacher.ujian.questions.destroy', [
                                  $kelas->id,
                                  $exam->id,
                                  $question->id
                              ]) }}"
                              onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-danger"
                                    title="Hapus Soal">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </form>

                    </div>
                </div>

                {{-- PERTANYAAN --}}
                <div class="mt-3">
                    {!! nl2br(e($question->question ?? '')) !!}
                </div>

                {{-- GAMBAR SOAL --}}
                @if($question->question_image)
                    <div>
                        <img src="{{ asset('storage/' . $question->question_image) }}"
                             class="question-image"
                             alt="Gambar soal">
                    </div>
                @endif

                {{-- PILIHAN JAWABAN --}}
                @if($question->type === 'multiple_choice')

                    <div class="mt-3">

                        @foreach(['A', 'B', 'C', 'D'] as $option)

                            <div class="option-item
                                {{ $question->correct_answer === $option ? 'option-correct' : '' }}">

                                <div class="d-flex flex-wrap align-items-center gap-2">

                                    <strong>{{ $option }}.</strong>

                                    <span>
                                        {{ $question->options[$option] ?? '-' }}
                                    </span>

                                    @if($question->correct_answer === $option)
                                        <span class="badge bg-success">
                                            Kunci Jawaban
                                        </span>
                                    @endif

                                </div>

                                @if(!empty($question->option_images[$option]))
                                    <div>
                                        <img src="{{ asset('storage/' . $question->option_images[$option]) }}"
                                             class="question-image"
                                             alt="Gambar pilihan {{ $option }}">
                                    </div>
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
                    Silakan tambahkan soal untuk ujian ini.
                </p>

                <a href="{{ route('teacher.ujian.questions.create', [
                    $kelas->id,
                    $exam->id
                ]) }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i>
                    Tambah Soal Pertama
                </a>
            </div>

        @endforelse

        <div class="d-flex justify-content-end mt-3">
            {{ $questions->links() }}
        </div>

    </div>

</div>
@endsection
