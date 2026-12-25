@extends('lms.frontend.master')

@section('mcontent')

<style>
    .invoice-page {
        padding: 100px 0 80px;
        background: #f6f8fc;
    }

    .invoice-wrapper {
        max-width: 950px;
        margin: auto;
    }

    .invoice-heading {
        margin-bottom: 28px;
    }

    .invoice-heading span {
        color: #4866e8;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .invoice-heading h2 {
        color: #202c40;
        font-size: 28px;
        font-weight: 750;
        margin: 8px 0;
    }

    .invoice-heading p {
        color: #8993a3;
        font-size: 14px;
        margin: 0;
    }

    .invoice-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(25, 42, 70, .05);
        overflow: hidden;
    }

    .invoice-top {
        padding: 35px 40px;
        border-bottom: 1px solid #edf0f5;
    }

    .invoice-brand {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .invoice-brand img {
        width: 250px;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .invoice-brand h3 {
        font-size: 19px;
        color: #202c40;
        font-weight: 800;
        margin: 0;
    }

    .invoice-brand p {
        font-size: 11px;
        color: #8993a3;
        margin: 3px 0 0;
    }

    .invoice-label {
        color: #4866e8;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        text-align: right;
    }

    .invoice-number {
        color: #202c40;
        font-size: 17px;
        font-weight: 750;
        text-align: right;
        margin-top: 6px;
    }

    .invoice-date {
        color: #8993a3;
        font-size: 12px;
        text-align: right;
        margin-top: 4px;
    }

    .invoice-body {
        padding: 35px 40px;
    }

    .invoice-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #fff8e9;
        border: 1px solid #f7e6bd;
        padding: 18px 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .invoice-status-box.paid {
        background: #edfaf4;
        border-color: #d1f0df;
    }

    .invoice-status-box.rejected,
    .invoice-status-box.expired,
    .invoice-status-box.cancelled {
        background: #fff0f0;
        border-color: #f5d4d4;
    }

    .invoice-status-label {
        color: #7f6a40;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .invoice-status-box.paid .invoice-status-label {
        color: #24845a;
    }

    .invoice-status-box.rejected .invoice-status-label,
    .invoice-status-box.expired .invoice-status-label,
    .invoice-status-box.cancelled .invoice-status-label {
        color: #b34c4c;
    }

    .invoice-status-value {
        color: #a87516;
        font-size: 15px;
        font-weight: 800;
    }

    .invoice-status-box.paid .invoice-status-value {
        color: #159b65;
    }

    .invoice-status-box.rejected .invoice-status-value,
    .invoice-status-box.expired .invoice-status-value,
    .invoice-status-box.cancelled .invoice-status-value {
        color: #c34e4e;
    }

    .invoice-status-icon {
        font-size: 25px;
        color: #c58b20;
    }

    .invoice-status-box.paid .invoice-status-icon {
        color: #159b65;
    }

    .invoice-status-box.rejected .invoice-status-icon,
    .invoice-status-box.expired .invoice-status-icon,
    .invoice-status-box.cancelled .invoice-status-icon {
        color: #c34e4e;
    }

    .invoice-section {
        margin-bottom: 30px;
    }

    .invoice-section-title {
        color: #202c40;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 17px;
    }

    .invoice-info-label {
        color: #929baa;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .invoice-info-value {
        color: #29364b;
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .invoice-course {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .invoice-course-image {
        width: 95px;
        height: 70px;
        border-radius: 9px;
        object-fit: cover;
        background: #f0f2f7;
    }

    .invoice-course h5 {
        color: #263349;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .invoice-course p {
        color: #8993a3;
        font-size: 12px;
        margin: 0;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-table th {
        color: #8993a3;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        padding: 13px 12px;
        background: #f8faff;
        border-bottom: 1px solid #edf0f5;
    }

    .invoice-table td {
        color: #38455a;
        font-size: 13px;
        padding: 16px 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .invoice-table .total-row td {
        color: #202c40;
        font-size: 15px;
        font-weight: 800;
        border-bottom: 0;
        padding-top: 20px;
    }

    .invoice-total {
        color: #4866e8;
        font-size: 23px;
        font-weight: 800;
    }

    .invoice-payment {
        background: #f7f9ff;
        border: 1px solid #e8edff;
        border-radius: 12px;
        padding: 22px;
        margin-top: 25px;
    }

    .invoice-payment h5 {
        color: #263349;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 12px;
    }

    .invoice-payment p {
        color: #748097;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .invoice-note {
        color: #8993a3;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 25px;
    }

    .invoice-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .invoice-btn {
        border: 0;
        border-radius: 9px;
        padding: 12px 19px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
    }

    .invoice-btn-primary {
        color: #fff !important;
        background: #4866e8;
    }

    .invoice-btn-secondary {
        color: #526078 !important;
        background: #fff;
        border: 1px solid #e3e8f0;
    }

    .invoice-btn:hover {
        opacity: .88;
    }

    @media(max-width: 767px) {
        .invoice-page {
            padding: 65px 0 50px;
        }

        .invoice-top,
        .invoice-body {
            padding: 23px 20px;
        }

        .invoice-number {
            font-size: 14px;
        }

        .invoice-brand {
            margin-bottom: 22px;
        }

        .invoice-label,
        .invoice-number,
        .invoice-date {
            text-align: left;
        }

        .invoice-status-box {
            align-items: flex-start;
        }

        .invoice-actions {
            flex-direction: column;
        }

        .invoice-btn {
            width: 100%;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 12px 7px;
            font-size: 11px;
        }

        .invoice-total {
            font-size: 18px;
        }
    }

    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        .invoice-page {
            padding: 0 !important;
            background: #fff !important;
        }

        .invoice-heading,
        .invoice-actions,
        header,
        footer,
        .header-area,
        .footer-area {
            display: none !important;
        }

        .invoice-wrapper {
            max-width: 100%;
        }

        .invoice-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .invoice-top,
        .invoice-body {
            padding: 22px;
        }

        .invoice-status-box,
        .invoice-payment,
        .invoice-table th {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .payment-info,
        .payment-upload {
            display: none !important;
        }
    }


    /* =====================================
   UKURAN FONT INVOICE - LAYAR
===================================== */

    .invoice-heading span {
        font-size: 14px;
    }

    .invoice-heading h2 {
        font-size: 32px;
    }

    .invoice-heading p {
        font-size: 16px;
    }

    .invoice-label {
        font-size: 14px;
    }

    .invoice-number {
        font-size: 20px;
    }

    .invoice-date {
        font-size: 14px;
    }

    .invoice-status-label,
    .invoice-info-label {
        font-size: 14px;
    }

    .invoice-status-value {
        font-size: 18px;
    }

    .invoice-section-title {
        font-size: 18px;
    }

    .invoice-info-value {
        font-size: 16px;
        line-height: 1.6;
    }

    .invoice-course h5 {
        font-size: 17px;
    }

    .invoice-course p {
        font-size: 14px;
    }

    .invoice-table th {
        font-size: 14px;
    }

    .invoice-table td {
        font-size: 16px;
        line-height: 1.6;
    }

    .invoice-table .total-row td {
        font-size: 18px;
    }

    .invoice-total {
        font-size: 26px;
    }

    .invoice-payment h5 {
        font-size: 18px;
    }

    .invoice-payment p {
        font-size: 15px;
        line-height: 1.9;
    }

    .invoice-note {
        font-size: 13px;
        line-height: 1.8;
    }

    .invoice-btn {
        font-size: 14px;
    }


    /* =====================================
   KHUSUS CETAK A4
===================================== */

    @media print {

        @page {
            size: A4;
            margin: 12mm;
        }

        html,
        body {
            font-size: 12pt !important;
            background: #fff !important;
        }

        .invoice-page {
            padding: 0 !important;
            background: #fff !important;
        }

        .invoice-wrapper {
            max-width: 100% !important;
            width: 100% !important;
        }

        .invoice-card {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .invoice-top,
        .invoice-body {
            padding: 20px 22px !important;
        }

        .invoice-brand img {
            max-width: 220px !important;
            max-height: 75px !important;
            width: auto !important;
            height: auto !important;
        }

        .invoice-label {
            font-size: 12pt !important;
        }

        .invoice-number {
            font-size: 15pt !important;
        }

        .invoice-date {
            font-size: 11pt !important;
        }

        .invoice-status-label,
        .invoice-info-label {
            font-size: 11pt !important;
        }

        .invoice-status-value {
            font-size: 14pt !important;
        }

        .invoice-section-title {
            font-size: 15pt !important;
            margin-bottom: 12px !important;
        }

        .invoice-info-value {
            font-size: 12pt !important;
            line-height: 1.6 !important;
        }

        .invoice-course h5 {
            font-size: 14pt !important;
        }

        .invoice-course p {
            font-size: 11pt !important;
        }

        .invoice-table th {
            font-size: 10pt !important;
            padding: 12px !important;
        }

        .invoice-table td {
            font-size: 12pt !important;
            padding: 13px 12px !important;
        }

        .invoice-table .total-row td {
            font-size: 14pt !important;
        }

        .invoice-total {
            font-size: 18pt !important;
        }

        .invoice-payment h5 {
            font-size: 14pt !important;
        }

        .invoice-payment p {
            font-size: 11pt !important;
            line-height: 1.8 !important;
        }

        .invoice-note {
            font-size: 10pt !important;
            line-height: 1.7 !important;
        }

        .invoice-heading,
        .invoice-actions,
        header,
        footer,
        .header-area,
        .footer-area {
            display: none !important;
        }

        .invoice-status-box,
        .invoice-payment,
        .invoice-table th {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .invoice-section,
        .invoice-payment,
        .invoice-status-box {
            break-inside: avoid;
        }
    }
</style>

@php
$payments = $order->payments->sortByDesc('id');
$payment = $payments->first();

$statusLabels = [
'pending' => 'Menunggu Pembayaran',
'waiting_verification' => 'Menunggu Verifikasi',
'paid' => 'Pembayaran Berhasil',
'rejected' => 'Pembayaran Ditolak',
'cancelled' => 'Pesanan Dibatalkan',
'expired' => 'Invoice Kedaluwarsa',
];

$statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);

$canUploadPayment = in_array($order->status, ['pending', 'rejected'])
&& (!$order->expires_at || $order->expires_at->isFuture());
@endphp

<div class="invoice-page">
    <div class="container mt-60">

        <div class="invoice-wrapper">

            <div class="invoice-heading">
                <span></span>
                <h2>Invoice Pembayaran</h2>
                <p>Informasi pemesanan dan pembayaran kursus Anda.</p>
            </div>

            <div class="invoice-card">

                {{-- HEADER INVOICE --}}
                <div class="invoice-top">
                    <div class="row align-items-center">

                        <div class="col-md-7">
                            <div class="invoice-brand">
                                <img
                                    src="{{ asset('images/dr_logo.png') }}"
                                    alt="Logo Perusahaan"
                                    class="invoice-logo">
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="invoice-label">Invoice Pembayaran</div>

                            <div class="invoice-number">
                                {{ $order->order_number }}
                            </div>

                            <div class="invoice-date">
                                Tanggal:
                                {{ $order->created_at->format('d F Y, H:i') }}
                            </div>
                        </div>

                    </div>
                </div>

                <div class="invoice-body">

                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    {{-- STATUS --}}
                    <div class="invoice-status-box {{ $order->status }}">
                        <div>
                            <div class="invoice-status-label">
                                Status Pesanan
                            </div>

                            <div class="invoice-status-value">
                                {{ $statusLabel }}
                            </div>
                        </div>

                        <div class="invoice-status-icon">
                            @if($order->status === 'paid')
                            <i class="fas fa-check-circle"></i>
                            @elseif($order->status === 'rejected' || $order->status === 'expired' || $order->status === 'cancelled')
                            <i class="fas fa-times-circle"></i>
                            @else
                            <i class="fas fa-clock"></i>
                            @endif
                        </div>
                    </div>

                    {{-- PEMBELI --}}
                    <div class="invoice-section">
                        <h5 class="invoice-section-title">Informasi Pembeli</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="invoice-info-label">Nama Pembeli</div>
                                <div class="invoice-info-value">
                                    {{ $order->studentAccount->display_name }}
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="invoice-info-label">Email</div>
                                <div class="invoice-info-value">
                                    {{ $order->studentAccount->email }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#edf0f5;margin:25px 0;">

                    {{-- KURSUS --}}
                    <div class="invoice-section">
                        <h5 class="invoice-section-title">Detail Pesanan</h5>

                        <div class="invoice-course">
                            <img
                                src="{{ $order->course->detail_image
                                    ? asset('storage/'.$order->course->detail_image)
                                    : ($order->course->thumbnail
                                        ? asset('storage/'.$order->course->thumbnail)
                                        : asset('images/no-image.png')) }}"
                                class="invoice-course-image"
                                alt="{{ $order->course->title }}">

                            <div>
                                <h5>{{ $order->course->title }}</h5>
                                <p>
                                    Akses kursus selama
                                    {{ $order->course->access_duration_months }} bulan
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#edf0f5;margin:25px 0;">

                    {{-- RINCIAN HARGA --}}
                    <div class="invoice-section">
                        <h5 class="invoice-section-title">Rincian Pembayaran</h5>

                        <div class="table-responsive">
                            <table class="invoice-table">
                                <thead>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <th class="text-right">Jumlah</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>Harga kursus</td>
                                        <td class="text-right">
                                            Rp{{ number_format($order->course_price, 0, ',', '.') }}
                                        </td>
                                    </tr>

                                    @if($order->discount_amount > 0)
                                    <tr>
                                        <td>Diskon</td>
                                        <td class="text-right" style="color:#159b65;">
                                            - Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endif

                                    <tr class="total-row">
                                        <td>Total Pembayaran</td>
                                        <td class="text-right">
                                            <span class="invoice-total">
                                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- INSTRUKSI PEMBAYARAN --}}
                    @if($order->status !== 'paid' && $order->status !== 'cancelled' && $order->status !== 'expired')
                    <div class="invoice-payment">
                        <h5>
                            <i class="fas fa-university mr-2" style="color:#4866e8;"></i>
                            Instruksi Pembayaran
                        </h5>

                        <p>
                            Silakan lakukan transfer bank manual sesuai nominal
                            yang tercantum pada invoice ini. Setelah transfer,
                            Anda perlu mengunggah bukti pembayaran untuk proses
                            verifikasi oleh administrator.
                        </p>

                        @if($order->expires_at)
                        <p class="mt-2">
                            <strong>Batas pembayaran:</strong>
                            {{ $order->expires_at->format('d F Y, H:i') }}
                        </p>
                        @endif

                        <p class="mt-2">
                            Informasi rekening tujuan akan ditampilkan pada
                            halaman pembayaran setelah fasilitas pembayaran
                            diaktifkan.
                        </p>
                    </div>
                    @endif





                    {{-- RIWAYAT PEMBAYARAN --}}
                    @if($payments->count() > 0)
                    <div class="invoice-section payment-info">

                        <h5 class="invoice-section-title mt-60">
                            Riwayat Pembayaran
                        </h5>

                        @foreach($payments as $index => $payment)
                        <div class="invoice-payment mb-3">

                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                <h5 class="mb-2">
                                    Pembayaran #{{ $payments->count() - $index }}
                                </h5>

                                @if($payment->status === 'approved')
                                <span class="badge badge-success p-2">
                                    Disetujui
                                </span>
                                @elseif($payment->status === 'rejected')
                                <span class="badge badge-danger p-2">
                                    Ditolak
                                </span>
                                @else
                                <span class="badge badge-warning p-2">
                                    Menunggu Verifikasi
                                </span>
                                @endif
                            </div>

                            <p>
                                <strong>Tanggal upload:</strong>
                                {{ $payment->created_at->format('d F Y, H:i') }}
                            </p>

                            <p>
                                <strong>Nama pengirim:</strong>
                                {{ $payment->sender_name ?: '-' }}
                            </p>

                            <p>
                                <strong>Bank:</strong>
                                {{ $payment->bank_name ?: '-' }}
                            </p>

                            <p>
                                <strong>Nominal:</strong>
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </p>

                            @if($payment->proof_image)
                            <p class="mt-2">
                                <strong>Bukti transfer:</strong>
                                <a href="{{ asset('storage/'.$payment->proof_image) }}"
                                    target="_blank"
                                    rel="noopener">
                                    Lihat bukti pembayaran
                                    <i class="fas fa-external-link-alt ml-1"></i>
                                </a>
                            </p>
                            @endif

                            @if($payment->rejection_note)
                            <div class="alert alert-danger mt-3 mb-0">
                                <strong>Alasan penolakan:</strong>
                                <br>
                                {{ $payment->rejection_note }}
                            </div>
                            @endif

                        </div>
                        @endforeach

                    </div>
                    @endif



                    {{-- FORM UPLOAD BUKTI TRANSFER --}}
                    @if($canUploadPayment)

                    <div class="invoice-payment payment-upload">

                        <h5>
                            <i class="fas fa-cloud-upload-alt mr-2"
                                style="color:#4866e8;"></i>
                            Upload Bukti Pembayaran
                        </h5>

                        @if($order->status === 'rejected' && $payment?->rejection_note)
                        <div class="alert alert-danger">
                            <strong>Pembayaran sebelumnya ditolak.</strong>
                            <br>
                            {{ $payment->rejection_note }}
                            <br>
                            Silakan unggah ulang bukti pembayaran.
                        </div>
                        @endif

                        <form
                            action="{{ route('lms.mahasiswa.checkout.upload-payment', $order->order_number) }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="form-group mb-3">
                                <label>Nama Pengirim</label>
                                <input
                                    type="text"
                                    name="sender_name"
                                    class="form-control"
                                    value="{{ old('sender_name') }}"
                                    placeholder="Nama sesuai rekening pengirim"
                                    required>
                                @error('sender_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Bank Pengirim</label>
                                <br>
                                <select name="bank_name" class="form-control" required>
                                    <option value="">Pilih bank</option>
                                    @foreach(['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'BTN', 'CIMB Niaga', 'Bank Lainnya'] as $bank)
                                    <option value="{{ $bank }}"
                                        {{ old('bank_name') === $bank ? 'selected' : '' }}>
                                        {{ $bank }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('bank_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <br>
                            <br>

                            <div class="form-group mb-3">
                                <label>File Bukti Transfer</label>
                                <input
                                    type="file"
                                    name="proof_image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                    required>

                                <small class="text-muted">
                                    Format JPG, PNG, atau PDF. Maksimal 5 MB.
                                </small>

                                @error('proof_image')
                                <br>
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <small class="text-muted">Total transfer:</small>
                                    <h4 style="color:#4866e8;font-weight:800;">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </h4>
                                </div>

                                <button type="submit" class="invoice-btn invoice-btn-primary">
                                    <i class="fas fa-upload"></i>
                                    Kirim Bukti Pembayaran
                                </button>
                            </div>

                        </form>
                    </div>

                    @endif

                    @if(
                    in_array($order->status, ['pending', 'rejected'])
                    && !$canUploadPayment
                    )
                    <div class="alert alert-danger mt-3">
                        <strong>Masa pembayaran telah berakhir.</strong>
                        <br>
                        Invoice ini sudah melewati batas waktu pembayaran.
                        Silakan buat pesanan baru untuk melanjutkan pembelian.
                    </div>
                    @endif


                    <div class="invoice-note">
                        Invoice ini diterbitkan secara otomatis oleh sistem
                        Dreamile International. Simpan invoice ini sebagai bukti
                        pemesanan kursus Anda.
                    </div>

                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="invoice-actions">

                <a href="{{ route('lms.mahasiswa.courses') }}"
                    class="invoice-btn invoice-btn-secondary">
                    <i class="fas fa-book"></i>
                    Kembali ke Kursus
                </a>

                <button type="button"
                    onclick="window.print()"
                    class="invoice-btn invoice-btn-primary">
                    <i class="fas fa-print"></i>
                    Cetak Invoice
                </button>

            </div>

        </div>
    </div>
</div>

@endsection