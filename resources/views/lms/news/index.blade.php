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

    .news-thumb {
        width: 85px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        background: #f1f3f5;
    }

    .news-title {
        font-weight: 600;
        color: #263244;
    }

    .lms-content .form-control,
    .lms-content .form-select {
        font-size: 13px;
    }

    /* Scroll modal News */
    #modalNews .modal-dialog {
        height: calc(100% - 1rem);
        max-height: calc(100% - 1rem);
    }

    #modalNews .modal-content {
        height: 100%;
        overflow: hidden;
    }

    #modalNews .modal-content>form {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }

    #modalNews .modal-header,
    #modalNews .modal-footer {
        flex-shrink: 0;
    }

    #modalNews .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Tampilan mobile */
    @media (max-width: 576px) {
        #modalNews .modal-dialog {
            height: calc(100% - 0.5rem);
            max-height: calc(100% - 0.5rem);
            margin: 0.25rem;
        }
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
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen News</h4>
            <p class="text-muted mb-0">
                Kelola berita, kegiatan, dan informasi terbaru Dreamile Circle.
            </p>
        </div>

        <button type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalNews"
            data-action="create">
            <i class="ri-add-line me-1"></i> Tambah Berita
        </button>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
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

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Berita</div>
                <div class="lms-stat-value">{{ $totalNews }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Published</div>
                <div class="lms-stat-value text-success">{{ $publishedNews }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Draft</div>
                <div class="lms-stat-value text-warning">{{ $draftNews }}</div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lms.admin.news.index') }}">
                <div class="row g-2">

                    <div class="col-md-5">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari judul atau berita..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>

                            @foreach($categories as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="draft"
                                {{ request('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="published"
                                {{ request('status') == 'published' ? 'selected' : '' }}>
                                Published
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary flex-fill">
                            <i class="ri-search-line"></i> Cari
                        </button>

                        <a href="{{ route('lms.admin.news.index') }}"
                            class="btn btn-light">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL NEWS --}}
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Berita</h6>

                <small class="text-muted">
                    {{ $news->total() }} berita
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-hover lms-table align-middle">

                    <thead>
                        <tr>
                            <th width="55">No</th>
                            <th>Berita</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal Publikasi</th>
                            <th>Status</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($news as $index => $item)

                        <tr>
                            <td>
                                {{ $news->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    @if($item->image)
                                    <img src="{{ asset('storage/'.$item->image) }}"
                                        class="news-thumb"
                                        alt="{{ $item->title }}">
                                    @else
                                    <div class="news-thumb d-flex align-items-center justify-content-center">
                                        <i class="ri-image-line fs-3 text-muted"></i>
                                    </div>
                                    @endif

                                    <div>
                                        <div class="news-title">
                                            {{ $item->title }}
                                        </div>

                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($item->excerpt, 65) }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $item->category }}
                                </span>
                            </td>

                            <td>
                                {{ $item->author_name ?? '-' }}
                            </td>

                            <td>
                                @if($item->published_at)
                                {{ $item->published_at->format('d M Y H:i') }}
                                @else
                                -
                                @endif
                            </td>

                            <td>
                                @if($item->status === 'published')
                                <span class="badge bg-success">Published</span>
                                @else
                                <span class="badge bg-warning text-dark">Draft</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    {{-- EDIT --}}
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalNews"
                                        data-news="{{ json_encode([
                                            'id' => $item->id,
                                            'title' => $item->title,
                                            'category' => $item->category,
                                            'excerpt' => $item->excerpt,
                                            'content' => $item->content,
                                            'image' => $item->image,
                                            'author_name' => $item->author_name,
                                            'status' => $item->status,
                                            'published_at' => $item->published_at
                                                ? $item->published_at->format('Y-m-d\TH:i')
                                                : '',
                                            'sort_order' => $item->sort_order
                                        ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    {{-- DELETE --}}
                                    <form method="POST"
                                        action="{{ route('lms.admin.news.destroy', $item->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus berita ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="ri-newspaper-line fs-1 text-muted"></i>

                                <p class="text-muted mt-2 mb-0">
                                    Belum ada berita.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $news->links() }}
            </div>

        </div>
    </div>

</div>

{{-- MODAL FORM --}}
@include('lms.news.form')

@endsection