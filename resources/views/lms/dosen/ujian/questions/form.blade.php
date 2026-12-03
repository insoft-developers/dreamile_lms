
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

    .form-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,.025);
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 7px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 12px;
    }

    .option-box {
        border: 1px solid #e9edf3;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 12px;
        background: #fff;
    }

    .option-letter {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #6366f1;
        font-weight: 700;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .current-image {
        max-width: 180px;
        max-height: 120px;
        object-fit: contain;
        display: block;
        margin-top: 10px;
        border: 1px solid #e9edf3;
        border-radius: 8px;
        padding: 5px;
    }

    .section-title {
        font-weight: 700;
        font-size: 15px;
        margin-bottom: 15px;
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

        .form-card {
            padding: 16px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                {{ $question ? 'Edit Soal Ujian' : 'Tambah Soal Ujian' }}
            </h4>

            <p class="text-muted mb-0">
                {{ $exam->title }} | Kelas {{ $kelas->name }}
            </p>
        </div>

        <a href="{{ route('teacher.ujian.questions.index', [
            $kelas->id,
            $exam->id
        ]) }}" class="btn btn-light mt-3 mt-md-0">
            <i class="ri-arrow-left-line me-1"></i>
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $question
              ? route('teacher.ujian.questions.update', [
                    $kelas->id,
                    $exam->id,
                    $question->id
                ])
              : route('teacher.ujian.questions.store', [
                    $kelas->id,
                    $exam->id
                ]) }}"
          enctype="multipart/form-data">

        @csrf

        @if($question)
            @method('PUT')
        @endif

        <div class="form-card">

            {{-- JENIS SOAL --}}
            <div class="section-title">
                <i class="ri-file-list-3-line me-1"></i>
                Informasi Soal
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Soal *</label>

                    <select name="type" id="questionType" class="form-select" required>
                        <option value="multiple_choice"
                            {{ old('type', $question->type ?? 'multiple_choice') === 'multiple_choice' ? 'selected' : '' }}>
                            Pilihan Ganda
                        </option>

                        <option value="essay"
                            {{ old('type', $question->type ?? '') === 'essay' ? 'selected' : '' }}>
                            Essay
                        </option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Poin *</label>

                    <input type="number"
                           name="points"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           value="{{ old('points', $question->points ?? 1) }}"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Urutan Soal</label>

                    <input type="number"
                           name="sort_order"
                           class="form-control"
                           min="0"
                           value="{{ old('sort_order', $question->sort_order ?? 0) }}">
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Pertanyaan</label>

                    <textarea name="question"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan pertanyaan ujian...">{{ old('question', $question->question ?? '') }}</textarea>
                </div>

                <div class="col-12 mb-4">
                    <label class="form-label">Gambar Pertanyaan</label>

                    <input type="file"
                           name="question_image"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">

                    <small class="text-muted">
                        Format JPG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @if($question && $question->question_image)
                        <div class="mt-2">
                            <small class="text-muted">Gambar saat ini:</small>
                            <img src="{{ asset('storage/' . $question->question_image) }}"
                                 class="current-image"
                                 alt="Gambar pertanyaan">
                        </div>
                    @endif
                </div>

            </div>

            {{-- PILIHAN GANDA --}}
            <div id="multipleChoiceSection">

                <hr>

                <div class="section-title mt-3">
                    <i class="ri-list-check me-1"></i>
                    Pilihan Jawaban
                </div>

                <div class="alert alert-info">
                    Masukkan pilihan jawaban A sampai D, kemudian tentukan
                    salah satu sebagai kunci jawaban.
                </div>

                @foreach(['A', 'B', 'C', 'D'] as $option)

                    <div class="option-box">

                        <div class="d-flex align-items-start gap-3">

                            <div class="option-letter">
                                {{ $option }}
                            </div>

                            <div class="flex-grow-1">

                                <div class="mb-3">
                                    <label class="form-label">
                                        Jawaban {{ $option }}
                                    </label>

                                    <textarea name="options[{{ $option }}]"
                                              class="form-control"
                                              rows="2"
                                              placeholder="Masukkan pilihan jawaban {{ $option }}">{{ old('options.' . $option, data_get($question->options ?? [], $option, '')) }}</textarea>
                                </div>

                                <div>
                                    <label class="form-label">
                                        Gambar Pilihan {{ $option }}
                                    </label>

                                    <input type="file"
                                           name="option_images[{{ $option }}]"
                                           class="form-control"
                                           accept="image/jpeg,image/png,image/webp">

                                    @if($question && !empty($question->option_images[$option]))
                                        <div class="mt-2">
                                            <small class="text-muted">Gambar saat ini:</small>
                                            <img src="{{ asset('storage/' . $question->option_images[$option]) }}"
                                                 class="current-image"
                                                 alt="Gambar pilihan {{ $option }}">
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>

                    </div>

                @endforeach

                <div class="mb-4">
                    <label class="form-label">Kunci Jawaban *</label>

                    <select name="correct_answer"
                            id="correctAnswer"
                            class="form-select">

                        <option value="">-- Pilih Jawaban Benar --</option>

                        @foreach(['A', 'B', 'C', 'D'] as $option)
                            <option value="{{ $option }}"
                                {{ old('correct_answer', $question->correct_answer ?? '') === $option ? 'selected' : '' }}>
                                Jawaban {{ $option }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            {{-- INFORMASI ESSAY --}}
            <div id="essaySection" style="display:none;">
                <hr>

                <div class="alert alert-warning">
                    <i class="ri-information-line me-1"></i>
                    Soal essay akan diperiksa dan diberikan nilai secara manual
                    oleh Dosen.
                </div>
            </div>

            {{-- TOMBOL --}}
            <hr>

            <div class="d-flex justify-content-end gap-2 mt-3">

                <a href="{{ route('teacher.ujian.questions.index', [
                    $kelas->id,
                    $exam->id
                ]) }}" class="btn btn-light">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i>

                    {{ $question ? 'Simpan Perubahan' : 'Simpan Soal' }}
                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const questionType = document.getElementById('questionType');
    const multipleChoiceSection = document.getElementById('multipleChoiceSection');
    const essaySection = document.getElementById('essaySection');
    const correctAnswer = document.getElementById('correctAnswer');

    function toggleQuestionType() {

        if (questionType.value === 'multiple_choice') {
            multipleChoiceSection.style.display = 'block';
            essaySection.style.display = 'none';

            correctAnswer.required = true;

        } else {
            multipleChoiceSection.style.display = 'none';
            essaySection.style.display = 'block';

            correctAnswer.required = false;
            correctAnswer.value = '';
        }
    }

    questionType.addEventListener('change', toggleQuestionType);

    toggleQuestionType();

});
</script>
@endpush
