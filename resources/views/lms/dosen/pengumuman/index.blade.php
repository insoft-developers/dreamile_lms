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

    .announcement-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .announcement-header h4 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .announcement-header p {
        color: #64748b;
        margin: 0;
        font-size: 13px;
    }

    .announcement-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
    }

    .announcement-table th {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        background: #f8fafc;
        white-space: nowrap;
    }

    .announcement-table td {
        vertical-align: middle;
        font-size: 13px;
        color: #475569;
    }

    .announcement-title {
        font-weight: 600;
        color: #334155;
        display: block;
        margin-bottom: 4px;
    }

    .announcement-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-published {
        background: #dcfce7;
        color: #15803d;
    }

    .status-draft {
        background: #f1f5f9;
        color: #64748b;
    }

    .btn-announcement {
        background: #4055b5;
        color: #fff;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
    }

    .btn-announcement:hover {
        background: #34469c;
        color: #fff;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        color: #64748b;
        background: #fff;
        text-decoration: none;
    }

    .btn-action:hover {
        background: #f8fafc;
    }

    .empty-announcement {
        text-align: center;
        padding: 55px 20px;
        color: #94a3b8;
    }

    .empty-announcement i {
        font-size: 45px;
        display: block;
        margin-bottom: 12px;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .announcement-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="lms-content">

    <div class="announcement-header">
        <div>
            <h4>Pengumuman</h4>
            <p>Kelola informasi dan pengumuman untuk mahasiswa Anda.</p>
        </div>

        <a href="{{ route('teacher.pengumuman.create') }}"
           class="btn-announcement">
            <i class="ri-add-line me-1"></i>
            Buat Pengumuman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="announcement-card">

        <form method="GET" action="{{ route('teacher.pengumuman') }}"
              class="mb-4">

            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Status Pengumuman</label>

                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="published"
                            {{ request('status') == 'published' ? 'selected' : '' }}>
                            Dipublikasikan
                        </option>
                        <option value="draft"
                            {{ request('status') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-primary btn-sm w-100">
                        <i class="ri-filter-line me-1"></i>
                        Filter
                    </button>
                </div>
            </div>

        </form>

        @if($announcements->count())

            <div class="table-responsive">
                <table class="table announcement-table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul Pengumuman</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($announcements as $index => $announcement)
                            <tr>
                                <td>
                                    {{ $announcements->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="announcement-title">
                                        {{ $announcement->title }}
                                    </span>

                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 70) }}
                                    </small>
                                </td>

                                <td>
                                    @if($announcement->target_type == 'all')
                                        <span class="text-primary">
                                            <i class="ri-group-line"></i>
                                            Semua Kelas
                                        </span>
                                    @else
                                        <span>
                                            <i class="ri-book-2-line"></i>
                                            {{ $announcement->classes->count() }} Kelas
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($announcement->status == 'published')
                                        <span class="announcement-status status-published">
                                            Dipublikasikan
                                        </span>
                                    @else
                                        <span class="announcement-status status-draft">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $announcement->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('teacher.pengumuman.edit', $announcement->id) }}"
                                       class="btn-action"
                                       title="Edit">
                                        <i class="ri-edit-line"></i>
                                    </a>

                                    <form action="{{ route('teacher.pengumuman.destroy', $announcement->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-action text-danger"
                                                title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $announcements->links() }}
            </div>

        @else

            <div class="empty-announcement">
                <i class="ri-megaphone-line"></i>
                <h6>Belum Ada Pengumuman</h6>
                <p class="mb-0">
                    Buat pengumuman pertama untuk mahasiswa Anda.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
