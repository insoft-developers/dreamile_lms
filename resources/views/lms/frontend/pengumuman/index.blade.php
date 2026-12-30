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
        padding: 22px 20px;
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

    .announcement-item {
        display: flex;
        gap: 15px;
        padding: 19px 15px;
        border: 1px solid var(--dc-border);
        border-radius: 11px;
        margin-bottom: 13px;
        transition: .2s;
        background: #fff;
    }

    .announcement-item:hover {
        border-color: #cbd3fa;
        box-shadow: 0 5px 18px rgba(30, 45, 80, .05);
    }

    .announcement-item.unread {
        border-left: 4px solid var(--dc-primary);
        background: #fcfcff;
    }

    .announcement-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 11px;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .announcement-body {
        flex: 1;
        min-width: 0;
    }

    .announcement-heading {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 7px;
    }

    .announcement-heading h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--dc-text);
        margin: 0;
    }

    .announcement-new {
        background: #fff1e5;
        color: #d97706;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .announcement-description {
        color: var(--dc-muted);
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .announcement-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        color: var(--dc-muted);
        font-size: 11px;
    }

    .announcement-link {
        color: var(--dc-primary);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .announcement-link:hover {
        color: #263b91;
    }

    .announcement-empty {
        text-align: center;
        padding: 50px 15px;
        color: var(--dc-muted);
    }

    .announcement-empty i {
        font-size: 38px;
        margin-bottom: 15px;
        color: #b8c0d0;
    }

    @media (max-width: 767px) {
        .student-dashboard {
            padding: 110px 20px 35px;
        }

        .announcement-item {
            padding: 14px 11px;
            gap: 10px;
        }

        .announcement-link {
            display: inline-block;
            margin-top: 10px;
        }
    }
</style>

<div class="container student-dashboard">

    <div class="row">

        {{-- SIDEBAR --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT --}}
        <div class="col-lg-9">

            <h4 class="student-page-title">
                <i class="fas fa-bullhorn mr-1"></i>
                Pengumuman
            </h4>

            <p class="student-page-subtitle">
                Informasi dan pemberitahuan terbaru dari dosen Anda.
            </p>

            <div class="student-content-card">

                @forelse($announcements as $announcement)

                <article class="announcement-item {{ !$announcement->is_read ? 'unread' : '' }}">

                    <div class="announcement-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>

                    <div class="announcement-body">

                        <div class="announcement-heading">
                            <h6>{{ $announcement->title }}</h6>

                            @if(!$announcement->is_read)
                            <span class="announcement-new">BARU</span>
                            @endif
                        </div>

                        <p class="announcement-description">
                            {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 180) }}
                        </p>

                        <div class="announcement-meta">
                            <span>
                                <i class="fas fa-user mr-1"></i>
                                {{ $announcement->teacher->name ?? 'Dosen' }}
                            </span>

                            <span>
                                <i class="far fa-calendar mr-1"></i>
                                {{ $announcement->published_at ? \Carbon\Carbon::parse($announcement->published_at)->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>

                        <a href="{{ route('lms.mahasiswa.pengumuman.show', $announcement->id) }}"
                            class="announcement-link">
                            Baca Selengkapnya
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>

                    </div>

                </article>

                @empty

                <div class="announcement-empty">
                    <i class="fas fa-bullhorn d-block"></i>

                    <h6 class="font-weight-bold">
                        Belum Ada Pengumuman
                    </h6>

                    <p class="mb-0">
                        Pengumuman dari dosen untuk kelas Anda akan muncul di sini.
                    </p>
                </div>

                @endforelse

                <div class="mt-3">
                    {{ $announcements->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection