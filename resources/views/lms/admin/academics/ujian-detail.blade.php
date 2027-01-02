
@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
        overflow: hidden;
    }

    .content-card-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .info-label {
        color: #929baa;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-value {
        color: #273449;
        font-size: 14px;
        font-weight: 600;
    }

    .question-card {
        border: 1px solid #e9edf3;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .question-card:last-child {
        margin-bottom: 0;
    }

    .question-title {
        color: #273449;
        font-weight: 700;
        font-size: 14px;
    }

    .question-text {
        color: #4b5565;
        font-size: 14px;
        line-height: 1.7;
    }

    .option-item {
        border: 1px solid #e9edf3;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #4b5565;
    }

    .option-correct {
        border-color: #198754;
        background: #f0faf4;
    }

    .answer-box {
        background: #f8f9fc;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .answer-label {
        font-size: 11px;
        font-weight: 700;
        color: #929baa;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    @media(max-width: 768px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Ujian</h4>
            <p class="text-muted mb-0">
                Informasi dan soal ujian yang dibuat oleh Dosen.
            </p>
        </div>

        <a href="{{ route('lms.admin.ujian.monitoring') }}"
           class="btn btn-light">
            <i class="ri-arrow-left-line me-1"></i> Kembali
        </a>
    </div>

    {{-- INFORMASI UJIAN --}}
    <div class="content-card mb-4">

        <div class="content-card-header">
            <h6 class="fw-bold mb-0">Informasi Ujian</h6>
        </div>

        <div class="p-4">

            <h5 class="fw-bold mb-4">
                {{ $exam->title }}
            </h5>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        {{ $exam->kelas->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Dosen</div>
                    <div class="info-value">
                        {{ $exam->teacher->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        @if($exam->is_published)
                            <span class="badge bg-success">Dipublikasikan</span>
                        @else
                            <span class="badge bg-warning text-dark">Draft</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Mulai Ujian</div>
                    <div class="info-value">
                        {{ $exam->start_at?->format('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Selesai Ujian</div>
                    <div class="info-value">
                        {{ $exam->end_at?->format('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Durasi</div>
                    <div class="info-value">
                        {{ $exam->duration_minutes }} Menit
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Jumlah Soal</div>
                    <div class="info-value">
                        {{ $exam->questions->count() }} Soal
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Nilai Maksimal</div>
                    <div class="info-value">
                        {{ number_format((float) $exam->max_score, 2, ',', '.') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Nilai Kelulusan</div>
                    <div class="info-value">
                        {{ number_format((float) $exam->passing_score, 2, ',', '.') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Maksimal Percobaan</div>
                    <div class="info-value">
                        {{ $exam->max_attempts }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Acak Soal</div>
                    <div class="info-value">
                        {{ $exam->shuffle_questions ? 'Ya' : 'Tidak' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Acak Pilihan Jawaban</div>
                    <div class="info-value">
                        {{ $exam->shuffle_options ? 'Ya' : 'Tidak' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Tampilkan Hasil</div>
                    <div class="info-value">
                        {{ $exam->show_result ? 'Ya' : 'Tidak' }}
                    </div>
                </div>

            </div>

            @if($exam->description)
                <hr class="my-4">

                <div class="info-label">Deskripsi Ujian</div>
                <div class="question-text">
                    {!! nl2br(e($exam->description)) !!}
                </div>
            @endif

        </div>
    </div>

    {{-- DAFTAR SOAL --}}
    <div class="content-card">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Soal Ujian</h6>
                <small class="text-muted">
                    Seluruh soal yang dibuat oleh Dosen
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $exam->questions->count() }} Soal
            </span>
        </div>

        <div class="p-4">

            @forelse($exam->questions as $index => $question)

                @php
                    $options = is_array($question->options)
                        ? $question->options
                        : [];

                    $optionImages = is_array($question->option_images)
                        ? $question->option_images
                        : [];

                    $questionImageUrl = $question->question_image
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($question->question_image)
                        : null;
                @endphp

                <div class="question-card">

                    {{-- NOMOR DAN BOBOT --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="question-title">
                            Soal {{ $index + 1 }}
                        </div>

                        <span class="badge bg-primary">
                            {{ number_format((float) $question->points, 2, ',', '.') }} Poin
                        </span>
                    </div>

                    {{-- TIPE SOAL --}}
                    <div class="mb-3">
                        <span class="badge bg-light text-dark">
                            {{ ucwords(str_replace('_', ' ', $question->type)) }}
                        </span>
                    </div>

                    {{-- PERTANYAAN --}}
                    <div class="question-text mb-3">
                        {!! nl2br(e($question->question)) !!}
                    </div>

                    {{-- GAMBAR SOAL --}}
                    @if($questionImageUrl)
                        <div class="mb-3">
                            <a href="{{ $questionImageUrl }}" target="_blank">
                                <img src="{{ $questionImageUrl }}"
                                     alt="Gambar soal"
                                     class="img-fluid rounded border"
                                     style="max-width: 450px; max-height: 350px; object-fit: contain;">
                            </a>
                        </div>
                    @endif

                    {{-- PILIHAN JAWABAN --}}
                    @if(!empty($options))

                        <div class="fw-semibold mb-2" style="font-size:13px;">
                            Pilihan Jawaban
                        </div>

                        @foreach($options as $key => $option)

                            @php
                                $optionImagePath = $optionImages[$key] ?? null;

                                $optionImageUrl = $optionImagePath
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($optionImagePath)
                                    : null;

                                $isCorrect = (string) $question->correct_answer === (string) $key;
                            @endphp

                            <div class="option-item {{ $isCorrect ? 'option-correct' : '' }}">

                                <div class="d-flex align-items-start gap-2">

                                    <strong>{{ $key }}.</strong>

                                    <div class="flex-grow-1">
                                        {{ is_array($option) ? json_encode($option) : $option }}

                                        @if($optionImageUrl)
                                            <div class="mt-2">
                                                <a href="{{ $optionImageUrl }}" target="_blank">
                                                    <img src="{{ $optionImageUrl }}"
                                                         alt="Gambar pilihan {{ $key }}"
                                                         class="img-fluid rounded border"
                                                         style="max-width:250px; max-height:200px; object-fit:contain;">
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    @if($isCorrect)
                                        <span class="badge bg-success">
                                            Jawaban Benar
                                        </span>
                                    @endif

                                </div>

                            </div>

                        @endforeach

                    @endif

                    {{-- KUNCI JAWABAN --}}
                    <div class="answer-box">
                        <div class="answer-label">
                            Kunci Jawaban
                        </div>

                        <div class="fw-semibold text-success">
                            {{ $question->correct_answer ?: 'Tidak tersedia / jawaban uraian' }}
                        </div>
                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <i class="ri-file-list-3-line fs-1 text-muted d-block mb-2"></i>

                    <div class="fw-semibold text-muted">
                        Belum ada soal pada ujian ini.
                    </div>
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
