@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px
        }
    }

    .meeting-class-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 24px;
        height: 100%;
        transition: .2s
    }

    .meeting-class-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06)
    }

    .meeting-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eef2ff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px
    }

    .meeting-count {
        font-size: 13px;
        color: #64748b
    }
</style>

<div class="lms-content">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Pertemuan Online</h3>
            <p class="text-muted mb-0">Kelola jadwal pertemuan online kelas Anda.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $classes->count() }} Kelas
        </span>
    </div>

    <div class="row g-3">
        @forelse($classes as $kelas)
        <div class="col-xl-4 col-md-6">
            <div class="meeting-class-card">

                @if($kelas->image)
                <img src="{{ asset('storage/' . $kelas->image) }}"
                    alt="{{ $kelas->name }}"
                    class="meeting-class-image">
                @else
                <div class="meeting-class-placeholder">
                    <i class="ri-video-chat-line"></i>
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge bg-primary-subtle text-primary">
                        {{ $kelas->code }}
                    </span>
                    <span class="meeting-count">
                        <i class="ri-calendar-event-line me-1"></i>
                        {{ $kelas->online_meetings_count }} Pertemuan
                    </span>
                </div>

                <h5 class="fw-bold mb-2">{{ $kelas->name }}</h5>

                <p class="text-muted small mb-3">
                    {{ $kelas->description ?: 'Tidak ada deskripsi kelas.' }}
                </p>

                <a href="{{ route('online-meetings.index', $kelas->id) }}"
                    class="btn btn-primary w-100">
                    <i class="ri-calendar-check-line me-1"></i>
                    Kelola Pertemuan
                </a>

            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="bg-white border rounded-3 text-center p-5">
                <i class="ri-video-chat-line fs-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Kelas</h5>
                <p class="text-muted mb-0">
                    Belum ada kelas yang ditugaskan kepada Anda.
                </p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection