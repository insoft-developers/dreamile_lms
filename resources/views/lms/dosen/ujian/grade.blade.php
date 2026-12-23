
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

    .grade-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .grade-header h3 {
        color: #253047;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .grade-header p {
        color: #8992a5;
        font-size: 14px;
        margin: 0;
    }

    .grade-info {
        background: #fff;
        border: 1px solid #edf0f5;
        padding: 20px 22px;
        border-radius: 12px;
        margin-bottom: 22px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .grade-info span {
        color: #8992a5;
        font-size: 12px;
        display: block;
        margin-bottom: 5px;
    }

    .grade-info strong {
        color: #27334b;
        font-size: 14px;
    }

    .grade-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 5px 20px rgba(30, 45, 70, .03);
    }

    .question-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .question-number {
        color: #5265d8;
        font-size: 14px;
        font-weight: 700;
    }

    .question-points {
        background: #edf0ff;
        color: #5265d8;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .question-text {
        color: #27334b;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.7;
        margin-bottom: 18px;
        white-space: pre-wrap;
    }

    .answer-box {
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        padding: 17px;
        margin-bottom: 20px;
    }

    .answer-label {
        color: #8992a5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .answer-content {
        color: #465168;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .answer-empty {
        color: #a0a7b5;
        font-style: italic;
    }

    .grade-form-row {
        display: grid;
        grid-template-columns: 180px 1fr;
        gap: 18px;
    }

    .grade-field label {
        display: block;
        color: #566176;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .grade-field input,
    .grade-field textarea {
        width: 100%;
        border: 1px solid #e1e5ed;
        border-radius: 8px;
        padding: 10px 12px;
        color: #27334b;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .grade-field input:focus,
    .grade-field textarea:focus {
        border-color: #5265d8;
        box-shadow: 0 0 0 3px rgba(82, 101, 216, .08);
    }

    .grade-field textarea {
        min-height: 85px;
        resize: vertical;
    }

    .grade-help {
        color: #929bad;
        font-size: 11px;
        margin-top: 6px;
    }

    .grade-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .btn-grade-primary {
        background: #5265d8;
        color: #fff !important;
        border: 0;
        padding: 11px 19px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none !important;
    }

    .btn-grade-primary:hover {
        background: #4052c4;
    }

    .grade-summary {
        background: #edf0ff;
        color: #5265d8;
        padding: 15px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.6;
    }

    .grade-summary strong {
        font-size: 16px;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 767px) {
        .grade-info {
            grid-template-columns: 1fr 1fr;
        }

        .grade-form-row {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .grade-header h3 {
            font-size: 21px;
        }

        .grade-card {
            padding: 16px;
        }

        .grade-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="lms-content">

    <div class="grade-header">
        <div>
            <h3>Koreksi Jawaban Esai</h3>
            <p>Periksa jawaban dan berikan penilaian kepada mahasiswa.</p>
        </div>

        <a href="{{ route('teacher.ujian.results', [
                $kelas->id,
                $exam->id
            ]) }}"
            class="btn btn-sm btn-light">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Hasil
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data nilai:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grade-info">

        <div>
            <span>Nama Ujian</span>
            <strong>{{ $exam->title }}</strong>
        </div>

        <div>
            <span>Nama Mahasiswa</span>
            <strong>{{ $attempt->customer->fullname ?? 'Nama tidak tersedia' }}</strong>
        </div>

        <div>
            <span>Percobaan</span>
            <strong>Ke-{{ $attempt->attempt_number }}</strong>
        </div>

        <div>
            <span>Kelas</span>
            <strong>{{ $kelas->name }}</strong>
        </div>

        <div>
            <span>Waktu Selesai</span>
            <strong>
                {{ $attempt->finished_at
                    ? $attempt->finished_at->format('d/m/Y H:i')
                    : '-' }}
            </strong>
        </div>

        <div>
            <span>Nilai Saat Ini</span>
            <strong>
                {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
            </strong>
        </div>

    </div>

    @php
        $pendingEssay = $answers->filter(function ($answer) {
            return $answer->score === null;
        })->count();

        $gradedEssay = $answers->count() - $pendingEssay;
    @endphp

    <div class="grade-summary">
        <strong>{{ $gradedEssay }} / {{ $answers->count() }}</strong>
        jawaban esai sudah dikoreksi.

        @if($pendingEssay > 0)
            Masih ada {{ $pendingEssay }} jawaban yang belum dinilai.
        @else
            Seluruh jawaban esai sudah memiliki nilai.
        @endif
    </div>

    <form action="{{ route('teacher.ujian.grade.save', [
            $kelas->id,
            $exam->id,
            $attempt->id
        ]) }}"
        method="POST">

        @csrf

        @forelse($answers as $answer)

            <div class="grade-card">

                <div class="question-heading">

                    <div class="question-number">
                        Soal Esai {{ $loop->iteration }}
                    </div>

                    <div class="question-points">
                        Maksimal {{ $answer->question->points }} poin
                    </div>

                </div>

                <div class="question-text">
                    {{ $answer->question->question }}
                </div>

                <div class="answer-box">

                    <div class="answer-label">
                        Jawaban Mahasiswa
                    </div>

                    <div class="answer-content">

                        @if($answer->answer_text)
                            {{ $answer->answer_text }}
                        @else
                            <span class="answer-empty">
                                Mahasiswa tidak memberikan jawaban.
                            </span>
                        @endif

                    </div>

                </div>

                <div class="grade-form-row">

                    <div class="grade-field">

                        <label for="score_{{ $answer->id }}">
                            Nilai
                        </label>

                        <input
                            type="number"
                            id="score_{{ $answer->id }}"
                            name="answers[{{ $answer->id }}][score]"
                            min="0"
                            max="{{ $answer->question->points }}"
                            step="0.01"
                            value="{{ old(
                                'answers.' . $answer->id . '.score',
                                $answer->score
                            ) }}"
                            required>

                        <div class="grade-help">
                            Maksimal {{ $answer->question->points }} poin.
                        </div>

                    </div>

                    <div class="grade-field">

                        <label for="feedback_{{ $answer->id }}">
                            Feedback Dosen
                        </label>

                        <textarea
                            id="feedback_{{ $answer->id }}"
                            name="answers[{{ $answer->id }}][teacher_feedback]"
                            placeholder="Tuliskan komentar atau masukan untuk mahasiswa...">{{ old(
                                'answers.' . $answer->id . '.teacher_feedback',
                                $answer->teacher_feedback
                            ) }}</textarea>

                    </div>

                </div>

            </div>

        @empty

            <div class="grade-card text-center">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>

                <h5>Tidak Ada Jawaban Esai</h5>

                <p class="text-muted">
                    Ujian ini tidak memiliki jawaban esai yang perlu dikoreksi.
                </p>
            </div>

        @endforelse

        @if($answers->count())

            <div class="grade-actions">

                <a href="{{ route('teacher.ujian.results', [
                        $kelas->id,
                        $exam->id
                    ]) }}"
                    class="btn btn-light">
                    Batal
                </a>

                <button type="submit" class="btn-grade-primary">
                    <i class="fas fa-save"></i>
                    Simpan Nilai Esai
                </button>

            </div>

        @endif

    </form>

</div>

@endsection
