
@extends('lms.frontend.master')

@section('mcontent')

<style>
    .dc-login-wrapper {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 130px 15px 55px;
        background: #f5f7fc;
        font-family: 'Poppins', sans-serif;
    }

    .dc-login-card {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 18px;
        padding: 42px 38px;
        box-shadow: 0 15px 50px rgba(22, 43, 77, .09);
    }

    .dc-form-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .dc-form-logo {
        width: 54px;
        height: 54px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #fff;
        background: linear-gradient(135deg, #2455a4, #3979d8);
    }

    .dc-form-logo svg {
        width: 27px;
        height: 27px;
    }

    .dc-form-heading span {
        color: #3979d8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .dc-form-heading h4 {
        font-size: 25px;
        font-weight: 700;
        color: #172b4d;
        margin: 9px 0;
    }

    .dc-form-heading p {
        font-size: 13px;
        color: #8490a5;
        margin: 0;
    }

    .dc-form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #344563;
        margin-bottom: 9px;
    }

    .dc-input-group {
        position: relative;
    }

    .dc-input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #8c9bb2;
        display: flex;
        align-items: center;
        z-index: 2;
    }

    .dc-input-icon svg {
        width: 18px;
        height: 18px;
    }

    .dc-form-control {
        height: 51px;
        width: 100%;
        border: 1px solid #e3e9f2;
        border-radius: 9px;
        padding: 0 45px;
        font-size: 13px;
        color: #253858;
        background: #fbfcfe;
        outline: none;
        transition: .2s;
    }

    .dc-form-control::placeholder {
        color: #a5afbf;
    }

    .dc-form-control:focus {
        border-color: #3979d8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(57,121,216,.10);
    }

    .dc-password-toggle {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #8490a5;
        cursor: pointer;
        padding: 5px;
        display: flex;
        align-items: center;
    }

    .dc-password-toggle svg {
        width: 19px;
        height: 19px;
    }

    .dc-login-button {
        width: 100%;
        height: 51px;
        border: none;
        border-radius: 9px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        background: linear-gradient(100deg, #2455a4, #3979d8);
        box-shadow: 0 8px 18px rgba(36,85,164,.18);
        transition: .2s;
        cursor: pointer;
    }

    .dc-login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px rgba(36,85,164,.25);
        color: #fff;
    }

    .dc-login-back {
        display: inline-block;
        color: #718096;
        font-size: 12px;
        text-decoration: none;
    }

    .dc-login-back:hover {
        color: #2455a4;
    }

    .dc-login-alert {
        border-radius: 9px;
        font-size: 12px;
    }

    .dc-login-security {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        color: #9aa5b5;
        font-size: 11px;
        margin-top: 25px;
    }

    .dc-login-security svg {
        width: 14px;
        height: 14px;
    }

    @media(max-width: 480px) {
        .dc-login-wrapper {
            padding: 110px 15px 40px;
        }

        .dc-login-card {
            padding: 32px 24px;
        }

        .dc-form-heading h4 {
            font-size: 22px;
        }
    }
</style>

<div class="dc-login-wrapper">

    <div class="dc-login-card">

        <div class="dc-form-heading">

            <div class="dc-form-logo">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                    <path d="M4 5.5v16"/>
                    <path d="M9 7h7M9 11h7"/>
                </svg>
            </div>

            <span>Dreamile International</span>
            <h4>Selamat Datang!</h4>
            <p>Silakan masuk menggunakan akun Anda.</p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger dc-login-alert mb-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success dc-login-alert mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('lms.mahasiswa.login.process') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="mb-4">
                <label class="dc-form-label">Alamat Email</label>

                <div class="dc-input-group">

                    <span class="dc-input-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="dc-form-control"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus>
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="mb-4">
                <label class="dc-form-label">Password</label>

                <div class="dc-input-group">

                    <span class="dc-input-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 1 1 8 0v3"/>
                            <path d="M12 14v3"/>
                        </svg>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="dcPassword"
                        class="dc-form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>

                    <button type="button"
                        class="dc-password-toggle"
                        id="dcTogglePassword"
                        aria-label="Tampilkan password">

                        <svg id="dcEyeIcon" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>
                </div>
            </div>

            {{-- SUBMIT --}}
            <button type="submit" class="dc-login-button">
                Masuk ke Akun
                <span class="ms-1">&rarr;</span>
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="{{ url('/lms/mahasiswa') }}" class="dc-login-back">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <div class="dc-login-security">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8">
                <rect x="4" y="10" width="16" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 1 1 8 0v3"/>
            </svg>
            Login aman dan terlindungi
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('dcTogglePassword');
        const password = document.getElementById('dcPassword');
        const eyeIcon = document.getElementById('dcEyeIcon');

        if (toggle && password && eyeIcon) {
            toggle.addEventListener('click', function () {
                const isPassword = password.type === 'password';

                password.type = isPassword ? 'text' : 'password';

                toggle.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );

                eyeIcon.innerHTML = isPassword
                    ? '<path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>'
                    : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
            });
        }
    });
</script>

@endsection
