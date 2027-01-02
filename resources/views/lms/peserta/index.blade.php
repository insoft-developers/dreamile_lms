@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
    }

    .lms-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .lms-stat-label {
        color: #7b8494;
        font-size: 13px;
    }

    .lms-stat-value {
        font-size: 26px;
        font-weight: 700;
        margin-top: 8px;
    }

    .lms-content .card {
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
    }

    .lms-table th {
        background: #f8f9fc;
        color: #687386;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lms-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('lms.admin.kelas.index') }}"
                class="text-decoration-none small">
                <i class="ri-arrow-left-line"></i> Kembali ke kelas
            </a>

            <h4 class="fw-bold mt-2 mb-1">Peserta Kelas</h4>

            <p class="text-muted mb-0">
                {{ $kelas->name }} ({{ $kelas->code }})
            </p>
        </div>

        <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">
            <i class="ri-user-add-line me-1"></i> Tambah Mahasiswa
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Periksa kembali:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Peserta Aktif</div>
                <div class="lms-stat-value">{{ $activeStudents }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Kuota Kelas</div>
                <div class="lms-stat-value">{{ $kelas->quota }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Sisa Kuota</div>
                <div class="lms-stat-value text-success">{{ $availableQuota }}</div>
            </div>
        </div>
    </div>

    {{-- Progress kuota --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <strong>Kapasitas Kelas</strong>
                <span>{{ $activeStudents }} / {{ $kelas->quota }}</span>
            </div>

            @php
            $percentage = $kelas->quota > 0
            ? min(100, ($activeStudents / $kelas->quota) * 100)
            : 0;
            @endphp

            <div class="progress" style="height:10px">
                <div class="progress-bar bg-success"
                    style="width: {{ $percentage }}%">
                </div>
            </div>
        </div>
    </div>

    {{-- Pencarian --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET"
                action="{{ route('lms.admin.peserta.index', $kelas->id) }}">
                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau nomor telepon mahasiswa..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="ri-search-line"></i> Cari
                        </button>

                        <a href="{{ route('lms.admin.peserta.index', $kelas->id) }}"
                            class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar peserta --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover lms-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Telepon</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $index => $peserta)
                        <tr>
                            <td>{{ $students->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $peserta->customer->fullname ?? '-' }}
                            </td>

                            <td>
                                {{ $peserta->customer->phone_number ?? '-' }}
                            </td>

                            <td>
                                {{ $peserta->enrolled_at
                                ? \Carbon\Carbon::parse($peserta->enrolled_at)->format('d-m-Y H:i')
                                : '-' }}
                            </td>

                            <td>
                                <span class="badge bg-success-subtle text-success">
                                    Aktif
                                </span>
                            </td>

                            <td>
                                <form method="POST"
                                    action="{{ route('lms.admin.peserta.destroy', [$kelas->id, $peserta->id]) }}"
                                    onsubmit="return confirm('Keluarkan mahasiswa ini dari kelas?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                        type="submit"
                                        title="Keluarkan mahasiswa">
                                        <i class="ri-user-unfollow-line"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="ri-group-line fs-1 d-block mb-2"></i>
                                Belum ada mahasiswa di kelas ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Mahasiswa --}}

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST"
            action="{{ route('lms.admin.peserta.store', $kelas->id) }}"
            class="modal-content">

            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Mahasiswa ke Kelas</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="alert alert-info">
                    Pilih satu atau beberapa mahasiswa sekaligus.
                    Hanya mahasiswa dengan status CRM
                    <strong>deal</strong> yang dapat ditambahkan.
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox"
                            class="form-check-input"
                            id="selectAllStudents">

                        <label class="form-check-label fw-semibold"
                            for="selectAllStudents">
                            Pilih Semua
                        </label>
                    </div>

                    <span class="badge bg-primary" id="selectedCount">
                        0 dipilih
                    </span>
                </div>

                <input type="text"
                    class="form-control mb-3"
                    id="searchStudent"
                    placeholder="Cari nama mahasiswa...">

                <div class="border rounded p-2"
                    style="max-height: 350px; overflow-y: auto;">

                    @forelse($availableStudents as $student)
                        <div class="student-option border-bottom py-2 px-2">
                            <div class="form-check">
                                <input
                                    class="form-check-input student-checkbox"
                                    type="checkbox"
                                    name="customer_ids[]"
                                    value="{{ $student->id }}"
                                    id="student{{ $student->id }}">

                                <label class="form-check-label w-100"
                                    for="student{{ $student->id }}">

                                    <div class="fw-semibold">
                                        {{ $student->fullname }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $student->phone_number }}
                                    </small>

                                </label>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Tidak ada mahasiswa yang tersedia.
                        </div>
                    @endforelse

                </div>

                @error('customer_ids')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                <div class="small text-muted mt-2">
                    Sisa kuota kelas: {{ $availableQuota }} mahasiswa.
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="submit"
                    class="btn btn-primary"
                    id="btnTambahMahasiswa"
                    @disabled($availableQuota <= 0 || $availableStudents->isEmpty())>
                    <i class="fas fa-user-plus me-1"></i>
                    Tambahkan Mahasiswa
                </button>
            </div>

        </form>
    </div>
</div>

@endsection