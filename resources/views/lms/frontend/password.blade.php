@extends('lms.frontend.master')

@section('mcontent')

<style>
    .password-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .password-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
        max-width: 850px;
    }

    .password-heading {
        margin-bottom: 25px;
    }

    .password-heading h3 {
        color: #263248;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .password-heading p {
        color: #8490a3;
        font-size: 14px;
        margin: 0;
    }

    .password-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .password-form label {
        color: #455168;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .password-form .form-control {
        min-height: 45px;
        border: 1px solid #e5e9f0;
        border-radius: 9px;
        font-size: 14px;
        box-shadow: none;
    }

    .password-form .form-control:focus {
        border-color: #4055b5;
    }

    .password-submit {
        background: #4055b5;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 25px;
        font-size: 14px;
        font-weight: 600;
    }

    .password-submit:hover {
        background: #33469e;
        color: #fff;
    }

    .password-help {
        color: #929bad;
        font-size: 12px;
        margin-top: 6px;
    }

    .password-info {
        background: #f8f9fd;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .password-info-icon {
        width: 45px;
        height: 45px;
        background: #eef1ff;
        color: #4055b5;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    @media(max-width: 576px) {
        .password-card {
            padding: 18px;
        }

        .password-info {
            align-items: flex-start;
        }
    }
</style>

<div class="student-dashboard password-page">
    <div class="container">
        <div class="row">

            {{-- SIDEBAR --}}
            @include('lms.frontend.partials.sidebar')

            {{-- CONTENT --}}
            <div class="col-lg-9">

                <div class="password-card">

                    <div class="password-heading">
                        <h3>Ubah Password</h3>
                        <p>
                            Perbarui password akun Anda untuk menjaga keamanan.
                        </p>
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

                    <div class="password-info">
                        <div class="password-info-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <strong style="color:#263248;">
                                Keamanan Akun
                            </strong>
                            <p class="password-help mb-0">
                                Gunakan password minimal 8 karakter dan
                                jangan membagikannya kepada orang lain.
                            </p>
                        </div>
                    </div>

                    <h5 class="password-section-title">
                        Ganti Password
                    </h5>

                    <form
                        action="{{ route('lms.mahasiswa.password.update') }}"
                        method="POST"
                        class="password-form">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label>Password Lama</label>
                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                placeholder="Masukkan password lama"
                                required>
                        </div>

                        <div class="mb-4">
                            <label>Password Baru</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                required>
                        </div>

                        <div class="mb-4">
                            <label>Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                required>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="password-submit">
                                <i class="ri-lock-password-line mr-1"></i>
                                Simpan Password
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
