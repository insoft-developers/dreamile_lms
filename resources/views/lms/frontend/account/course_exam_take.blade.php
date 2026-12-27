@extends('lms.frontend.master')

@section('mcontent')

<style>
    .exam-take-page {
        padding: 145px 0 60px;
        min-height: 100vh;
        background: #f7f8fc;
    }

    .exam-header {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 24px 28px;
        margin-bottom: 22px;
    }

    .exam-course-name {
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .exam-title {
        color: #263248;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .exam-description {
        color: #8490a3;
        font-size: 14px;
        margin-bottom: 0;
    }

    .exam-timer {
        background: #f0f2ff;
        border: 1px solid #dfe3ff;
        border-radius: 12px;
        padding: 13px 18px;
        text-align: center;
        min-width: 145px;
    }

    .exam-timer-label {
        color: #8490a3;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .exam-timer-value {
        color: #4055b5;
        font-size: 25px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .exam-timer.warning {
        background: #fff5e8;
        border-color: #ffe0b2;
    }

    .exam-timer.warning .exam-timer-value {
        color: #d97706;
    }

    .exam-timer.danger {
        background: #fff0f0;
        border-color: #ffd1d1;
    }

    .exam-timer.danger .exam-timer-value {
        color: #dc2626;
    }

    .exam-main-card,
    .exam-navigation-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .exam-progress-heading {
        display: flex;
        justify-content: space-between;
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .exam-progress {
        height: 7px;
        background: #edf0f5;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .exam-progress-bar {
        height: 100%;
        width: 0;
        background: #4055b5;
        border-radius: 20px;
        transition: width .25s ease;
    }

    .question-item {
        display: none;
    }

    .question-item.active {
        display: block;
    }

    .question-number {
        color: #4055b5;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .question-text {
        color: #263248;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.7;
        margin-bottom: 22px;
        white-space: pre-line;
    }

    .question-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        margin-bottom: 11px;
        cursor: pointer;
        transition: .2s;
    }

    .question-option:hover {
        border-color: #aeb9ed;
        background: #f8f9ff;
    }

    .question-option.selected {
        border-color: #4055b5;
        background: #f3f5ff;
    }

    .question-option input {
        margin-top: 4px;
        accent-color: #4055b5;
    }

    .question-option span {
        color: #46536a;
        font-size: 14px;
        line-height: 1.6;
    }

    .essay-answer {
        width: 100%;
        min-height: 180px;
        padding: 15px;
        border: 1px solid #e4e8ef;
        border-radius: 10px;
        resize: vertical;
        font-size: 14px;
        color: #263248;
        outline: none;
    }

    .essay-answer:focus {
        border-color: #4055b5;
        box-shadow: 0 0 0 3px rgba(64,85,181,.08);
    }

    .exam-navigation-title {
        color: #263248;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .exam-navigation-subtitle {
        color: #8490a3;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .question-numbers {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 9px;
    }

    .question-number-btn {
        height: 42px;
        border: 1px solid #e5e9f0;
        border-radius: 9px;
        background: #fff;
        color: #667085;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .question-number-btn.active {
        background: #4055b5;
        color: #fff;
        border-color: #4055b5;
    }

    .question-number-btn.answered {
        background: #eaf7ef;
        color: #16834a;
        border-color: #c6ead3;
    }

    .question-number-btn.answered.active {
        background: #4055b5;
        color: #fff;
        border-color: #4055b5;
    }

    .exam-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 18px;
        color: #8490a3;
        font-size: 11px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 3px;
        background: #eaf7ef;
        border: 1px solid #c6ead3;
    }

    .legend-dot.current {
        background: #4055b5;
        border-color: #4055b5;
    }

    .legend-dot.empty {
        background: #fff;
        border-color: #e5e9f0;
    }

    .exam-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0f5;
    }

    .btn-exam {
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-exam:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .btn-exam-secondary {
        background: #f0f2f6;
        color: #596579;
    }

    .btn-exam-primary {
        background: #4055b5;
        color: #fff;
    }

    .btn-exam-primary:hover {
        background: #33469e;
        color: #fff;
    }

    .btn-exam-submit {
        background: #16834a;
        color: #fff;
    }

    .save-status {
        font-size: 11px;
        color: #8490a3;
        margin-top: 15px;
    }

    .save-status.saved {
        color: #16834a;
    }

    .save-status.error {
        color: #dc2626;
    }

    @media (max-width: 767px) {
        .exam-take-page {
            padding: 110px 0 35px;
        }

        .exam-header {
            padding: 20px;
        }

        .exam-header .header-content {
            flex-direction: column;
            align-items: stretch !important;
        }

        .exam-timer {
            width: 100%;
        }

        .exam-main-card,
        .exam-navigation-card {
            padding: 18px;
        }

        .question-numbers {
            grid-template-columns: repeat(5, 1fr);
        }

        .exam-title {
            font-size: 19px;
        }

        .question-text {
            font-size: 15px;
        }

        .exam-action-row {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 767px) {
    .exam-take-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}
</style>

<div class="container exam-take-page">

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">

            {{-- HEADER UJIAN --}}
            <div class="exam-header">
                <div class="d-flex justify-content-between align-items-center gap-4 header-content">

                    <div>
                        <div class="exam-course-name">
                            {{ $course->title }}
                        </div>

                        <h2 class="exam-title">
                            {{ $exam->title }}
                        </h2>

                        <p class="exam-description">
                            Silakan kerjakan seluruh soal dengan teliti.
                        </p>
                    </div>

                    <div class="exam-timer" id="examTimer">
                        <div class="exam-timer-label">
                            Sisa Waktu
                        </div>

                        <div class="exam-timer-value" id="timerValue">
                            --:--
                        </div>
                    </div>

                </div>
            </div>

            {{-- FORM PENGUMPULAN --}}
            <form
                id="examSubmitForm"
                method="POST"
                action="{{ route('lms.mahasiswa.my-courses.exams.submit', [
                    'slug' => $course->slug,
                    'attempt' => $attempt->id
                ]) }}"
            >
                @csrf
            </form>

            {{-- KONTEN UJIAN --}}
            <div class="exam-main-card">

                <div class="exam-progress-heading">
                    <span id="questionProgressText">
                        Soal 1 dari {{ $questions->count() }}
                    </span>

                    <span id="answeredCount">
                        0 dijawab
                    </span>
                </div>

                <div class="exam-progress">
                    <div class="exam-progress-bar" id="examProgressBar"></div>
                </div>

                @foreach($questions as $index => $question)

                    @php
                        $savedAnswer = $answers->get($question->id);
                    @endphp

                    <div
                        class="question-item {{ $index === 0 ? 'active' : '' }}"
                        data-question-index="{{ $index }}"
                        data-question-id="{{ $question->id }}"
                        data-question-type="{{ $question->question_type }}"
                    >

                        <div class="question-number">
                            PERTANYAAN {{ $index + 1 }}
                        </div>

                        <div class="question-text">
                            {{ $question->question }}
                        </div>

                        @if($question->question_type === 'multiple_choice')

                            <div class="question-options">

                                @foreach($question->options as $option)

                                    <label class="question-option {{ $savedAnswer && $savedAnswer->selected_option_id == $option->id ? 'selected' : '' }}">

                                        <input
                                            type="radio"
                                            name="question_{{ $question->id }}"
                                            value="{{ $option->id }}"
                                            class="answer-radio"
                                            data-question-id="{{ $question->id }}"
                                            {{ $savedAnswer && $savedAnswer->selected_option_id == $option->id ? 'checked' : '' }}
                                        >

                                        <span>
                                            {{ $option->option_text }}
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        @elseif($question->question_type === 'essay')

                            <textarea
                                class="essay-answer"
                                data-question-id="{{ $question->id }}"
                                placeholder="Tuliskan jawaban Anda di sini..."
                            >{{ $savedAnswer->answer_text ?? '' }}</textarea>

                        @endif

                    </div>

                @endforeach

                <div class="save-status" id="saveStatus">
                    <i class="fas fa-cloud"></i>
                    Jawaban akan tersimpan otomatis.
                </div>

                {{-- NAVIGASI SOAL --}}
                <div class="exam-action-row">

                    <button
                        type="button"
                        class="btn-exam btn-exam-secondary"
                        id="previousQuestion"
                    >
                        <i class="fas fa-arrow-left"></i>
                        Sebelumnya
                    </button>

                    <button
                        type="button"
                        class="btn-exam btn-exam-primary"
                        id="nextQuestion"
                    >
                        Selanjutnya
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <button
                        type="button"
                        class="btn-exam btn-exam-submit"
                        id="submitExam"
                    >
                        <i class="fas fa-paper-plane"></i>
                        Kumpulkan Ujian
                    </button>

                </div>

            </div>

            {{-- NOMOR SOAL --}}
            <div class="exam-navigation-card">

                <div class="exam-navigation-title">
                    Navigasi Soal
                </div>

                <div class="exam-navigation-subtitle">
                    Pilih nomor soal untuk berpindah ke pertanyaan.
                </div>

                <div class="question-numbers" id="questionNumbers">

                    @foreach($questions as $index => $question)

                        @php
                            $savedAnswer = $answers->get($question->id);

                            $isAnswered = $question->question_type === 'essay'
                                ? !empty(trim($savedAnswer->answer_text ?? ''))
                                : !empty($savedAnswer->selected_option_id ?? null);
                        @endphp

                        <button
                            type="button"
                            class="question-number-btn
                                {{ $index === 0 ? 'active' : '' }}
                                {{ $isAnswered ? 'answered' : '' }}"
                            data-go-to="{{ $index }}"
                        >
                            {{ $index + 1 }}
                        </button>

                    @endforeach

                </div>

                <div class="exam-legend">
                    <div class="legend-item">
                        <span class="legend-dot current"></span>
                        Sedang dibuka
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot"></span>
                        Sudah dijawab
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot empty"></span>
                        Belum dijawab
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const questions = Array.from(
        document.querySelectorAll('.question-item')
    );

    const numberButtons = Array.from(
        document.querySelectorAll('.question-number-btn')
    );

    const timerBox = document.getElementById('examTimer');
    const timerValue = document.getElementById('timerValue');
    const progressBar = document.getElementById('examProgressBar');

    const answerUrl = @json(route(
        'lms.mahasiswa.my-courses.exams.answer',
        [
            'slug' => $course->slug,
            'attempt' => $attempt->id
        ]
    ));

    const expiresAt = Number(
        @json($attempt->expires_at->timestamp * 1000)
    );

    const csrfToken = @json(csrf_token());

    let currentQuestion = 0;
    let saveTimers = {};
    let pendingSaves = 0;
    let expired = false;
    let submitting = false;

    const saveStatus = document.getElementById('saveStatus');

    function updateProgress() {

        const total = questions.length;
        const answered = numberButtons.filter(
            button => button.classList.contains('answered')
        ).length;

        document.getElementById('questionProgressText').textContent =
            'Soal ' + (currentQuestion + 1) + ' dari ' + total;

        document.getElementById('answeredCount').textContent =
            answered + ' dijawab';

        progressBar.style.width =
            ((currentQuestion + 1) / total * 100) + '%';
    }

    function showQuestion(index) {

        if (index < 0 || index >= questions.length) return;

        currentQuestion = index;

        questions.forEach((question, i) => {
            question.classList.toggle('active', i === index);
        });

        numberButtons.forEach((button, i) => {
            button.classList.toggle('active', i === index);
        });

        document.getElementById('previousQuestion').disabled =
            index === 0;

        document.getElementById('nextQuestion').disabled =
            index === questions.length - 1;

        updateProgress();
    }

    function markAnswered(questionId, answered) {

        const questionIndex = questions.findIndex(
            question => question.dataset.questionId == questionId
        );

        if (questionIndex === -1) return;

        numberButtons[questionIndex].classList.toggle(
            'answered',
            answered
        );

        updateProgress();
    }

    function setSaveStatus(message, type = '') {

        saveStatus.className = 'save-status';

        if (type) {
            saveStatus.classList.add(type);
        }

        saveStatus.innerHTML = message;
    }

    async function saveAnswer(questionElement) {

        if (expired || submitting) return;

        const questionId = questionElement.dataset.questionId;
        const questionType = questionElement.dataset.questionType;

        let selectedOptionId = null;
        let answerText = null;
        let answered = false;

        if (questionType === 'multiple_choice') {

            const selected = questionElement.querySelector(
                'input[type="radio"]:checked'
            );

            selectedOptionId = selected ? selected.value : null;
            answered = !!selected;

        } else if (questionType === 'essay') {

            const textarea = questionElement.querySelector('textarea');

            answerText = textarea ? textarea.value : '';
            answered = answerText.trim().length > 0;
        }

        pendingSaves++;

        setSaveStatus(
            '<i class="fas fa-sync fa-spin"></i> Menyimpan jawaban...'
        );

        try {

            const response = await fetch(answerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    question_id: questionId,
                    selected_option_id: selectedOptionId,
                    answer_text: answerText
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {

                if (result.finished) {
                    expired = true;
                    window.location.reload();
                    return;
                }

                throw new Error(
                    result.message || 'Gagal menyimpan jawaban.'
                );
            }

            markAnswered(questionId, answered);

            setSaveStatus(
                '<i class="fas fa-check-circle"></i> Jawaban tersimpan.',
                'saved'
            );

        } catch (error) {

            setSaveStatus(
                '<i class="fas fa-exclamation-circle"></i> ' +
                error.message +
                ' Silakan coba kembali.',
                'error'
            );

        } finally {

            pendingSaves = Math.max(0, pendingSaves - 1);
        }
    }

    function scheduleSave(questionElement) {

        const questionId = questionElement.dataset.questionId;

        clearTimeout(saveTimers[questionId]);

        saveTimers[questionId] = setTimeout(function () {
            saveAnswer(questionElement);
        }, 600);
    }

    // Pilihan ganda
    document.querySelectorAll('.answer-radio').forEach(radio => {

        radio.addEventListener('change', function () {

            const questionElement = this.closest('.question-item');

            questionElement.querySelectorAll('.question-option')
                .forEach(option => {
                    option.classList.remove('selected');
                });

            this.closest('.question-option')
                .classList.add('selected');

            scheduleSave(questionElement);
        });

    });

    // Jawaban esai
    document.querySelectorAll('.essay-answer').forEach(textarea => {

        textarea.addEventListener('input', function () {

            scheduleSave(this.closest('.question-item'));

        });

    });

    // Navigasi soal
    document.getElementById('previousQuestion')
        .addEventListener('click', function () {
            showQuestion(currentQuestion - 1);
        });

    document.getElementById('nextQuestion')
        .addEventListener('click', function () {
            showQuestion(currentQuestion + 1);
        });

    numberButtons.forEach(button => {

        button.addEventListener('click', function () {
            showQuestion(Number(this.dataset.goTo));
        });

    });

    // Timer berdasarkan waktu berakhir dari server
    function updateTimer() {

        if (expired || submitting) return;

        const remaining = Math.max(
            0,
            Math.floor((expiresAt - Date.now()) / 1000)
        );

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        timerValue.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        timerBox.classList.remove('warning', 'danger');

        if (remaining <= 60) {
            timerBox.classList.add('danger');
        } else if (remaining <= 300) {
            timerBox.classList.add('warning');
        }

        if (remaining <= 0) {
            expired = true;
            setSaveStatus(
                '<i class="fas fa-clock"></i> Waktu ujian habis. Mengumpulkan ujian...'
            );
            submitExam(true);
        }
    }

    // Pengumpulan ujian
    async function submitExam(isAutomatic = false) {

        if (submitting) return;

        if (!isAutomatic) {

            const unanswered = numberButtons.filter(
                button => !button.classList.contains('answered')
            ).length;

            let message = 'Apakah Anda yakin ingin mengumpulkan ujian?';

            if (unanswered > 0) {
                message += '\n\nMasih ada ' + unanswered +
                    ' soal yang belum dijawab.';
            }

            if (!confirm(message)) return;
        }

        submitting = true;

        document.getElementById('submitExam').disabled = true;

        // Selesaikan penyimpanan jawaban yang masih tertunda.
        Object.values(saveTimers).forEach(timer => {
            clearTimeout(timer);
        });

        const pendingQuestions = questions.filter(question => {

            const id = question.dataset.questionId;

            const hasPendingTimer = saveTimers[id];

            return !!hasPendingTimer;
        });

        const savePromises = pendingQuestions.map(question => {
            return saveAnswer(question);
        });

        await Promise.all(savePromises);

        // Tunggu request penyimpanan yang sudah berjalan.
        while (pendingSaves > 0) {
            await new Promise(resolve => setTimeout(resolve, 100));
        }

        document.getElementById('examSubmitForm').submit();
    }

    document.getElementById('submitExam')
        .addEventListener('click', function () {
            submitExam(false);
        });

    // Mulai halaman
    showQuestion(0);
    updateTimer();

    const timerInterval = setInterval(function () {

        updateTimer();

        if (expired || submitting) {
            clearInterval(timerInterval);
        }

    }, 1000);

});
</script>

@endsection
