
@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #273449;
        margin-bottom: 20px;
    }

    .info-item {
        margin-bottom: 20px;
    }

    .info-label {
        color: #8992a1;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-value {
        color: #273449;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .task-title {
        font-size: 23px;
        font-weight: 700;
        color: #253047;
    }

    .description {
        color: #596579;
        line-height: 1.8;
        font-size: 14px;
        white-space: pre-line;
    }

    .question-summary {
        border: 1px solid #edf0f5;
        background: #f8f9fc;
        border-radius: 10px;
        padding: 18px;
    }

    @media(max-width: 768px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }

        .detail-card {
            padding: 18px;
        }

        .task-title {
            font-size: 19px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="mb-4">

        <a href="{{ route('lms.admin.tugas.monitoring') }}"
           class="text-decoration-none text-muted mb-2 d-inline-block">
            <i class="ri-arrow-left-line"></i>
            Kembali ke Monitoring Tugas
        </a>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h4 class="fw-bold mb-1">Detail Tugas</h4>
                <p class="text-muted mb-0">
                    Informasi lengkap tugas yang dibuat oleh Dosen.
                </p>
            </div>

            @if($assignment->is_published)
                <span class="badge bg-success px-3 py-2">
                    Dipublikasikan
                </span>
            @else
                <span class="badge bg-warning text-dark px-3 py-2">
                    Draft
                </span>
            @endif

        </div>

    </div>


    {{-- INFORMASI UTAMA --}}
    <div class="detail-card">

        <div class="task-title mb-2">
            {{ $assignment->title }}
        </div>

        <div class="text-muted small mb-4">
            <i class="ri-calendar-line"></i>
            Dibuat:
            {{ $assignment->created_at?->format('d F Y, H:i') ?? '-' }}
        </div>

        <div class="row">

            <div class="col-md-4 info-item">
                <div class="info-label">Kelas</div>
                <div class="info-value">
                    {{ $assignment->kelas->name ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Dosen Pembuat</div>
                <div class="info-value">
                    {{ $assignment->teacher->name ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">ID Tugas</div>
                <div class="info-value">
                    #{{ $assignment->id }}
                </div>
            </div>

        </div>

        <hr>

        <div class="section-title">
            Deskripsi Tugas
        </div>

        <div class="description">
            {{ $assignment->description ?: 'Tidak ada deskripsi tugas.' }}
        </div>

    </div>


    {{-- JADWAL DAN PENILAIAN --}}
    <div class="detail-card">

        <div class="section-title">
            <i class="ri-calendar-schedule-line me-1"></i>
            Jadwal dan Penilaian
        </div>

        <div class="row">

            <div class="col-md-4 info-item">
                <div class="info-label">Waktu Mulai</div>
                <div class="info-value">
                    {{ $assignment->start_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Deadline Pengumpulan</div>
                <div class="info-value">
                    {{ $assignment->deadline_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Durasi</div>
                <div class="info-value">
                    @if($assignment->duration_minutes)
                        {{ $assignment->duration_minutes }} Menit
                    @else
                        Tidak dibatasi
                    @endif
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Nilai Maksimum</div>
                <div class="info-value">
                    {{ number_format((float) $assignment->max_score, 2, ',', '.') }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Jumlah Soal</div>
                <div class="info-value">
                    {{ $assignment->questions->count() }} Soal
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Status Publikasi</div>
                <div class="info-value">
                    {{ $assignment->is_published ? 'Dipublikasikan' : 'Draft' }}
                </div>
            </div>

        </div>

    </div>


  
    {{-- DETAIL SOAL --}}
    <div class="detail-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div class="section-title mb-0">
                <i class="ri-question-answer-line me-1"></i>
                Daftar Soal Tugas
            </div>

            <span class="badge bg-primary">
                {{ $assignment->questions->count() }} Soal
            </span>

        </div>

        @forelse($assignment->questions as $index => $question)

            <div class="border rounded-3 p-3 mb-3">

                {{-- HEADER SOAL --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <div class="fw-bold text-primary">
                        Soal Nomor {{ $index + 1 }}
                    </div>

                    <div class="d-flex gap-2 align-items-center">

                        <span class="badge bg-light text-dark">
                            {{ ucfirst(str_replace('_', ' ', $question->type)) }}
                        </span>

                        <span class="badge bg-info text-white">
                            {{ number_format((float) $question->points, 2, ',', '.') }} Poin
                        </span>

                    </div>

                </div>

                {{-- PERTANYAAN --}}
                <div class="fw-semibold text-dark mb-3"
                     style="white-space: pre-line; line-height: 1.8;">
                    {{ $question->question }}
                </div>

               
                @if($question->question_image)

                    @php
                        $imagePath = parse_url($question->question_image, PHP_URL_PATH);

                        $fileName = basename($imagePath);

                        $questionImage = asset('storage/lms/questions/' . $fileName);
                    @endphp

                    <div class="mb-3">
                        <a href="{{ $questionImage }}" target="_blank">
                            <img src="{{ $questionImage }}"
                                 alt="Gambar soal {{ $index + 1 }}"
                                 loading="lazy"
                                 style="max-width:100%; max-height:400px; object-fit:contain; border-radius:10px; border:1px solid #eee;">
                        </a>
                    </div>

                @endif
                {{-- PILIHAN JAWABAN --}}
                @if(is_array($question->options) && count($question->options))

                    <div class="mt-3">

                        <div class="small fw-bold text-muted mb-2">
                            PILIHAN JAWABAN
                        </div>

                        @foreach($question->options as $optionKey => $option)

                            @php
                                $optionLabel = is_string($optionKey)
                                    ? strtoupper($optionKey)
                                    : chr(65 + $optionKey);

                                $isCorrect = (string) $question->correct_answer === (string) $optionKey
                                    || (string) $question->correct_answer === (string) $optionLabel
                                    || (string) $question->correct_answer === (string) $option;

                                $optionImage = $question->option_images[$optionKey] ?? null;
                            @endphp

                            <div class="d-flex align-items-start gap-2 p-2 mb-2 rounded"
                                 style="background: {{ $isCorrect ? '#eaf8ef' : '#f8f9fc' }};">

                                <div class="fw-bold" style="min-width:25px;">
                                    {{ $optionLabel }}.
                                </div>

                                <div class="flex-grow-1">

                                    <div>
                                        {{ is_array($option) ? json_encode($option) : $option }}
                                    </div>

                                   @if($optionImage)

                                    @php
                                        $imagePath = parse_url($optionImage, PHP_URL_PATH);

                                        $fileName = basename($imagePath);

                                        $optionImageUrl = asset('storage/lms/questions/' . $fileName);
                                    @endphp

                                    <div class="mt-2">
                                        <a href="{{ $optionImageUrl }}" target="_blank">
                                            <img src="{{ $optionImageUrl }}"
                                                 alt="Gambar pilihan {{ $optionLabel }}"
                                                 loading="lazy"
                                                 style="max-width:250px; max-height:200px; object-fit:contain; border-radius:8px;">
                                        </a>
                                    </div>

                                @endif

                                </div>

                                @if($isCorrect)
                                    <span class="badge bg-success">
                                        Jawaban benar
                                    </span>
                                @endif

                            </div>

                        @endforeach

                    </div>

                @endif

                {{-- KUNCI JAWABAN UNTUK ADMIN --}}
                @if($question->correct_answer !== null && $question->correct_answer !== '')

                    <div class="mt-3 p-3 rounded"
                         style="background:#fff8e6; border:1px solid #f5e3ad;">

                        <div class="small text-muted mb-1">
                            Kunci Jawaban
                        </div>

                        <div class="fw-semibold text-dark">
                            {{ is_array($question->correct_answer)
                                ? json_encode($question->correct_answer)
                                : $question->correct_answer }}
                        </div>

                    </div>

                @endif

            </div>

        @empty

            <div class="text-center py-5 text-muted">

                <i class="ri-question-answer-line fs-1 d-block mb-2"></i>

                <div class="fw-semibold">
                    Belum ada soal pada tugas ini.
                </div>

            </div>

        @endforelse

    </div>


    {{-- INFORMASI TAMBAHAN --}}
    <div class="detail-card">

        <div class="section-title">
            Informasi Tambahan
        </div>

        <div class="row">

            <div class="col-md-4 info-item">
                <div class="info-label">Tanggal Dibuat</div>
                <div class="info-value">
                    {{ $assignment->created_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Terakhir Diperbarui</div>
                <div class="info-value">
                    {{ $assignment->updated_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Jenis</div>
                <div class="info-value">
                    Tugas
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
