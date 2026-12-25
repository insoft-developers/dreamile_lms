@extends('lms.frontend.master')

@section('mcontent')

<style>
    .dc-register {
        min-height: 100vh;
        padding: 145px 20px 70px;
        background: #f5f7fc;
        display: flex;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }

    .dc-register-wrapper {
        max-width: 1050px;
        width: 100%;
        margin: auto;
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 65px rgba(35, 51, 90, .10);
    }

    .dc-register-info {
        padding: 55px 45px;
        background: linear-gradient(145deg, #293e91, #4055b5 60%, #6176d4);
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .dc-register-info:before,
    .dc-register-info:after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
    }

    .dc-register-info:before {
        width: 350px;
        height: 350px;
        right: -160px;
        top: -100px;
    }

    .dc-register-info:after {
        width: 280px;
        height: 280px;
        right: -100px;
        bottom: -120px;
    }

    .dc-brand {
        position: relative;
        z-index: 1;
    }

    .dc-brand-mark {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .dc-brand h2 {
        color: #fff;
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .dc-brand p {
        color: rgba(255,255,255,.78);
        font-size: 14px;
        line-height: 1.9;
        max-width: 330px;
    }

    .dc-register-benefits {
        position: relative;
        z-index: 1;
        margin-top: 50px;
    }

    .dc-register-benefits h5 {
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .dc-benefit {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 17px;
        color: rgba(255,255,255,.9);
        font-size: 13px;
    }

    .dc-benefit-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: rgba(255,255,255,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dc-register-copyright {
        position: relative;
        z-index: 1;
        margin-top: 45px;
        color: rgba(255,255,255,.55);
        font-size: 11px;
    }

    .dc-register-form {
        padding: 55px 55px 45px;
    }

    .dc-form-heading {
        margin-bottom: 32px;
    }

    .dc-form-heading span {
        color: #4055b5;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .dc-form-heading h3 {
        color: #202b45;
        font-size: 27px;
        font-weight: 700;
        margin: 10px 0 8px;
    }

    .dc-form-heading p {
        color: #8992a5;
        font-size: 13px;
        margin: 0;
    }

    .dc-field {
        margin-bottom: 19px;
    }

    .dc-field label {
        display: block;
        color: #37415a;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .dc-input-wrap {
        position: relative;
    }

    .dc-input-wrap i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #9aa4b8;
        font-size: 16px;
    }

    .dc-input-wrap input {
        width: 100%;
        height: 49px;
        border: 1px solid #e5e9f1;
        border-radius: 9px;
        background: #fbfcfe;
        padding: 0 15px 0 45px;
        color: #29334a;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .dc-input-wrap input:focus {
        border-color: #4055b5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(64,85,181,.09);
    }

    .dc-input-wrap input::placeholder {
        color: #b0b8c7;
    }

    .dc-register-submit {
        width: 100%;
        height: 51px;
        margin-top: 8px;
        border: none;
        border-radius: 9px;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .3px;
        background: linear-gradient(100deg, #4055b5, #536bd0);
        box-shadow: 0 8px 18px rgba(64,85,181,.22);
        transition: .2s;
        cursor: pointer;
    }

    .dc-register-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px rgba(64,85,181,.28);
        color: #fff;
    }

    .dc-register-login {
        text-align: center;
        margin-top: 25px;
        color: #929bad;
        font-size: 12px;
    }

    .dc-register-login a {
        color: #4055b5;
        font-weight: 700;
        text-decoration: none;
    }

    .dc-register-login a:hover {
        text-decoration: underline;
    }

    .dc-register-alert {
        padding: 13px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 22px;
    }

    @media(max-width: 767px) {
        .dc-register {
            padding: 110px 14px 45px;
        }

        .dc-register-wrapper {
            grid-template-columns: 1fr;
            border-radius: 16px;
        }

        .dc-register-info {
            padding: 30px 27px;
        }

        .dc-brand h2 {
            font-size: 24px;
        }

        .dc-register-benefits {
            margin-top: 25px;
        }

        .dc-register-copyright {
            margin-top: 20px;
        }

        .dc-register-form {
            padding: 35px 25px;
        }

        .dc-form-heading h3 {
            font-size: 23px;
        }
    }
</style>

<section class="dc-register">
    <div class="dc-register-wrapper">

        {{-- LEFT PANEL --}}
        <div class="dc-register-info">

            <div class="dc-brand">
                <div class="dc-brand-mark">
                    D
                </div>

                <h2>Dreamile International</h2>

                <p>
                    Kembangkan kemampuan, perluas wawasan,
                    dan tingkatkan kompetensi melalui pembelajaran
                    digital yang fleksibel.
                </p>
            </div>

            <div class="dc-register-benefits">
                <h5>Mulai perjalanan belajar Anda</h5>

                <div class="dc-benefit">
                    <div class="dc-benefit-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span>Akses berbagai course pembelajaran</span>
                </div>

                <div class="dc-benefit">
                    <div class="dc-benefit-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <span>Belajar kapan saja dan di mana saja</span>
                </div>

                <div class="dc-benefit">
                    <div class="dc-benefit-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <span>Kembangkan keterampilan dan kompetensi</span>
                </div>
            </div>

            <div class="dc-register-copyright">
                © {{ date('Y') }} Dreamile Circle. All rights reserved.
            </div>

        </div>

        {{-- RIGHT PANEL --}}
        <div class="dc-register-form">

            <div class="dc-form-heading">
                <span>Create Account</span>
                <h3>Daftar Akun Baru</h3>
                <p>Lengkapi informasi berikut untuk membuat akun Anda.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success dc-register-alert">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger dc-register-alert">
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lms.mahasiswa.register.process') }}"
                  method="POST">
                @csrf

                <div class="dc-field">
                    <label>Nama Lengkap</label>
                    <div class="dc-input-wrap">
                        <i class="far fa-user"></i>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               autocomplete="name"
                               required>
                    </div>
                </div>

                <div class="dc-field">
                    <label>Alamat Email</label>
                    <div class="dc-input-wrap">
                        <i class="far fa-envelope"></i>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required>
                    </div>
                </div>

                <div class="dc-field">
                    <label>Password</label>
                    <div class="dc-input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password"
                               name="password"
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password"
                               required>
                    </div>
                </div>

                <div class="dc-field">
                    <label>Konfirmasi Password</label>
                    <div class="dc-input-wrap">
                        <i class="fas fa-shield-alt"></i>
                        <input type="password"
                               name="password_confirmation"
                               placeholder="Ulangi password Anda"
                               autocomplete="new-password"
                               required>
                    </div>
                </div>

                <button type="submit" class="dc-register-submit">
                    BUAT AKUN SEKARANG
                    <i class="fas fa-arrow-right ml-2"></i>
                </button>

            </form>

            <div class="dc-register-login">
                Sudah memiliki akun?
                <a href="{{ route('lms.mahasiswa.login') }}">
                    Login sekarang
                </a>
            </div>

        </div>
    </div>
</section>

@endsection