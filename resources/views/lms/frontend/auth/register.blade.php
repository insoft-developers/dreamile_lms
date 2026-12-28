@extends('lms.frontend.master')

@section('mcontent')

<style>
    .dc-register {
        min-height: 100vh;
        padding: 130px 20px 60px;
        background: #f5f7fc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    .dc-register-wrapper {
        width: 100%;
        max-width: 480px;
        margin: auto;
        background: #fff;
        border-radius: 18px;
        padding: 42px 40px;
        box-shadow: 0 15px 50px rgba(35, 51, 90, .09);
        border: 1px solid #edf0f6;
    }

    .dc-form-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .dc-form-logo {
        width: 52px;
        height: 52px;
        margin: 0 auto 18px;
        border-radius: 14px;
        background: linear-gradient(135deg, #4055b5, #6176d4);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        font-weight: 700;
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
        font-size: 25px;
        font-weight: 700;
        margin: 9px 0;
    }

    .dc-form-heading p {
        color: #8992a5;
        font-size: 12px;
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
        font-size: 15px;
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
        box-shadow: 0 0 0 3px rgba(64, 85, 181, .09);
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
        box-shadow: 0 8px 18px rgba(64, 85, 181, .20);
        transition: .2s;
        cursor: pointer;
    }

    .dc-register-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px rgba(64, 85, 181, .25);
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
            padding: 110px 15px 40px;
        }

        .dc-register-wrapper {
            padding: 32px 24px;
        }

        .dc-form-heading h3 {
            font-size: 22px;
        }
    }
</style>

<section class="dc-register">
    <div class="dc-register-wrapper">

        <div class="dc-form-heading">
            <div class="dc-form-logo">D</div>

            <span>Dreamile International</span>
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
                <label>Nomor WhatsApp</label>
                <div class="dc-input-wrap">
                    <i class="fab fa-whatsapp"></i>
                    <input type="tel"
                        name="phone_number"
                        value="{{ old('phone_number') }}"
                        placeholder="Contoh: 081234567890"
                        autocomplete="tel"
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
</section>

@endsection