@extends('lms.frontend.master')

@section('mcontent')

<style>
    .student-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .student-content-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .025);
    }

    .student-title {
        color: #263248;
        font-size: 21px;
        font-weight: 700;
    }

    .student-muted {
        color: #8490a3;
        font-size: 12px;
    }

    .video-frame {
        width: 100%;
        aspect-ratio: 16 / 9;
        border: 0;
        border-radius: 10px;
        background: #111;
    }

    .document-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        margin-bottom: 10px;
    }

    .document-item a {
        color: #4055b5;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .student-back {
        color: #4055b5;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    @media(max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .student-content-card {
            padding: 17px;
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

    <div class="mb-3">
        <a href="{{ route('lms.mahasiswa.materi.index') }}" class="student-back">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke Materi Pembelajaran
        </a>
    </div>

    <div class="student-content-card">

        <div class="student-muted mb-2">
            <i class="fas fa-graduation-cap mr-1"></i>
            {{ $kelas->name ?? 'Kelas' }}
        </div>

        <h4 class="student-title">{{ $materi->title }}</h4>

        @if($materi->description)
        <div class="mt-3" style="font-size:13px; line-height:1.8; color:#647084;">
            {!! nl2br(e($materi->description)) !!}
        </div>
        @endif

    </div>

    {{-- VIDEO --}}
    @if($materi->video_provider === 'youtube' && $youtubeEmbedUrl)

    <div class="student-content-card">
        <h5 class="font-weight-bold mb-3" style="font-size:15px;">
            <i class="fas fa-play-circle mr-2" style="color:#4055b5;"></i>
            Video Pembelajaran
        </h5>

        <iframe
            class="video-frame"
            src="{{ $youtubeEmbedUrl }}"
            title="{{ $materi->title }}"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
        </iframe>
    </div>

    @elseif($materi->video_provider === 'bunny' && $materi->video_status === 'ready' && $bunnyEmbedUrl)

    <div class="student-content-card">
        <h5 class="font-weight-bold mb-3" style="font-size:15px;">
            <i class="fas fa-play-circle mr-2" style="color:#4055b5;"></i>
            Video Pembelajaran
        </h5>

        <iframe
            class="video-frame"
            src="{{ $bunnyEmbedUrl }}"
            title="{{ $materi->title }}"
            loading="lazy"
            allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
            allowfullscreen>
        </iframe>
    </div>

    @elseif($materi->video_provider === 'bunny')

    <div class="student-content-card">
        <div class="text-center py-4">
            <i class="fas fa-clock mb-3" style="font-size:32px;color:#e99a36;"></i>
            <h6 class="font-weight-bold">Video Sedang Diproses</h6>
            <p class="student-muted mb-0">
                Video pembelajaran belum siap diputar. Silakan periksa kembali nanti.
            </p>
        </div>
    </div>

    @endif

    {{-- DOKUMEN PENDUKUNG --}}
    <div class="student-content-card">

        <h5 class="font-weight-bold mb-3" style="font-size:15px;">
            <i class="fas fa-file-alt mr-2" style="color:#4055b5;"></i>
            Dokumen Pendukung
        </h5>

        @forelse($materi->files as $file)
        <div class="document-item">
            <div>
                <div style="font-size:13px;font-weight:600;color:#263248;">
                    <i class="fas fa-file-pdf mr-2" style="color:#dc5252;"></i>
                    {{ $file->title }}
                </div>

                <small class="student-muted">
                    {{ $file->file_type ?: 'Dokumen pembelajaran' }}
                </small>

                <div class="mt-2">
                    @if(in_array($file->id, $openedFileIds))
                    <span class="badge badge-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        Sudah dibuka
                    </span>
                    @else
                    <span class="badge badge-secondary">
                        <i class="fas fa-clock mr-1"></i>
                        Belum dibuka
                    </span>
                    @endif
                </div>
            </div>

            <a href="{{ route('lms.mahasiswa.materi.file.open', [
                'id' => $materi->id,
                'fileId' => $file->id
            ]) }}"
                target="_blank"
                rel="noopener noreferrer">
                Buka Dokumen
                <i class="fas fa-external-link-alt ml-1"></i>
            </a>
        </div>
        @empty
        <p class="student-muted mb-0">
            Belum ada dokumen pendukung untuk materi ini.
        </p>
        @endforelse

    </div>

</div>

@endsection