@extends('lms.frontend.master')

@section('mcontent')

<style>
    .schedule-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .schedule-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .schedule-heading {
        margin-bottom: 25px;
    }

    .schedule-heading h3 {
        color: #263248;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .schedule-heading p {
        color: #8490a3;
        font-size: 14px;
        margin: 0;
    }

    .schedule-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .schedule-day {
        margin-bottom: 25px;
    }

    .schedule-day:last-child {
        margin-bottom: 0;
    }

    .schedule-day-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .schedule-day-title h5 {
        color: #263248;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .schedule-count {
        color: #4055b5;
        background: #eef1ff;
        border-radius: 20px;
        padding: 5px 11px;
        font-size: 11px;
        font-weight: 600;
    }

    .schedule-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .schedule-table th {
        background: #f8f9fd;
        color: #8490a3;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 12px 14px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #edf0f5;
    }

    .schedule-table th:first-child {
        border-left: 1px solid #edf0f5;
        border-radius: 9px 0 0 0;
    }

    .schedule-table th:last-child {
        border-right: 1px solid #edf0f5;
        border-radius: 0 9px 0 0;
    }

    .schedule-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #edf0f5;
        color: #596579;
        font-size: 13px;
        vertical-align: middle;
    }

    .schedule-table tr td:first-child {
        border-left: 1px solid #edf0f5;
    }

    .schedule-table tr td:last-child {
        border-right: 1px solid #edf0f5;
    }

    .schedule-table tbody tr:last-child td:first-child {
        border-radius: 0 0 0 9px;
    }

    .schedule-table tbody tr:last-child td:last-child {
        border-radius: 0 0 9px 0;
    }

    .schedule-time {
        color: #4055b5;
        font-weight: 700;
        white-space: nowrap;
    }

    .schedule-subject {
        color: #263248;
        font-weight: 700;
        font-size: 13px;
    }

    .schedule-teacher {
        color: #596579;
    }

    .schedule-room {
        display: inline-block;
        background: #f3f5f9;
        color: #647087;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
        white-space: nowrap;
    }

    .schedule-class {
        color: #8490a3;
        font-size: 11px;
        margin-top: 5px;
    }

    .schedule-notes {
        color: #929bad;
        font-size: 11px;
        margin-top: 4px;
    }

    .schedule-empty {
        background: #f8f9fd;
        border-radius: 12px;
        padding: 45px 20px;
        text-align: center;
    }

    .schedule-empty i {
        color: #aab3c5;
        font-size: 36px;
        margin-bottom: 15px;
    }

    .schedule-empty h5 {
        color: #263248;
        font-size: 16px;
        font-weight: 700;
    }

    .schedule-empty p {
        color: #929bad;
        font-size: 13px;
        margin: 0;
    }

    @media(max-width: 767px) {
        .schedule-card {
            padding: 18px;
        }

        .schedule-table {
            min-width: 650px;
        }

        .schedule-table-wrapper {
            overflow-x: auto;
            padding-bottom: 5px;
        }
    }
</style>

<div class="student-dashboard schedule-page">
    <div class="container">
        <div class="row">

            {{-- SIDEBAR --}}
            @include('lms.frontend.partials.sidebar')

            {{-- CONTENT --}}
            <div class="col-lg-9">

                <div class="schedule-card">

                    <div class="schedule-heading">
                        <h3>Jadwal Kuliah</h3>
                        <p>
                            Informasi jadwal perkuliahan dari seluruh kelas
                            yang sedang Anda ikuti.
                        </p>
                    </div>

                    @if($schedules->isEmpty())

                        <div class="schedule-empty">
                            <i class="fas fa-calendar-alt"></i>
                            <h5>Belum Ada Jadwal Kuliah</h5>
                            <p>
                                Jadwal perkuliahan Anda belum tersedia.
                                Silakan hubungi administrator.
                            </p>
                        </div>

                    @else

                        <h5 class="schedule-section-title">
                            <i class="fas fa-calendar-week mr-2"
                               style="color:#4055b5;"></i>
                            Daftar Jadwal Perkuliahan
                        </h5>

                        @foreach($dayNames as $dayNumber => $dayName)

                            @php
                                $daySchedules = $schedulesByDay->get($dayNumber, collect());
                            @endphp

                            @if($daySchedules->isNotEmpty())

                                <div class="schedule-day">

                                    <div class="schedule-day-title">
                                        <h5>{{ $dayName }}</h5>

                                        <span class="schedule-count">
                                            {{ $daySchedules->count() }} Mata Kuliah
                                        </span>
                                    </div>

                                    <div class="schedule-table-wrapper">
                                        <table class="schedule-table">
                                            <thead>
                                                <tr>
                                                    <th>Waktu</th>
                                                    <th>Mata Kuliah</th>
                                                    <th>Dosen</th>
                                                    <th>Ruangan</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($daySchedules as $schedule)
                                                    <tr>
                                                        <td>
                                                            <div class="schedule-time">
                                                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                                            </div>
                                                            <small style="color:#929bad;">
                                                                s/d {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                                            </small>
                                                        </td>

                                                        <td>
                                                            <div class="schedule-subject">
                                                                {{ $schedule->subject }}
                                                            </div>

                                                            <div class="schedule-class">
                                                                {{ $schedule->kelas->name ?? 'Kelas tidak tersedia' }}
                                                                @if($schedule->kelas?->code)
                                                                    ({{ $schedule->kelas->code }})
                                                                @endif
                                                            </div>

                                                            @if($schedule->notes)
                                                                <div class="schedule-notes">
                                                                    {{ $schedule->notes }}
                                                                </div>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <span class="schedule-teacher">
                                                                {{ $schedule->teacher->name ?? 'Belum ditentukan' }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="schedule-room">
                                                                {{ $schedule->room ?: 'Belum ditentukan' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                            @endif

                        @endforeach

                    @endif

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
