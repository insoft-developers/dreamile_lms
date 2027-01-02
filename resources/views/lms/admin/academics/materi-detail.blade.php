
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

    .info-item {
        margin-bottom: 20px;
    }

    .material-title {
        font-size: 23px;
        font-weight: 700;
        color: #253047;
    }

    .file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        margin-bottom: 10px;
    }

    .file-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef3ff;
        color: #4263eb;
        border-radius: 9px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .video-preview {
        width: 100%;
        aspect-ratio: 16 / 9;
        border: 0;
        border-radius: 10px;
        background: #111827;
    }

    .description {
        color: #596579;
        line-height: 1.8;
        white-space: pre-line;
        font-size: 14px;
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

        .material-title {
            font-size: 19px;
        }

        .file-item {
            align-items: flex-start;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <a href="{{ route('lms.admin.materi.monitoring') }}"
               class="text-decoration-none text-muted mb-2 d-inline-block">
                <i class="ri-arrow-left-line"></i> Kembali ke Materi Pelajaran
            </a>

            <h4 class="fw-bold mb-1">Detail Materi Pelajaran</h4>

            <p class="text-muted mb-0">
                Informasi lengkap materi yang dibuat oleh dosen.
            </p>
        </div>

        <span class="badge {{ $material->is_published ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
            {{ $material->is_published ? 'Dipublikasikan' : 'Draft' }}
        </span>

    </div>


    {{-- INFORMASI UTAMA --}}
    <div class="detail-card">

        <div class="material-title mb-2">
            {{ $material->title }}
        </div>

        <div class="text-muted small mb-4">
            <i class="ri-calendar-line"></i>
            Dibuat {{ $material->created_at?->format('d F Y, H:i') ?? '-' }}
        </div>

        <div class="row">

            <div class="col-md-4 info-item">
                <div class="info-label">Kelas</div>
                <div class="info-value">
                    {{ $material->kelas->name ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Dosen Pembuat</div>
                <div class="info-value">
                    {{ $material->kelas->teacher->name ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Jumlah File</div>
                <div class="info-value">
                    {{ $material->files->count() }} File
                </div>
            </div>

        </div>

        <hr>

        <div class="section-title">Deskripsi Materi</div>

        <div class="description">
            {{ $material->description ?: 'Tidak ada deskripsi materi.' }}
        </div>

    </div>


   
    {{-- VIDEO MATERI --}}
    @if($material->video_url || $material->video_id)

        <div class="detail-card">

            <div class="section-title">
                <i class="ri-video-line me-1"></i>
                Video Pembelajaran
            </div>

            <div class="mb-3">
                <div class="info-label">Provider</div>
                <div class="info-value">
                    {{ $material->video_provider ?: '-' }}
                </div>
            </div>

            @php
                $provider = strtolower($material->video_provider ?? '');
                $videoId = $material->video_id;
                $videoUrl = $material->video_url;
            @endphp

            @if(str_contains($provider, 'bunny'))

                @if($videoId)

                    <div class="ratio ratio-16x9 mb-3">
                        <iframe
                            src="https://iframe.mediadelivery.net/embed/{{ config('services.bunny.library_id') }}/{{ $videoId }}"
                            loading="lazy"
                            allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                            allowfullscreen
                            style="border:0; border-radius:10px;">
                        </iframe>
                    </div>

                @else
                    <div class="alert alert-warning">
                        Video Bunny belum memiliki Video ID.
                    </div>
                @endif

            @elseif(str_contains($provider, 'youtube'))

                @if($videoId)

                    <div class="ratio ratio-16x9 mb-3">
                        <iframe
                            src="https://www.youtube.com/embed/{{ $videoId }}"
                            title="Video Pembelajaran"
                            allowfullscreen
                            style="border:0; border-radius:10px;">
                        </iframe>
                    </div>

                @elseif($videoUrl)

                    <a href="{{ $videoUrl }}" target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-primary">
                        Buka Video YouTube
                    </a>

                @endif

            @elseif($videoUrl)

                <a href="{{ $videoUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline-primary">
                    <i class="ri-external-link-line"></i> Buka Video
                </a>

            @else

                <div class="alert alert-warning">
                    URL video belum tersedia.
                </div>

            @endif

            <div class="mt-3">
                <div class="info-label">Status Video</div>
                <div class="info-value">
                    {{ $material->video_status ?: '-' }}
                </div>
            </div>

        </div>

    @endif



    {{-- FILE MATERI --}}
    <div class="detail-card">

        <div class="section-title">
            <i class="ri-folder-open-line me-1"></i>
            File Materi

            <span class="badge bg-light text-dark ms-2">
                {{ $material->files->count() }}
            </span>
        </div>

        @forelse($material->files as $file)

            <div class="file-item">

                <div class="d-flex align-items-center gap-3">

                    <div class="file-icon">
                        <i class="ri-file-text-line"></i>
                    </div>

                    <div>
                        <div class="fw-semibold text-dark">
                            {{ $file->title ?: 'File Materi' }}
                        </div>

                        <div class="text-muted small">
                            {{ $file->file_type ?: 'Jenis file tidak diketahui' }}
                        </div>

                        <div class="text-muted small">
                            Urutan: {{ $file->sort_order }}
                        </div>
                    </div>

                </div>

                @if($file->drive_url)

                    <a href="{{ $file->drive_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-sm btn-outline-primary flex-shrink-0">
                        <i class="ri-external-link-line"></i>
                        Buka File
                    </a>

                @else

                    <span class="text-muted small">Link tidak tersedia</span>

                @endif

            </div>

        @empty

            <div class="text-center py-4 text-muted">
                <i class="ri-folder-open-line fs-1 d-block mb-2"></i>
                Belum ada file materi.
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
                <div class="info-label">Urutan Materi</div>
                <div class="info-value">
                    {{ $material->sort_order ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">Tanggal Diperbarui</div>
                <div class="info-value">
                    {{ $material->updated_at?->format('d F Y, H:i') ?? '-' }}
                </div>
            </div>

            <div class="col-md-4 info-item">
                <div class="info-label">ID Materi</div>
                <div class="info-value">
                    #{{ $material->id }}
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
