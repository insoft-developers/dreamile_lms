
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
    .lms-content {margin-left:0;width:100%;padding:90px 20px 30px;}
}
@media(max-width:576px) {
    .lms-content {padding:85px 12px 25px;}
}
.info-box {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:12px;
    padding:20px;
    height:100%;
}
</style>

<div class="lms-content">
    <div class="mb-4">
        <a href="{{ route('teacher.kelas') }}" class="text-decoration-none">
            <i class="ri-arrow-left-line"></i> Kembali ke Kelas Saya
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2">
                {{ $kelas->code }}
            </span>
            <h3 class="fw-bold mb-1">{{ $kelas->name }}</h3>
            <p class="text-muted mb-0">
                {{ $kelas->description ?: 'Tidak ada deskripsi kelas.' }}
            </p>
        </div>

        <span class="badge {{ $kelas->is_active ? 'bg-success' : 'bg-secondary' }}">
            {{ $kelas->is_active ? 'Aktif' : 'Tidak Aktif' }}
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="info-box">
                <div class="text-muted small">Mahasiswa Aktif</div>
                <h3 class="fw-bold mb-0">{{ $totalStudents }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <div class="text-muted small">Kuota Kelas</div>
                <h3 class="fw-bold mb-0">{{ $kelas->quota }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <div class="text-muted small">Tahun Akademik</div>
                <h3 class="fw-bold mb-0">{{ $kelas->academic_year ?: '-' }}</h3>
            </div>
        </div>
    </div>

    <div class="bg-white border rounded-3 p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Mahasiswa</h5>
                <small class="text-muted">{{ $totalStudents }} mahasiswa aktif</small>
            </div>
        </div>

        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ $search }}"
                       placeholder="Cari nama atau email mahasiswa...">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">
                    <i class="ri-search-line"></i> Cari
                </button>
                <a href="{{ route('teacher.kelas.show', $kelas->id) }}"
                   class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th>Mahasiswa</th>
                        <th>Email</th>
                        <th>Tanggal Bergabung</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>
                                    {{ $student->customer->fullname ?? 'Nama tidak tersedia' }}
                                </strong>
                            </td>
                            <td>{{ $student->customer->email ?? '-' }}</td>
                            <td>
                             {{ $student->enrolled_at ? \Carbon\Carbon::parse($student->enrolled_at)->format('d-m-Y') : '-' }}
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success">
                                    Aktif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada mahasiswa ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $students->links() }}
    </div>
</div>
@endsection
