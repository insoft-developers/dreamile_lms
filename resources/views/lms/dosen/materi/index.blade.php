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

    .lms-content .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .lms-content .form-control,
    .lms-content .form-select {
        font-size: 13px;
    }

    /* Modal */
    #modalTambah .modal-dialog,
    #modalEdit .modal-dialog {
        height: calc(100dvh - 30px);
        max-height: calc(100dvh - 30px);
        margin-top: 15px;
        margin-bottom: 15px;
    }

    #modalTambah .modal-content,
    #modalEdit .modal-content {
        height: 100%;
        max-height: 100%;
        border: none;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* Form harus menjadi flex container */
    #modalTambah .modal-content form,
    #modalEdit .modal-content form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    /* Header dan footer tetap */
    #modalTambah .modal-header,
    #modalTambah .modal-footer,
    #modalEdit .modal-header,
    #modalEdit .modal-footer {
        flex-shrink: 0;
        background: #fff;
    }

    /* Bagian isi modal bisa di-scroll */
    #modalTambah .modal-body,
    #modalEdit .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto !important;
        overflow-x: hidden;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        padding: 20px;
    }

    /* Tampilan scrollbar */
    #modalTambah .modal-body::-webkit-scrollbar,
    #modalEdit .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    #modalTambah .modal-body::-webkit-scrollbar-thumb,
    #modalEdit .modal-body::-webkit-scrollbar-thumb {
        background: #c5cbd3;
        border-radius: 10px;
    }

    @media(max-width:576px) {

        #modalTambah .modal-dialog,
        #modalEdit .modal-dialog {
            height: calc(100dvh - 16px);
            max-height: calc(100dvh - 16px);
            margin: 8px;
        }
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
            <a href="{{ route('materi.classes') }}"
                class="text-decoration-none small">
                <i class="ri-arrow-left-line"></i>
                Kembali ke daftar kelas
            </a>

            <h4 class="fw-bold mt-2 mb-1">Materi Pembelajaran</h4>

            <p class="text-muted mb-0">
                Kelas: <strong>{{ $kelas->name }}</strong>
                <span class="mx-1">|</span>
                {{ $kelas->code }}
            </p>
        </div>

        <button type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">
            <i class="ri-add-line me-1"></i>
            Tambah Materi
        </button>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Materi</div>
                <div class="lms-stat-value">
                    {{ $totalMaterials }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Dipublikasikan</div>
                <div class="lms-stat-value text-success">
                    {{ $publishedMaterials }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Draft</div>
                <div class="lms-stat-value text-secondary">
                    {{ $draftMaterials }}
                </div>
            </div>
        </div>

    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Pesan error --}}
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
                            <td>
                                {{ $materials->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $materi->title }}
                                </div>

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

                                    <i class="ri-youtube-line"></i>
                                    Buka Video

                                </a>

                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($materi->files_count > 0)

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

                                @else
                                <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                {{ $materi->sort_order }}
                            </td>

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

                                    {{-- Edit --}}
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

                                    {{-- Toggle publikasi --}}
                                    <form method="POST"
                                        action="{{ route('materi.toggle', [$kelas->id, $materi->id]) }}">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Ubah status publikasi">

                                            <i class="ri-toggle-line"></i>
                                        </button>
                                    </form>

                                    {{-- Hapus --}}
                                    <form method="POST"
                                        action="{{ route('materi.destroy', [$kelas->id, $materi->id]) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus materi">

                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-5">

                                <i class="ri-book-open-line fs-1 d-block mb-2"></i>

                                Belum ada materi pembelajaran.

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $materials->links() }}
            </div>

        </div>
    </div>

</div>


{{-- ===================================================== --}}
{{-- MODAL TAMBAH MATERI --}}
{{-- ===================================================== --}}

<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-scrollable">

        <div class="modal-content">

            <form method="POST"
                action="{{ route('materi.store', $kelas->id) }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="ri-add-circle-line me-1"></i>
                        Tambah Materi Pembelajaran
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">
                            Judul Materi *
                        </label>

                        <input type="text"
                            name="title"
                            class="form-control"
                            placeholder="Masukkan judul materi"
                            maxlength="200"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Deskripsi Materi
                        </label>

                        <textarea name="description"
                            class="form-control"
                            rows="3"
                            placeholder="Keterangan materi pembelajaran"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Link Video YouTube
                        </label>

                        <input type="url"
                            name="video_url"
                            class="form-control"
                            placeholder="https://www.youtube.com/watch?v=...">

                        <small class="text-muted">
                            Isi jika materi memiliki video pembelajaran.
                        </small>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold mb-0">Dokumen Pembelajaran</h6>
                            <small class="text-muted">
                                Tambahkan link file Google Drive.
                            </small>
                        </div>

                        <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="tambahFile('tambah')">

                            <i class="ri-add-line"></i>
                            Tambah Dokumen
                        </button>
                    </div>

                    <div id="fileContainerTambah"></div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Urutan Materi
                            </label>

                            <input type="number"
                                name="sort_order"
                                class="form-control"
                                value="0"
                                min="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">
                                Status Materi
                            </label>

                            <div class="form-check form-switch mt-2">
                                <input type="checkbox"
                                    name="is_published"
                                    value="1"
                                    class="form-check-input"
                                    id="publishedTambah">

                                <label class="form-check-label"
                                    for="publishedTambah">
                                    Publikasikan materi
                                </label>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>
                        Simpan Materi
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


{{-- ===================================================== --}}
{{-- MODAL EDIT MATERI --}}
{{-- ===================================================== --}}

<div class="modal fade" id="modalEdit" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-scrollable">

        <div class="modal-content">

            <form method="POST"
                id="formEdit">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title fw-bold">
                        <i class="ri-edit-line me-1"></i>
                        Edit Materi Pembelajaran
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">
                            Judul Materi *
                        </label>

                        <input type="text"
                            name="title"
                            id="editTitle"
                            class="form-control"
                            maxlength="200"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Deskripsi Materi
                        </label>

                        <textarea name="description"
                            id="editDescription"
                            class="form-control"
                            rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Link Video YouTube
                        </label>

                        <input type="url"
                            name="video_url"
                            id="editVideo"
                            class="form-control"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h6 class="fw-bold mb-0">
                                Dokumen Pembelajaran
                            </h6>

                            <small class="text-muted">
                                Dokumen lama dapat diperbarui atau diganti.
                            </small>
                        </div>

                        <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="tambahFile('edit')">

                            <i class="ri-add-line"></i>
                            Tambah Dokumen
                        </button>

                    </div>

                    <div id="fileContainerEdit"></div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Urutan Materi
                            </label>

                            <input type="number"
                                name="sort_order"
                                id="editOrder"
                                class="form-control"
                                min="0">
                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label d-block">
                                Status Materi
                            </label>

                            <div class="form-check form-switch mt-2">

                                <input type="checkbox"
                                    name="is_published"
                                    value="1"
                                    class="form-check-input"
                                    id="editPublished">

                                <label class="form-check-label"
                                    for="editPublished">
                                    Publikasikan materi
                                </label>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


{{-- ===================================================== --}}
{{-- MODAL LIHAT DOKUMEN --}}
{{-- ===================================================== --}}

<div class="modal fade" id="modalDokumen" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    <i class="ri-folder-open-line me-1"></i>
                    Dokumen Pembelajaran
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body" id="daftarDokumen">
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
    let fileIndexTambah = 0;
    let fileIndexEdit = 0;

    // Membuat input dokumen
    function tambahFile(mode, data = null) {

        let container = mode === 'tambah' ?
            document.getElementById('fileContainerTambah') :
            document.getElementById('fileContainerEdit');

        let index = mode === 'tambah' ?
            fileIndexTambah++
            :
            fileIndexEdit++;

        let title = data ? data.title : '';
        let driveUrl = data ? data.drive_url : '';
        let fileType = data ? data.file_type : '';

        let row = document.createElement('div');

        row.className = 'file-row';

        row.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="small">Dokumen ${index + 1}</strong>

                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        onclick="this.closest('.file-row').remove()">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </div>

            <div class="mb-2">
                <label class="form-label">Nama Dokumen</label>

                <input type="text"
                       name="files[${index}][title]"
                       class="form-control"
                       value="${escapeHtml(title)}"
                       placeholder="Contoh: Modul Pertemuan 1">
            </div>

            <div class="mb-2">
                <label class="form-label">Link Google Drive</label>

                <input type="url"
                       name="files[${index}][drive_url]"
                       class="form-control"
                       value="${escapeHtml(driveUrl)}"
                       placeholder="https://drive.google.com/file/d/..."
                       >
            </div>

            <div>
                <label class="form-label">Jenis File</label>

                <select name="files[${index}][file_type]"
                        class="form-select">

                    <option value="">Pilih jenis file</option>
                    <option value="pdf" ${fileType === 'pdf' ? 'selected' : ''}>PDF</option>
                    <option value="word" ${fileType === 'word' ? 'selected' : ''}>Word</option>
                    <option value="excel" ${fileType === 'excel' ? 'selected' : ''}>Excel</option>
                    <option value="powerpoint" ${fileType === 'powerpoint' ? 'selected' : ''}>PowerPoint</option>
                    <option value="other" ${fileType === 'other' ? 'selected' : ''}>Lainnya</option>

                </select>
            </div>
        `;

        container.appendChild(row);
    }


    // Escape teks untuk dimasukkan ke HTML
    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [char];
        });
    }


    // Reset modal tambah
    document.getElementById('modalTambah')
        .addEventListener('show.bs.modal', function() {

            document.getElementById('fileContainerTambah').innerHTML = '';

            fileIndexTambah = 0;

            document.getElementById('publishedTambah').checked = false;

            tambahFile('tambah');
        });


    // Edit materi
    function editMateri(button) {

        let id = button.dataset.id;

        document.getElementById('editTitle').value =
            button.dataset.title || '';

        document.getElementById('editDescription').value =
            button.dataset.description || '';

        document.getElementById('editVideo').value =
            button.dataset.video || '';

        document.getElementById('editOrder').value =
            button.dataset.order || 0;

        document.getElementById('editPublished').checked =
            button.dataset.published === '1';

        document.getElementById('formEdit').action =
            `{{ url('/teacher/kelas/'.$kelas->id.'/materi') }}/${id}`;

        let container = document.getElementById('fileContainerEdit');

        container.innerHTML = '';

        fileIndexEdit = 0;

        let files = [];

        try {
            files = JSON.parse(button.dataset.files || '[]');
        } catch (error) {
            console.error('Gagal membaca dokumen:', error);
        }

        if (files.length > 0) {
            files.forEach(function(file) {
                tambahFile('edit', file);
            });
        } else {
            tambahFile('edit');
        }

        let modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEdit')
        );

        modal.show();
    }


    // Lihat dokumen
    function lihatDokumen(button) {

        let files = [];

        try {
            files = JSON.parse(button.dataset.files || '[]');
        } catch (error) {
            console.error('Gagal membaca dokumen:', error);
        }

        let container = document.getElementById('daftarDokumen');

        container.innerHTML = '';

        if (files.length === 0) {

            container.innerHTML = `
                <div class="text-center text-muted py-4">
                    Belum ada dokumen.
                </div>
            `;

        } else {

            files.forEach(function(file, index) {

                let item = document.createElement('div');

                item.className = 'file-row';

                let title = document.createElement('div');
                title.className = 'fw-semibold mb-1';
                title.textContent = `${index + 1}. ${file.title}`;

                let type = document.createElement('small');
                type.className = 'text-muted d-block mb-2';
                type.textContent = file.file_type || 'Dokumen';

                let link = document.createElement('a');
                link.href = file.drive_url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'btn btn-sm btn-outline-primary';
                link.innerHTML = '<i class="ri-external-link-line"></i> Buka Dokumen';

                item.appendChild(title);
                item.appendChild(type);
                item.appendChild(link);

                container.appendChild(item);
            });

        }

        let modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalDokumen')
        );

        modal.show();
    }
</script>

@endpush