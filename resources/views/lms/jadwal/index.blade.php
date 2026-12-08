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
        color: #202938;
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

    .lms-content .card {
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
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

@php
$dayNames = $days;
@endphp

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Jadwal Mengajar</h4>
            <p class="text-muted mb-0">Kelola jadwal mata pelajaran dan dosen pengajar</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="ri-add-line me-1"></i> Tambah Jadwal
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Jadwal</div>
                <div class="lms-stat-value">{{ $totalSchedules }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Jadwal Aktif</div>
                <div class="lms-stat-value text-success">{{ $activeSchedules }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Jadwal Nonaktif</div>
                <div class="lms-stat-value text-secondary">{{ $inactiveSchedules }}</div>
            </div>
        </div>
    </div>



    {{-- Kalender Jadwal Mingguan --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Kalender Mingguan</h5>
                    <small class="text-muted">Ringkasan jadwal mengajar aktif</small>
                </div>
                <span class="badge bg-primary-subtle text-primary">
                    {{ $activeSchedules }} Jadwal Aktif
                </span>
            </div>

            <div class="row g-3">
                @foreach($days as $dayNumber => $dayName)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="border rounded-3 h-100 overflow-hidden">
                        <div class="px-3 py-2 bg-light border-bottom">
                            <strong>{{ $dayName }}</strong>
                            <span class="badge bg-secondary-subtle text-secondary float-end">
                                {{ ($weeklySchedules[$dayNumber] ?? collect())->count() }}
                            </span>
                        </div>

                        <div class="p-2">
                            @forelse($weeklySchedules[$dayNumber] ?? [] as $jadwal)
                            <div class="border rounded-2 p-2 mb-2"
                                style="border-left:3px solid #4f46e5 !important;">
                                <div class="fw-semibold text-primary mb-1">
                                    {{ $jadwal->subject }}
                                </div>

                                <div class="small text-muted mb-1">
                                    <i class="ri-time-line"></i>
                                    {{ substr($jadwal->start_time, 0, 5) }}
                                    -
                                    {{ substr($jadwal->end_time, 0, 5) }}
                                </div>

                                <div class="small">
                                    <i class="ri-book-open-line"></i>
                                    {{ $jadwal->kelas->name ?? '-' }}
                                </div>

                                <div class="small text-muted">
                                    <i class="ri-user-line"></i>
                                    {{ $jadwal->teacher->name ?? '-' }}
                                </div>

                                @if($jadwal->room)
                                <div class="small text-muted">
                                    <i class="ri-map-pin-line"></i>
                                    {{ $jadwal->room }}
                                </div>
                                @endif
                            </div>
                            @empty
                            <div class="text-center text-muted py-3 small">
                                Tidak ada jadwal
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>


    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lms.admin.jadwal.index') }}">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari mata pelajaran, kelas, atau dosen..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="day" class="form-select">
                            <option value="">Semua Hari</option>
                            @foreach($days as $key => $day)
                            <option value="{{ $key }}" {{ request('day') == $key ? 'selected' : '' }}>
                                {{ $day }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary flex-fill" type="submit">
                            <i class="ri-search-line"></i> Cari
                        </button>
                        <a href="{{ route('lms.admin.jadwal.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table lms-table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $index => $jadwal)
                        <tr>
                            <td>{{ $schedules->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $jadwal->subject }}</div>
                                @if($jadwal->notes)
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($jadwal->notes, 45) }}
                                </small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $jadwal->kelas->name ?? '-' }}</div>
                                <small class="text-muted">{{ $jadwal->kelas->code ?? '' }}</small>
                            </td>
                            <td>{{ $jadwal->teacher->name ?? '-' }}</td>
                            <td>{{ $days[$jadwal->day_of_week] ?? '-' }}</td>
                            <td>
                                {{ substr($jadwal->start_time, 0, 5) }}
                                -
                                {{ substr($jadwal->end_time, 0, 5) }}
                            </td>
                            <td>{{ $jadwal->room ?: '-' }}</td>
                            <td>
                                @if($jadwal->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="editJadwal(this)"
                                        data-id="{{ $jadwal->id }}"
                                        data-class="{{ $jadwal->class_id }}"
                                        data-teacher="{{ $jadwal->teacher_id }}"
                                        data-subject="{{ $jadwal->subject }}"
                                        data-day="{{ $jadwal->day_of_week }}"
                                        data-start="{{ substr($jadwal->start_time, 0, 5) }}"
                                        data-end="{{ substr($jadwal->end_time, 0, 5) }}"
                                        data-room="{{ $jadwal->room }}"
                                        data-notes="{{ $jadwal->notes }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    <form method="POST"
                                        action="{{ route('lms.admin.jadwal.toggle', $jadwal->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning"
                                            type="submit" title="Aktif/Nonaktif">
                                            <i class="ri-toggle-line"></i>
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('lms.admin.jadwal.destroy', $jadwal->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                Belum ada jadwal mengajar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $schedules->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('lms.admin.jadwal.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jadwal Mengajar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.jadwal.form')
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="formEdit" class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">Edit Jadwal Mengajar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.jadwal.form', ['edit' => true])
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editJadwal(button) {
        const data = button.dataset;
        const form = document.getElementById('formEdit');

        form.action = `/lms/admin/jadwal/${data.id}`;

        form.querySelector('[name="class_id"]').value = data.class;
        form.querySelector('[name="teacher_id"]').value = data.teacher;
        form.querySelector('[name="subject"]').value = data.subject;
        form.querySelector('[name="day_of_week"]').value = data.day;
        form.querySelector('[name="start_time"]').value = data.start;
        form.querySelector('[name="end_time"]').value = data.end;
        form.querySelector('[name="room"]').value = data.room || '';
        form.querySelector('[name="notes"]').value = data.notes || '';

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEdit')
        ).show();
    }
</script>
@endpush