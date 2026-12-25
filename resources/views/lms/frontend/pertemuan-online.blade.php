@extends('lms.frontend.master')

@section('mcontent')

<style>
    .meeting-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .meeting-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
        transition: .2s;
    }

    .meeting-card:hover {
        box-shadow: 0 8px 25px rgba(30, 45, 80, .07);
        transform: translateY(-2px);
    }

    .meeting-heading {
        margin-bottom: 25px;
    }

    .meeting-heading h3 {
        color: #263248;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .meeting-heading p {
        color: #8490a3;
        font-size: 14px;
        margin: 0;
    }

    .meeting-banner {
        height: 150px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
        background: linear-gradient(120deg, #293b80, #6578d5);
        position: relative;
    }

    .meeting-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .meeting-banner-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 45px;
    }

    .meeting-date {
        min-width: 70px;
        height: 75px;
        padding: 10px;
        border-radius: 11px;
        background: #f0f2ff;
        color: #4055b5;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .meeting-date strong {
        font-size: 25px;
        line-height: 1.2;
    }

    .meeting-date span {
        font-size: 11px;
        font-weight: 600;
    }

    .meeting-title {
        color: #263248;
        font-size: 17px;
        font-weight: 700;
    }

    .meeting-class-name {
        color: #4055b5;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .meeting-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        color: #8490a3;
        font-size: 12px;
        margin-top: 15px;
    }

    .meeting-meta i {
        color: #4055b5;
        margin-right: 4px;
    }

    .meeting-description {
        font-size: 13px;
        color: #7b8799;
        line-height: 1.6;
        margin-top: 15px;
    }

    .meeting-status {
        font-size: 11px;
        font-weight: 600;
        padding: 7px 11px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .status-scheduled {
        background: #edf3ff;
        color: #3563c7;
    }

    .status-ongoing {
        background: #e8f8ef;
        color: #199653;
    }

    .status-completed {
        background: #f0f1f4;
        color: #737d8d;
    }

    .status-cancelled {
        background: #fff0f0;
        color: #dc4545;
    }

    .meeting-join-btn {
        background: #4055b5;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .meeting-join-btn:hover {
        background: #33469e;
        color: #fff;
    }

    .meeting-empty {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 55px 20px;
        text-align: center;
    }

    .meeting-empty i {
        font-size: 48px;
        color: #aab3c4;
    }

    .meeting-empty h5 {
        color: #263248;
        font-weight: 700;
        margin-top: 15px;
    }

    .meeting-empty p {
        color: #929bad;
        font-size: 13px;
        margin-bottom: 0;
    }

    .meeting-summary {
        background: #f8f9fd;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .meeting-summary span {
        color: #8490a3;
        font-size: 13px;
    }

    .meeting-summary strong {
        color: #4055b5;
        font-size: 20px;
    }

    @media(max-width: 576px) {
        .meeting-card {
            padding: 17px;
        }

        .meeting-banner {
            height: 120px;
        }

        .meeting-meta {
            gap: 10px;
        }

        .meeting-date {
            min-width: 58px;
            height: 68px;
        }

        .meeting-title {
            font-size: 15px;
        }
    }
</style>

<div class="student-dashboard meeting-page">
    <div class="container">
        <div class="row">

            {{-- SIDEBAR --}}
            @include('lms.frontend.partials.sidebar')

            {{-- CONTENT --}}
            <div class="col-lg-9">

                <div class="meeting-heading">
                    <h3>Pertemuan Online</h3>
                    <p>
                        Lihat jadwal dan ikuti pertemuan online bersama dosen Anda.
                    </p>
                </div>

                <div class="meeting-summary">
                    <span>
                        <i class="ri-video-chat-line me-1"></i>
                        Total pertemuan dari kelas Anda
                    </span>
                    <strong>{{ $meetings->total() }}</strong>
                </div>

                @if($meetings->count())

                    @foreach($meetings as $meeting)

                        @php
                            $statusMap = [
                                'scheduled' => [
                                    'Terjadwal',
                                    'status-scheduled'
                                ],
                                'ongoing' => [
                                    'Sedang Berlangsung',
                                    'status-ongoing'
                                ],
                                'completed' => [
                                    'Selesai',
                                    'status-completed'
                                ],
                                'cancelled' => [
                                    'Dibatalkan',
                                    'status-cancelled'
                                ],
                            ];

                            [$statusLabel, $statusClass] =
                                $statusMap[$meeting->status]
                                ?? ['Tidak diketahui', 'status-completed'];

                            $platformMap = [
                                'zoom' => 'Zoom',
                                'google_meet' => 'Google Meet',
                                'microsoft_teams' => 'Microsoft Teams',
                                'other' => 'Lainnya',
                            ];

                            $meetingDate = \Carbon\Carbon::parse(
                                $meeting->scheduled_at
                            );
                        @endphp

                        <div class="meeting-card">

                            {{-- GAMBAR KELAS --}}
                            <div class="meeting-banner">

                                @if($meeting->kelas && $meeting->kelas->image)
                                    <img
                                        src="{{ asset('storage/' . $meeting->kelas->image) }}"
                                        alt="{{ $meeting->kelas->name }}">
                                @else
                                    <div class="meeting-banner-placeholder">
                                        <i class="ri-video-chat-line"></i>
                                    </div>
                                @endif

                            </div>

                            {{-- INFORMASI PERTEMUAN --}}
                            <div class="d-flex gap-3 align-items-start">

                                <div class="meeting-date">
                                    <strong>
                                        {{ $meetingDate->format('d') }}
                                    </strong>
                                    <span>
                                        {{ $meetingDate->translatedFormat('M Y') }}
                                    </span>
                                </div>

                                <div class="flex-grow-1">

                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                                        <div>
                                            <div class="meeting-class-name">
                                                {{ $meeting->kelas->name ?? 'Kelas' }}
                                            </div>

                                            <h5 class="meeting-title mb-2">
                                                {{ $meeting->title }}
                                            </h5>
                                        </div>

                                        <span class="meeting-status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                            {{-- DESKRIPSI --}}
                            @if($meeting->description)
                                <div class="meeting-description">
                                    {{ $meeting->description }}
                                </div>
                            @endif

                            {{-- DETAIL --}}
                            <div class="meeting-meta">

                                <span>
                                    <i class="ri-time-line"></i>
                                    {{ $meetingDate->format('H:i') }} WIB
                                </span>

                                <span>
                                    <i class="ri-hourglass-line"></i>
                                    {{ $meeting->duration_minutes }} menit
                                </span>

                                <span>
                                    <i class="ri-video-line"></i>
                                    {{ $platformMap[$meeting->platform] ?? 'Lainnya' }}
                                </span>

                                <span>
                                    <i class="ri-user-line"></i>
                                    {{ $meeting->teacher->name ?? '-' }}
                                </span>

                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="mt-4">

                                @if($meeting->status === 'ongoing')

                                    <a href="{{ $meeting->meeting_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="meeting-join-btn">

                                        <i class="ri-video-chat-line me-1"></i>
                                        Gabung Pertemuan

                                    </a>

                                @elseif($meeting->status === 'scheduled')

                                    <span class="text-muted small">
                                        <i class="ri-calendar-line me-1"></i>
                                        Menunggu dosen memulai pertemuan.
                                    </span>

                                @elseif($meeting->status === 'completed')

                                    <span class="text-muted small">
                                        <i class="ri-checkbox-circle-line me-1"></i>
                                        Pertemuan telah selesai.
                                    </span>

                                @elseif($meeting->status === 'cancelled')

                                    <span class="text-danger small">
                                        <i class="ri-close-circle-line me-1"></i>
                                        Pertemuan dibatalkan oleh dosen.
                                    </span>

                                @endif

                            </div>

                        </div>

                    @endforeach

                    {{-- PAGINATION --}}
                    <div class="mt-4">
                        {{ $meetings->links() }}
                    </div>

                @else

                    <div class="meeting-empty">
                        <i class="ri-calendar-event-line"></i>

                        <h5>Belum Ada Pertemuan Online</h5>

                        <p>
                            Belum ada jadwal pertemuan online
                            untuk kelas yang sedang Anda ikuti.
                        </p>
                    </div>

                @endif

            </div>
        </div>
    </div>
</div>

@endsection
