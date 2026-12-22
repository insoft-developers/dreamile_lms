@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        box-sizing: border-box;
        min-height: calc(100vh - 180px);
    }

    .review-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .question-number {
        background: #eef2ff;
        color: #4055b5;
        padding: 7px 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    .answer-box {
        background: #f8f9fc;
        border: 1px solid #e9edf3;
        border-radius: 8px;
        padding: 15px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .question-image,
    .answer-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
        margin-top: 10px;
    }

    .option-item {
        padding: 12px;
        margin-bottom: 8px;
        border: 1px solid #e9edf3;
        border-radius: 8px;
    }

    .option-selected {
        border-color: #4055b5;
        background: #eef2ff;
    }

    .review-summary {
        background: #f8f9fc;
        border-radius: 10px;
        padding: 15px;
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
            <h4 class="fw-bold mb-1">Pemeriksaan Jawaban</h4>

            <div class="text-muted">
                {{ $assignment->title }}
            </div>

            <small class="text-muted">
                Kelas: {{ $kelas->name }} ({{ $kelas->code }})
            </small>
        </div>

        <a href="{{ route('teacher.tugas.submissions.index', [
            $kelas->id,
            $assignment->id
        ]) }}" class="btn btn-light mt-3 mt-md-0">

            <i class="ri-arrow-left-line me-1"></i>
            Kembali

        </a>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI MAHASISWA --}}
    <div class="review-card">

        <h5 class="fw-bold mb-3">Informasi Mahasiswa</h5>

        <div class="row">

            <div class="col-md-6 mb-3">
                <small class="text-muted">Nama Mahasiswa</small>
                <div class="fw-bold">
                    {{ $attempt->customer->fullname ?? '-' }}
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <small class="text-muted">Percobaan</small>
                <div class="fw-bold">
                    Ke-{{ $attempt->attempt_number }}
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <small class="text-muted">Waktu Pengumpulan</small>
                <div class="fw-bold">
                    {{ $attempt->submitted_at
                        ? $attempt->submitted_at->format('d-m-Y H:i')
                        : '-' }}
                </div>
            </div>

        </div>

        @if($attempt->is_late)
            <span class="badge bg-danger">
                Terlambat Mengumpulkan
            </span>
        @endif

        @if($attempt->status === 'graded')
            <div class="alert alert-success mt-3 mb-0">

                <strong>Tugas Sudah Dinilai</strong>

                <div class="mt-1">
                    Nilai akhir:
                    <strong>
                        {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
                    </strong>
                </div>

            </div>
        @endif

    </div>

    {{-- TOMBOL PERIKSA SEMUA PILIHAN GANDA --}}
    @if($attempt->status !== 'graded')

        <div class="review-card">

            <div class="d-flex flex-wrap justify-content-between align-items-center">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="ri-checkbox-circle-line me-1"></i>
                        Pemeriksaan Pilihan Ganda
                    </h5>

                    <p class="text-muted mb-0">
                        Klik tombol untuk memeriksa seluruh jawaban pilihan ganda sekaligus.
                    </p>
                </div>

                <form method="POST"
                    action="{{ route('teacher.tugas.submissions.checkAll', [
                        $kelas->id,
                        $assignment->id,
                        $attempt->id
                    ]) }}">

                    @csrf

                    <button type="submit"
                        class="btn btn-primary mt-3 mt-md-0"
                        onclick="return confirm('Periksa semua jawaban pilihan ganda sekarang?')">

                        <i class="ri-checkbox-circle-line me-1"></i>
                        Periksa Semua Pilihan Ganda

                    </button>

                </form>

            </div>

        </div>

    @endif

    {{-- DAFTAR SOAL --}}
    @foreach($questions as $index => $question)

        @php
            $answer = $answers->get($question->id);

            $isMultipleChoice = $question->type === 'multiple_choice';

            $checked = $answer && $answer->score !== null;

            $studentAnswer = strtoupper(trim((string) ($answer->answer_text ?? '')));
        @endphp

        <div class="review-card">

            {{-- NOMOR SOAL --}}
            <div class="d-flex justify-content-between align-items-center mb-3">

                <span class="question-number">
                    Soal {{ $index + 1 }}
                </span>

                <span class="badge bg-secondary">
                    {{ $isMultipleChoice ? 'Pilihan Ganda' : 'Essay' }}
                    · {{ number_format((float) $question->points, 2, ',', '.') }} poin
                </span>

            </div>

            {{-- PERTANYAAN --}}
            <div class="fw-bold mb-2">
                {!! nl2br(e($question->question)) !!}
            </div>

            @if($question->question_image)

                <div>
                    <a href="{{ asset('storage/' . $question->question_image) }}"
                        target="_blank">

                        <img src="{{ asset('storage/' . $question->question_image) }}"
                            class="question-image">

                    </a>
                </div>

            @endif

            {{-- PILIHAN GANDA --}}
            @if($isMultipleChoice && is_array($question->options))

                <div class="mt-3">

                    @foreach($question->options as $key => $option)

                        @php
                            $letter = is_numeric($key)
                                ? chr(65 + (int) $key)
                                : strtoupper((string) $key);

                            $optionText = is_array($option)
                                ? ($option['text'] ?? '')
                                : $option;

                            $isStudentChoice = $studentAnswer === $letter;
                        @endphp

                        <div class="option-item {{ $isStudentChoice ? 'option-selected' : '' }}">

                            <strong>{{ $letter }}.</strong>

                            {{ $optionText }}

                            @if($isStudentChoice)
                                <span class="badge bg-primary ms-2">
                                    Jawaban Mahasiswa
                                </span>
                            @endif

                        </div>

                    @endforeach

                </div>

            @endif

            <hr>

            {{-- JAWABAN MAHASISWA --}}
            <h6 class="fw-bold mb-2">
                Jawaban Mahasiswa
            </h6>

            <div class="answer-box">

                @if($answer && $answer->answer_text !== null && $answer->answer_text !== '')
                    {{ $answer->answer_text }}
                @else
                    <span class="text-muted">
                        Tidak ada jawaban teks.
                    </span>
                @endif

            </div>

            {{-- GAMBAR JAWABAN --}}
            @if($answer && $answer->answer_image)

                <div class="mt-3">

                    <small class="text-muted d-block">
                        Gambar Jawaban
                    </small>

                    <a href="{{ asset('storage/' . $answer->answer_image) }}"
                        target="_blank">

                        <img src="{{ asset('storage/' . $answer->answer_image) }}"
                            class="answer-image">

                    </a>

                </div>

            @endif

            {{-- FILE LAMPIRAN --}}
            @if($answer && $answer->files->count())

                <div class="mt-3">

                    <h6 class="fw-bold">Lampiran</h6>

                    @foreach($answer->files as $file)

                        <div class="border rounded p-2 mb-2">

                            <i class="ri-attachment-2 me-1"></i>

                            {{ $file->original_name }}

                            <a href="{{ asset('storage/' . $file->file_path) }}"
                                target="_blank"
                                class="btn btn-sm btn-outline-primary ms-2">

                                <i class="ri-external-link-line"></i>
                                Buka File

                            </a>

                        </div>

                    @endforeach

                </div>

            @endif

            <hr>

            {{-- HASIL PILIHAN GANDA --}}
            @if($isMultipleChoice)

                <div>

                    @if($checked)

                        @if((float) $answer->score > 0)

                            <span class="badge bg-success">
                                <i class="ri-check-line"></i>
                                Benar · {{ number_format((float) $answer->score, 2, ',', '.') }} poin
                            </span>

                        @else

                            <span class="badge bg-danger">
                                <i class="ri-close-line"></i>
                                Salah · 0 poin
                            </span>

                        @endif

                    @else

                        <span class="badge bg-secondary">
                            Belum Diperiksa
                        </span>

                    @endif

                </div>

            {{-- PENILAIAN ESSAY --}}
            @else

                @if($attempt->status === 'graded')

                    <div class="review-summary">

                        <div class="mb-2">
                            <strong>Nilai:</strong>

                            {{ number_format((float) ($answer->score ?? 0), 2, ',', '.') }}
                            /
                            {{ number_format((float) $question->points, 2, ',', '.') }}
                        </div>

                        <div>
                            <strong>Feedback Dosen:</strong>

                            <div class="mt-1">
                                {{ $answer->teacher_feedback ?: '-' }}
                            </div>
                        </div>

                    </div>

                @else

                    @if($answer)

                        <div class="row">

                            <div class="col-md-3 mb-3">

                                <label class="form-label fw-bold">
                                    Nilai (Maks. {{ $question->points }})
                                </label>

                                <input type="number"
                                    class="form-control"
                                    form="gradingForm"
                                    name="scores[{{ $question->id }}]"
                                    min="0"
                                    max="{{ $question->points }}"
                                    step="0.01"
                                    value="{{ $answer->score ?? '' }}"
                                    required>

                            </div>

                            <div class="col-md-9 mb-3">

                                <label class="form-label fw-bold">
                                    Feedback Dosen
                                </label>

                                <textarea
                                    class="form-control"
                                    form="gradingForm"
                                    name="feedback[{{ $question->id }}]"
                                    rows="2"
                                    placeholder="Masukkan komentar atau evaluasi jawaban...">{{ $answer->teacher_feedback ?? '' }}</textarea>

                            </div>

                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            Mahasiswa tidak memberikan jawaban untuk soal ini.
                        </div>

                    @endif

                @endif

            @endif

        </div>

    @endforeach

    {{-- SIMPAN PENILAIAN --}}
    @if($attempt->status !== 'graded')

        <div class="review-card">

            <h5 class="fw-bold mb-2">
                <i class="ri-award-line me-1"></i>
                Penilaian Akhir
            </h5>

            <p class="text-muted">
                Pastikan semua pilihan ganda sudah diperiksa dan seluruh essay sudah diberi nilai.
            </p>

            <form id="gradingForm"
                method="POST"
                action="{{ route('teacher.tugas.submissions.grade', [
                    $kelas->id,
                    $assignment->id,
                    $attempt->id
                ]) }}">

                @csrf

                <button type="submit"
                    class="btn btn-success"
                    onclick="return confirm('Simpan penilaian dan tetapkan nilai akhir mahasiswa?')">

                    <i class="ri-save-line me-1"></i>
                    Simpan Penilaian

                </button>

            </form>

        </div>

    @endif

</div>

@endsection
