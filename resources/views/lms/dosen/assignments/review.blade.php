@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        box-sizing: border-box;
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
    }

    .question-image,
    .answer-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
        margin-top: 10px;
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
            <h4 class="fw-bold mb-1">Pemeriksaan Jawaban</h4>

            <div class="text-muted">
                {{ $assignment->title }}
            </div>

            <small class="text-muted">
                Kelas: {{ $kelas->name }}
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

    {{-- IDENTITAS MAHASISWA --}}
    <div class="review-card">

        <h5 class="fw-bold mb-3">Informasi Mahasiswa</h5>

        <div class="row">

            <div class="col-md-6 mb-2">
                <small class="text-muted">Nama Mahasiswa</small>
                <div class="fw-bold">
                    {{ $attempt->customer->fullname ?? '-' }}
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <small class="text-muted">Percobaan</small>
                <div class="fw-bold">
                    Ke-{{ $attempt->attempt_number }}
                </div>
            </div>

            <div class="col-md-3 mb-2">
                <small class="text-muted">Dikirim</small>
                <div class="fw-bold">
                    {{ $attempt->submitted_at
                        ? $attempt->submitted_at->format('d-m-Y H:i')
                        : '-' }}
                </div>
            </div>

        </div>

        @if($attempt->is_late)
        <span class="badge bg-danger mt-2">Terlambat Mengumpulkan</span>
        @endif

        @if($attempt->status === 'graded')
        <div class="alert alert-success mt-3 mb-0">
            Tugas ini sudah dinilai.
            Nilai akhir:
            <strong>
                {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
            </strong>
        </div>
        @endif

    </div>

    {{-- DAFTAR SOAL --}}
    @foreach($questions as $index => $question)

    @php
    $answer = $answers->get($question->id);
    $isMultipleChoice = $question->type === 'multiple_choice';
    $checked = $answer && $answer->score !== null;
    @endphp

    <div class="review-card">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <span class="question-number">
                Soal {{ $index + 1 }}
            </span>

            <span class="badge bg-secondary">
                {{ $question->type === 'multiple_choice'
                        ? 'Pilihan Ganda'
                        : 'Essay' }}
                · {{ $question->points }} poin
            </span>

        </div>

        <div class="fw-bold mb-2">
            {!! nl2br(e($question->question)) !!}
        </div>

        @if($question->question_image)
        <div>
            <img src="{{ asset('storage/' . $question->question_image) }}"
                class="question-image">
        </div>
        @endif

        {{-- OPSI PILIHAN GANDA --}}
        @if($isMultipleChoice && is_array($question->options))

        <div class="mt-3">

            @foreach($question->options as $key => $option)

            @php
            $letter = is_numeric($key)
            ? chr(65 + (int) $key)
            : strtoupper((string) $key);

            $isStudentChoice = strtoupper(trim((string) ($answer->answer_text ?? ''))) === $letter;
            @endphp

            <div class="p-2 mb-2 rounded border
                            {{ $isStudentChoice ? 'border-primary bg-light' : '' }}">

                <strong>{{ $letter }}.</strong>
                {{ is_array($option) ? ($option['text'] ?? '') : $option }}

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

        <h6 class="fw-bold">Jawaban Mahasiswa</h6>

        <div class="answer-box">

            @if($answer && $answer->answer_text)
            {{ $answer->answer_text }}
            @else
            <span class="text-muted">Tidak ada jawaban teks.</span>
            @endif

        </div>

        @if($answer && $answer->answer_image)

        <div class="mt-3">
            <small class="text-muted d-block">Gambar Jawaban</small>

            <a href="{{ asset('storage/' . $answer->answer_image) }}"
                target="_blank">

                <img src="{{ asset('storage/' . $answer->answer_image) }}"
                    class="answer-image">

            </a>
        </div>

        @endif

        {{-- LAMPIRAN --}}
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

                    <i class="ri-download-line"></i>
                    Buka File

                </a>

            </div>

            @endforeach

        </div>

        @endif

        <hr>

        {{-- PILIHAN GANDA --}}
        @if($isMultipleChoice)

        <div class="d-flex flex-wrap align-items-center gap-2">

            <form method="POST"
                action="{{ route('teacher.tugas.submissions.checkAll', [
                            $kelas->id,
                            $assignment->id,
                            $attempt->id,
                            $question->id
                        ]) }}">

                @csrf

                @if($attempt->status !== 'graded')

                <button type="submit" class="btn btn-primary btn-sm">

                    <i class="ri-checkbox-circle-line me-1"></i>

                    {{ $checked ? 'Periksa Ulang' : 'Periksa Jawaban' }}

                </button>

                @endif

            </form>

            @if($checked)

            @if((float) $answer->score > 0)

            <span class="badge bg-success">
                Benar · {{ $answer->score }} poin
            </span>

            @else

            <span class="badge bg-danger">
                Salah · 0 poin
            </span>

            @endif

            @else

            <span class="badge bg-secondary">
                Belum Diperiksa
            </span>

            @endif

        </div>

        {{-- ESSAY --}}
        @else

        @if($attempt->status === 'graded')

        <div class="alert alert-light border">
            <strong>Nilai:</strong>
            {{ $answer->score ?? 0 }} / {{ $question->points }}

            <div class="mt-2">
                <strong>Feedback:</strong>
                {{ $answer->teacher_feedback ?: '-' }}
            </div>
        </div>

        @else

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
                    rows="2">{{ $answer->teacher_feedback ?? '' }}</textarea>

            </div>

        </div>

        @endif

        @endif

    </div>

    @endforeach

    {{-- FORM SIMPAN PENILAIAN --}}
    @if($attempt->status !== 'graded')

    <div class="review-card">

        <h5 class="fw-bold mb-3">Simpan Penilaian</h5>

        <p class="text-muted">
            Pastikan semua pilihan ganda sudah diperiksa dan semua essay sudah diberi nilai.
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