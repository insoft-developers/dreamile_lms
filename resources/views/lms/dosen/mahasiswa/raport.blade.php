@extends('crm.master')

@section('content')

<style>
    .report-wrapper {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
        background: #f5f7fb;
    }

    .report-paper {
        max-width: 1000px;
        margin: auto;
        background: #fff;
        padding: 40px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .report-header {
        text-align: center;
        border-bottom: 3px double #334155;
        padding-bottom: 20px;
        margin-bottom: 25px;
    }

    .report-header h2 {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .report-header p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .report-title {
        text-align: center;
        margin: 25px 0;
    }

    .report-title h3 {
        font-size: 18px;
        font-weight: 800;
        text-transform: uppercase;
        color: #1e293b;
    }

    .report-section {
        margin-top: 28px;
    }

    .report-section h4 {
        font-size: 15px;
        font-weight: 700;
        color: #33469d;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 9px;
        margin-bottom: 12px;
    }

    .report-identity {
        width: 100%;
        font-size: 13px;
    }

    .report-identity td {
        padding: 6px 4px;
        vertical-align: top;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .report-table th,
    .report-table td {
        border: 1px solid #dce2ea;
        padding: 9px 10px;
        vertical-align: top;
    }

    .report-table th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
    }

    .report-empty {
        text-align: center;
        color: #94a3b8;
        padding: 18px !important;
    }

    .report-footer {
        margin-top: 55px;
        display: flex;
        justify-content: flex-end;
    }

    .signature {
        width: 230px;
        text-align: center;
        font-size: 13px;
    }

    .signature-space {
        height: 75px;
    }

    .report-actions {
        max-width: 1000px;
        margin: 0 auto 15px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .report-btn {
        border: none;
        padding: 10px 17px;
        border-radius: 7px;
        background: #4055b5;
        color: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .report-btn.back {
        background: #64748b;
    }

    @media (max-width: 991px) {
        .report-wrapper {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 25px;
        }
    }

    @media (max-width: 576px) {
        .report-paper {
            padding: 20px 15px;
        }

        .report-table {
            font-size: 11px;
        }
    }

    @media print {
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: white !important;
        }

        .report-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            min-height: auto !important;
            background: white !important;
        }

        .report-paper {
            max-width: none;
            border: none;
            border-radius: 0;
            padding: 0;
        }

        .report-actions,
        .sidebar,
        .header,
        nav {
            display: none !important;
        }

        .report-section {
            break-inside: avoid;
        }

        .report-table tr {
            break-inside: avoid;
        }
    }
</style>

<div class="report-wrapper">

    <div class="report-actions">
        <a href="{{ route('teacher.mahasiswa.show', $mahasiswa->id) }}"
           class="report-btn back">
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="report-btn">
            <i class="ri-printer-line"></i>
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="report-paper">

        <div class="report-header">
            <h2>DREAMILE CIRCLE</h2>
            <p>LAPORAN HASIL PEMBELAJARAN MAHASISWA</p>
        </div>

        <div class="report-title">
            <h3>Raport Akademik</h3>
            <p>Ringkasan aktivitas dan hasil pembelajaran mahasiswa</p>
        </div>

        <div class="report-section">
            <h4>A. Identitas Mahasiswa</h4>

            <table class="report-identity">
                <tr>
                    <td width="150">Nama Mahasiswa</td>
                    <td width="10">:</td>
                    <td><strong>{{ $mahasiswa->fullname }}</strong></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nomor Telepon</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->phone_number ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Asal Sekolah</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->school_from ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td>:</td>
                    <td>{{ $mahasiswa->major ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="report-section">
            <h4>B. Kelas yang Diikuti</h4>

            <table class="report-table">
                <thead>
                    <tr>
                        <th width="40">No.</th>
                        <th>Kode Kelas</th>
                        <th>Nama Kelas</th>
                        <th>Semester</th>
                        <th>Tahun Akademik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasMahasiswa as $index => $kelas)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $kelas->code }}</td>
                            <td>{{ $kelas->name }}</td>
                            <td>{{ $kelas->semester ?? '-' }}</td>
                            <td>{{ $kelas->academic_year ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="report-empty">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h4>C. Hasil Penilaian Tugas</h4>

            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kelas</th>
                        <th>Nama Tugas</th>
                        <th>Nilai</th>
                        <th>Nilai Maksimal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatTugas as $index => $tugas)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $tugas->class_name }}</td>
                            <td>{{ $tugas->title }}</td>
                            <td>{{ $tugas->total_score ?? '-' }}</td>
                            <td>{{ $tugas->max_score }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $tugas->status)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="report-empty">
                                Belum ada data tugas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h4>D. Hasil Penilaian Ujian</h4>

            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kelas</th>
                        <th>Nama Ujian</th>
                        <th>Nilai</th>
                        <th>Nilai Maksimal</th>
                        <th>KKM</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatUjian as $index => $ujian)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $ujian->class_name }}</td>
                            <td>{{ $ujian->title }}</td>
                            <td>{{ $ujian->total_score ?? '-' }}</td>
                            <td>{{ $ujian->max_score }}</td>
                            <td>{{ $ujian->passing_score }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $ujian->status)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="report-empty">
                                Belum ada data ujian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h4>E. Riwayat Kursus</h4>

            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kursus</th>
                        <th>Status</th>
                        <th>Sertifikat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatKursus as $index => $kursus)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $kursus->course_title ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $kursus->status ?? '-')) }}</td>
                            <td>
                                {{ $kursus->certificate_number ?? 'Belum diterbitkan' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="report-empty">
                                Belum ada riwayat kursus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-footer">
            <div class="signature">
                <p>Mengetahui,</p>
                <p>Dosen Pengampu</p>
                <div class="signature-space"></div>
                <strong>{{ Auth::guard('teacher')->user()->name }}</strong>
            </div>
        </div>

    </div>
</div>

@endsection