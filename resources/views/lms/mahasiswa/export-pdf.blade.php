<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Mahasiswa</title>
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #263238;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 17px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }

        .info {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #243b55;
            color: white;
            padding: 8px 5px;
            border: 1px solid #243b55;
        }

        td {
            padding: 7px 5px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f5f7fa;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            color: #666;
            font-size: 8px;
        }
    </style>
</head>
<body>

    <h2>DAFTAR MAHASISWA</h2>

    <div class="subtitle">
        DREAMILE CIRCLE
    </div>

    <div class="info">
        <strong>Tanggal Export:</strong> {{ now()->format('d-m-Y H:i') }}
        @if($search)
            <br>
            <strong>Kata Pencarian:</strong> {{ $search }}
        @endif
        <br>
        <strong>Total Mahasiswa:</strong> {{ $students->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="19%">Nama Mahasiswa</th>
                <th width="16%">Email</th>
                <th width="11%">Telepon</th>
                <th width="15%">Asal Sekolah</th>
                <th width="9%">Kelas</th>
                <th width="12%">Jurusan</th>
                <th width="10%">Email Login</th>
                <th width="8%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $student->fullname }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone_number }}</td>
                    <td>{{ $student->school_from }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->major }}</td>
                    <td>{{ $student->login_email }}</td>
                    <td class="center">
                        @if($student->account_active === null)
                            Belum ada akun
                        @elseif($student->account_active)
                            Aktif
                        @else
                            Nonaktif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">
                        Tidak ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dibuat secara otomatis oleh Dreamile Circle LMS.
    </div>

</body>
</html>
