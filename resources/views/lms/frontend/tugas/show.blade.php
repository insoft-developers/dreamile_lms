@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --dc-primary: #4055b5;
        --dc-primary-light: #eef1ff;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
    }

    .question-status {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 9px;
        border-radius: 20px;
        margin-left: 8px;
    }

    .question-status.saved {
        background: #e7f7ef;
        color: #20945e;
    }

    .question-status.unsaved {
        background: #fff0f0;
        color: #d9534f;
    }

    .student-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .student-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .student-page-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
    }

    .assignment-info {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 20px 0;
    }

    .assignment-info span {
        background: #f5f6fb;
        color: #647084;
        padding: 9px 12px;
        border-radius: 7px;
        font-size: 12px;
    }

    .question-item {
        padding: 20px 0;
        border-bottom: 1px solid var(--dc-border);
        scroll-margin-top: 120px;
    }

    .question-item:last-child {
        border-bottom: 0;
    }

    .question-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--dc-text);
        margin-bottom: 15px;
    }

    .answer-input {
        font-size: 13px;
        border: 1px solid var(--dc-border);
        border-radius: 8px;
        padding: 12px;
        width: 100%;
    }

    .btn-primary-custom {
        background: var(--dc-primary);
        color: #fff;
        border: 0;
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-primary-custom:hover {
        background: #30449e;
        color: #fff;
    }

    .btn-secondary-custom {
        background: #f1f3f8;
        color: #647084;
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 13px;
        text-decoration: none;
    }

    @media(max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .student-content-card {
            padding: 18px;
        }
    }

    @media (max-width: 767px) {
        .student-dashboard {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }
</style>

<div class="container student-dashboard">

    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <h4 class="student-page-title">
                {{ $assignment->title }}
            </h4>

            <p class="student-page-subtitle">
                {{ $assignment->kelas->name ?? 'Kelas' }}
            </p>

            <div class="student-content-card">

                <div class="assignment-info">
                    <span>
                        <i class="fas fa-question-circle"></i>
                        {{ $assignment->questions->count() }} Soal
                    </span>

                    <span>
                        <i class="fas fa-star"></i>
                        Nilai Maksimal: {{ $assignment->max_score }}
                    </span>

                    @if($assignment->deadline_at)
                    <span>
                        <i class="fas fa-clock"></i>
                        Deadline: {{ $assignment->deadline_at->format('d M Y H:i') }}
                    </span>
                    @endif
                </div>

                @if($assignment->description)
                <div class="mb-4">
                    {!! nl2br(e($assignment->description)) !!}
                </div>
                @endif

                <hr>

                @if(!$attempt)

                <div class="text-center py-4">
                    <i class="fas fa-file-alt mb-3"
                        style="font-size:40px;color:#4055b5"></i>

                    <h5>Siap Mengerjakan Tugas?</h5>

                    <p class="text-muted">
                        Klik tombol di bawah untuk memulai pengerjaan.
                    </p>

                    @if($canStart)
                    <form method="POST"
                        action="{{ route('lms.mahasiswa.tugas.start', $assignment->id) }}">
                        @csrf

                        <button class="btn-primary-custom">
                            <i class="fas fa-play mr-1"></i>
                            Mulai Kerjakan
                        </button>
                    </form>
                    @else
                    <p class="text-danger">
                        Tugas belum tersedia atau batas percobaan sudah tercapai.
                    </p>
                    @endif
                </div>

                @elseif($attempt->status === 'in_progress')

                <div class="alert alert-primary">
                    <i class="fas fa-info-circle"></i>
                    Silakan jawab semua pertanyaan berikut.
                </div>

                @foreach($assignment->questions as $index => $question)

                @php
                $answer = $answers[$question->id] ?? null;
                @endphp

                {{-- ID unik untuk setiap soal --}}
                <div class="question-item" id="question-{{ $question->id }}">

                    @php
                    $isAnswered = $answer && (
                    !empty($answer->answer_text) ||
                    !empty($answer->answer_image) ||
                    ($answer->files && $answer->files->isNotEmpty())
                    );
                    @endphp

                    <div class="question-title">

                        {{ $index + 1 }}. {!! nl2br(e($question->question)) !!}

                        <small class="text-muted">
                            ({{ $question->points }} poin)
                        </small>

                        @if($isAnswered)
                        <span class="question-status saved">
                            <i class="fas fa-check-circle"></i>
                            Sudah disimpan
                        </span>
                        @else
                        <span class="question-status unsaved">
                            <i class="fas fa-exclamation-circle"></i>
                            Belum disimpan
                        </span>
                        @endif

                    </div>

                    @if($question->question_image)
                    <img src="{{ asset('storage/'.$question->question_image) }}"
                        class="img-fluid mb-3"
                        style="max-height:250px">
                    @endif

                    <form method="POST"
                        action="{{ route('lms.mahasiswa.tugas.answer', $assignment->id) }}"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                            name="attempt_id"
                            value="{{ $attempt->id }}">

                        <input type="hidden"
                            name="question_id"
                            value="{{ $question->id }}">

                        @if($question->type === 'multiple_choice')

                        @foreach(($question->options ?? []) as $key => $option)

                        <label class="d-flex align-items-center mb-2"
                            style="font-size:13px;gap:10px">

                            <input type="radio"
                                name="answer_text"
                                value="{{ is_numeric($key) ? chr(65 + $key) : $key }}"
                                {{ $answer && $answer->answer_text == (is_numeric($key) ? chr(65 + $key) : $key) ? 'checked' : '' }}
                                required>

                            {{ is_array($option) ? ($option['text'] ?? '') : $option }}

                        </label>

                        @endforeach

                        @else

                        <textarea name="answer_text"
                            class="answer-input"
                            rows="4"
                            placeholder="Tuliskan jawaban Anda..."
                            required>{{ $answer->answer_text ?? '' }}</textarea>

                        @endif

                        <div class="mt-3">
                            <label style="font-size:12px">
                                Lampiran jawaban (opsional)
                            </label>

                            <input type="file"
                                name="answer_image"
                                class="form-control-file"
                                accept="image/*">
                        </div>

                        <button type="submit"
                            class="btn-primary-custom mt-3">
                            <i class="fas fa-save"></i>
                            Simpan Jawaban
                        </button>

                    </form>

                </div>

                @endforeach

                <div class="mt-4">
                    <form method="POST"
                        action="{{ route('lms.mahasiswa.tugas.submit', $assignment->id) }}"
                        onsubmit="return confirm('Apakah Anda yakin ingin mengumpulkan tugas ini?')">

                        @csrf

                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-paper-plane"></i>
                            Kumpulkan Tugas
                        </button>

                    </form>
                </div>

                @else

                <div class="text-center py-4">

                    <i class="fas fa-check-circle"
                        style="font-size:45px;color:#27a66b"></i>

                    <h5 class="mt-3">Tugas Telah Dikumpulkan</h5>

                    <p class="text-muted">
                        Status:
                        {{ ucfirst(str_replace('_', ' ', $attempt->status)) }}
                    </p>

                    @if($attempt->total_score !== null)
                    <h3 style="color:#4055b5">
                        {{ $attempt->total_score }}
                    </h3>
                    @endif

                    <a href="{{ route('lms.mahasiswa.tugas.history', $assignment->id) }}"
                        class="btn-primary-custom">
                        Lihat Riwayat Tugas
                    </a>

                    @if($canStart)
                    <form method="POST"
                        action="{{ route('lms.mahasiswa.tugas.start', $assignment->id) }}"
                        class="mt-3">

                        @csrf

                        <button class="btn-primary-custom">
                            Kerjakan Percobaan Berikutnya
                        </button>

                    </form>
                    @endif

                </div>

                @endif

                <div class="mt-4">
                    <a href="{{ route('lms.mahasiswa.tugas.index') }}"
                        class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Daftar Tugas
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection