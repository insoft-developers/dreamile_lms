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

    .file-row {
        background: #f8f9fc;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 10px;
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

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('lms.admin.kelas.index') }}"
                class="text-decoration-none small">
                <i class="ri-arrow-left-line"></i> Kembali ke daftar kelas
            </a>

            <h4 class="fw-bold mt-2 mb-1">Materi Pembelajaran</h4>
            <p class="text-muted mb-0">
                Kelas: <strong>{{ $kelas->name }}</strong>
                <span class="ms-2">({{ $kelas->code }})</span>
            </p>
        </div>

        <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">
            <i class="ri-add-line me-1"></i> Tambah Materi
        </button>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Materi</div>
                <div class="lms-stat-value">{{ $totalMaterials }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Dipublikasikan</div>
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

    {{-- Pesan --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Tabel materi --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover lms-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Materi</th>
                            <th>Video</th>
                            <th>Dokumen</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($materials as $index => $materi)
                        <tr>
                            <td>{{ $materials->firstItem() + $index }}</td>

                            <td>
                                <div class="fw-semibold">{{ $materi->title }}</div>
                                <small class="text-muted">
                                    {{ Str::limit($materi->description, 70) }}
                                </small>
                            </td>

                            <td>
                                @if($materi->video_url)
                                <a href="{{ $materi->video_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-danger text-decoration-none">
                                    <i class="ri-youtube-line"></i> Buka Video
                                </a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <button type="button"
                                    class="badge bg-info-subtle text-info border-0"
                                    style="cursor:pointer"
                                    onclick="lihatDokumen(this)"
                                    data-files="{{ $materi->files->map(function($file) {
        return [
            'title' => $file->title,
            'drive_url' => $file->drive_url,
            'file_type' => $file->file_type,
        ];
    })->toJson() }}">
                                    <i class="ri-folder-open-line"></i>
                                    {{ $materi->files_count }} dokumen
                                </button>
                            </td>

                            <td>{{ $materi->sort_order }}</td>

                            <td>
                                @if($materi->is_published)
                                <span class="badge bg-success-subtle text-success">
                                    Dipublikasikan
                                </span>
                                @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Draft
                                </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="editMateri(this)"
                                        data-id="{{ $materi->id }}"
                                        data-title="{{ $materi->title }}"
                                        data-description="{{ $materi->description }}"
                                        data-video="{{ $materi->video_url }}"
                                        data-order="{{ $materi->sort_order }}"
                                        data-published="{{ $materi->is_published ? 1 : 0 }}"
                                        data-files="{{ $materi->files->toJson() }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    <form method="POST"
                                        action="{{ route('lms.admin.materi.toggle', [$kelas->id, $materi->id]) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Ubah status">
                                            <i class="ri-toggle-line"></i>
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('lms.admin.materi.destroy', [$kelas->id, $materi->id]) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="ri-book-open-line fs-1 d-block mb-2"></i>
                                Belum ada materi pembelajaran.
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

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST"
            action="{{ route('lms.admin.materi.store', $kelas->id) }}"
            class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Materi Pembelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.materi.form', ['prefix' => 'add'])
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    Simpan Materi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" id="formEdit" class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">Edit Materi Pembelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.materi.form', ['prefix' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Daftar Dokumen --}}
<div class="modal fade" id="modalDokumen" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ri-folder-open-line me-2"></i>
                    Daftar Dokumen Materi
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="daftarDokumen"></div>
            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lihatDokumen(button) {
        let files = [];

        try {
            files = JSON.parse(button.dataset.files || '[]');
        } catch (error) {
            console.error('Gagal membaca dokumen:', error);
        }

        const container = document.getElementById('daftarDokumen');
        container.innerHTML = '';

        if (files.length === 0) {
            container.textContent = 'Belum ada dokumen.';
        }

        files.forEach(file => {
            const row = document.createElement('div');

            row.className = 'border rounded p-3 mb-2';

            const title = document.createElement('div');
            title.className = 'fw-semibold mb-1';
            title.textContent = file.title;

            const type = document.createElement('small');
            type.className = 'text-muted d-block mb-2';
            type.textContent = (file.file_type || 'File').toUpperCase();

            const link = document.createElement('a');
            link.href = file.drive_url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.className = 'btn btn-sm btn-outline-primary';

            link.innerHTML = '<i class="ri-external-link-line"></i> Buka Google Drive';

            row.append(title, type, link);
            container.appendChild(row);
        });

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalDokumen')
        ).show();
    }

    function editMateri(button) {
        const data = button.dataset;
        const form = document.getElementById('formEdit');

        form.action = `/lms/admin/kelas/{{ $kelas->id }}/materi/${data.id}`;

        form.querySelector('[name="title"]').value = data.title || '';
        form.querySelector('[name="description"]').value = data.description || '';
        form.querySelector('[name="video_url"]').value = data.video || '';
        form.querySelector('[name="sort_order"]').value = data.order || 0;
        form.querySelector('[name="is_published"]').checked = data.published === '1';

        let files = [];

        try {
            files = JSON.parse(data.files || '[]');
        } catch (error) {
            console.error('Data dokumen tidak valid', error);
        }

        const container = form.querySelector('.file-container');
        container.innerHTML = '';

        if (files.length) {
            files.forEach(file => {
                addFileRow(container, file);
            });
        } else {
            addFileRow(container);
        }

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEdit')
        ).show();
    }


    let fileRowIndex = 0;

    function addFileRow(container, file = {}) {

        const index = fileRowIndex++;

        const row = document.createElement('div');
        row.className = 'file-row';

        const title = document.createElement('input');
        title.type = 'text';
        title.name = `files[${index}][title]`;
        title.className = 'form-control mb-2';
        title.placeholder = 'Nama dokumen';
        title.value = file.title || '';

        const url = document.createElement('input');
        url.type = 'url';
        url.name = `files[${index}][drive_url]`;
        url.className = 'form-control mb-2';
        url.placeholder = 'https://drive.google.com/file/d/...';
        url.value = file.drive_url || '';

        const type = document.createElement('select');
        type.name = `files[${index}][file_type]`;
        type.className = 'form-select mb-2';

        const fileTypes = [
            ['pdf', 'PDF'],
            ['xls', 'Excel XLS'],
            ['xlsx', 'Excel XLSX'],
            ['doc', 'Word DOC'],
            ['docx', 'Word DOCX'],
            ['ppt', 'PowerPoint PPT'],
            ['pptx', 'PowerPoint PPTX'],
            ['other', 'Lainnya']
        ];

        fileTypes.forEach(([value, label]) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            type.appendChild(option);
        });

        type.value = file.file_type || 'other';

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'btn btn-sm btn-outline-danger';

        remove.innerHTML =
            '<i class="ri-delete-bin-line"></i> Hapus Link';

        remove.addEventListener('click', function() {
            row.remove();
        });

        row.append(title, url, type, remove);

        container.appendChild(row);
    }


    document.querySelectorAll('.btn-add-file').forEach(button => {
        button.addEventListener('click', function() {
            const container = this.closest('.modal-body')
                .querySelector('.file-container');

            addFileRow(container);
        });
    });

    // Sediakan satu baris kosong untuk modal tambah.
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('#modalTambah .file-container');
        if (container && container.children.length === 0) {
            addFileRow(container);
        }
    });
</script>
@endpush