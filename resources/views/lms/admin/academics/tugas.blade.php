
@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .stat-label {
        color: #7b8494;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: #273449;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
        overflow: hidden;
    }

    .content-card-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .lms-table {
        width: 100%;
        margin-bottom: 0;
    }

    .lms-table thead th {
        background: #f8f9fc;
        color: #7b8494;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f5;
    }

    .lms-table tbody td {
        padding: 15px 16px;
        font-size: 13px;
        color: #4b5565;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f6;
    }

    .lms-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .task-name {
        color: #273449;
        font-weight: 600;
        font-size: 13px;
    }

    .task-subtitle {
        color: #929baa;
        font-size: 11px;
        margin-top: 4px;
    }

    .filter-control {
        min-width: 180px;
    }

    @media(max-width: 768px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Monitoring Tugas</h4>
        <p class="text-muted mb-0">
            Pantau seluruh tugas yang dibuat oleh Dosen.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Tugas</div>
                <div class="stat-value">{{ number_format($totalAssignments) }}</div>
                <small class="text-muted">Seluruh tugas dosen</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Tugas Dipublikasikan</div>
                <div class="stat-value text-success">
                    {{ number_format($publishedAssignments) }}
                </div>
                <small class="text-muted">Sudah dipublikasikan</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Tugas Draft</div>
                <div class="stat-value text-warning">
                    {{ number_format($draftAssignments) }}
                </div>
                <small class="text-muted">Belum dipublikasikan</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="content-card mb-4">
        <div class="content-card-header">

            <form method="GET"
                  action="{{ route('lms.admin.tugas.monitoring') }}"
                  class="row g-2 align-items-center">

                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari judul tugas, kelas, atau dosen..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Dipublikasikan
                        </option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-search-line"></i> Cari
                    </button>

                    <a href="{{ route('lms.admin.tugas.monitoring') }}"
                       class="btn btn-light">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL TUGAS --}}
    <div class="content-card">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Tugas</h6>
                <small class="text-muted">
                    Daftar tugas yang dikelola oleh Dosen
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $assignments->total() }} Tugas
            </span>
        </div>

        <div class="table-responsive">

            <table class="lms-table">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Judul Tugas</th>
                        <th>Kelas</th>
                        <th>Dosen</th>
                        <th>Deadline</th>
                        <th>Jumlah Soal</th>
                        <th>Nilai Maks.</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($assignments as $index => $assignment)

                        <tr>

                            <td>
                                {{ $assignments->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="task-name">
                                    {{ $assignment->title }}
                                </div>

                                <div class="task-subtitle">
                                    ID: #{{ $assignment->id }}
                                </div>
                            </td>

                            <td>
                                {{ $assignment->kelas->name ?? '-' }}
                            </td>

                            <td>
                                {{ $assignment->teacher->name ?? '-' }}
                            </td>

                            <td>
                                @if($assignment->deadline_at)
                                    {{ $assignment->deadline_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $assignment->questions_count }} Soal
                                </span>
                            </td>

                            <td>
                                {{ number_format((float) $assignment->max_score, 2, ',', '.') }}
                            </td>

                            <td>
                                @if($assignment->is_published)
                                    <span class="badge bg-success">
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('lms.admin.tugas.detail', $assignment->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="ri-eye-line"></i> Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="ri-file-list-3-line fs-1 text-muted d-block mb-2"></i>
                                <div class="fw-semibold text-muted">
                                    Belum ada data tugas.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($assignments->hasPages())
            <div class="p-3 border-top">
                {{ $assignments->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
            