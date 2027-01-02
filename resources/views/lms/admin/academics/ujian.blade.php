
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

    .exam-name {
        color: #273449;
        font-weight: 600;
        font-size: 13px;
    }

    .exam-subtitle {
        color: #929baa;
        font-size: 11px;
        margin-top: 4px;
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
        <h4 class="fw-bold mb-1">Monitoring Ujian</h4>
        <p class="text-muted mb-0">
            Pantau seluruh ujian yang dibuat oleh Dosen.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Ujian</div>
                <div class="stat-value">
                    {{ number_format($totalExams) }}
                </div>
                <small class="text-muted">Seluruh ujian dosen</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Ujian Dipublikasikan</div>
                <div class="stat-value text-success">
                    {{ number_format($publishedExams) }}
                </div>
                <small class="text-muted">Sudah dipublikasikan</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Ujian Draft</div>
                <div class="stat-value text-warning">
                    {{ number_format($draftExams) }}
                </div>
                <small class="text-muted">Belum dipublikasikan</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="content-card mb-4">
        <div class="content-card-header">

            <form method="GET"
                  action="{{ route('lms.admin.ujian.monitoring') }}"
                  class="row g-2 align-items-center">

                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari judul ujian, kelas, atau dosen..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>

                        <option value="1"
                            {{ request('status') === '1' ? 'selected' : '' }}>
                            Dipublikasikan
                        </option>

                        <option value="0"
                            {{ request('status') === '0' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-search-line"></i> Cari
                    </button>

                    <a href="{{ route('lms.admin.ujian.monitoring') }}"
                       class="btn btn-light">
                        Reset
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL UJIAN --}}
    <div class="content-card">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Daftar Ujian</h6>
                <small class="text-muted">
                    Daftar ujian yang dikelola oleh Dosen
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $exams->total() }} Ujian
            </span>
        </div>

        <div class="table-responsive">

            <table class="lms-table">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Judul Ujian</th>
                        <th>Kelas</th>
                        <th>Dosen</th>
                        <th>Periode Ujian</th>
                        <th>Jumlah Soal</th>
                        <th>Nilai Maks.</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($exams as $index => $exam)

                        <tr>

                            <td>
                                {{ $exams->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="exam-name">
                                    {{ $exam->title }}
                                </div>

                                <div class="exam-subtitle">
                                    ID: #{{ $exam->id }}
                                </div>
                            </td>

                            <td>
                                {{ $exam->kelas->name ?? '-' }}
                            </td>

                            <td>
                                {{ $exam->teacher->name ?? '-' }}
                            </td>

                            <td>
                                @if($exam->start_at)
                                    <div>
                                        {{ $exam->start_at->format('d/m/Y H:i') }}
                                    </div>
                                    <small class="text-muted">
                                        s/d {{ $exam->end_at?->format('d/m/Y H:i') ?? '-' }}
                                    </small>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $exam->questions_count }} Soal
                                </span>
                            </td>

                            <td>
                                {{ number_format((float) $exam->max_score, 2, ',', '.') }}
                            </td>

                            <td>
                                @if($exam->is_published)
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
                                <a href="{{ route('lms.admin.ujian.detail', $exam->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="ri-eye-line"></i> Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="ri-file-edit-line fs-1 text-muted d-block mb-2"></i>
                                <div class="fw-semibold text-muted">
                                    Belum ada data ujian.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($exams->hasPages())
            <div class="p-3 border-top">
                {{ $exams->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
