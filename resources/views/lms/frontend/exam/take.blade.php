@extends('lms.frontend.master')

@section('mcontent')

@php
    $questionCount = $questions->count();
    $firstQuestion = $questions->first();
    $expiresAt = $attempt->expires_at->timestamp * 1000;
@endphp

<style>
    .take-exam {
        min-height: 100vh;
        padding: 115px 0 35px;
        background: #fff;
        color: #263248;
    }

    .exam-topbar {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 12px;
        padding: 17px 22px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .exam-topbar h4 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .exam-topbar small {
        color: #8490a3;
        font-size: 11px;
    }

    .exam-timer {
        background: #eef1ff;
        border: 1px solid #dfe5ff;
        color: #4055b5;
        padding: 10px 16px;
        border-radius: 9px;
        text-align: center;
        min-width: 125px;
    }

    .exam-timer small {
        display: block;
        color: #6576bd;
        font-size: 10px;
        margin-bottom: 3px;
    }

    .exam-timer strong {
        font-size: 21px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .exam-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 260px;
        gap: 18px;
        align-items: start;
    }

    .exam-question-panel,
    .exam-navigation-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 12px;
        padding: 23px;
    }

    .question-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 22px;
    }

    .question-heading strong {
        font-size: 14px;
    }

    .question-counter {
        color: #4055b5;
        background: #eef1ff;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .question-text {
        font-size: 15px;
        font-weight: 600;
        line-height: 1.8;
        margin-bottom: 20px;
        white-space: pre-line;
    }

    .question-image {
        max-width: 100%;
        max-height: 320px;
        object-fit: contain;
        margin-bottom: 20px;
        border-radius: 8px;
    }

    .option-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border: 1px solid #e9edf4;
        border-radius: 9px;
        padding: 13px 15px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: .2s;
    }

    .option-item:hover {
        border-color: #aab7ed;
        background: #fafbff;
    }

    .option-item.selected {
        background: #f1f3ff;
        border-color: #4055b5;
    }

    .option-item input {
        margin-top: 4px;
        accent-color: #4055b5;
    }

    .option-key {
        width: 27px;
        height: 27px;
        min-width: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f2f6;
        color: #657187;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .option-item.selected .option-key {
        background: #4055b5;
        color: #fff;
    }

    .option-content {
        font-size: 13px;
        line-height: 1.6;
        color: #39465d;
    }

    .option-content img {
        max-width: 180px;
        max-height: 130px;
        display: block;
        margin-top: 8px;
        border-radius: 6px;
    }

    .essay-answer {
        width: 100%;
        min-height: 180px;
        border: 1px solid #e0e5ee;
        border-radius: 9px;
        padding: 14px;
        font-size: 13px;
        resize: vertical;
        outline: none;
    }

    .essay-answer:focus {
        border-color: #4055b5;
        box-shadow: 0 0 0 3px rgba(64,85,181,.08);
    }

    .question-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 28px;
        padding-top: 18px;
        border-top: 1px solid #edf0f5;
    }

    .question-btn {
        border: 1px solid #e0e5ee;
        background: #fff;
        color: #4055b5;
        border-radius: 7px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .question-btn.primary {
        background: #4055b5;
        border-color: #4055b5;
        color: #fff;
    }

    .question-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .navigation-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .navigation-subtitle {
        font-size: 11px;
        color: #8490a3;
        margin-bottom: 17px;
    }

    .question-numbers {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
    }

    .number-btn {
        aspect-ratio: 1;
        border: 1px solid #e5e9f0;
        background: #fff;
        border-radius: 7px;
        color: #657187;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .number-btn.answered {
        background: #e9f7ef;
        color: #218653;
        border-color: #c7ead6;
    }

    .number-btn.active {
        background: #4055b5;
        color: #fff;
        border-color: #4055b5;
    }

    .navigation-legend {
        margin-top: 17px;
        font-size: 10px;
        color: #8490a3;
        line-height: 2;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        display: inline-block;
        border-radius: 3px;
        margin-right: 5px;
    }

    .exam-progress {
        height: 5px;
        background: #edf0f5;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 17px;
    }

    .exam-progress-bar {
        height: 100%;
        background: #4055b5;
        width: 0;
        transition: width .2s;
    }

    .submit-exam-btn {
        width: 100%;
        margin-top: 20px;
        padding: 12px;
        background: #218653;
        border: 0;
        color: #fff;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .save-indicator {
        font-size: 11px;
        color: #8490a3;
        margin-top: 12px;
    }

    .save-indicator.saved {
        color: #218653;
    }

    @media(max-width: 991px) {
        .exam-layout {
            grid-template-columns: 1fr;
        }

        .exam-navigation-panel {
            order: -1;
        }

        .question-numbers {
            grid-template-columns: repeat(8, 1fr);
        }
    }

    @media(max-width: 767px) {
        .take-exam {
            padding-top: 95px;
        }

        .exam-topbar {
            padding: 13px;
        }

        .exam-topbar h4 {
            font-size: 14px;
        }

        .exam-timer {
            min-width: 105px;
            padding: 8px;
        }

        .exam-timer strong {
            font-size: 17px;
        }

        .exam-question-panel,
        .exam-navigation-panel {
            padding: 15px;
        }

        .question-numbers {
            grid-template-columns: repeat(6, 1fr);
        }

        .question-footer {
            flex-wrap: wrap;
        }
    }

       @media (max-width: 767px) {
    .take-exam {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
</style>

<div class="container take-exam">

    {{-- HEADER --}}
    <div class="exam-topbar">

        <div>
            <h4>{{ $exam->title }}</h4>
            <small>
                <i class="fas fa-book-open mr-1"></i>
                {{ $exam->kelas->name ?? 'Ujian' }}
                &nbsp; | &nbsp;
                {{ $questionCount }} Soal
            </small>
        </div>

        <div class="exam-timer">
            <small>SISA WAKTU</small>
            <strong id="examTimer">00:00:00</strong>
        </div>

    </div>

    <div class="exam-layout">

        {{-- AREA SOAL --}}
        <div class="exam-question-panel">

            <div id="questionContainer">

                @foreach($questions as $index => $question)

                    @php
                        $savedAnswer = $answers->get($question['id']);
                        $answerValue = $savedAnswer->answer_text ?? '';
                    @endphp

                    <div class="question-slide"
                         data-index="{{ $index }}"
                         data-question-id="{{ $question['id'] }}"
                         style="{{ $index === 0 ? '' : 'display:none;' }}">

                        <div class="question-heading">
                            <strong>Soal Nomor {{ $index + 1 }}</strong>

                            <span class="question-counter">
                                {{ $index + 1 }} / {{ $questionCount }}
                            </span>
                        </div>

                        <div class="question-text">
                            {{ $question['question'] }}
                        </div>

                        @if($question['question_image'])
                            <img src="{{ $question['question_image'] }}"
                                 class="question-image"
                                 alt="Gambar soal"
                                 loading="lazy">
                        @endif

                        @if($question['type'] === 'multiple_choice')

                            <div class="option-list">

                                @foreach($question['options'] as $optionIndex => $option)

                                    <label class="option-item {{ $answerValue === $option['key'] ? 'selected' : '' }}">

                                        <input type="radio"
                                               name="answer_{{ $question['id'] }}"
                                               value="{{ $option['key'] }}"
                                               {{ $answerValue === $option['key'] ? 'checked' : '' }}>

                                        <span class="option-key">
                                            {{ chr(65 + $optionIndex) }}
                                        </span>

                                        <span class="option-content">
                                            {{ $option['text'] }}

                                            @if($option['image'])
                                                <img src="{{ $option['image'] }}" alt="Gambar pilihan">
                                            @endif
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        @else

                            <textarea
                                class="essay-answer"
                                placeholder="Tuliskan jawaban Anda di sini..."
                                data-question-id="{{ $question['id'] }}">{{ $answerValue }}</textarea>

                        @endif

                    </div>

                @endforeach

            </div>

            <div class="question-footer">

                <button type="button"
                        class="question-btn"
                        id="prevQuestion">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Sebelumnya
                </button>

                <button type="button"
                        class="question-btn primary"
                        id="nextQuestion">
                    Selanjutnya
                    <i class="fas fa-arrow-right ml-1"></i>
                </button>

            </div>

            <div class="save-indicator" id="saveIndicator">
                <i class="fas fa-cloud"></i>
                Jawaban tersimpan otomatis
            </div>

        </div>

        {{-- NAVIGASI --}}
        <aside class="exam-navigation-panel">

            <div class="navigation-title">Navigasi Soal</div>

            <div class="navigation-subtitle">
                Pilih nomor untuk berpindah soal.
            </div>

            <div class="question-numbers">

                @foreach($questions as $index => $question)

                    @php
                        $saved = $answers->get($question['id']);
                        $isAnswered = $saved && $saved->answer_text !== null && $saved->answer_text !== '';
                    @endphp

                    <button type="button"
                            class="number-btn {{ $isAnswered ? 'answered' : '' }} {{ $index === 0 ? 'active' : '' }}"
                            data-goto="{{ $index }}">
                        {{ $index + 1 }}
                    </button>

                @endforeach

            </div>

            <div class="navigation-legend">
                <div>
                    <span class="legend-dot" style="background:#4055b5;"></span>
                    Soal aktif
                </div>
                <div>
                    <span class="legend-dot" style="background:#218653;"></span>
                    Sudah dijawab
                </div>
                <div>
                    <span class="legend-dot" style="background:#e5e9f0;"></span>
                    Belum dijawab
                </div>
            </div>

            <div class="exam-progress">
                <div class="exam-progress-bar" id="examProgressBar"></div>
            </div>

            <div class="save-indicator" id="answerProgress">
                0 dari {{ $questionCount }} soal dijawab
            </div>

            <button type="button"
                    class="submit-exam-btn"
                    id="submitExam">
                <i class="fas fa-paper-plane mr-1"></i>
                Kumpulkan Ujian
            </button>

        </aside>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const attemptId = {{ (int) $attempt->id }};
    const expiresAt = {{ $expiresAt }};
    const totalQuestions = {{ $questionCount }};

    const answerUrl = @json(route('lms.mahasiswa.ujian.answer', $attempt->id));
    const submitUrl = @json(route('lms.mahasiswa.ujian.submit', $attempt->id));
    const resultUrl = @json(route('lms.mahasiswa.ujian.result', $attempt->id));
    const csrfToken = @json(csrf_token());

    const violationUrl = @json(
        route('lms.mahasiswa.ujian.violation', $attempt->id)
    );

    let violationSending = false;

    async function reportViolation(type) {

        if (violationSending || submitting) return;

        violationSending = true;

        try {

            const response = await fetch(violationUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    type: type
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal mencatat pelanggaran');
            }

            if (data.finished) {
                window.location.href = resultUrl;
                return;
            }

            if (data.success) {

                alert(
                    'Peringatan! Aktivitas meninggalkan halaman ujian terdeteksi.\n\n' +
                    'Jumlah pelanggaran: ' + data.violations +
                    '\nSisa toleransi: ' + data.remaining
                );

            }

            if (data.auto_submit) {
                await finishExam(true);
            }

        } catch (error) {
            console.error('Violation:', error);
        } finally {
            violationSending = false;
        }

    }

    

    const slides = [...document.querySelectorAll('.question-slide')];
    const numberButtons = [...document.querySelectorAll('.number-btn')];

    let currentIndex = 0;
    let timerInterval = null;
    let saveTimers = {};
    let submitting = false;

    function updateQuestion(index) {

        if (index < 0 || index >= slides.length) return;

        currentIndex = index;

        slides.forEach((slide, i) => {
            slide.style.display = i === index ? 'block' : 'none';
        });

        numberButtons.forEach((button, i) => {
            button.classList.toggle('active', i === index);
        });

        document.getElementById('prevQuestion').disabled = index === 0;
        document.getElementById('nextQuestion').disabled = index === slides.length - 1;

    }

    numberButtons.forEach(button => {
        button.addEventListener('click', function () {
            updateQuestion(parseInt(this.dataset.goto));
        });
    });

    document.getElementById('prevQuestion').addEventListener('click', () => {
        updateQuestion(currentIndex - 1);
    });

    document.getElementById('nextQuestion').addEventListener('click', () => {
        updateQuestion(currentIndex + 1);
    });

    function updateProgress() {

        const answered = numberButtons.filter(button =>
            button.classList.contains('answered')
        ).length;

        const percentage = totalQuestions
            ? (answered / totalQuestions) * 100
            : 0;

        document.getElementById('examProgressBar').style.width = percentage + '%';

        document.getElementById('answerProgress').textContent =
            answered + ' dari ' + totalQuestions + ' soal dijawab';
    }

    async function saveAnswer(questionId, answer, slide) {

        const indicator = document.getElementById('saveIndicator');

        indicator.classList.remove('saved');
        indicator.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan jawaban...';

        try {

            const response = await fetch(answerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    question_id: questionId,
                    answer: answer
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal menyimpan jawaban');
            }

            const numberButton = numberButtons[slides.indexOf(slide)];

            numberButton.classList.toggle('answered', answer !== '');

            indicator.classList.add('saved');
            indicator.innerHTML = '<i class="fas fa-check-circle"></i> Jawaban berhasil disimpan';

            updateProgress();

        } catch (error) {

            indicator.classList.remove('saved');
            indicator.innerHTML = '<i class="fas fa-exclamation-circle"></i> Gagal menyimpan. Periksa koneksi internet.';

        }

    }

    function scheduleSave(questionId, answer, slide) {

        clearTimeout(saveTimers[questionId]);

        saveTimers[questionId] = setTimeout(() => {
            saveAnswer(questionId, answer, slide);
        }, 500);

    }

    // Pilihan ganda.
    document.querySelectorAll('.question-slide input[type="radio"]').forEach(input => {

        input.addEventListener('change', function () {

            const slide = this.closest('.question-slide');
            const questionId = slide.dataset.questionId;

            slide.querySelectorAll('.option-item').forEach(item => {
                item.classList.remove('selected');
            });

            this.closest('.option-item').classList.add('selected');

            scheduleSave(questionId, this.value, slide);

        });

    });

    // Essay.
    document.querySelectorAll('.essay-answer').forEach(textarea => {

        textarea.addEventListener('input', function () {

            const slide = this.closest('.question-slide');

            scheduleSave(
                this.dataset.questionId,
                this.value,
                slide
            );

        });

    });

    // Timer berdasarkan waktu kedaluwarsa dari server.
    function updateTimer() {

        const remaining = Math.max(0, expiresAt - Date.now());

        const hours = Math.floor(remaining / 3600000);
        const minutes = Math.floor((remaining % 3600000) / 60000);
        const seconds = Math.floor((remaining % 60000) / 1000);

        document.getElementById('examTimer').textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (remaining <= 0) {
            clearInterval(timerInterval);
            finishExam(true);
        }

    }

    timerInterval = setInterval(updateTimer, 1000);
    updateTimer();

    // Fullscreen.
    async function enterFullscreen() {

        try {
            if (!document.fullscreenElement) {
                await document.documentElement.requestFullscreen();
            }
        } catch (error) {
            console.log('Fullscreen tidak tersedia:', error);
        }

    }

    // Siswa dapat mengaktifkan fullscreen dari tombol ini.
    const fullscreenButton = document.createElement('button');

    fullscreenButton.type = 'button';
    fullscreenButton.className = 'question-btn';
    fullscreenButton.innerHTML = '<i class="fas fa-expand mr-1"></i> Layar Penuh';

    fullscreenButton.addEventListener('click', enterFullscreen);

    document.querySelector('.exam-topbar').appendChild(fullscreenButton);

    async function finishExam(auto = false) {

        if (submitting) return;

        submitting = true;

        // Tunggu seluruh proses debounce selesai.
        Object.values(saveTimers).forEach(clearTimeout);

        const submitButton = document.getElementById('submitExam');
        submitButton.disabled = true;
        submitButton.textContent = 'Mengumpulkan ujian...';

        try {

            const response = await fetch(submitUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengumpulkan ujian');
            }

            window.location.href = resultUrl;

        } catch (error) {

            submitting = false;
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-paper-plane mr-1"></i> Kumpulkan Ujian';

            alert('Ujian belum berhasil dikumpulkan. Silakan periksa koneksi internet dan coba lagi.');

        }

    }

    document.getElementById('submitExam').addEventListener('click', function () {

        const unanswered = numberButtons.filter(button =>
            !button.classList.contains('answered')
        ).length;

        let message = 'Apakah Anda yakin ingin mengumpulkan ujian?';

        if (unanswered > 0) {
            message = 'Masih ada ' + unanswered +
                ' soal yang belum dijawab. Apakah Anda yakin ingin mengumpulkan ujian?';
        }

        if (confirm(message)) {
            finishExam(false);
        }

    });

        // Siswa berpindah tab atau menyembunyikan halaman.
    document.addEventListener('visibilitychange', function () {

        if (document.hidden) {
            reportViolation('tab_hidden');
        }

    });

    // Siswa meninggalkan jendela browser.
    window.addEventListener('blur', function () {
        reportViolation('window_blur');
    });

    // Siswa keluar dari fullscreen.
    document.addEventListener('fullscreenchange', function () {

        if (!document.fullscreenElement) {
            reportViolation('fullscreen_exit');
        }

    });

    // Inisialisasi.
    updateQuestion(0);
    updateProgress();

});
</script>

@endsection
