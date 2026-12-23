@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 30px 40px;
        background: #f8f9fc;
        min-height: 100vh;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-header h2 {
        font-size: 25px;
        font-weight: 700;
        color: #253047;
        margin: 0 0 5px;
    }

    .detail-header p {
        color: #8290a8;
        margin: 0;
    }

    .detail-info {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .info-label {
        color: #8995aa;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .info-value {
        color: #253047;
        font-weight: 600;
    }

    .question-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .question-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .question-number {
        font-weight: 700;
        color: #5265d8;
    }

    .question-type {
        font-size: 12px;
        color: #5265d8;
        background: #eef0ff;
        padding: 6px 11px;
        border-radius: 20px;
    }

    .question-text {
        color: #253047;
        font-weight: 600;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .question-image {
        max-width: 100%;
        max-height: 300px;
        object-fit: contain;
        display: block;
        margin: 12px 0;
        border-radius: 8px;
    }

    .answer-box {
        background: #f8f9fc;
        border-radius: 9px;
        padding: 15px;
        margin-top: 12px;
    }

    .answer-label {
        font-size: 12px;
        color: #8490a5;
        margin-bottom: 6px;
    }

    .answer-value {
        color: #253047;
        font-weight: 500;
        white-space: pre-wrap;
    }

    .option-row {
        border: 1px solid #e8ebf2;
        padding: 10px 13px;
        border-radius: 8px;
        margin-bottom: 8px;
        color: #526078;
    }

    .option-row.selected {
        border-color: #5265d8;
        background: #f0f2ff;
        color: #3447b5;
        font-weight: 600;
    }

    .option-row.correct {
        border-color: #24a36a;
        background: #effaf4;
        color: #188451;
    }

    .option-row.selected.correct {
        border-color: #24a36a;
        background: #effaf4;
    }

    .result-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-correct {
        background: #e8f8ef;
        color: #20965a;
    }

    .status-wrong {
        background: #fff0f0;
        color: #d64b4b;
    }

    .status-pending {
        background: #fff6e5;
        color: #bd8420;
    }

    .status-empty {
        background: #f0f1f5;
        color: #788397;
    }

    .detail-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 8px;
        border: none;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-back {
        background: #e9edf5;
        color: #526078;
    }

    .btn-grade {
        background: #5265d8;
        color: #fff;
    }

    @media(max-width: 900px) {
        .detail-info {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }

        .detail-info {
            grid-template-columns: 1fr 1fr;
        }

        .detail-header {
            align-items: flex-start;
        }
    }
</style>

<div class="lms-content">

    <div class="detail-header">
        <div>
            <h2>Detail Hasil Ujian</h2>
            <p>Rincian jawaban dan nilai mahasiswa.</p>
        </div>

        <div class="detail-actions">
            <a href="{{ route('teacher.ujian.results', [
                $kelas->id,
                $exam->id
            ]) }}" class="detail-btn btn-back">
                <i class="ri-arrow-left-line"></i> Kembali
            </a>
        </div>
    </div>

    {{-- INFORMASI UJIAN DAN MAHASISWA --}}
    <div class="detail-info">
        <div>
            <div class="info-label">Nama Ujian</div>
            <div class="info-value">{{ $exam->title }}</div>
        </div>

        <div>
            <div class="info-label">Nama Mahasiswa</div>
            <div class="info-value">{{ $attempt->customer->fullname ?? '-' }}</div>
        </div>

        <div>
            <div class="info-label">Percobaan</div>
            <div class="info-value">
                Ke-{{ $attempt->attempt_number }}
            </div>
        </div>

        <div>
            <div class="info-label">Nilai Saat Ini</div>
            <div class="info-value">
                {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- DAFTAR SOAL DAN JAWABAN --}}
    @forelse($questions as $index => $question)

        @php
            $answer = $answers->get($question->id);

            $selectedAnswer = $answer
                ? trim((string) $answer->answer_text)
                : '';

            $isMultipleChoice = $question->type === 'multiple_choice';

            $isCorrect = $isMultipleChoice &&
                $answer &&
                strtoupper($selectedAnswer) === strtoupper((string) $question->correct_answer);
        @endphp

        <div class="question-card">

            <div class="question-top">
                <div class="question-number">
                    Soal {{ $index + 1 }}
                </div>

                <div class="question-type">
                    {{ $isMultipleChoice ? 'Pilihan Ganda' : 'Esai' }}
                    · {{ number_format((float) $question->points, 2, ',', '.') }} poin
                </div>
            </div>

            <div class="question-text">
                {!! nl2br(e($question->question ?? '')) !!}
            </div>

            @if($question->question_image)
                <img
                    src="{{ asset('storage/' . $question->question_image) }}"
                    class="question-image"
                    alt="Gambar soal"
                >
            @endif

            {{-- PILIHAN GANDA --}}
            @if($isMultipleChoice)

                <div style="margin-top:15px;">
                    @foreach(($question->options ?? []) as $key => $option)

                        @php
                            $isSelected = strtoupper($selectedAnswer) === strtoupper((string) $key);
                            $isOptionCorrect = strtoupper((string) $key) === strtoupper((string) $question->correct_answer);
                        @endphp

                        <div class="option-row
                            {{ $isSelected ? 'selected' : '' }}
                            {{ $isOptionCorrect ? 'correct' : '' }}">

                            <strong>{{ $key }}.</strong>
                            {{ $option }}

                            @if($isSelected)
                                <span style="float:right;">Jawaban mahasiswa</span>
                            @endif

                            @if($isOptionCorrect)
                                <span style="float:right;margin-right:10px;">
                                    Jawaban benar
                                </span>
                            @endif

                        </div>

                    @endforeach
                </div>

                <div class="answer-box">
                    <div class="answer-label">Status Jawaban</div>

                    @if(!$answer || $selectedAnswer === '')
                        <span class="result-status status-empty">
                            Tidak dijawab
                        </span>
                    @elseif($isCorrect)
                        <span class="result-status status-correct">
                            Benar
                        </span>
                    @else
                        <span class="result-status status-wrong">
                            Salah
                        </span>
                    @endif
                </div>

            {{-- ESAI --}}
            @else

                <div class="answer-box">
                    <div class="answer-label">Jawaban Mahasiswa</div>

                    <div class="answer-value">
                        @if($answer && $answer->answer_text)
                            {{ $answer->answer_text }}
                        @else
                            <span style="color:#9aa3b2;">Tidak dijawab.</span>
                        @endif
                    </div>

                    @if($answer && $answer->answer_image)
                        <img
                            src="{{ asset('storage/' . $answer->answer_image) }}"
                            class="question-image"
                            alt="Gambar jawaban mahasiswa"
                        >
                    @endif
                </div>

                <div class="answer-box">
                    <div class="answer-label">Status Koreksi</div>

                    @if(!$answer || $answer->score === null)
                        <span class="result-status status-pending">
                            Belum dikoreksi
                        </span>
                    @else
                        <span class="result-status status-correct">
                            Nilai: {{ number_format((float) $answer->score, 2, ',', '.') }}
                        </span>
                    @endif
                </div>

                @if($answer && $answer->teacher_feedback)
                    <div class="answer-box">
                        <div class="answer-label">Feedback Dosen</div>
                        <div class="answer-value">
                            {{ $answer->teacher_feedback }}
                        </div>
                    </div>
                @endif

            @endif

            {{-- NILAI PER SOAL --}}
            @if($answer)
                <div style="margin-top:12px;color:#526078;font-size:13px;">
                    Nilai soal:
                    <strong>
                        {{ $answer->score !== null
                            ? number_format((float) $answer->score, 2, ',', '.') . ' poin'
                            : 'Belum dinilai' }}
                    </strong>
                </div>
            @endif

        </div>

    @empty
        <div class="question-card">
            Belum ada soal pada ujian ini.
        </div>
    @endforelse

    {{-- TOMBOL KOREKSI ESAI --}}
    @php
        $hasEssay = $questions->contains(function ($question) {
            return $question->type === 'essay';
        });
    @endphp

    @if($hasEssay)
        <div style="text-align:right;margin-top:20px;">
            <a href="{{ route('teacher.ujian.grade', [
                $kelas->id,
                $exam->id,
                $attempt->id
            ]) }}" class="detail-btn btn-grade">
                <i class="ri-edit-line"></i>
                Koreksi Jawaban Esai
            </a>
        </div>
    @endif

</div>
@endsection
