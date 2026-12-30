@extends('crm.master')

@section('content')

@php
$teacher = Auth::guard('teacher')->user();

$totalKelas = $totalKelas ?? 0;
$totalMahasiswa = $totalMahasiswa ?? 0;
$totalTugas = $totalTugas ?? 0;
$totalUjian = $totalUjian ?? 0;

$jadwalMengajar = $jadwalMengajar ?? collect();
$aktivitasTerbaru = $aktivitasTerbaru ?? collect();
@endphp

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
    }

    .dashboard-welcome {
        background: linear-gradient(120deg, #4055b5, #6478d2);
        border-radius: 14px;
        padding: 28px 30px;
        color: #fff;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .dashboard-welcome p {
        margin-bottom: 0;
        color: rgba(255, 255, 255, .85);
    }

    .welcome-icon {
        position: absolute;
        right: 35px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 85px;
        opacity: .15;
    }

    .dashboard-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        height: 100%;
        transition: .2s;
    }

    .dashboard-stat:hover {
        border-color: #cbd5ff;
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 17px;
    }

    .stat-number {
        font-size: 27px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 13px;
        color: #64748b;
    }

    .dashboard-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        height: 100%;
    }

    .dashboard-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #edf0f5;
    }

    .quick-menu {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        text-decoration: none;
        color: #334155;
        transition: .2s;
        height: 100%;
    }

    .quick-menu:hover {
        background: #f8faff;
        border-color: #cbd5ff;
        color: #4055b5;
    }

    .quick-menu-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4055b5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .quick-menu strong {
        display: block;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .quick-menu small {
        font-size: 11px;
        color: #94a3b8;
    }

    .empty-state {
        text-align: center;
        padding: 30px 15px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 35px;
        display: block;
        margin-bottom: 10px;
    }

    .schedule-item {
        display: flex;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .schedule-item:last-child {
        border-bottom: none;
    }

    .schedule-date {
        min-width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4055b5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
    }

    .schedule-date small {
        font-size: 10px;
        font-weight: 500;
    }

    .schedule-detail strong {
        display: block;
        font-size: 13px;
        color: #334155;
        margin-bottom: 4px;
    }

    .schedule-detail small {
        color: #64748b;
        font-size: 12px;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .dashboard-welcome {
            padding: 22px;
        }

        .dashboard-card,
        .dashboard-stat {
            padding: 18px;
        }

        .welcome-icon {
            right: 15px;
            font-size: 60px;
        }
    }
</style>

<div class="lms-content">

    {{-- Welcome --}}
    <div class="dashboard-welcome">
        <div class="position-relative" style="z-index:1;">
            <h3 style="color: white;">Selamat Datang, {{ $teacher->name }}!</h3>
            <p>
                Selamat datang di Dashboard Dosen Dreamile International.
                Mari kelola aktivitas pembelajaran Anda hari ini.
            </p>
        </div>

        <i class="ri-graduation-cap-line welcome-icon"></i>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat">
                <div class="stat-icon" style="background:#eef2ff;color:#4055b5;">
                    <i class="ri-book-2-line"></i>
                </div>
                <div class="stat-number">{{ $totalKelas }}</div>
                <div class="stat-label">Kelas yang Diampu</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat">
                <div class="stat-icon" style="background:#ecfdf5;color:#059669;">
                    <i class="ri-group-line"></i>
                </div>
                <div class="stat-number">{{ $totalMahasiswa }}</div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat">
                <div class="stat-icon" style="background:#fff7ed;color:#ea580c;">
                    <i class="ri-file-list-3-line"></i>
                </div>
                <div class="stat-number">{{ $totalTugas }}</div>
                <div class="stat-label">Tugas Aktif</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat">
                <div class="stat-icon" style="background:#fdf2f8;color:#db2777;">
                    <i class="ri-survey-line"></i>
                </div>
                <div class="stat-number">{{ $totalUjian }}</div>
                <div class="stat-label">Ujian Aktif</div>
            </div>
        </div>

    </div>

    {{-- Menu Cepat --}}
    <div class="dashboard-card mb-4">

        <h6 class="dashboard-card-title">
            <i class="ri-apps-line me-2"></i>
            Akses Cepat
        </h6>

        <div class="row g-3">

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('teacher.kelas') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-book-2-line"></i>
                    </div>
                    <div>
                        <strong>Kelas Saya</strong>
                        <small>Kelola kelas perkuliahan</small>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('materi.classes') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-book-open-line"></i>
                    </div>
                    <div>
                        <strong>Materi</strong>
                        <small>Kelola materi pembelajaran</small>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('teacher.tugas') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-file-list-3-line"></i>
                    </div>
                    <div>
                        <strong>Tugas</strong>
                        <small>Kelola tugas mahasiswa</small>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('teacher.ujian') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-survey-line"></i>
                    </div>
                    <div>
                        <strong>Ujian</strong>
                        <small>Kelola ujian mahasiswa</small>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('teacher.nilai') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-bar-chart-box-line"></i>
                    </div>
                    <div>
                        <strong>Nilai</strong>
                        <small>Lihat hasil pembelajaran</small>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-md-6">
                <a href="{{ route('teacher.jadwal') }}" class="quick-menu">
                    <div class="quick-menu-icon">
                        <i class="ri-calendar-schedule-line"></i>
                    </div>
                    <div>
                        <strong>Jadwal Mengajar</strong>
                        <small>Lihat jadwal perkuliahan</small>
                    </div>
                </a>
            </div>

        </div>

    </div>

    {{-- Jadwal dan Aktivitas --}}
    <div class="row g-3">

        <div class="col-lg-6">
            <div class="dashboard-card">

                <h6 class="dashboard-card-title">
                    <i class="ri-calendar-event-line me-2"></i>
                    Jadwal Mengajar
                </h6>

                @php
                $namaHari = [
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
                7 => 'Minggu',
                ];
                @endphp

                @forelse($jadwalMengajar as $jadwal)
                <div class="schedule-item">

                    <div class="schedule-date">
                        <i class="ri-calendar-line"></i>
                        <small>
                            {{ $namaHari[$jadwal->day_of_week] ?? '-' }}
                        </small>
                    </div>

                    <div class="schedule-detail">
                        <strong>
                            {{ $jadwal->kelas->name ?? 'Kelas' }}
                        </strong>

                        <small>
                            {{ $jadwal->subject ?? '-' }}
                            &bull;
                            {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}
                        </small>

                        @if($jadwal->room)
                        <small class="d-block mt-1">
                            <i class="ri-map-pin-line"></i>
                            {{ $jadwal->room }}
                        </small>
                        @endif
                    </div>

                </div>
                @empty
                <div class="empty-state">
                    <i class="ri-calendar-line"></i>
                    <p class="mb-0">Belum ada jadwal mengajar aktif.</p>
                </div>
                @endforelse

            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card">

                <h6 class="dashboard-card-title">
                    <i class="ri-history-line me-2"></i>
                    Aktivitas Terbaru
                </h6>

                @forelse($aktivitasTerbaru as $aktivitas)
                <div class="schedule-item">
                    <div class="schedule-date">
                        <i class="ri-notification-3-line"></i>
                    </div>

                    <div class="schedule-detail">
                        <strong>{{ $aktivitas->judul ?? 'Aktivitas Pembelajaran' }}</strong>
                        <small>
                            {{ $aktivitas->deskripsi ?? '' }}

                            @if(isset($aktivitas->waktu))
                            <span class="d-block mt-1 text-muted">
                                <i class="ri-time-line"></i>
                                {{ $aktivitas->waktu->format('d/m/Y H:i') }}
                            </span>
                            @endif
                        </small>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="ri-time-line"></i>
                    <p class="mb-0">Belum ada aktivitas terbaru.</p>
                </div>
                @endforelse

            </div>
        </div>

    </div>

</div>

@endsection