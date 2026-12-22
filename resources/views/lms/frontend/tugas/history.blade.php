@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --dc-primary: #4055b5;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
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
        box-shadow: 0 4px 20px rgba(30,45,80,.035);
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

    .attempt-card {
        border: 1px solid var(--dc-border);
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .attempt-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--dc-text);
    }

    .attempt-info {
        font-size: 12px;
        color: var(--dc-muted);
        margin-top: 7px;
    }

    .answer-item {
        background: #f8f9fc;
        border-radius: 8px;
        padding: 13px;
        margin-top: 12px;
        font-size: 13px;
    }

    .btn-primary-custom {
        background: var(--dc-primary);
        color: #fff;
        border: 0;
        padding: 10px 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary-custom:hover {
        background: #30449e;
        color: #fff;
    }

    @media(max-width:767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .student-content-card {
            padding: 18px;
        }
    }
</style>

<div class="container student-dashboard">

    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <h4 class="student-page-title">
                Riwayat Tugas
            </h4>

            <p class="student-page-subtitle">
                {{ $assignment->title }}
            </p>

            <div class="student-content-card">

                @forelse($attempts as $attempt)

                    <div class="attempt-card">

                        <div class="d-flex justify-content-between flex-wrap">

                            <div>
                                <div class="attempt-title">
                                    Percobaan ke-{{ $attempt->attempt_number }}
                                </div>

                                <div class="attempt-info">
                                    Mulai:
                                    {{ $attempt->started_at ? $attempt->started_at->format('d M Y H:i') : '-' }}
                                </div>

                                <div class="attempt-info">
                                    Dikumpulkan:
                                    {{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y H:i') : 'Belum dikumpulkan' }}
                                </div>
                            </div>

                            <div class="mt-2">

                                @php
                                    $statusColors = [
                                        'in_progress' => 'warning',
                                        'submitted' => 'primary',
                                        'revision_requested' => 'danger',
                                        'graded' => 'success',
                                    ];

                                    $statusLabels = [
                                        'in_progress' => 'Sedang dikerjakan',
                                        'submitted' => 'Sudah dikumpulkan',
                                        'revision_requested' => 'Perlu revisi',
                                        'graded' => 'Sudah dinilai',
                                    ];
                                @endphp

                                <span class="badge badge-{{ $statusColors[$attempt->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$attempt->status] ?? ucfirst($attempt->status) }}
                                </span>

                            </div>

                        </div>

                        @if($attempt->total_score !== null)
                            <div class="mt-3">
                                <small class="text-muted">Nilai</small>
                                <h3 style="color:#4055b5;font-weight:700">
                                    {{ $attempt->total_score }}
                                </h3>
                            </div>
                        @endif

                        @if($attempt->teacher_feedback)
                            <div class="alert alert-info mt-3 mb-0">
                                <strong>Catatan pengajar:</strong><br>
                                {{ $attempt->teacher_feedback }}
                            </div>
                        @endif

                        @if($attempt->answers && $attempt->answers->count())

                            <hr>

                            <strong style="font-size:13px">
                                Jawaban Anda
                            </strong>

                            @foreach($attempt->answers as $answer)

                                <div class="answer-item">

                                    <strong>
                                        {{ $loop->iteration }}.
                                        {{ $answer->question->question ?? 'Pertanyaan' }}
                                    </strong>

                                    <p class="mb-1 mt-2">
                                        {{ $answer->answer_text ?: 'Tidak ada jawaban teks' }}
                                    </p>

                                    @if($answer->answer_image)
                                        <a href="{{ asset('storage/'.$answer->answer_image) }}"
                                            target="_blank">
                                            Lihat gambar jawaban
                                        </a>
                                    @endif

                                    @if($answer->files && $answer->files->count())
                                        @foreach($answer->files as $file)
                                            <div>
                                                <a href="{{ asset('storage/'.$file->file_path) }}"
                                                    target="_blank">
                                                    <i class="fas fa-paperclip"></i>
                                                    {{ $file->original_name }}
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if($answer->score !== null)
                                        <div class="mt-2 text-success">
                                            Nilai: {{ $answer->score }}
                                        </div>
                                    @endif

                                    @if($answer->teacher_feedback)
                                        <div class="mt-2 text-muted">
                                            Catatan: {{ $answer->teacher_feedback }}
                                        </div>
                                    @endif

                                </div>

                            @endforeach

                        @endif

                    </div>

                @empty

                    <div class="text-center py-5">
                        <i class="fas fa-history"
                            style="font-size:40px;color:#8490a3"></i>

                        <h5 class="mt-3">Belum Ada Riwayat</h5>

                        <p class="text-muted">
                            Anda belum memiliki riwayat pengerjaan tugas ini.
                        </p>
                    </div>

                @endforelse

                <div class="mt-4">
                    <a href="{{ route('lms.mahasiswa.tugas.show', $assignment->id) }}"
                        class="btn-primary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Tugas
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
