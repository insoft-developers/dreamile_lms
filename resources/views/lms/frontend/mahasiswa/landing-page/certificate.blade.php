@extends('lms.frontend.master')

@section('mcontent')

<div class="container student-dashboard">
    <div class="row">
        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">
            <div class="student-content-card">

                <div class="certificate-header">
                    <div>
                        <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                            class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <h4 class="student-page-title mt-3">
                            Sertifikasi
                        </h4>

                        <p class="student-page-subtitle">
                            Kelola sertifikat, pelatihan, dan bukti kompetensi
                            yang ingin ditampilkan pada profil profesional Anda.
                        </p>
                    </div>

                    <button type="button"
                        class="btn-add-certificate"
                        onclick="openCertificateModal()">
                        <i class="fas fa-plus"></i> Tambah Sertifikat
                    </button>
                </div>

                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="certificate-list">

                    @forelse($certificates as $certificate)

                    <div class="certificate-item">

                        <div class="certificate-icon">
                            <i class="fas fa-certificate"></i>
                        </div>

                        <div class="certificate-info">

                            <div class="certificate-title-row">
                                <h6>{{ $certificate->certificate_name }}</h6>

                                @if($certificate->is_visible)
                                <span class="visibility-badge visible">
                                    <i class="fas fa-eye"></i> Publik
                                </span>
                                @else
                                <span class="visibility-badge hidden">
                                    <i class="fas fa-eye-slash"></i> Privat
                                </span>
                                @endif
                            </div>

                            <div class="certificate-issuer">
                                {{ $certificate->issuer ?: 'Penerbit tidak dicantumkan' }}
                            </div>

                            <div class="certificate-meta">
                                @if($certificate->issue_date)
                                <span>
                                    <i class="far fa-calendar-alt"></i>
                                    Terbit:
                                    {{ $certificate->issue_date->format('d M Y') }}
                                </span>
                                @endif

                                @if($certificate->expiry_date)
                                <span>
                                    <i class="far fa-calendar-check"></i>
                                    Kedaluwarsa:
                                    {{ $certificate->expiry_date->format('d M Y') }}
                                </span>
                                @endif
                            </div>

                            @if($certificate->credential_number)
                            <div class="certificate-number">
                                No. Sertifikat:
                                {{ $certificate->credential_number }}
                            </div>
                            @endif

                            @if($certificate->description)
                            <p class="certificate-description">
                                {{ $certificate->description }}
                            </p>
                            @endif

                            @if($certificate->credential_url)
                            <a href="{{ $certificate->credential_url }}"
                                target="_blank"
                                rel="noopener"
                                class="certificate-link">
                                <i class="fas fa-external-link-alt"></i>
                                Lihat Verifikasi
                            </a>
                            @endif

                            @if($certificate->file_path)
                            <a href="{{ asset('storage/'.$certificate->file_path) }}"
                                target="_blank"
                                class="certificate-link ml-2">
                                <i class="fas fa-file-alt"></i>
                                Lihat Dokumen
                            </a>
                            @endif

                            <div class="certificate-actions">

                                <button type="button"
                                    class="btn-edit"
                                    data-certificate="{{ json_encode($certificate) }}"
                                    onclick="editCertificate(JSON.parse(this.dataset.certificate))">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="{{ route('lms.mahasiswa.landing-page.certificate.delete', $certificate->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                    @empty

                    <div class="empty-certificate">
                        <div class="empty-icon">
                            <i class="fas fa-award"></i>
                        </div>

                        <h6>Belum Ada Sertifikat</h6>

                        <p>
                            Tambahkan sertifikat atau pelatihan yang pernah
                            Anda ikuti untuk memperkuat profil profesional.
                        </p>

                        <button type="button"
                            class="btn-add-certificate"
                            onclick="openCertificateModal()">
                            <i class="fas fa-plus"></i>
                            Tambah Sertifikat Pertama
                        </button>
                    </div>

                    @endforelse

                </div>
            </div>
        </div>
    </div>
</div>


{{-- MODAL SERTIFIKAT --}}
<div class="certificate-modal-overlay" id="certificateModal">

    <div class="certificate-modal">

        <div class="certificate-modal-header">
            <div>
                <h5 id="certificateModalTitle">Tambah Sertifikat</h5>
                <p>Lengkapi informasi sertifikat Anda.</p>
            </div>

            <button type="button"
                class="modal-close"
                onclick="closeCertificateModal()">
                &times;
            </button>
        </div>

        <form id="certificateForm"
            action="{{ route('lms.mahasiswa.landing-page.certificate.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div id="certificateMethod"></div>

            <div class="form-group">
                <label>Nama Sertifikat <span class="text-danger">*</span></label>
                <input type="text"
                    name="certificate_name"
                    id="certificate_name"
                    class="form-control"
                    placeholder="Contoh: Sertifikat Kompetensi Digital Marketing"
                    required>
            </div>

            <div class="form-group">
                <label>Penerbit / Lembaga</label>
                <input type="text"
                    name="issuer"
                    id="issuer"
                    class="form-control"
                    placeholder="Nama lembaga penerbit">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Terbit</label>
                        <input type="date"
                            name="issue_date"
                            id="issue_date"
                            class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Kedaluwarsa</label>
                        <input type="date"
                            name="expiry_date"
                            id="expiry_date"
                            class="form-control">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Nomor Sertifikat</label>
                <input type="text"
                    name="credential_number"
                    id="credential_number"
                    class="form-control"
                    placeholder="Nomor sertifikat">
            </div>

            <div class="form-group">
                <label>Link Verifikasi Sertifikat</label>
                <input type="url"
                    name="credential_url"
                    id="credential_url"
                    class="form-control"
                    placeholder="https://">
            </div>

            <div class="form-group">
                <label>Upload Dokumen Sertifikat</label>
                <input type="file"
                    name="file"
                    id="certificate_file"
                    class="form-control"
                    accept=".pdf,.jpg,.jpeg,.png">

                <small class="form-text text-muted">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    Kosongkan jika tidak ingin mengganti dokumen lama.
                </small>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description"
                    id="description"
                    class="form-control"
                    rows="3"
                    placeholder="Informasi tambahan mengenai sertifikat"></textarea>
            </div>

            <div class="certificate-visibility">
                <div>
                    <strong>Tampilkan pada profil publik</strong>
                    <small>Jika dinonaktifkan, sertifikat hanya terlihat oleh Anda.</small>
                </div>

                <label class="switch">
                    <input type="checkbox"
                        name="is_visible"
                        id="is_visible"
                        value="1"
                        checked>
                    <span class="switch-slider"></span>
                </label>
            </div>

            <div class="certificate-modal-footer">
                <button type="button"
                    class="btn-cancel"
                    onclick="closeCertificateModal()">
                    Batal
                </button>

                <button type="submit" class="btn-save-certificate">
                    <i class="fas fa-save"></i> Simpan Sertifikat
                </button>
            </div>

        </form>

    </div>
</div>


<style>
     .student-dashboard {
        margin-top: 165px;
        margin-bottom: 20px;
    }
    .certificate-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #e5e9f1;
        border-radius: 7px;
        color: #596579;
        font-size: 12px;
        text-decoration: none !important;
        background: #fff;
    }

    .btn-back:hover {
        background: #f5f6fa;
        color: #4055b5;
    }

    .btn-add-certificate {
        border: none;
        border-radius: 7px;
        background: #4055b5;
        color: #fff;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-add-certificate:hover {
        background: #30449e;
        color: #fff;
    }

    .certificate-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .certificate-item {
        display: flex;
        gap: 15px;
        padding: 18px;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        background: #fff;
    }

    .certificate-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef1ff;
        color: #4055b5;
        border-radius: 10px;
        font-size: 18px;
    }

    .certificate-info {
        flex: 1;
        min-width: 0;
    }

    .certificate-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .certificate-title-row h6 {
        font-size: 14px;
        font-weight: 700;
        color: #263248;
        margin: 2px 0 5px;
    }

    .certificate-issuer {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 9px;
    }

    .certificate-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 11px;
        color: #8490a3;
    }

    .certificate-meta i {
        margin-right: 4px;
    }

    .certificate-number {
        font-size: 11px;
        color: #64748b;
        margin-top: 8px;
    }

    .certificate-description {
        font-size: 12px;
        color: #64748b;
        line-height: 1.7;
        margin: 10px 0 0;
    }

    .visibility-badge {
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 10px;
        white-space: nowrap;
    }

    .visibility-badge.visible {
        background: #e9f8ef;
        color: #21834a;
    }

    .visibility-badge.hidden {
        background: #f1f2f5;
        color: #7b8493;
    }

    .certificate-link {
        display: inline-block;
        margin-top: 10px;
        font-size: 11px;
        color: #4055b5;
        text-decoration: none;
    }

    .certificate-link:hover {
        text-decoration: underline;
    }

    .certificate-actions {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 13px;
        padding-top: 12px;
        border-top: 1px solid #f0f1f5;
    }

    .certificate-actions form {
        margin: 0;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        background: transparent;
        padding: 0;
        font-size: 11px;
        cursor: pointer;
    }

    .btn-edit {
        color: #4055b5;
    }

    .btn-delete {
        color: #dc5252;
    }

    .empty-certificate {
        text-align: center;
        padding: 55px 20px;
        border: 1px dashed #dce1eb;
        border-radius: 10px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #eef1ff;
        color: #4055b5;
        font-size: 25px;
    }

    .empty-certificate h6 {
        font-size: 14px;
        font-weight: 700;
        color: #263248;
    }

    .empty-certificate p {
        max-width: 380px;
        margin: 8px auto 18px;
        color: #8490a3;
        font-size: 12px;
        line-height: 1.7;
    }

    /* Modal */

    .certificate-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(20, 30, 50, .55);
        padding: 25px 15px;
        overflow-y: auto;
    }

    .certificate-modal-overlay.active {
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .certificate-modal {
        width: 100%;
        max-width: 620px;
        background: #fff;
        border-radius: 12px;
        margin: auto;
        box-shadow: 0 15px 50px rgba(0, 0, 0, .15);
    }

    .certificate-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .certificate-modal-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #263248;
        margin: 0 0 5px;
    }

    .certificate-modal-header p {
        font-size: 11px;
        color: #8490a3;
        margin: 0;
    }

    .modal-close {
        border: none;
        background: transparent;
        color: #8490a3;
        font-size: 25px;
        line-height: 1;
    }

    .certificate-modal form {
        padding: 20px 23px;
    }

    .certificate-modal .form-group {
        margin-bottom: 15px;
    }

    .certificate-modal label:not(.switch) {
        display: block;
        color: #465268;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .certificate-modal .form-control {
        height: 40px;
        border: 1px solid #e3e7ef;
        border-radius: 7px;
        font-size: 12px;
        color: #263248;
    }

    .certificate-modal textarea.form-control {
        height: auto;
    }

    .certificate-modal .form-control:focus {
        border-color: #4055b5;
        box-shadow: 0 0 0 2px rgba(64, 85, 181, .08);
    }

    .certificate-modal input[type="file"].form-control {
        height: auto;
        padding: 9px;
    }

    .certificate-modal .form-text {
        font-size: 10px;
    }

    .certificate-visibility {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border-radius: 8px;
        background: #f7f8fc;
    }

    .certificate-visibility strong {
        display: block;
        font-size: 12px;
        color: #364258;
    }

    .certificate-visibility small {
        display: block;
        margin-top: 3px;
        font-size: 10px;
        color: #8490a3;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 39px;
        height: 21px;
        margin: 0;
        flex-shrink: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .switch-slider {
        position: absolute;
        inset: 0;
        cursor: pointer;
        background: #cbd1dc;
        border-radius: 20px;
        transition: .2s;
    }

    .switch-slider:before {
        content: "";
        position: absolute;
        width: 15px;
        height: 15px;
        left: 3px;
        bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s;
    }

    .switch input:checked+.switch-slider {
        background: #4055b5;
    }

    .switch input:checked+.switch-slider:before {
        transform: translateX(18px);
    }

    .certificate-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-cancel,
    .btn-save-certificate {
        border: none;
        border-radius: 7px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-cancel {
        background: #f1f3f7;
        color: #64748b;
    }

    .btn-save-certificate {
        background: #4055b5;
        color: #fff;
    }

    @media(max-width: 767px) {
        .certificate-header {
            flex-direction: column;
        }

        .certificate-item {
            padding: 13px;
            gap: 10px;
        }

        .certificate-title-row {
            flex-direction: column;
            gap: 5px;
        }

        .certificate-meta {
            flex-direction: column;
            gap: 5px;
        }

        .certificate-modal form {
            padding: 17px;
        }
    }
</style>


<script>
    function openCertificateModal() {
        document.getElementById('certificateForm').reset();

        document.getElementById('certificateForm').action =
            "{{ route('lms.mahasiswa.landing-page.certificate.store') }}";

        document.getElementById('certificateMethod').innerHTML = '';

        document.getElementById('certificateModalTitle').innerText =
            'Tambah Sertifikat';

        document.getElementById('is_visible').checked = true;

        document.getElementById('certificateModal').classList.add('active');
    }

    function closeCertificateModal() {
        document.getElementById('certificateModal').classList.remove('active');
    }

    function editCertificate(data) {
        document.getElementById('certificateForm').reset();

        document.getElementById('certificateForm').action =
            "{{ url('lms/mahasiswa/landing-page/sertifikasi') }}/" + data.id;

        document.getElementById('certificateMethod').innerHTML =
            '<input type="hidden" name="_method" value="PUT">';

        document.getElementById('certificateModalTitle').innerText =
            'Edit Sertifikat';

        document.getElementById('certificate_name').value =
            data.certificate_name || '';

        document.getElementById('issuer').value =
            data.issuer || '';

        document.getElementById('issue_date').value =
            data.issue_date || '';

        document.getElementById('expiry_date').value =
            data.expiry_date || '';

        document.getElementById('credential_number').value =
            data.credential_number || '';

        document.getElementById('credential_url').value =
            data.credential_url || '';

        document.getElementById('description').value =
            data.description || '';

        document.getElementById('is_visible').checked =
            Boolean(data.is_visible);

        document.getElementById('certificateModal').classList.add('active');
    }

    document.getElementById('certificateModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCertificateModal();
        }
    });
</script>

@endsection