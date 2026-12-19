
@extends('lms.frontend.master')

@section('mcontent')

<style>
    .dc-login-wrapper {
        min-height: 82vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 200px 15px 55px;
        background:
            radial-gradient(circle at 10% 10%, rgba(65, 105, 225, .08), transparent 30%),
            radial-gradient(circle at 90% 90%, rgba(42, 84, 190, .08), transparent 30%);
    }

    .dc-login-card {
        width: 100%;
        max-width: 980px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(22, 43, 77, .12);
    }

    .dc-login-brand {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 48px 40px;
        color: #fff;
        background: linear-gradient(145deg, #142d59 0%, #2455a4 55%, #3979d8 100%);
        overflow: hidden;
    }

    .dc-login-brand::before,
    .dc-login-brand::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .dc-login-brand::before {
        width: 300px;
        height: 300px;
        right: -130px;
        top: -100px;
    }

    .dc-login-brand::after {
        width: 230px;
        height: 230px;
        left: -100px;
        bottom: -100px;
    }

    .dc-brand-content,
    .dc-brand-footer {
        position: relative;
        z-index: 1;
    }

    .dc-brand-logo {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 16px;
        margin-bottom: 32px;
    }

    .dc-brand-logo svg {
        width: 30px;
        height: 30px;
    }

    .dc-brand-title {
        font-size: 30px;
        line-height: 1.3;
        font-weight: 700;
        margin-bottom: 16px;
        color: #fff;
    }

    .dc-brand-description {
        font-size: 14px;
        line-height: 1.8;
        color: rgba(255,255,255,.78);
        max-width: 340px;
    }

    .dc-brand-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 27px;
        font-size: 13px;
        color: rgba(255,255,255,.9);
    }

    .dc-feature-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255,255,255,.13);
    }

    .dc-brand-footer {
        margin-top: 55px;
        font-size: 12px;
        color: rgba(255,255,255,.65);
    }

    .dc-login-form-panel {
        padding: 55px 48px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .dc-form-heading {
        margin-bottom: 32px;
    }

    .dc-form-heading h4 {
        font-size: 25px;
        font-weight: 700;
        color: #172b4d;
        margin-bottom: 9px;
    }

    .dc-form-heading p {
        font-size: 14px;
        color: #8490a5;
        margin: 0;
    }

    .dc-form-label {
        font-size: 13px;
        font-weight: 600;
        color: #344563;
        margin-bottom: 9px;
    }

    .dc-input-group {
        position: relative;
    }

    .dc-input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #8c9bb2;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .dc-input-icon svg {
        width: 18px;
        height: 18px;
    }

    .dc-form-control {
        height: 53px;
        width: 100%;
        border: 1px solid #e3e9f2;
        border-radius: 11px;
        padding: 0 45px;
        font-size: 14px;
        color: #253858;
        background: #f9fbfd;
        transition: all .2s ease;
        outline: none;
    }

    .dc-form-control::placeholder {
        color: #a5afbf;
    }

    .dc-form-control:focus {
        border-color: #3979d8;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(57,121,216,.10);
    }

    .dc-password-toggle {
        position: absolute;
        right: 14px;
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
        height: 53px;
        border: none;
        border-radius: 11px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        background: linear-gradient(100deg, #2455a4, #3979d8);
        box-shadow: 0 8px 20px rgba(36,85,164,.2);
        transition: all .2s ease;
    }

    .dc-login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(36,85,164,.28);
        color: #fff;
    }

    .dc-login-button:active {
        transform: translateY(0);
    }

    .dc-login-back {
        display: inline-block;
        color: #718096;
        font-size: 13px;
        text-decoration: none;
        transition: color .2s;
    }

    .dc-login-back:hover {
        color: #2455a4;
    }

    .dc-login-alert {
        border-radius: 10px;
        font-size: 13px;
    }

    .dc-login-security {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        color: #9aa5b5;
        font-size: 11px;
        margin-top: 27px;
    }

    .dc-login-security svg {
        width: 14px;
        height: 14px;
    }

    @media (max-width: 767px) {
        .dc-login-wrapper {
            min-height: auto;
            padding: 30px 15px;
        }

        .dc-login-card {
            max-width: 480px;
            grid-template-columns: 1fr;
            border-radius: 18px;
        }

        .dc-login-brand {
            padding: 28px 25px;
            min-height: 210px;
        }

        .dc-brand-logo {
            width: 45px;
            height: 45px;
            margin-bottom: 18px;
            border-radius: 13px;
        }

        .dc-brand-logo svg {
            width: 24px;
            height: 24px;
        }

        .dc-brand-title {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .dc-brand-description {
            font-size: 12px;
            line-height: 1.6;
        }

        .dc-brand-feature,
        .dc-brand-footer {
            display: none;
        }

        .dc-login-form-panel {
            padding: 32px 25px;
        }

        .dc-form-heading {
            margin-bottom: 25px;
        }

        .dc-form-heading h4 {
            font-size: 22px;
        }
    }

    @media (max-width: 380px) {
        .dc-login-form-panel {
            padding: 28px 20px;
        }

        .dc-login-brand {
            padding: 25px 20px;
        }
    }
</style>

<div class="dc-login-wrapper">

    <div class="dc-login-card">

        {{-- BRANDING PANEL --}}
        <div class="dc-login-brand">

            <div class="dc-brand-content">

                <div class="dc-brand-logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                        <path d="M4 5.5v16"/>
                        <path d="M9 7h7M9 11h7"/>
                    </svg>
                </div>

               

                <p class="dc-brand-description">
                    Platform pembelajaran digital untuk mengembangkan
                    pengetahuan, keterampilan, dan potensi Anda.
                </p>

                <div class="dc-brand-feature">
                    <div class="dc-feature-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    Akses materi pembelajaran kapan saja
                </div>

                <div class="dc-brand-feature">
                    <div class="dc-feature-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    Pantau perkembangan belajar Anda
                </div>

            </div>

            <div class="dc-brand-footer">
                &copy; {{ date('Y') }} Dreamile Circle. All rights reserved.
            </div>

        </div>

        {{-- LOGIN FORM --}}
        <div class="dc-login-form-panel">

            <div class="dc-form-heading">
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

            <form method="POST" action="{{ route('lms.mahasiswa.login.process') }}">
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
                            autofocus
                        >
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
                            required
                        >

                        <button type="button"
                            class="dc-password-toggle"
                            id="dcTogglePassword"
                            aria-label="Tampilkan password">

                            <svg id="dcEyeIcon" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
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
