@extends('lms.frontend.master')

@section('mcontent')

<style>
    .grade-detail-link {
        color: #4055b5;
        font-weight: 600;
        text-decoration: none;
    }

    .grade-detail-link:hover {
        color: #263b91;
        text-decoration: underline;
    }

    .grade-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .grade-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
        margin-bottom: 24px;
    }

    .grade-heading {
        margin-bottom: 25px;
    }

    .grade-heading h3 {
        color: #263248;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .grade-heading p {
        color: #8490a3;
        font-size: 14px;
        margin: 0;
    }

    .grade-summary {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .grade-summary-item {
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 20px;
        background: #fafbfe;
    }

    .grade-summary-item span {
        display: block;
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .grade-summary-item strong {
        display: block;
        color: #263248;
        font-size: 27px;
        font-weight: 700;
    }

    .grade-section-title {
        color: #263248;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .grade-table-wrapper {
        overflow-x: auto;
    }

    .grade-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .grade-table th {
        background: #f8f9fd;
        color: #65718a;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 15px;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .grade-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #f0f2f6;
        color: #4c5870;
        font-size: 14px;
        vertical-align: middle;
    }

    .grade-table tr:last-child td {
        border-bottom: none;
    }

    .grade-main {
        color: #263248;
        font-weight: 600;
    }

    .grade-sub {
        display: block;
        color: #929caf;
        font-size: 12px;
        margin-top: 4px;
    }

    .grade-score {
        color: #4055b5;
        font-size: 17px;
        font-weight: 700;
    }

    .grade-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eaf7ef;
        color: #26834b;
        font-size: 12px;
        font-weight: 600;
    }

    .grade-empty {
        text-align: center;
        padding: 35px 15px;
        color: #929caf;
        font-size: 14px;
    }

    .grade-empty i {
        font-size: 30px;
        display: block;
        margin-bottom: 10px;
        color: #c2cad8;
    }

    @media(max-width: 767px) {
        .grade-card {
            padding: 20px 16px;
        }

        .grade-summary {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .grade-summary-item {
            padding: 15px;
        }

        .grade-summary-item strong {
            font-size: 23px;
        }
    }
</style>

<div class="student-dashboard grade-page">
    <div class="container">
        <div class="row">

            @include('lms.frontend.partials.sidebar')

            <div class="col-lg-9">

                {{-- Ringkasan Nilai --}}
                <div class="grade-card">

                    <div class="grade-heading">
                        <h3>Rekap Nilai</h3>
                        <p>Ringkasan hasil penilaian tugas dan ujian Anda.</p>
                    </div>

                    <div class="grade-summary">

                        <div class="grade-summary-item">
                            <span>Tugas Telah Dinilai</span>
                            <strong>{{ $assignmentStats['count'] }}</strong>
                            <span>
                                Rata-rata:
                                {{ $assignmentStats['average'] !== null
                                    ? number_format($assignmentStats['average'], 2)
                                    : '-' }}
                            </span>
                        </div>

                        <div class="grade-summary-item">
                            <span>Ujian Telah Selesai</span>
                            <strong>{{ $examStats['count'] }}</strong>
                            <span>
                                Rata-rata:
                                {{ $examStats['average'] !== null
                                    ? number_format($examStats['average'], 2)
                                    : '-' }}
                            </span>
                        </div>

                    </div>

                </div>

                {{-- Rekap Nilai Tugas --}}
                <div class="grade-card">

                    <div class="grade-heading">
                        <h3>Nilai Tugas</h3>
                        <p>Daftar tugas yang telah diperiksa dan dinilai dosen.</p>
                    </div>

                    <div class="grade-table-wrapper">

                        @if($assignmentAttempts->isEmpty())

                        <div class="grade-empty">
                            <i class="fas fa-clipboard-list"></i>
                            Belum ada tugas yang selesai dinilai.
                        </div>

                        @else

                        <table class="grade-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tugas</th>
                                    <th>Kelas</th>
                                    <th>Percobaan</th>
                                    <th>Nilai</th>
                                    <th>Tanggal Dinilai</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($assignmentAttempts as $index => $attempt)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <span class="grade-main">
                                            <a href="{{ route('lms.mahasiswa.nilai.tugas.detail', $attempt->id) }}"
                                                class="grade-detail-link">
                                                {{ $attempt->assignment->title ?? 'Tugas' }}
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </span>
                                        <span class="grade-sub">
                                            {{ $attempt->assignment?->teacher?->name ?? 'Dosen' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $attempt->assignment?->kelas?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $attempt->attempt_number }}
                                    </td>

                                    <td>
                                        <span class="grade-score">
                                            {{ number_format((float) $attempt->total_score, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $attempt->graded_at?->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @endif

                    </div>
                </div>

                {{-- Rekap Nilai Ujian --}}
                <div class="grade-card">

                    <div class="grade-heading">
                        <h3>Nilai Ujian</h3>
                        <p>Daftar hasil ujian yang sudah dapat ditampilkan.</p>
                    </div>

                    <div class="grade-table-wrapper">

                        @if($examAttempts->isEmpty())

                        <div class="grade-empty">
                            <i class="fas fa-file-alt"></i>
                            Belum ada hasil ujian yang dapat ditampilkan.
                        </div>

                        @else

                        <table class="grade-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Ujian</th>
                                    <th>Kelas</th>
                                    <th>Percobaan</th>
                                    <th>Nilai</th>
                                    <th>Tanggal Ujian</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($examAttempts as $index => $attempt)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <span class="grade-main">
                                            <a href="{{ route('lms.mahasiswa.nilai.ujian.detail', $attempt->id) }}"
                                                class="grade-detail-link">
                                                {{ $attempt->exam->title ?? 'Ujian' }}
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </span>
                                        <span class="grade-sub">
                                            {{ $attempt->exam?->teacher?->name ?? 'Dosen' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $attempt->exam?->kelas?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $attempt->attempt_number }}
                                    </td>

                                    <td>
                                        <span class="grade-score">
                                            {{ number_format((float) $attempt->total_score, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $attempt->finished_at?->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection