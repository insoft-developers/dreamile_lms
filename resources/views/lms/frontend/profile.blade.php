@extends('lms.frontend.master')

@section('mcontent')

@php
    $customer = $isGeneralAccount ? null : $student->customer;

    $profileName = $isGeneralAccount
        ? ($student->name ?? 'Pengguna')
        : ($customer->fullname ?? 'Mahasiswa');

    $profilePhoto = $isGeneralAccount
        ? $student->photo_profile
        : $customer->photo;

    $photo = $profilePhoto
        ? asset('storage/' . $profilePhoto)
        : null;

    $phoneNumber = $isGeneralAccount
        ? $student->phone_number
        : $customer->phone_number;

    $fullAddress = $isGeneralAccount
        ? $student->full_address
        : $customer->full_address;
@endphp

<style>
    .profile-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h3 {
        color: #263248;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .profile-heading p {
        color: #8490a3;
        font-size: 14px;
        margin: 0;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        overflow: hidden;
        background: #eef1ff;
        border: 4px solid #f3f4ff;
        margin-bottom: 12px;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: 700;
        color: #4055b5;
    }

    .profile-photo-section {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 22px;
        background: #f8f9fd;
        border-radius: 12px;
        margin-bottom: 28px;
    }

    .profile-form label {
        color: #455168;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-form .form-control {
        min-height: 45px;
        border: 1px solid #e5e9f0;
        border-radius: 9px;
        font-size: 14px;
        box-shadow: none;
    }

    .profile-form .form-control:focus {
        border-color: #4055b5;
    }

    .profile-form .form-control:disabled {
        background: #f5f6f9;
        color: #8490a3;
    }

    .profile-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .profile-submit {
        background: #4055b5;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 25px;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-submit:hover {
        background: #33469e;
        color: #fff;
    }

    .profile-help {
        color: #929bad;
        font-size: 12px;
        margin-top: 6px;
    }

    @media(max-width: 576px) {
        .profile-card {
            padding: 18px;
        }

        .profile-photo-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="student-dashboard profile-page">
    <div class="container">
        <div class="row">

            {{-- SIDEBAR --}}
            @include('lms.frontend.partials.sidebar')

            {{-- CONTENT --}}
            <div class="col-lg-9">

                <div class="profile-card">

                    <div class="profile-heading">
                        <h3>Profil Saya</h3>
                        <p>Kelola informasi pribadi dan foto profil Anda.</p>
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

                    <form
                        action="{{ route('lms.mahasiswa.profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="profile-form">

                        @csrf
                        @method('PUT')

                        {{-- FOTO PROFIL --}}
                        <div class="profile-photo-section">

                            <div>
                                <div class="profile-avatar">

                                    @if($photo)
                                        <img
                                            src="{{ $photo }}"
                                            alt="Foto Profil"
                                            id="profilePreview">
                                    @else
                                        <div
                                            class="profile-avatar-placeholder"
                                            id="profileInitial">
                                            {{ strtoupper(substr($profileName, 0, 1)) }}
                                        </div>

                                        <img
                                            src=""
                                            id="profilePreview"
                                            alt="Foto Profil"
                                            style="display:none;">
                                    @endif

                                </div>
                            </div>

                            <div>
                                <h5 style="font-weight:700;color:#263248;">
                                    Foto Profil
                                </h5>

                                <p class="profile-help">
                                    Gunakan foto JPG, PNG, atau WEBP. Maksimal 2 MB.
                                </p>

                                <input
                                    type="file"
                                    name="photo"
                                    id="photoInput"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    style="max-width:300px;">
                            </div>

                        </div>

                        {{-- IDENTITAS --}}
                        <h5 class="profile-section-title">
                            {{ $isGeneralAccount ? 'Informasi Pengguna' : 'Informasi Mahasiswa' }}
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Nama Lengkap</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $profileName }}"
                                    disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email Akun</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    value="{{ $student->email }}"
                                    disabled>
                            </div>

                            @if(!$isGeneralAccount)

                                <div class="col-md-6 mb-3">
                                    <label>Program Studi</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $customer->major ?? '-' }}"
                                        disabled>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Kelas</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $customer->class ?? '-' }}"
                                        disabled>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Asal Sekolah</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $customer->school_from ?? '-' }}"
                                        disabled>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Jenis Kelamin</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $customer->gender ?? '-' }}"
                                        disabled>
                                </div>

                            @endif

                        </div>

                        {{-- KONTAK --}}
                        <h5 class="profile-section-title mt-4">
                            Informasi Kontak
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Nomor Telepon</label>
                                <input
                                    type="text"
                                    name="phone_number"
                                    class="form-control"
                                    value="{{ old('phone_number', $phoneNumber) }}"
                                    placeholder="Masukkan nomor telepon">
                            </div>

                            <div class="col-md-12 mb-4">
                                <label>Alamat Lengkap</label>
                                <textarea
                                    name="full_address"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Masukkan alamat lengkap">{{ old('full_address', $fullAddress) }}</textarea>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="profile-submit">
                                <i class="ri-save-line mr-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (!file) return;

        const preview = document.getElementById('profilePreview');
        const initial = document.getElementById('profileInitial');

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

        if (initial) {
            initial.style.display = 'none';
        }
    });
</script>

@endsection
