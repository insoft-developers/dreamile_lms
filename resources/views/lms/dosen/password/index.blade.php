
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

    .profile-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 25px;
        max-width: 850px;
    }

    .profile-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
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

    .input-group .btn {
        border-color: #e2e8f0;
        color: #64748b;
    }

    .input-group .btn:hover {
        background: #f8faff;
        color: #4055b5;
    }

    .profile-info {
        background: #f8faff;
        border: 1px solid #e8edff;
        border-radius: 10px;
        padding: 14px 16px;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 25px;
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
    }
</style>

<div class="lms-content">

    {{-- Header --}}
    <div class="profile-header">
        <h3>Ubah Password</h3>
        <p>Kelola keamanan akun dan perbarui password Anda.</p>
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

                <div class="profile-info">
                    <i class="ri-information-line me-1"></i>
                    Demi keamanan akun, masukkan password lama Anda
                    sebelum membuat password baru. Gunakan minimal
                    8 karakter untuk password baru.
                </div>

                <h6 class="profile-section-title">
                    <i class="ri-lock-password-line me-2"></i>
                    Informasi Password
                </h6>

                <form action="{{ route('teacher.password.update') }}"
                    method="POST">
                    @csrf

                    <div class="row g-3">

                        {{-- Password Lama --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Password Lama *
                            </label>

                            <div class="input-group">
                                <input type="password"
                                    name="current_password"
                                    id="current_password"
                                    class="form-control"
                                    placeholder="Masukkan password lama"
                                    required>

                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('current_password', this)">
                                    <i class="ri-eye-line"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Password Baru --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Password Baru *
                            </label>

                            <div class="input-group">
                                <input type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Minimal 8 karakter"
                                    required>

                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('password', this)">
                                    <i class="ri-eye-line"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Konfirmasi Password Baru *
                            </label>

                            <div class="input-group">
                                <input type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                    required>

                                <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('password_confirmation', this)">
                                    <i class="ri-eye-line"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-save-profile">
                            <i class="ri-save-line me-1"></i>
                            Simpan Password
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('ri-eye-line');
            icon.classList.add('ri-eye-off-line');
        } else {
            input.type = 'password';
            icon.classList.remove('ri-eye-off-line');
            icon.classList.add('ri-eye-line');
        }
    }
</script>

@endsection
