<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Mahasiswa</title>

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263248;
        }

        .header {
            border-bottom: 2px solid #4055b5;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 19px;
            color: #263248;
        }

        .header p {
            margin: 0;
            color: #718096;
            font-size: 10px;
        }

        .document-title {
            text-align: center;
            margin: 20px 0;
        }

        .document-title h3 {
            margin: 0 0 5px;
            font-size: 16px;
        }

        .document-title p {
            margin: 0;
            color: #718096;
        }

        .student-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .student-info td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
        }

        .student-info td:first-child {
            width: 125px;
            background: #f8f9fd;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .summary td {
            width: 50%;
            padding: 12px;
            border: 1px solid #dce2ec;
            background: #f8f9fd;
        }

        .summary-label {
            color: #718096;
            font-size: 9px;
        }

        .summary-value {
            font-size: 20px;
            font-weight: bold;
            color: #4055b5;
            margin-top: 5px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin: 18px 0 10px;
            color: #263248;
        }

        table.grades {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.grades th {
            background: #4055b5;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
        }

        table.grades td {
            border: 1px solid #e2e8f0;
            padding: 8px 6px;
            font-size: 9px;
        }

        table.grades tr:nth-child(even) {
            background: #f8f9fd;
        }

        .score {
            font-weight: bold;
            color: #4055b5;
        }

        .empty {
            text-align: center;
            padding: 15px;
            color: #718096;
            border: 1px solid #e2e8f0;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #8993a5;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>DREAMILE INTERNATIONAL</h2>
        <p>Dreamile International - Sistem Informasi Akademik</p>
    </div>

    <div class="document-title">
        <h3>REKAPITULASI NILAI MAHASISWA</h3>
        <p>Dokumen Rekap Hasil Penilaian Akademik</p>
    </div>

    <table class="student-info">
        <tr>
            <td>Nama Mahasiswa</td>
            <td>{{ $account->display_name }}</td>
        </tr>
        <tr>
            <td>Email Akun LMS</td>
            <td>{{ $account->email ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Cetak</td>
            <td>{{ date('d F Y') }}</td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Tugas Telah Dinilai</div>
                <div class="summary-value">
                    {{ $assignmentStats['count'] }}
                </div>
                <div>
                    Rata-rata:
                    {{ $assignmentStats['average'] !== null
                        ? number_format($assignmentStats['average'], 2)
                        : '-' }}
                </div>
            </td>

            <td>
                <div class="summary-label">Ujian Telah Selesai</div>
                <div class="summary-value">
                    {{ $examStats['count'] }}
                </div>
                <div>
                    Rata-rata:
                    {{ $examStats['average'] !== null
                        ? number_format($examStats['average'], 2)
                        : '-' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">A. REKAP NILAI TUGAS</div>

    @if($assignmentAttempts->isEmpty())

        <div class="empty">
            Belum ada tugas yang selesai dinilai.
        </div>

    @else

        <table class="grades">
            <thead>
                <tr>
                    <th width="5%">No.</th>
                    <th width="27%">Tugas</th>
                    <th width="20%">Dosen</th>
                    <th width="17%">Kelas</th>
                    <th width="10%">Percobaan</th>
                    <th width="10%">Nilai</th>
                    <th width="16%">Tanggal Dinilai</th>
                </tr>
            </thead>

            <tbody>
                @foreach($assignmentAttempts as $index => $attempt)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $attempt->assignment?->title ?? 'Tugas' }}</td>
                        <td>{{ $attempt->assignment?->teacher?->name ?? '-' }}</td>
                        <td>{{ $attempt->assignment?->kelas?->name ?? '-' }}</td>
                        <td>{{ $attempt->attempt_number }}</td>
                        <td class="score">
                            {{ number_format((float) $attempt->total_score, 2) }}
                        </td>
                        <td>
                            {{ $attempt->graded_at
                                ? \Carbon\Carbon::parse($attempt->graded_at)->format('d/m/Y')
                                : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

    <div class="section-title">B. REKAP NILAI UJIAN</div>

    @if($examAttempts->isEmpty())

        <div class="empty">
            Belum ada hasil ujian yang dapat ditampilkan.
        </div>

    @else

        <table class="grades">
            <thead>
                <tr>
                    <th width="5%">No.</th>
                    <th width="27%">Ujian</th>
                    <th width="20%">Dosen</th>
                    <th width="17%">Kelas</th>
                    <th width="10%">Percobaan</th>
                    <th width="10%">Nilai</th>
                    <th width="16%">Tanggal Ujian</th>
                </tr>
            </thead>

            <tbody>
                @foreach($examAttempts as $index => $attempt)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $attempt->exam?->title ?? 'Ujian' }}</td>
                        <td>{{ $attempt->exam?->teacher?->name ?? '-' }}</td>
                        <td>{{ $attempt->exam?->kelas?->name ?? '-' }}</td>
                        <td>{{ $attempt->attempt_number }}</td>
                        <td class="score">
                            {{ number_format((float) $attempt->total_score, 2) }}
                        </td>
                        <td>
                            {{ $attempt->finished_at
                                ? \Carbon\Carbon::parse($attempt->finished_at)->format('d/m/Y')
                                : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

    <div class="footer">
        Dokumen ini diterbitkan melalui sistem Dreamile Circle.
        <br>
        Dicetak pada {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>
