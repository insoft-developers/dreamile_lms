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

    .student-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 22px 16px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .student-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .student-page-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 22px;
    }

    .material-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        width: 100%;
    }

    .material-card {
        min-width: 0;
        width: 100%;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        overflow: hidden;
        background: #fff;
        transition: .2s;
        height: 100%;
    }

    .material-card:hover {
        border-color: #cbd3fa;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(30, 45, 80, .07);
    }

    .material-thumb {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #182238;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .material-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .material-thumb-placeholder {
        position: absolute;
        font-size: 36px;
        color: #fff;
        opacity: .65;
    }

    .material-card-body {
        padding: 15px;
    }

    .material-card h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--dc-text);
        margin: 0 0 7px;
    }

    .material-card p {
        font-size: 12px;
        color: var(--dc-muted);
        margin: 0 0 12px;
        min-height: 36px;
    }

    .material-class {
        font-size: 11px;
        color: var(--dc-primary);
        background: var(--dc-primary-light);
        padding: 5px 9px;
        border-radius: 5px;
        display: inline-block;
        margin-bottom: 10px;
    }

    .material-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .material-link {
        color: var(--dc-primary);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: var(--dc-muted);
    }

    .empty-state i {
        font-size: 35px;
        margin-bottom: 15px;
        color: #b8c0d0;
    }

    @media (max-width: 991px) {
        .material-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .material-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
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

        {{-- SIDEBAR --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT --}}
        <div class="col-lg-9">

            <h4 class="student-page-title">Materi Pembelajaran</h4>
            <p class="student-page-subtitle">
                Daftar materi dari kelas yang sedang Anda ikuti.
            </p>

            <div class="student-content-card">

                <div class="material-grid">
                    @forelse($materials as $materi)
                    <article class="material-card">
                        <div class="material-thumb">
                            <div class="material-thumb-placeholder"><i class="fas fa-book-open"></i></div>
                            @if($materi->thumbnail_url)
                            <img src="{{ $materi->thumbnail_url }}"
                                alt="Thumbnail {{ $materi->title }}"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                onerror="console.log('BUNNY THUMBNAIL ERROR:', this.src)">
                            @endif
                        </div>
                        <div class="material-card-body">
                            <span class="material-class">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                {{ $classNames[$materi->class_id] ?? 'Kelas' }}
                            </span>
                            <h6>{{ $materi->title }}</h6>
                            <p>{{ $materi->description ? \Illuminate\Support\Str::limit(strip_tags($materi->description), 110) : 'Materi pembelajaran' }}</p>
                            <div class="material-card-footer">
                                <small class="text-muted">
                                    <i class="fas fa-file-alt mr-1"></i>
                                    {{ $materi->files->count() }} dokumen pendukung
                                </small>
                                <a href="{{ route('lms.mahasiswa.materi.show', $materi->id) }}" class="material-link">
                                    Buka Materi <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="empty-state" style="grid-column:1/-1">
                        <i class="fas fa-book-open d-block"></i>
                        <h6>Belum Ada Materi Pembelajaran</h6>
                        <p>Materi akan muncul setelah dosen mempublikasikannya untuk kelas yang Anda ikuti.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-3">
                    {{ $materials->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection