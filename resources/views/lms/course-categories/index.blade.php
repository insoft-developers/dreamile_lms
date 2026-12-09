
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

    .category-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:25px;
    }

    .category-header h3 {
        font-weight:700;
        margin-bottom:5px;
        color:#263238;
    }

    .category-header p {
        color:#8492a6;
        margin:0;
    }

    .category-stat {
        border:0;
        border-radius:14px;
        box-shadow:0 4px 18px rgba(0,0,0,.045);
        height:100%;
    }

    .category-stat .stat-icon {
        width:48px;
        height:48px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:12px;
        font-size:23px;
    }

    .category-stat h4 {
        font-weight:700;
        margin:12px 0 3px;
    }

    .category-stat p {
        color:#8492a6;
        margin:0;
        font-size:13px;
    }

    .category-table-card {
        border:0;
        border-radius:14px;
        box-shadow:0 4px 18px rgba(0,0,0,.045);
        overflow:hidden;
    }

    .category-table-card .card-header {
        background:#fff;
        border-bottom:1px solid #edf0f4;
        padding:20px;
    }

    .category-table th {
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:.4px;
        color:#8492a6;
        font-weight:700;
        white-space:nowrap;
        background:#f8fafc;
        padding:14px 12px;
    }

    .category-table td {
        padding:13px 12px;
        vertical-align:middle;
        color:#526174;
    }

    .category-thumb {
        width:48px;
        height:58px;
        object-fit:cover;
        border-radius:7px;
        background:#f1f3f5;
    }

    .category-thumb.small {
        width:65px;
        height:53px;
    }

    .category-name {
        color:#263238;
        font-weight:600;
    }

    .category-slug {
        font-size:12px;
        color:#98a2b3;
    }

    .model-badge {
        display:inline-block;
        padding:5px 9px;
        border-radius:6px;
        font-size:11px;
        font-weight:600;
        background:#eef2ff;
        color:#5965c5;
    }

    .status-badge {
        display:inline-block;
        padding:5px 10px;
        border-radius:20px;
        font-size:11px;
        font-weight:600;
    }

    .status-active {
        color:#168653;
        background:#e8f8ef;
    }

    .status-inactive {
        color:#d34b4b;
        background:#fff0f0;
    }

    .action-btn {
        width:32px;
        height:32px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:7px;
        border:0;
        margin:0 2px;
    }

    .empty-category {
        padding:55px 20px;
        text-align:center;
        color:#8492a6;
    }

    .empty-category i {
        font-size:48px;
        color:#cbd5e1;
    }
</style>

<div class="lms-content">

    <div class="category-header">
        <div>
            <h3><i class="ri-folder-2-line me-2"></i>Course Categories</h3>
            <p>Kelola kategori untuk katalog Course Dreamile Circle.</p>
        </div>

        <button type="button" class="btn btn-primary"
            data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="ri-add-line me-1"></i> Tambah Kategori
        </button>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="ri-error-warning-line me-1"></i>
            {{ session('error') }}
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
            <div class="card category-stat">
                <div class="card-body">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="ri-folder-2-line"></i>
                    </div>
                    <h4>{{ number_format($totalCategories) }}</h4>
                    <p>Total Kategori</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card category-stat">
                <div class="card-body">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="ri-checkbox-circle-line"></i>
                    </div>
                    <h4>{{ number_format($activeCategories) }}</h4>
                    <p>Kategori Aktif</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card category-stat">
                <div class="card-body">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="ri-close-circle-line"></i>
                    </div>
                    <h4>{{ number_format($inactiveCategories) }}</h4>
                    <p>Kategori Nonaktif</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel kategori --}}
    <div class="card category-table-card">
        <div class="card-header">
            <form method="GET" action="{{ route('lms.admin.course-categories.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="ri-search-line"></i>
                            </span>
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari nama atau deskripsi kategori..."
                                value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary flex-fill" type="submit">
                            <i class="ri-filter-line me-1"></i> Filter
                        </button>
                        <a href="{{ route('lms.admin.course-categories.index') }}"
                            class="btn btn-light" title="Reset filter">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table category-table mb-0">
                    <thead>
                        <tr>
                            <th width="55">No</th>
                            <th width="90">Gambar</th>
                            <th>Nama Kategori</th>
                            <th>Model</th>
                            <th class="text-center">Urutan</th>
                            <th class="text-center">Jumlah Course</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                        class="category-thumb {{ (int)$category->image_model === 1 ? 'small' : '' }}"
                                        alt="{{ $category->name }}">
                                </td>

                                <td>
                                    <div class="category-name">{{ $category->name }}</div>
                                    <div class="category-slug">{{ $category->slug }}</div>
                                </td>

                                <td>
                                    <span class="model-badge">
                                        {{ (int)$category->image_model === 0 ? 'Large 270 × 360' : 'Small 270 × 219' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    {{ $category->sort_order }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark">
                                        {{ $category->courses_count }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($category->is_active)
                                        <span class="status-badge status-active">Aktif</span>
                                    @else
                                        <span class="status-badge status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                        class="action-btn bg-primary bg-opacity-10 text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCategoryModal"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-image="{{ $category->image }}"
                                        data-image-model="{{ $category->image_model }}"
                                        data-description="{{ $category->description }}"
                                        data-sort-order="{{ $category->sort_order }}"
                                        data-is-active="{{ $category->is_active }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    <form method="POST"
                                        action="{{ route('lms.admin.course-categories.toggle', $category->id) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="action-btn {{ $category->is_active ? 'bg-warning bg-opacity-10 text-warning' : 'bg-success bg-opacity-10 text-success' }}"
                                            title="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="{{ $category->is_active ? 'ri-eye-off-line' : 'ri-eye-line' }}"></i>
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('lms.admin.course-categories.destroy', $category->id) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="action-btn bg-danger bg-opacity-10 text-danger"
                                            title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-category">
                                        <i class="ri-folder-open-line"></i>
                                        <h6 class="mt-3">Belum Ada Kategori</h6>
                                        <p class="mb-0">Silakan tambahkan kategori Course pertama Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

@include('lms.course-categories.form')

@endsection
