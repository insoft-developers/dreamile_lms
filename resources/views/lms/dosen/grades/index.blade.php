
@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .grade-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
        overflow: hidden;
    }

    .grade-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .grade-card-body {
        padding: 24px;
    }

    .grade-class-info {
        color: #7b8494;
        font-size: 13px;
    }

    .grade-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 24px;
    }

    .grade-summary-item {
        background: #f7f9fc;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        padding: 16px;
    }

    .grade-summary-item span {
        display: block;
        color: #7b8494;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .grade-summary-item strong {
        font-size: 23px;
        color: #263248;
    }

    .grade-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .grade-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .grade-table th {
        background: #f7f9fc;
        color: #536078;
        font-size: 13px;
        font-weight: 700;
        padding: 14px 12px;
        border: 1px solid #e9edf3;
        white-space: nowrap;
        text-align: center;
    }

    .grade-table td {
        padding: 14px 12px;
        border: 1px solid #e9edf3;
        font-size: 13px;
        vertical-align: middle;
    }

    .grade-table tbody tr:hover {
        background: #fafbfd;
    }

    .grade-student-name {
        min-width: 180px;
        font-weight: 600;
        color: #263248;
    }

    .grade-score {
        display: block;
        font-size: 16px;
        font-weight: 700;
        color: #263248;
    }

    .grade-status {
        display: inline-block;
        margin-top: 5px;
        font-size: 11px;
        line-height: 1.4;
    }

    .grade-status.success {
        color: #198754;
    }

    .grade-status.pending {
        color: #d18b16;
    }

    .grade-status.muted {
        color: #8993a4;
    }

    .grade-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #7b8494;
    }

    .grade-legend {
        background: #f7f9fc;
        border-radius: 8px;
        padding: 14px 16px;
        color: #7b8494;
        font-size: 12px;
        margin-top: 20px;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:767px) {
        .grade-card-body {
            padding: 16px;
        }

        .grade-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .grade-card-header {
            padding: 16px;
        }
    }
</style>

<div class="lms-content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Rekap Nilai Siswa</h4>
            <p class="grade-class-info mb-0">
                {{ $kelas->name }} · {{ $kelas->code }}
            </p>
        </div>

        <a href="{{ route('teacher.nilai') }}" class="btn btn-light">
            <i class="ri-arrow-left-line me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Summary --}}
    <div class="grade-summary">

        <div class="grade-summary-item">
            <span><i class="ri-user-line me-1"></i> Siswa Aktif</span>
            <strong>{{ $students->count() }}</strong>
        </div>

        <div class="grade-summary-item">
            <span><i class="ri-book-open-line me-1"></i> Total Tugas</span>
            <strong>{{ $assignments->count() }}</strong>
        </div>

        <div class="grade-summary-item">
            <span><i class="ri-file-list-3-line me-1"></i> Total Ujian</span>
            <strong>{{ $exams->count() }}</strong>
        </div>

    </div>

    {{-- Tabel Rekap --}}
    <div class="grade-card">

        <div class="grade-card-header">
            <h5 class="fw-bold mb-1">Daftar Nilai</h5>
            <p class="grade-class-info mb-0">
                Nilai berdasarkan percobaan terakhir setiap siswa.
            </p>
        </div>

        <div class="grade-card-body">

            @if($gradeRows->count() > 0)

                <div class="grade-table-wrapper">
                    <table class="grade-table">

                        <thead>
                            <tr>
                                <th rowspan="2" style="width:55px">No</th>
                                <th rowspan="2" class="text-start">Nama Siswa</th>

                                <th colspan="{{ max(1, $assignments->count()) }}">
                                    TUGAS
                                </th>

                                <th colspan="{{ max(1, $exams->count()) }}">
                                    UJIAN
                                </th>
                            </tr>

                            <tr>
                                @forelse($assignments as $assignment)
                                    <th>{{ $assignment->title }}</th>
                                @empty
                                    <th>-</th>
                                @endforelse

                                @forelse($exams as $exam)
                                    <th>{{ $exam->title }}</th>
                                @empty
                                    <th>-</th>
                                @endforelse
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($gradeRows as $row)
                                <tr>
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="grade-student-name">
                                        {{ $row['student']->fullname }}
                                    </td>

                                    {{-- Nilai Tugas --}}
                                    @forelse($row['assignments'] as $grade)
                                        <td class="text-center">
                                            @if($grade['is_final'])
                                                <span class="grade-score">
                                                    {{ number_format((float) $grade['score'], 2) }}
                                                </span>
                                                <span class="grade-status success">
                                                    {{ $grade['status'] }}
                                                </span>
                                            @else
                                                <span class="grade-score text-muted">-</span>
                                                <span class="grade-status pending">
                                                    {{ $grade['status'] }}
                                                </span>
                                            @endif
                                        </td>
                                    @empty
                                        <td class="text-center text-muted">-</td>
                                    @endforelse

                                    {{-- Nilai Ujian --}}
                                    @forelse($row['exams'] as $grade)
                                        <td class="text-center">
                                            @if($grade['is_final'])
                                                <span class="grade-score">
                                                    {{ number_format((float) $grade['score'], 2) }}
                                                </span>
                                                <span class="grade-status success">
                                                    {{ $grade['status'] }}
                                                </span>
                                            @else
                                                <span class="grade-score text-muted">-</span>
                                                <span class="grade-status pending">
                                                    {{ $grade['status'] }}
                                                </span>
                                            @endif
                                        </td>
                                    @empty
                                        <td class="text-center text-muted">-</td>
                                    @endforelse

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="grade-empty">
                    <i class="ri-user-search-line fs-1 d-block mb-3"></i>
                    <h5 class="fw-bold">Belum Ada Siswa</h5>
                    <p class="mb-0">
                        Belum ada siswa aktif yang terdaftar di kelas ini.
                    </p>
                </div>

            @endif

            <div class="grade-legend">
                <strong>Keterangan:</strong>
                <span class="text-success ms-2">● Sudah dinilai</span>
                <span class="ms-3" style="color:#d18b16">● Menunggu penilaian</span>
                <span class="ms-3 text-muted">- Belum ada nilai final</span>

                <div class="mt-2">
                    Nilai yang ditampilkan berasal dari percobaan terakhir.
                    Nilai ujian yang masih memiliki esai belum dikoreksi
                    tidak ditampilkan sebagai nilai final.
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
