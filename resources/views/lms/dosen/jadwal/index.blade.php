@extends('crm.master')

@section('content')
<style>
.lms-content {
    margin-left:235px;
    width:calc(100% - 235px);
    padding:90px 35px 40px;
    min-height:calc(100vh - 180px);
    box-sizing:border-box;
    position:relative;
}
@media(max-width:991px) {
    .lms-content {
        margin-left:0;
        width:100%;
        padding:90px 20px 30px;
    }
}
@media(max-width:576px) {
    .lms-content {
        padding:85px 12px 25px;
    }
}
.schedule-day {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:12px;
    margin-bottom:20px;
    overflow:hidden;
}
.schedule-header {
    background:#f8fafc;
    padding:15px 20px;
    border-bottom:1px solid #e9edf3;
    font-weight:700;
}
.schedule-item {
    padding:18px 20px;
    border-bottom:1px solid #f1f5f9;
}
.schedule-item:last-child {
    border-bottom:0;
}
.schedule-time {
    color:#4f46e5;
    font-weight:700;
    white-space:nowrap;
}
.schedule-subject {
    font-weight:700;
    font-size:16px;
}
.schedule-room {
    color:#64748b;
    font-size:13px;
}
</style>

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Jadwal Mengajar</h3>
            <p class="text-muted mb-0">
                Jadwal perkuliahan yang ditugaskan kepada Anda
            </p>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $schedules->count() }} Jadwal
        </span>
    </div>

    @forelse($days as $dayNumber => $dayName)

        @php
            $daySchedules = $weeklySchedules->get($dayNumber, collect());
        @endphp

        @if($daySchedules->isNotEmpty())
            <div class="schedule-day">

                <div class="schedule-header d-flex justify-content-between">
                    <span>{{ $dayName }}</span>
                    <span class="text-muted small">
                        {{ $daySchedules->count() }} Jadwal
                    </span>
                </div>

                @foreach($daySchedules as $schedule)
                    <div class="schedule-item">
                        <div class="row align-items-center g-3">

                            <div class="col-md-3">
                                <div class="schedule-time">
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="schedule-subject">
                                    {{ $schedule->subject }}
                                </div>

                                <div class="text-muted small">
                                    <i class="ri-book-open-line"></i>
                                    {{ $schedule->kelas->name ?? '-' }}
                                    ({{ $schedule->kelas->code ?? '-' }})
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="schedule-room">
                                    <i class="ri-map-pin-line"></i>
                                    {{ $schedule->room ?: 'Belum ditentukan' }}
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>
        @endif

    @empty
        <div class="bg-white border rounded-3 p-5 text-center">
            <i class="ri-calendar-line fs-1 text-muted"></i>
            <h5 class="mt-3">Belum Ada Jadwal Mengajar</h5>
            <p class="text-muted mb-0">
                Jadwal mengajar Anda belum ditambahkan oleh administrator.
            </p>
        </div>
    @endforelse

    @if($schedules->isEmpty())
        <div class="bg-white border rounded-3 p-5 text-center">
            <i class="ri-calendar-line fs-1 text-muted"></i>
            <h5 class="mt-3">Belum Ada Jadwal Mengajar</h5>
            <p class="text-muted mb-0">
                Jadwal mengajar Anda belum ditambahkan oleh administrator.
            </p>
        </div>
    @endif

</div>
@endsection
