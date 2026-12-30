@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
    }

    .detail-header {
        margin-bottom: 22px;
    }

    .detail-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
    }

    .detail-header p {
        color: #64748b;
        font-size: 14px;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .student-profile-large {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .student-profile-large img,
    .student-avatar-large {
        width: 75px;
        height: 75px;
        min-width: 75px;
        border-radius: 50%;
        object-fit: cover;
        background: #eef2ff;
    }

    .student-avatar-large {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        color: #4055b5;
    }

    .student-profile-large h4 {
        font-size: 19px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .student-profile-large p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .detail-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 18px;
    }

    .student-info-label {
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 5px;
    }

    .student-info-value {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 18px;
    }

    .class-item {
        border: 1px solid #e9edf3;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 12px;
    }

    .class-item h6 {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }

    .class-item p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .btn-back:hover {
        color: #4055b5;
    }

    .empty-class {
        text-align: center;
        color: #94a3b8;
        padding: 25px;
        font-size: 13px;
    }

    /* Riwayat Akademik */

    .academic-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .academic-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .academic-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .academic-header p {
        font-size: 13px;
        color: #64748b;
        margin: 5px 0 0;
    }

    .academic-count {
        background: #eef2ff;
        color: #4055b5;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .academic-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .academic-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .academic-table th {
        background: #f8faff;
        color: #64748b;
        font-weight: 600;
        padding: 12px;
        border-bottom: 1px solid #e9edf3;
        white-space: nowrap;
        text-align: left;
    }

    .academic-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .academic-table tr:last-child td {
        border-bottom: none;
    }

    .academic-title {
        font-weight: 600;
        color: #1e293b;
    }

    .academic-subtitle {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .score-value {
        font-weight: 700;
        color: #4055b5;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-graded,
    .status-finished {
        background: #dcfce7;
        color: #15803d;
    }

    .status-submitted {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-progress {
        background: #fef3c7;
        color: #b45309;
    }

    .status-other {
        background: #f1f5f9;
        color: #64748b;
    }

    .academic-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #94a3b8 !important;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 80px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 75px 12px 25px;
        }

        .detail-card,
        .academic-card {
            padding: 16px;
        }

        .academic-header {
            align-items: flex-start;
        }

        .student-profile-large {
            gap: 12px;
        }

        .student-profile-large img,
        .student-avatar-large {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }
    }

    /* Riwayat Akademik */
    .academic-history {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 24px;
        margin-top: 20px;
    }

    .academic-history .profile-header {
        margin-bottom: 20px;
    }

    .academic-history .table {
        margin-bottom: 0;
        font-size: 13px;
    }

    .academic-history .table thead th {
        background: #f8faff;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        padding: 13px 12px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .academic-history .table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .academic-history .table tbody tr:last-child td {
        border-bottom: none;
    }

    .academic-history .table tbody tr:hover {
        background: #fafbff;
    }

    .academic-history .status-badge {
        white-space: nowrap;
    }

    @media(max-width: 576px) {
        .academic-history {
            padding: 16px;
        }
    }
</style>

<main class="lms-content">

    <a href="{{ route('teacher.mahasiswa') }}" class="btn-back">
        <i class="ri-arrow-left-line"></i>
        Kembali ke Daftar Mahasiswa
    </a>

    <div class="detail-header">
        <h3>Detail Mahasiswa</h3>
        <p>Informasi akademik dan aktivitas mahasiswa.</p>
    </div>

    {{-- Profil Mahasiswa --}}
    <div class="detail-card">
        <div class="student-profile-large">

            @if($mahasiswa->photo)
            <img src="{{ asset('storage/' . $mahasiswa->photo) }}"
                alt="{{ $mahasiswa->fullname }}">
            @else
            <div class="student-avatar-large">
                {{ strtoupper(substr($mahasiswa->fullname, 0, 1)) }}
            </div>
            @endif

            <div>
                <h4>{{ $mahasiswa->fullname }}</h4>
                <p>{{ $mahasiswa->email ?? '-' }}</p>
            </div>

        </div>
    </div>

    {{-- Informasi Pribadi --}}
    <div class="detail-card">
        <h5 class="detail-section-title">Informasi Mahasiswa</h5>

        <div class="row">

            <div class="col-md-4">
                <div class="student-info-label">Nomor Telepon</div>
                <div class="student-info-value">
                    {{ $mahasiswa->phone_number ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="student-info-label">Jenis Kelamin</div>
                <div class="student-info-value">
                    {{ $mahasiswa->gender ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="student-info-label">Asal Sekolah</div>
                <div class="student-info-value">
                    {{ $mahasiswa->school_from ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="student-info-label">Jurusan</div>
                <div class="student-info-value">
                    {{ $mahasiswa->major ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="student-info-label">Tanggal Lahir</div>
                <div class="student-info-value">
                    {{ $mahasiswa->tanggal_lahir
                        ? \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->format('d M Y')
                        : '-' }}
                </div>
            </div>

        </div>
    </div>

    {{-- Kelas Mahasiswa --}}
    <div class="detail-card">

        <h5 class="detail-section-title">
            Kelas yang Diikuti
        </h5>

        @forelse($kelasMahasiswa as $item)

        <div class="class-item">
            <h6>{{ $item->name }}</h6>

            <p>
                Kode: {{ $item->code }}
                &nbsp; | &nbsp;
                Semester: {{ $item->semester ?? '-' }}
                &nbsp; | &nbsp;
                Tahun Akademik: {{ $item->academic_year ?? '-' }}
            </p>
        </div>

        @empty

        <div class="empty-class">
            Belum ada kelas aktif.
        </div>

        @endforelse

    </div>

    {{-- Riwayat Tugas --}}
    <div class="academic-card">

        <div class="academic-header">
            <div>
                <h5>Riwayat Tugas</h5>
                <p>Daftar aktivitas pengerjaan tugas mahasiswa.</p>
            </div>

            <span class="academic-count">
                {{ $riwayatTugas->count() }} Percobaan
            </span>
        </div>

        <div class="academic-table-wrapper">

            <table class="academic-table">

                <thead>
                    <tr>
                        <th>TUGAS</th>
                        <th>KELAS</th>
                        <th>PERCOBAAN</th>
                        <th>DEADLINE</th>
                        <th>STATUS</th>
                        <th>NILAI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatTugas as $tugas)

                    <tr>
                        <td>
                            <div class="academic-title">
                                <a href="{{ route('teacher.mahasiswa.tugas', $tugas->id) }}"
                                    style="color:#4055b5; text-decoration:none;">
                                    {{ $tugas->title }}
                                </a>
                            </div>

                            <div class="academic-subtitle">
                                @if($tugas->submitted_at)
                                Dikumpulkan:
                                {{ \Carbon\Carbon::parse($tugas->submitted_at)->format('d/m/Y H:i') }}
                                @else
                                Belum dikumpulkan
                                @endif
                            </div>
                        </td>

                        <td>{{ $tugas->class_name }}</td>

                        <td>
                            Ke-{{ $tugas->attempt_number }}
                        </td>

                        <td>
                            {{ $tugas->deadline_at
                                    ? \Carbon\Carbon::parse($tugas->deadline_at)->format('d/m/Y H:i')
                                    : '-' }}
                        </td>

                        <td>

                            @php
                            $status = strtolower($tugas->status ?? '');

                            $statusClass = match($status) {
                            'graded' => 'status-graded',
                            'submitted' => 'status-submitted',
                            'in_progress' => 'status-progress',
                            default => 'status-other',
                            };
                            @endphp

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $status ?: '-')) }}
                            </span>

                            @if($tugas->is_late)
                            <div class="academic-subtitle" style="color:#dc2626;">
                                Terlambat
                            </div>
                            @endif

                        </td>

                        <td>
                            @if($tugas->total_score !== null)

                            <span class="score-value">
                                {{ number_format($tugas->total_score, 2, ',', '.') }}
                                /
                                {{ number_format($tugas->max_score, 2, ',', '.') }}
                            </span>

                            @else

                            <span class="text-muted">
                                Belum dinilai
                            </span>

                            @endif
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="academic-empty">
                            <i class="ri-file-list-3-line"
                                style="font-size:24px; display:block; margin-bottom:8px;"></i>
                            Belum ada riwayat pengerjaan tugas.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Riwayat Ujian --}}
    <div class="academic-history">

        <div class="academic-header">
            <div>
                <h5>Riwayat Ujian</h5>
                <p>Daftar aktivitas dan hasil ujian mahasiswa.</p>
            </div>

            <span class="academic-count">
                {{ $riwayatUjian->count() }} Percobaan
            </span>
        </div>

        <div class="academic-table-wrapper">

            <table class="academic-table">

                <thead>
                    <tr>
                        <th>UJIAN</th>
                        <th>KELAS</th>
                        <th>PERCOBAAN</th>
                        <th>SELESAI</th>
                        <th>STATUS</th>
                        <th>NILAI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatUjian as $ujian)

                    <tr>
                        <td>
                            <div class="academic-title">
                                <a href="{{ route('teacher.mahasiswa.ujian', $ujian->id) }}"
                                    style="color:#4055b5; text-decoration:none;">
                                    {{ $ujian->title }}
                                </a>
                            </div>

                            <div class="academic-subtitle">
                                Nilai kelulusan:
                                {{ number_format($ujian->passing_score, 2, ',', '.') }}
                            </div>
                        </td>

                        <td>{{ $ujian->class_name }}</td>

                        <td>
                            Ke-{{ $ujian->attempt_number }}
                        </td>

                        <td>
                            {{ $ujian->finished_at
                                    ? \Carbon\Carbon::parse($ujian->finished_at)->format('d/m/Y H:i')
                                    : '-' }}
                        </td>

                        <td>

                            @php
                            $status = strtolower($ujian->status ?? '');

                            $statusClass = match($status) {
                            'finished' => 'status-finished',
                            'in_progress' => 'status-progress',
                            default => 'status-other',
                            };
                            @endphp

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $status ?: '-')) }}
                            </span>

                        </td>

                        <td>

                            @if($ujian->total_score !== null)

                            <span class="score-value">
                                {{ number_format($ujian->total_score, 2, ',', '.') }}
                                /
                                {{ number_format($ujian->max_score, 2, ',', '.') }}
                            </span>

                            <div class="academic-subtitle">

                                @if($ujian->total_score >= $ujian->passing_score)
                                <span style="color:#15803d;">
                                    Lulus
                                </span>
                                @else
                                <span style="color:#dc2626;">
                                    Belum lulus
                                </span>
                                @endif

                            </div>

                            @else

                            <span class="text-muted">
                                Belum dinilai
                            </span>

                            @endif

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="academic-empty">
                            <i class="ri-file-text-line"
                                style="font-size:24px; display:block; margin-bottom:8px;"></i>
                            Belum ada riwayat pengerjaan ujian.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- RIWAYAT KURSUS --}}
    <div class="academic-history" style="margin-top:20px;">

        <div class="profile-header">
            <h3>Riwayat Kursus</h3>
            <p>Daftar kursus yang pernah diikuti mahasiswa.</p>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Kursus</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Masa Akses</th>
                        <th>Sertifikat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatKursus as $kursus)
                    <tr>
                        <td>
                            <strong>{{ $kursus->course_title ?? '-' }}</strong>
                            <div style="font-size:12px;color:#64748b;">
                                Rp {{ number_format($kursus->amount, 0, ',', '.') }}
                            </div>
                        </td>

                        <td>
                            {{ $kursus->created_at
                                ? \Carbon\Carbon::parse($kursus->created_at)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            @php
                            $statusKursus = $kursus->status;
                            @endphp

                            <span class="status-badge"
                                style="
                                background:{{ $statusKursus == 'active' ? '#dcfce7' : '#f1f5f9' }};
                                color:{{ $statusKursus == 'active' ? '#166534' : '#475569' }};
                                ">
                                {{ ucfirst($statusKursus) }}
                            </span>
                        </td>

                        <td>
                            {{ $kursus->expires_at
                                ? \Carbon\Carbon::parse($kursus->expires_at)->format('d/m/Y')
                                : 'Tidak ditentukan' }}
                        </td>

                        <td>
                            @if($kursus->certificate_number)
                            <span style="color:#16a34a;font-weight:600;">
                                <i class="fa fa-certificate"></i>
                                Terbit
                            </span>
                            <div style="font-size:11px;color:#64748b;">
                                {{ $kursus->certificate_number }}
                            </div>
                            @else
                            <span style="color:#94a3b8;">
                                Belum ada
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada riwayat kursus.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- RIWAYAT PEMBELIAN --}}
    <div class="academic-history" style="margin-top:20px;">

        <div class="profile-header">
            <h3>Riwayat Pembelian Kursus</h3>
            <p>Informasi transaksi dan pembayaran kursus mahasiswa.</p>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Kursus</th>
                        <th>Total</th>
                        <th>Pembayaran Disetujui</th>
                        <th>Status Pesanan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatPembelian as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>

                        <td>
                            {{ $order->course_title }}
                        </td>

                        <td>
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($order->approved_amount ?? 0, 0, ',', '.') }}

                            @if($order->waiting_payment > 0)
                            <div style="font-size:11px;color:#d97706;">
                                Menunggu verifikasi:
                                {{ $order->waiting_payment }}
                            </div>
                            @endif
                        </td>

                        <td>
                            @php
                            $orderStatus = $order->status;

                            $statusColor = match($orderStatus) {
                            'paid' => ['#dcfce7', '#166534'],
                            'pending' => ['#fef3c7', '#92400e'],
                            'waiting_verification' => ['#dbeafe', '#1d4ed8'],
                            'rejected' => ['#fee2e2', '#991b1b'],
                            default => ['#f1f5f9', '#475569'],
                            };
                            @endphp

                            <span class="status-badge"
                                style="background:{{ $statusColor[0] }};
                                       color:{{ $statusColor[1] }};">
                                {{ ucfirst(str_replace('_', ' ', $orderStatus)) }}
                            </span>
                        </td>

                        <td>
                            {{ $order->created_at
                                ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y')
                                : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada riwayat pembelian kursus.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>


</main>

@endsection