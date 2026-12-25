@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
        box-sizing: border-box;
        position: relative;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }


    .meeting-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        padding: 20px;
        margin-bottom: 15px
    }

    .meeting-date {
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        min-width: 76px
    }

    .meeting-date strong {
        display: block;
        font-size: 22px;
        line-height: 1.2
    }

    .meeting-date span {
        font-size: 12px
    }

    .meeting-meta {
        font-size: 13px;
        color: #64748b
    }
</style>

<div class="lms-content">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <a href="{{ route('online-meetings.classes') }}"
                class="text-decoration-none small">
                <i class="ri-arrow-left-line"></i> Daftar Kelas
            </a>
            <h3 class="fw-bold mt-2 mb-1">{{ $kelas->name }}</h3>
            <p class="text-muted mb-0">Daftar pertemuan online kelas ini.</p>
        </div>

        <a href="{{ route('online-meetings.create', $kelas->id) }}"
            class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Jadwalkan Pertemuan
        </a>
    </div>

    @forelse($meetings as $meeting)
    @php
    $statusMap = [
    'scheduled' => ['Terjadwal', 'primary'],
    'ongoing' => ['Sedang Berlangsung', 'success'],
    'completed' => ['Selesai', 'secondary'],
    'cancelled' => ['Dibatalkan', 'danger'],
    ];
    [$statusLabel, $statusColor] = $statusMap[$meeting->status] ?? ['Tidak diketahui', 'secondary'];

    $platformMap = [
    'zoom' => 'Zoom',
    'google_meet' => 'Google Meet',
    'microsoft_teams' => 'Microsoft Teams',
    'other' => 'Lainnya',
    ];
    @endphp

    <div class="meeting-card">
        <div class="d-flex gap-3 align-items-start">
            <div class="meeting-date">
                @php
                $meetingDate = \Carbon\Carbon::parse($meeting->scheduled_at);
                @endphp

                <strong>{{ $meetingDate->format('d') }}</strong>
                <span>{{ $meetingDate->translatedFormat('M Y') }}</span>
            </div>

            <div class="flex-grow-1">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-2">{{ $meeting->title }}</h5>
                        <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="text-muted small">
                        <i class="ri-time-line"></i>
                        {{ $meetingDate->format('H:i') }} WIB
                        · {{ $meeting->duration_minutes }} menit
                    </div>
                </div>

                <div class="meeting-meta mt-3">
                    <span class="me-3">
                        <i class="ri-video-line"></i>
                        {{ $platformMap[$meeting->platform] ?? 'Lainnya' }}
                    </span>
                    <span>
                        <i class="ri-user-line"></i>
                        {{ $meeting->teacher->name ?? '-' }}
                    </span>
                </div>

                @if($meeting->description)
                <p class="text-muted small mt-2 mb-0">
                    {{ $meeting->description }}
                </p>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ $meeting->meeting_url }}" target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-sm btn-outline-primary">
                        <i class="ri-external-link-line"></i> Buka Link Meeting
                    </a>

                    @if($meeting->status === 'scheduled')
                    <a href="{{ route('online-meetings.edit', [$kelas->id, $meeting->id]) }}"
                        class="btn btn-sm btn-outline-secondary">
                        <i class="ri-edit-line"></i> Edit
                    </a>

                    <form method="POST"
                        action="{{ route('online-meetings.start', [$kelas->id, $meeting->id]) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-success"
                            onclick="return confirm('Mulai pertemuan ini?')">
                            <i class="ri-play-line"></i> Mulai
                        </button>
                    </form>

                    <form method="POST"
                        action="{{ route('online-meetings.cancel', [$kelas->id, $meeting->id]) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Batalkan pertemuan ini?')">
                            <i class="ri-close-line"></i> Batalkan
                        </button>
                    </form>
                    @elseif($meeting->status === 'ongoing')
                    <form method="POST"
                        action="{{ route('online-meetings.finish', [$kelas->id, $meeting->id]) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Akhiri pertemuan ini?')">
                            <i class="ri-stop-circle-line"></i> Selesaikan
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white border rounded-3 text-center p-5">
        <i class="ri-calendar-event-line fs-1 text-muted"></i>
        <h5 class="mt-3">Belum Ada Pertemuan</h5>
        <p class="text-muted">Jadwalkan pertemuan online pertama untuk kelas ini.</p>
        <a href="{{ route('online-meetings.create', $kelas->id) }}"
            class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Jadwalkan Pertemuan
        </a>
    </div>
    @endforelse

    <div class="mt-3">
        {{ $meetings->links() }}
    </div>
</div>
@endsection