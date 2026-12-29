@extends('crm.master')

@section('content')

@php
$photo = $teacher->photo_profile
? asset('storage/' . $teacher->photo_profile)
: null;
@endphp

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 25px;
        height: 100%;
    }

    .profile-header {
        margin-bottom: 25px;
    }

    .profile-header h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .profile-header p {
        color: #64748b;
        margin-bottom: 0;
    }

    .profile-photo-wrapper {
        text-align: center;
        margin-bottom: 25px;
    }

    .profile-photo {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #eef2ff;
        background: #f1f5f9;
    }

    .profile-photo-placeholder {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: #eef2ff;
        color: #4055b5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        margin: auto;
        border: 4px solid #e0e7ff;
    }

    .profile-photo-label {
        display: block;
        margin-top: 12px;
        font-size: 13px;
        color: #64748b;
    }

    .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #334155;
        margin-bottom: 7px;
    }

    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #4055b5;
        box-shadow: 0 0 0 3px rgba(64, 85, 181, .10);
    }

    .form-control[readonly] {
        background: #f8fafc;
        color: #64748b;
    }

    .profile-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .btn-save-profile {
        background: #4055b5;
        border-color: #4055b5;
        color: #fff;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-save-profile:hover {
        background: #33469d;
        border-color: #33469d;
        color: #fff;
    }

    .profile-info {
        background: #f8faff;
        border: 1px solid #e8edff;
        border-radius: 10px;
        padding: 14px 16px;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 22px;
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

        .profile-card {
            padding: 18px;
        }

        .profile-photo,
        .profile-photo-placeholder {
            width: 110px;
            height: 110px;
        }
    }
</style>

<div class="lms-content">

    {{-- Header --}}
    <div class="profile-header">
        <h3>Profil Saya</h3>
        <p>Kelola informasi pribadi dan profil akademik Anda.</p>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-checkbox-circle-line me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Alert error --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang Anda masukkan.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="row">
        <div class="col-12">

            <div class="profile-card">

                <form action="{{ route('teacher.profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    {{-- Foto Profil --}}
                    <div class="profile-photo-wrapper">

                        @if($photo)
                        <img src="{{ $photo }}"
                            id="photoPreview"
                            class="profile-photo"
                            alt="Foto Profil Dosen">
                        @else
                        <div id="photoPlaceholder"
                            class="profile-photo-placeholder">
                            <i class="ri-user-line"></i>
                        </div>

                        <img src=""
                            id="photoPreview"
                            class="profile-photo d-none"
                            alt="Preview Foto Profil">
                        @endif

                        <label class="profile-photo-label">
                            Foto Profil Dosen
                        </label>

                        <div class="mt-3">
                            <input type="file"
                                name="photo_profile"
                                id="photoInput"
                                class="form-control"
                                accept=".jpg,.jpeg,.png"
                                style="max-width: 350px; margin: auto;">
                        </div>

                        <small class="text-muted d-block mt-2">
                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                        </small>

                    </div>

                    <div class="profile-info">
                        <i class="ri-information-line me-1"></i>
                        Pastikan informasi profil Anda selalu diperbarui agar
                        mahasiswa dan pihak kampus dapat mengenali identitas Anda.
                    </div>

                    {{-- Informasi Pribadi --}}
                    <h6 class="profile-section-title">
                        <i class="ri-user-settings-line me-2"></i>
                        Informasi Pribadi
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $teacher->name) }}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email"
                                class="form-control"
                                value="{{ $teacher->email }}"
                                readonly>
                            <small class="text-muted">
                                Email tidak dapat diubah melalui halaman ini.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Induk Pegawai (NIP)</label>
                            <input type="text"
                                name="nip"
                                class="form-control"
                                value="{{ old('nip', $teacher->nip) }}"
                                placeholder="Masukkan NIP">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                name="phone_number"
                                class="form-control"
                                value="{{ old('phone_number', $teacher->phone_number) }}"
                                placeholder="Masukkan nomor telepon">
                        </div>

                    </div>

                    {{-- Informasi Akademik --}}
                    <h6 class="profile-section-title mt-4">
                        <i class="ri-graduation-cap-line me-2"></i>
                        Informasi Akademik
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Bidang Keahlian</label>
                            <input type="text"
                                name="specialization"
                                class="form-control"
                                value="{{ old('specialization', $teacher->specialization) }}"
                                placeholder="Contoh: Teknologi Informasi">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <input type="text"
                                name="education"
                                class="form-control"
                                value="{{ old('education', $teacher->education) }}"
                                placeholder="Contoh: S2 Teknik Informatika">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Biografi / Tentang Saya</label>
                            <textarea name="bio"
                                class="form-control"
                                rows="5"
                                placeholder="Tuliskan informasi singkat mengenai diri dan pengalaman akademik Anda...">{{ old('bio', $teacher->bio) }}</textarea>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-save-profile">
                            <i class="ri-save-line me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const photoInput = document.getElementById('photoInput');
        const photoPreview = document.getElementById('photoPreview');
        const photoPlaceholder = document.getElementById('photoPlaceholder');

        if (photoInput) {
            photoInput.addEventListener('change', function(event) {

                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                if (!['image/jpeg', 'image/png'].includes(file.type)) {
                    alert('Format foto harus JPG, JPEG, atau PNG.');
                    photoInput.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB.');
                    photoInput.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.classList.remove('d-none');

                    if (photoPlaceholder) {
                        photoPlaceholder.classList.add('d-none');
                    }
                };

                reader.readAsDataURL(file);
            });
        }

    });
</script>

@endsection