@extends('lms.frontend.master')

@section('mcontent')

<div class="container student-dashboard">
    <div class="row">
        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">
            <div class="student-content-card">

                <div class="achievement-header">
                    <div>
                        <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                           class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <h4 class="student-page-title mt-3">
                            Prestasi
                        </h4>

                        <p class="student-page-subtitle">
                            Dokumentasikan pencapaian akademik dan nonakademik
                            untuk memperkuat profil profesional Anda.
                        </p>
                    </div>

                    <button type="button"
                            class="btn-add-achievement"
                            onclick="openAchievementModal()">
                        <i class="fas fa-plus"></i> Tambah Prestasi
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

                <div class="achievement-list">

                    @forelse($achievements as $achievement)

                        <div class="achievement-item">

                            <div class="achievement-icon">
                                <i class="fas fa-trophy"></i>
                            </div>

                            <div class="achievement-info">

                                <div class="achievement-title-row">
                                    <h6>{{ $achievement->achievement_name }}</h6>

                                    @if($achievement->is_visible)
                                        <span class="visibility-badge visible">
                                            <i class="fas fa-eye"></i> Publik
                                        </span>
                                    @else
                                        <span class="visibility-badge hidden">
                                            <i class="fas fa-eye-slash"></i> Privat
                                        </span>
                                    @endif
                                </div>

                                <div class="achievement-organizer">
                                    {{ $achievement->organizer ?: 'Penyelenggara tidak dicantumkan' }}
                                </div>

                                <div class="achievement-meta">

                                    @if($achievement->achievement_date)
                                        <span>
                                            <i class="far fa-calendar-alt"></i>
                                            {{ $achievement->achievement_date->format('d M Y') }}
                                        </span>
                                    @endif

                                    @if($achievement->level)
                                        <span>
                                            <i class="fas fa-medal"></i>
                                            {{ $achievement->level }}
                                        </span>
                                    @endif

                                </div>

                                @if($achievement->description)
                                    <p class="achievement-description">
                                        {{ $achievement->description }}
                                    </p>
                                @endif

                                @if($achievement->file_path)
                                    <a href="{{ asset('storage/'.$achievement->file_path) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="achievement-file">
                                        <i class="fas fa-file-alt"></i>
                                        Lihat Bukti Prestasi
                                    </a>
                                @endif

                                <div class="achievement-actions">

                                    <button type="button"
                                            class="btn-edit"
                                            data-achievement="{{ json_encode($achievement) }}"
                                            onclick="editAchievement(JSON.parse(this.dataset.achievement))">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ route('lms.mahasiswa.landing-page.achievement.delete', $achievement->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus prestasi ini?')">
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

                        <div class="empty-achievement">
                            <div class="empty-icon">
                                <i class="fas fa-trophy"></i>
                            </div>

                            <h6>Belum Ada Prestasi</h6>

                            <p>
                                Tambahkan pencapaian akademik, kompetisi,
                                penghargaan, atau prestasi lainnya.
                            </p>

                            <button type="button"
                                    class="btn-add-achievement"
                                    onclick="openAchievementModal()">
                                <i class="fas fa-plus"></i>
                                Tambah Prestasi Pertama
                            </button>
                        </div>

                    @endforelse

                </div>

            </div>
        </div>
    </div>
</div>


{{-- MODAL PRESTASI --}}
<div class="achievement-modal-overlay" id="achievementModal">

    <div class="achievement-modal">

        <div class="achievement-modal-header">
            <div>
                <h5 id="achievementModalTitle">Tambah Prestasi</h5>
                <p>Lengkapi informasi pencapaian Anda.</p>
            </div>

            <button type="button"
                    class="modal-close"
                    onclick="closeAchievementModal()">
                &times;
            </button>
        </div>

        <form id="achievementForm"
              action="{{ route('lms.mahasiswa.landing-page.achievement.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div id="achievementMethod"></div>

            <div class="form-group">
                <label>Nama Prestasi <span class="text-danger">*</span></label>
                <input type="text"
                       name="achievement_name"
                       id="achievement_name"
                       class="form-control"
                       placeholder="Contoh: Juara 1 Lomba Inovasi Teknologi"
                       required>
            </div>

            <div class="form-group">
                <label>Penyelenggara</label>
                <input type="text"
                       name="organizer"
                       id="organizer"
                       class="form-control"
                       placeholder="Nama penyelenggara">
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Prestasi</label>
                        <input type="date"
                               name="achievement_date"
                               id="achievement_date"
                               class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tingkat Prestasi</label>
                        <select name="level"
                                id="level"
                                class="form-control">
                            <option value="">Pilih tingkat</option>
                            <option value="Kampus">Kampus</option>
                            <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="form-group">
                <label>Deskripsi Prestasi</label>
                <textarea name="description"
                          id="achievement_description"
                          class="form-control"
                          rows="3"
                          placeholder="Ceritakan pencapaian atau kontribusi Anda"></textarea>
            </div>

            <div class="form-group">
                <label>Upload Bukti Prestasi</label>
                <input type="file"
                       name="file"
                       id="achievement_file"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png">

                <small class="form-text text-muted">
                    Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    Kosongkan jika tidak ingin mengganti file lama.
                </small>
            </div>

            <div class="achievement-visibility">
                <div>
                    <strong>Tampilkan pada profil publik</strong>
                    <small>Jika dinonaktifkan, prestasi hanya terlihat oleh Anda.</small>
                </div>

                <label class="switch">
                    <input type="checkbox"
                           name="is_visible"
                           id="achievement_is_visible"
                           value="1"
                           checked>
                    <span class="switch-slider"></span>
                </label>
            </div>

            <div class="achievement-modal-footer">
                <button type="button"
                        class="btn-cancel"
                        onclick="closeAchievementModal()">
                    Batal
                </button>

                <button type="submit" class="btn-save-achievement">
                    <i class="fas fa-save"></i> Simpan Prestasi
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
.achievement-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}

.btn-add-achievement {
    border: none;
    border-radius: 7px;
    background: #4055b5;
    color: #fff;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.btn-add-achievement:hover {
    background: #30449e;
    color: #fff;
}

.achievement-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.achievement-item {
    display: flex;
    gap: 15px;
    padding: 18px;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    background: #fff;
}

.achievement-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff6e5;
    color: #d49a25;
    border-radius: 10px;
    font-size: 18px;
}

.achievement-info {
    flex: 1;
    min-width: 0;
}

.achievement-title-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.achievement-title-row h6 {
    font-size: 14px;
    font-weight: 700;
    color: #263248;
    margin: 2px 0 5px;
}

.achievement-organizer {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 9px;
}

.achievement-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 11px;
    color: #8490a3;
}

.achievement-meta i {
    margin-right: 4px;
}

.achievement-description {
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

.achievement-file {
    display: inline-block;
    margin-top: 10px;
    font-size: 11px;
    color: #4055b5;
    text-decoration: none;
}

.achievement-file:hover {
    text-decoration: underline;
}

.achievement-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 13px;
    padding-top: 12px;
    border-top: 1px solid #f0f1f5;
}

.achievement-actions form {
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

.empty-achievement {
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
    background: #fff6e5;
    color: #d49a25;
    font-size: 25px;
}

.empty-achievement h6 {
    font-size: 14px;
    font-weight: 700;
    color: #263248;
}

.empty-achievement p {
    max-width: 380px;
    margin: 8px auto 18px;
    color: #8490a3;
    font-size: 12px;
    line-height: 1.7;
}

/* Modal */

.achievement-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(20, 30, 50, .55);
    padding: 25px 15px;
    overflow-y: auto;
}

.achievement-modal-overlay.active {
    display: flex;
    align-items: flex-start;
    justify-content: center;
}

.achievement-modal {
    width: 100%;
    max-width: 620px;
    background: #fff;
    border-radius: 12px;
    margin: auto;
    box-shadow: 0 15px 50px rgba(0,0,0,.15);
}

.achievement-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 23px;
    border-bottom: 1px solid #edf0f5;
}

.achievement-modal-header h5 {
    font-size: 16px;
    font-weight: 700;
    color: #263248;
    margin: 0 0 5px;
}

.achievement-modal-header p {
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

.achievement-modal form {
    padding: 20px 23px;
}

.achievement-modal .form-group {
    margin-bottom: 15px;
}

.achievement-modal label:not(.switch) {
    display: block;
    color: #465268;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 6px;
}

.achievement-modal .form-control {
    height: 40px;
    border: 1px solid #e3e7ef;
    border-radius: 7px;
    font-size: 12px;
    color: #263248;
}

.achievement-modal textarea.form-control {
    height: auto;
}

.achievement-modal .form-control:focus {
    border-color: #4055b5;
    box-shadow: 0 0 0 2px rgba(64,85,181,.08);
}

.achievement-modal input[type="file"].form-control {
    height: auto;
    padding: 9px;
}

.achievement-modal .form-text {
    font-size: 10px;
}

.achievement-visibility {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 13px;
    border-radius: 8px;
    background: #f7f8fc;
}

.achievement-visibility strong {
    display: block;
    font-size: 12px;
    color: #364258;
}

.achievement-visibility small {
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

.switch input:checked + .switch-slider {
    background: #4055b5;
}

.switch input:checked + .switch-slider:before {
    transform: translateX(18px);
}

.achievement-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-cancel,
.btn-save-achievement {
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

.btn-save-achievement {
    background: #4055b5;
    color: #fff;
}

@media(max-width: 767px) {
    .achievement-header {
        flex-direction: column;
    }

    .achievement-item {
        padding: 13px;
        gap: 10px;
    }

    .achievement-title-row {
        flex-direction: column;
        gap: 5px;
    }

    .achievement-meta {
        flex-direction: column;
        gap: 5px;
    }

    .achievement-modal form {
        padding: 17px;
    }
}
</style>


<script>
function openAchievementModal() {
    document.getElementById('achievementForm').reset();

    document.getElementById('achievementForm').action =
        "{{ route('lms.mahasiswa.landing-page.achievement.store') }}";

    document.getElementById('achievementMethod').innerHTML = '';

    document.getElementById('achievementModalTitle').innerText =
        'Tambah Prestasi';

    document.getElementById('achievement_is_visible').checked = true;

    document.getElementById('achievementModal').classList.add('active');
}

function closeAchievementModal() {
    document.getElementById('achievementModal').classList.remove('active');
}

function editAchievement(data) {
    document.getElementById('achievementForm').reset();

    document.getElementById('achievementForm').action =
        "{{ url('lms/mahasiswa/landing-page/prestasi') }}/" + data.id;

    document.getElementById('achievementMethod').innerHTML =
        '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('achievementModalTitle').innerText =
        'Edit Prestasi';

    document.getElementById('achievement_name').value =
        data.achievement_name || '';

    document.getElementById('organizer').value =
        data.organizer || '';

    document.getElementById('achievement_date').value =
        data.achievement_date ? data.achievement_date.substring(0, 10) : '';

    document.getElementById('level').value =
        data.level || '';

    document.getElementById('achievement_description').value =
        data.description || '';

    document.getElementById('achievement_is_visible').checked =
        Boolean(data.is_visible);

    document.getElementById('achievementModal').classList.add('active');
}

document.getElementById('achievementModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAchievementModal();
    }
});
</script>

@endsection
