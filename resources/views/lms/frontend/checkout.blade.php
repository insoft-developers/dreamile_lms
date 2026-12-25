@extends('lms.frontend.master')

@section('mcontent')

<style>
    .checkout-page {
        padding: 110px 0 90px;
        background: #f7f9fc;
    }

    .checkout-heading {
        margin-bottom: 35px;
    }

    .checkout-heading .eyebrow {
        display: inline-block;
        color: #4866e8;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .checkout-heading h2 {
        font-size: 30px;
        font-weight: 700;
        color: #182338;
        margin-bottom: 10px;
    }

    .checkout-heading p {
        color: #7b8495;
        margin-bottom: 0;
    }

    .checkout-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 35px rgba(25, 42, 70, .045);
    }

    .checkout-card-body {
        padding: 30px;
    }

    .checkout-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #202c40;
        margin-bottom: 22px;
    }

    .checkout-course {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .checkout-course-image {
        width: 145px;
        height: 105px;
        flex-shrink: 0;
        object-fit: cover;
        border-radius: 12px;
        background: #f0f2f7;
    }

    .checkout-course-info h4 {
        color: #202c40;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.45;
        margin-bottom: 10px;
    }

    .checkout-course-meta {
        color: #818b9c;
        font-size: 13px;
    }

    .checkout-course-meta i {
        color: #4866e8;
        margin-right: 5px;
    }

    .checkout-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 28px 0;
    }

    .checkout-user {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 17px;
        background: #f8faff;
        border: 1px solid #edf1fb;
        border-radius: 12px;
    }

    .checkout-user-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #e9edff;
        color: #4866e8;
        font-size: 19px;
        flex-shrink: 0;
    }

    .checkout-user-info small {
        display: block;
        color: #8a94a5;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .checkout-user-info strong {
        display: block;
        color: #263349;
        font-size: 14px;
        font-weight: 600;
    }

    .checkout-user-type {
        margin-left: auto;
        padding: 6px 11px;
        background: #edf1ff;
        color: #4866e8;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .checkout-summary {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 8px 35px rgba(25, 42, 70, .045);
        position: sticky;
        top: 25px;
    }

    .checkout-summary h4 {
        color: #202c40;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .checkout-price-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #788396;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .checkout-price-row strong {
        color: #263349;
        font-weight: 600;
    }

    .checkout-discount {
        color: #159b6a !important;
    }

    .checkout-total {
        border-top: 1px solid #edf0f5;
        margin-top: 22px;
        padding-top: 22px;
    }

    .checkout-total-label {
        color: #647086;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .checkout-total-price {
        color: #4866e8;
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -.5px;
        line-height: 1.3;
    }

    .checkout-payment-note {
        display: flex;
        gap: 11px;
        padding: 15px;
        background: #f4f7ff;
        border: 1px solid #e6ecff;
        border-radius: 11px;
        margin-top: 23px;
        margin-bottom: 23px;
    }

    .checkout-payment-note i {
        color: #4866e8;
        margin-top: 3px;
    }

    .checkout-payment-note p {
        color: #66738b;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .checkout-submit {
        width: 100%;
        border: 0;
        border-radius: 10px;
        padding: 15px 20px;
        color: #fff !important;
        background: #4866e8;
        font-size: 14px;
        font-weight: 700;
        transition: all .25s ease;
    }

    .checkout-submit:hover {
        background: #3451ce;
        box-shadow: 0 8px 20px rgba(72, 102, 232, .2);
        transform: translateY(-2px);
    }

    .checkout-back {
        display: block;
        text-align: center;
        margin-top: 17px;
        color: #788396;
        font-size: 13px;
        font-weight: 600;
    }

    .checkout-back:hover {
        color: #4866e8;
    }

    .checkout-secure {
        text-align: center;
        color: #9aa3b2;
        font-size: 11px;
        margin-top: 20px;
    }

    @media(max-width: 767px) {
        .checkout-page {
            padding: 75px 0 55px;
        }

        .checkout-heading h2 {
            font-size: 25px;
        }

        .checkout-card-body,
        .checkout-summary {
            padding: 22px;
        }

        .checkout-course {
            align-items: flex-start;
            gap: 13px;
        }

        .checkout-course-image {
            width: 105px;
            height: 85px;
        }

        .checkout-course-info h4 {
            font-size: 15px;
        }

        .checkout-user {
            flex-wrap: wrap;
        }

        .checkout-user-type {
            margin-left: 60px;
        }

        .checkout-summary {
            margin-top: 22px;
            position: static;
        }
    }
</style>

<div class="checkout-page">
    <div class="container">

        <div class="checkout-heading">
            <span class="eyebrow"></span>
            <h2>Checkout Kursus</h2>
            <p>Selesaikan pemesanan kursus Anda dan mulai perjalanan belajar yang baru.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row">

            {{-- KOLOM INFORMASI --}}
            <div class="col-lg-8">

                <div class="checkout-card">
                    <div class="checkout-card-body">

                        <h5 class="checkout-section-title">
                            <i class="fas fa-book-open mr-2" style="color:#4866e8"></i>
                            Kursus yang Anda Pilih
                        </h5>

                        <div class="checkout-course">
                            <img
                                src="{{ $course->detail_image
                                    ? asset('storage/'.$course->detail_image)
                                    : ($course->thumbnail
                                        ? asset('storage/'.$course->thumbnail)
                                        : asset('images/no-image.png')) }}"
                                alt="{{ $course->title }}"
                                class="checkout-course-image"
                            >

                            <div class="checkout-course-info">
                                <h4>{{ $course->title }}</h4>

                                <div class="checkout-course-meta mb-2">
                                    <i class="far fa-clock"></i>
                                    Akses selama {{ $course->access_duration_months }} bulan
                                </div>

                                <div class="checkout-course-meta">
                                    <i class="fas fa-graduation-cap"></i>
                                    Pembelajaran online
                                </div>
                            </div>
                        </div>

                        <hr class="checkout-divider">

                        <h5 class="checkout-section-title">
                            <i class="fas fa-user-circle mr-2" style="color:#4866e8"></i>
                            Informasi Pembeli
                        </h5>

                        <div class="checkout-user">
                            <div class="checkout-user-icon">
                                <i class="fas fa-user"></i>
                            </div>

                            <div class="checkout-user-info">
                                <small>Nama akun</small>
                                <strong>{{ $account->display_name }}</strong>
                                <small class="mt-1">{{ $account->email }}</small>
                            </div>

                            <div class="checkout-user-type">
                                {{ $account->account_type === 'general' ? 'UMUM' : 'MAHASISWA' }}
                            </div>
                        </div>

                        <hr class="checkout-divider">

                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt mr-3"
                               style="font-size:23px;color:#159b6a"></i>
                            <div>
                                <strong style="color:#263349;font-size:13px;">
                                    Pemesanan Aman
                                </strong>
                                <p class="mb-0" style="font-size:12px;color:#8993a3;">
                                    Invoice akan diterbitkan setelah Anda mengonfirmasi pesanan.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- KOLOM RINGKASAN --}}
            <div class="col-lg-4">

                <div class="checkout-summary">

                    <h4>Ringkasan Pembayaran</h4>

                    <div class="checkout-price-row">
                        <span>Harga kursus</span>
                        <strong>
                            Rp{{ number_format($course->price, 0, ',', '.') }}
                        </strong>
                    </div>

                    @if($course->discount_price !== null && $course->discount_price < $course->price)
                        <div class="checkout-price-row">
                            <span>Diskon</span>
                            <strong class="checkout-discount">
                                - Rp{{ number_format($course->price - $course->effective_price, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif

                    <div class="checkout-total">
                        <div class="checkout-total-label">Total pembayaran</div>

                        <div class="checkout-total-price">
                            Rp{{ number_format($course->effective_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="checkout-payment-note">
                        <i class="fas fa-info-circle"></i>
                        <p>
                            Pembayaran dilakukan melalui transfer bank manual.
                            Informasi rekening dan instruksi pembayaran akan tersedia pada halaman invoice.
                        </p>
                    </div>

                    <form
                        action="{{ route('lms.mahasiswa.checkout.store', $course->slug) }}"
                        method="POST"
                    >
                        @csrf

                        <button type="submit" class="checkout-submit">
                            Konfirmasi & Buat Invoice
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </form>

                    <a href="{{ route('lms.mahasiswa.courses.show', $course->slug) }}"
                       class="checkout-back">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Detail Kursus
                    </a>

                    <div class="checkout-secure">
                        <i class="fas fa-lock mr-1"></i>
                        Transaksi diproses melalui sistem LMS Dreamile Circle
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection