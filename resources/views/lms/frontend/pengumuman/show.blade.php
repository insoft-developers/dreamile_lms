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
    padding: 25px 22px;
    box-shadow: 0 4px 20px rgba(30,45,80,.035);
}

.student-page-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--dc-text);
    margin-bottom: 5px;
}

.announcement-detail-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--dc-text);
    line-height: 1.5;
    margin-bottom: 15px;
}

.announcement-detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    color: var(--dc-muted);
    font-size: 12px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--dc-border);
    margin-bottom: 25px;
}

.announcement-detail-meta i {
    color: var(--dc-primary);
    margin-right: 5px;
}

.announcement-detail-content {
    color: #465267;
    font-size: 14px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

.announcement-detail-content img {
    max-width: 100%;
    height: auto;
}

.announcement-detail-content p {
    margin-bottom: 15px;
}

.announcement-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--dc-primary);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    margin-bottom: 20px;
}

.announcement-back:hover {
    color: #293b91;
    text-decoration: none;
}

@media(max-width:767px) {
    .student-dashboard {
        padding: 110px 20px 35px;
    }

    .student-content-card {
        padding: 20px 16px;
    }

    .announcement-detail-title {
        font-size: 20px;
    }
}
</style>

<div class="container student-dashboard">
    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <a href="{{ route('lms.mahasiswa.pengumuman.index') }}"
               class="announcement-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Pengumuman
            </a>

            <div class="student-content-card">

                <div class="student-page-title">
                    Detail Pengumuman
                </div>

                <div class="announcement-detail-meta">
                    <span>
                        <i class="fas fa-user"></i>
                        {{ $announcement->teacher->name ?? 'Dosen' }}
                    </span>

                    <span>
                        <i class="far fa-calendar-alt"></i>
                        {{ $announcement->published_at
                            ? \Carbon\Carbon::parse($announcement->published_at)->translatedFormat('d F Y')
                            : '-' }}
                    </span>
                </div>

                <h1 class="announcement-detail-title">
                    {{ $announcement->title }}
                </h1>

                <div class="announcement-detail-content">
                    {!! nl2br(e($announcement->content)) !!}
                </div>

            </div>

        </div>
    </div>
</div>

@endsection