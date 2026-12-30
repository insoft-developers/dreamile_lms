@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
    }

    .student-header {
        margin-bottom: 25px;
    }

    .student-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 7px;
    }

    .student-header p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .student-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .student-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4055b5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .student-stat small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .student-stat h4 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .student-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        overflow: hidden;
    }

    .student-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .student-card-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .student-card-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .student-filter {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .student-filter .form-control,
    .student-filter .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        min-height: 39px;
    }

    .student-table {
        width: 100%;
        margin: 0;
    }

    .student-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 20px;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .student-table tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #475569;
    }

    .student-table tbody tr:last-child td {
        border-bottom: none;
    }

    .student-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-avatar {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        object-fit: cover;
        background: #eef2ff;
    }

    .student-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4055b5;
        font-weight: 700;
        font-size: 15px;
    }

    .student-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .student-contact {
        color: #94a3b8;
        font-size: 11px;
    }

    .student-class-count {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eef2ff;
        color: #4055b5;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-student-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 7px;
        background: #4055b5;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-student-detail:hover {
        background: #33469d;
        color: #fff;
    }

    .student-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .student-empty i {
        font-size: 40px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .student-empty h6 {
        color: #334155;
        font-weight: 700;
    }

    .student-empty p {
        color: #94a3b8;
        font-size: 13px;
    }

    .student-pagination {
        padding: 15px 20px;
        border-top: 1px solid #edf0f5;
    }

    @media (max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 80px 20px 30px;
        }
    }

    @media (max-width: 576px) {
        .lms-content {
            padding: 75px 12px 25px;
        }

        .student-header h3 {
            font-size: 20px;
        }

        .student-card-header {
            padding: 16px;
        }

        .student-filter {
            width: 100%;
        }

        .student-filter input,
        .student-filter select {
            width: 100%;
        }
    }


    .btn-student-report {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 7px;
        background: #e8f7ef;
        color: #16834a;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-student-report:hover {
        background: #d1f0df;
        color: #116b3d;
    }
</style>

<main class="lms-content">

    {{-- Header --}}
    <div class="student-header">
        <h3>Mahasiswa Saya</h3>
        <p>
            Kelola dan pantau mahasiswa yang terdaftar
            pada kelas yang Anda ampu.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row">
        <div class="col-md-4">
            <div class="student-stat">
                <div class="student-stat-icon">
                    <i class="ri-group-line"></i>
                </div>
                <div>
                    <small>Total Mahasiswa</small>
                    <h4>{{ number_format($totalMahasiswa) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="student-stat">
                <div class="student-stat-icon">
                    <i class="ri-book-open-line"></i>
                </div>
                <div>
                    <small>Kelas Diampu</small>
                    <h4>{{ $kelas->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="student-stat">
                <div class="student-stat-icon">
                    <i class="ri-user-follow-line"></i>
                </div>
                <div>
                    <small>Mahasiswa Ditampilkan</small>
                    <h4>{{ $mahasiswa->total() }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Mahasiswa --}}
    <div class="student-card">

        <div class="student-card-header">
            <div>
                <h5>Daftar Mahasiswa</h5>
                <p>Mahasiswa dari seluruh kelas yang Anda ampu.</p>
            </div>

            <form action="{{ route('teacher.mahasiswa') }}"
                method="GET"
                class="student-filter">

                <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari mahasiswa..."
                    value="{{ request('search') }}">

                <select name="class_id"
                    class="form-select">

                    <option value="">Semua Kelas</option>

                    @foreach($kelas as $item)
                    <option value="{{ $item->id }}"
                        {{ request('class_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                    @endforeach

                </select>

                <button type="submit"
                    class="btn btn-primary"
                    style="border-radius:8px;font-size:13px;">
                    <i class="ri-search-line"></i>
                    Cari
                </button>

            </form>
        </div>

        <div class="table-responsive">

            <table class="table student-table">

                <thead>
                    <tr>
                        <th style="width:55px;">No</th>
                        <th>Mahasiswa</th>
                        <th>Telepon</th>
                        <th>Asal Sekolah</th>
                        <th>Jumlah Kelas</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($mahasiswa as $index => $student)

                    <tr>
                        <td>
                            {{ $mahasiswa->firstItem() + $index }}
                        </td>

                        <td>
                            <div class="student-profile">

                                @if($student->photo)
                                <img
                                    src="{{ asset('storage/' . $student->photo) }}"
                                    class="student-avatar"
                                    alt="{{ $student->fullname }}">
                                @else
                                <div class="student-avatar student-avatar-placeholder">
                                    {{ strtoupper(substr($student->fullname, 0, 1)) }}
                                </div>
                                @endif

                                <div>
                                    <div class="student-name">
                                        {{ $student->fullname }}
                                    </div>

                                    <div class="student-contact">
                                        {{ $student->email ?? '-' }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td>{{ $student->phone_number }}</td>

                        <td>{{ $student->school_from }}</td>

                        <td>
                            <span class="student-class-count">
                                {{ $student->total_kelas }} Kelas
                            </span>
                        </td>




                        <td class="text-end">
                            <div style="display:flex;justify-content:flex-end;gap:7px;flex-wrap:wrap;">

                                <a href="{{ route('teacher.mahasiswa.show', $student->id) }}"
                                    class="btn-student-detail">
                                    <i class="ri-eye-line"></i>
                                    Detail
                                </a>

                                <a href="{{ route('teacher.mahasiswa.raport', $student->id) }}"
                                    class="btn-student-report">
                                    <i class="ri-file-pdf-line"></i>
                                    Raport PDF
                                </a>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6">
                            <div class="student-empty">
                                <i class="ri-user-search-line"></i>
                                <h6>Mahasiswa tidak ditemukan</h6>
                                <p>
                                    Belum ada mahasiswa yang terdaftar
                                    pada kelas yang Anda ampu.
                                </p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($mahasiswa->hasPages())
        <div class="student-pagination">
            {{ $mahasiswa->links() }}
        </div>
        @endif

    </div>

</main>

@endsection