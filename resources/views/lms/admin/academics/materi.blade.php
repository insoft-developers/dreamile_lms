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

<div class="lms-content">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Monitoring Materi Pelajaran</h4>
        <p class="text-muted mb-0">
            Pantau materi pembelajaran yang dibuat oleh seluruh dosen.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Materi</div>
                <div class="lms-stat-value">{{ $totalMaterials }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Sudah Dipublikasikan</div>
                <div class="lms-stat-value text-success">{{ $publishedMaterials }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Draft</div>
                <div class="lms-stat-value text-secondary">{{ $draftMaterials }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lms.admin.materi.monitoring') }}">
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari judul materi, kelas, atau dosen..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Dipublikasikan</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary flex-fill">
                            <i class="ri-search-line"></i> Cari
                        </button>
                        <a href="{{ route('lms.admin.materi.monitoring') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table lms-table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Materi</th>
                            <th>Kelas</th>
                            <th>Dosen</th>
                            <th>Video</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($materials as $index => $material)
                        <tr>
                            <td>{{ $materials->firstItem() + $index }}</td>

                            <td>
                                <div class="fw-semibold">{{ $material->title }}</div>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($material->description, 65) }}
                                </small>
                            </td>

                            <td>{{ $material->kelas->name ?? '-' }}</td>

                            <td>{{ $material->kelas->teacher->name ?? '-' }}</td>

                            <td>
                                @if($material->video_provider === 'youtube')
                                YouTube
                                @elseif($material->video_provider === 'bunny')
                                Bunny
                                <br>
                                <small class="text-muted">{{ $material->video_status }}</small>
                                @else
                                -
                                @endif
                            </td>

                            <td>{{ $material->files_count }}</td>

                            <td>
                                @if($material->is_published)
                                <span class="badge bg-success-subtle text-success">Dipublikasikan</span>
                                @else
                                <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </td>

                            <td class="nowrap">
                                {{ $material->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>
                                <a href="{{ route('lms.admin.materi.detail', $material->id) }}"
                                    class="btn btn-sm btn-info">
                                    <i class="ri-eye-line"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada materi pelajaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $materials->links() }}
            </div>
        </div>
    </div>
</div>
@endsection