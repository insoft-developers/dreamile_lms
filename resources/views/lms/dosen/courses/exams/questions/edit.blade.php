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

    .form-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 25px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .option-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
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
        <a href="{{ route('teacher.courses.exams.questions', [$course->id, $exam->id]) }}"
            class="text-decoration-none text-muted small">
            <i class="ri-arrow-left-line"></i> Kembali ke Kelola Soal
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Soal</h3>
        <p class="text-muted mb-0">{{ $exam->title }}</p>
    </div>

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
        action="{{ route('teacher.courses.exams.questions.update', [$course->id, $exam->id, $question->id]) }}">

        @csrf
        @method('PUT')

        @php
            $oldOptions = old(
                'options',
                $question->options->pluck('option_text')->toArray()
            );

            $correctIndex = $question->options->search(
                fn($option) => $option->is_correct
            );

            $oldCorrect = old('correct_option', $correctIndex !== false ? $correctIndex : 0);
        @endphp

        <div class="form-card">

            <div class="mb-3">
                <label class="form-label">Jenis Soal</label>

                <select name="question_type" id="questionType" class="form-select">
                    <option value="multiple_choice"
                        @selected(old('question_type', $question->question_type) === 'multiple_choice')>
                        Pilihan Ganda
                    </option>
                    <option value="essay"
                        @selected(old('question_type', $question->question_type) === 'essay')>
                        Esai
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Pertanyaan</label>

                <textarea name="question"
                    class="form-control"
                    rows="4"
                    required
                    placeholder="Tuliskan pertanyaan ujian...">{{ old('question', $question->question) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Bobot Nilai</label>

                <input type="number"
                    name="points"
                    class="form-control"
                    min="0.01"
                    step="0.01"
                    value="{{ old('points', $question->points) }}"
                    required>
            </div>

            <div id="multipleChoiceArea">

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Pilihan Jawaban</h5>
                        <small class="text-muted">Pilih satu jawaban yang benar.</small>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-primary" id="addOption">
                        <i class="ri-add-line"></i> Tambah Pilihan
                    </button>
                </div>

                <div id="optionsContainer">

                    @foreach($oldOptions as $index => $option)

                        <div class="option-row">

                            <input type="radio"
                                name="correct_option"
                                value="{{ $index }}"
                                class="form-check-input"
                                @checked((string)$oldCorrect === (string)$index)>

                            <input type="text"
                                name="options[]"
                                class="form-control"
                                value="{{ $option }}"
                                placeholder="Pilihan {{ $index + 1 }}"
                                required>

                            <button type="button"
                                class="btn btn-outline-danger remove-option">
                                <i class="ri-delete-bin-line"></i>
                            </button>

                        </div>

                    @endforeach

                </div>

                <small class="text-muted">
                    Klik lingkaran untuk menentukan jawaban yang benar.
                </small>

            </div>

            <div class="mt-3">
                <label class="form-label">Pembahasan / Penjelasan (Opsional)</label>

                <textarea name="explanation"
                    class="form-control"
                    rows="3"
                    placeholder="Penjelasan jawaban benar...">{{ old('explanation', $question->explanation) }}</textarea>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('teacher.courses.exams.questions', [$course->id, $exam->id]) }}"
                    class="btn btn-light">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i> Simpan Perubahan
                </button>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('questionType');
    const choiceArea = document.getElementById('multipleChoiceArea');
    const optionsContainer = document.getElementById('optionsContainer');
    const addButton = document.getElementById('addOption');

    function updateType() {
        const isChoice = typeSelect.value === 'multiple_choice';

        choiceArea.style.display = isChoice ? 'block' : 'none';

        optionsContainer.querySelectorAll('input').forEach(input => {
            input.disabled = !isChoice;
            input.required = isChoice && input.type === 'text';
        });
    }

    function updateOptionIndexes() {
        const rows = optionsContainer.querySelectorAll('.option-row');

        rows.forEach((row, index) => {
            const radio = row.querySelector('input[type="radio"]');
            const text = row.querySelector('input[type="text"]');

            radio.value = index;
            text.placeholder = 'Pilihan ' + (index + 1);
        });
    }

    addButton.addEventListener('click', function () {

        const index = optionsContainer.querySelectorAll('.option-row').length;

        const row = document.createElement('div');
        row.className = 'option-row';

        row.innerHTML = `
            <input type="radio"
                name="correct_option"
                value="${index}"
                class="form-check-input">

            <input type="text"
                name="options[]"
                class="form-control"
                placeholder="Pilihan ${index + 1}"
                required>

            <button type="button"
                class="btn btn-outline-danger remove-option">
                <i class="ri-delete-bin-line"></i>
            </button>
        `;

        optionsContainer.appendChild(row);
        updateOptionIndexes();
        updateType();
    });

    optionsContainer.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-option');

        if (!button) return;

        if (optionsContainer.querySelectorAll('.option-row').length <= 2) {
            alert('Minimal harus ada 2 pilihan jawaban.');
            return;
        }

        button.closest('.option-row').remove();
        updateOptionIndexes();
    });

    typeSelect.addEventListener('change', updateType);

    updateType();
    updateOptionIndexes();

});
</script>

@endsection