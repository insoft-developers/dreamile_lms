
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

    .question-card {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
    }

    .option-box {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .required-label {
        color: #dc3545;
    }
</style>

@php
    $isEdit = isset($question);
    $options = $question->options ?? [];
    $optionImages = $question->option_images ?? [];
@endphp

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="mb-1">
                {{ $isEdit ? 'Edit Soal' : 'Tambah Soal' }}
            </h4>
            <div class="text-muted">
                {{ $assignment->title }} - {{ $kelas->name }}
            </div>
        </div>

        <a href="{{ route('teacher.assignment.questions.index', [$kelas->id, $assignment->id]) }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="question-card">

        <form method="POST"
              action="{{ $isEdit
                ? route('teacher.assignment.questions.update', [$kelas->id, $assignment->id, $question->id])
                : route('teacher.assignment.questions.store', [$kelas->id, $assignment->id]) }}"
              enctype="multipart/form-data">

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="row">

                <div class="col-md-8 mb-3">
                    <label class="form-label">
                        Jenis Soal <span class="required-label">*</span>
                    </label>

                    <select name="type" id="questionType" class="form-control" required>
                        <option value="multiple_choice"
                            {{ old('type', $question->type ?? 'multiple_choice') == 'multiple_choice' ? 'selected' : '' }}>
                            Pilihan Ganda
                        </option>

                        <option value="essay"
                            {{ old('type', $question->type ?? '') == 'essay' ? 'selected' : '' }}>
                            Esai
                        </option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Poin Soal <span class="required-label">*</span>
                    </label>

                    <input type="number"
                           name="points"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           value="{{ old('points', $question->points ?? 1) }}"
                           required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">
                    Pertanyaan <span class="required-label">*</span>
                </label>

                <textarea name="question"
                          class="form-control"
                          rows="5"
                          required>{{ old('question', $question->question ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Gambar Pertanyaan (Opsional)</label>

                <input type="file"
                       name="question_image"
                       class="form-control"
                       accept="image/*">

                @if($isEdit && $question->question_image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$question->question_image) }}"
                             style="max-width:180px;max-height:150px;border-radius:8px;">
                    </div>
                @endif
            </div>

            <div id="multipleChoiceSection">

                <hr>

                <h5 class="mb-3">Pilihan Jawaban</h5>

                @foreach(['A','B','C','D'] as $option)
                    <div class="option-box">

                        <div class="d-flex align-items-center mb-2">
                            <strong class="mr-3">Pilihan {{ $option }}</strong>
                            <span style="margin-left: 10px;"></span>
                            <label class="mb-0">
                                <input type="radio"
                                       name="correct_answer"
                                       value="{{ $option }}"
                                       {{ old('correct_answer', $question->correct_answer ?? '') == $option ? 'checked' : '' }}>
                                Jadikan jawaban benar
                            </label>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Teks Jawaban {{ $option }}</label>

                            <textarea name="options[{{ $option }}]"
                                      class="form-control"
                                      rows="2">{{ old("options.$option", $options[$option] ?? '') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label">
                                Gambar Jawaban {{ $option }} (Opsional)
                            </label>

                            <input type="file"
                                   name="option_images[{{ $option }}]"
                                   class="form-control"
                                   accept="image/*">

                            @if($isEdit && !empty($optionImages[$option]))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$optionImages[$option]) }}"
                                         style="max-width:140px;max-height:120px;border-radius:8px;">
                                </div>
                            @endif
                        </div>

                    </div>
                @endforeach

                <div class="alert alert-info">
                    Pilih satu jawaban yang benar dengan mencentang
                    <strong>Jadikan jawaban benar</strong>.
                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Soal' }}
                </button>
            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('questionType');
    const multipleChoiceSection = document.getElementById('multipleChoiceSection');

    function toggleQuestionType() {
        const isMultipleChoice = typeSelect.value === 'multiple_choice';

        multipleChoiceSection.style.display = isMultipleChoice ? 'block' : 'none';

        multipleChoiceSection.querySelectorAll('textarea, input[type="file"], input[type="radio"]')
            .forEach(function (element) {
                element.disabled = !isMultipleChoice;
            });
    }

    typeSelect.addEventListener('change', toggleQuestionType);
    toggleQuestionType();
});
</script>
@endsection
