@extends('crm.master')

@section('content')

<style>
    .order-detail-page {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .detail-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .detail-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .detail-card-body {
        padding: 22px;
    }

    .detail-label {
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        overflow-wrap: anywhere;
    }

    .detail-muted {
        font-size: 12px;
        color: #94a3b8;
    }

    .detail-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-pending {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-waiting {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-paid {
        background: #ecfdf5;
        color: #047857;
    }

    .status-rejected,
    .status-cancelled,
    .status-expired {
        background: #fef2f2;
        color: #b91c1c;
    }

    .detail-price-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 13px;
    }

    .detail-price-total {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding-top: 17px;
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
    }

    .detail-payment {
        border: 1px solid #edf0f4;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .detail-proof-image {
        width: 100%;
        max-width: 350px;
        max-height: 420px;
        object-fit: contain;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .detail-proof-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-proof-link:hover {
        background: #2563eb;
        color: white;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        background: white;
    }

    .detail-back:hover {
        background: #f8fafc;
        color: #1e293b;
    }

    @media(max-width: 991px) {
        .order-detail-page {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .order-detail-page {
            padding: 85px 12px 25px;
        }

        .detail-card-body {
            padding: 16px;
        }
    }
</style>

@php
    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'waiting_verification' => 'Menunggu Verifikasi',
        'paid' => 'Lunas',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
    ];

    $statusClasses = [
        'pending' => 'status-pending',
        'waiting_verification' => 'status-waiting',
        'paid' => 'status-paid',
        'rejected' => 'status-rejected',
        'cancelled' => 'status-cancelled',
        'expired' => 'status-expired',
    ];

    $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);
    $statusClass = $statusClasses[$order->status] ?? 'status-pending';
@endphp

<div class="order-detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h3>Detail Pembelian</h3>
            <p>Informasi lengkap transaksi pembelian kursus.</p>
        </div>

        <a href="{{ route('lms.admin.pembelian.index') }}"
           class="detail-back">
            <i class="ri-arrow-left-line"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- INFORMASI TRANSAKSI --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5>Informasi Transaksi</h5>
            <span class="detail-status {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>

        <div class="detail-card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="detail-label">Nomor Invoice</div>
                    <div class="detail-value text-primary">
                        {{ $order->order_number }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Tanggal Pembelian</div>
                    <div class="detail-value">
                        {{ $order->created_at?->format('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Tanggal Pembayaran</div>
                    <div class="detail-value">
                        {{ $order->paid_at?->format('d F Y, H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">

        {{-- INFORMASI PEMBELI DAN KURSUS --}}
        <div class="col-lg-8">

            <div class="detail-card">
                <div class="detail-card-header">
                    <h5><i class="ri-user-line me-2"></i>Informasi Pembeli</h5>
                </div>

                <div class="detail-card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="detail-label">Nama Pembeli</div>
                            <div class="detail-value">
                                {{ $order->studentAccount->display_name
                                    ?? $order->studentAccount->name
                                    ?? 'Pengguna LMS' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">
                                {{ $order->studentAccount->email ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Jenis Akun</div>
                            <div class="detail-value">
                                {{ ucfirst($order->studentAccount->account_type ?? '-') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">ID Akun</div>
                            <div class="detail-value">
                                {{ $order->student_account_id }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="detail-card">
                <div class="detail-card-header">
                    <h5><i class="ri-book-open-line me-2"></i>Informasi Kursus</h5>
                </div>

                <div class="detail-card-body">
                    <div class="row g-4">

                        <div class="col-md-8">
                            <div class="detail-label">Nama Kursus</div>
                            <div class="detail-value">
                                {{ $order->course->title ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="detail-label">Durasi Akses</div>
                            <div class="detail-value">
                                {{ $order->course->access_duration_months ?? 0 }} Bulan
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Status Kursus</div>
                            <div class="detail-value">
                                {{ $order->course->is_active ?? false ? 'Aktif' : 'Tidak Aktif' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">ID Kursus</div>
                            <div class="detail-value">
                                {{ $order->course_id }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- RINCIAN HARGA --}}
        <div class="col-lg-4">

            <div class="detail-card">
                <div class="detail-card-header">
                    <h5><i class="ri-file-list-3-line me-2"></i>Rincian Pembayaran</h5>
                </div>

                <div class="detail-card-body">

                    <div class="detail-price-row">
                        <span>Harga Kursus</span>
                        <strong>
                            Rp{{ number_format($order->course_price, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="detail-price-row">
                        <span>Diskon</span>
                        <strong class="text-danger">
                            - Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="detail-price-total">
                        <span>Total</span>
                        <span class="text-primary">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>

            <div class="detail-card">
                <div class="detail-card-header">
                    <h5><i class="ri-calendar-check-line me-2"></i>Masa Akses</h5>
                </div>

                <div class="detail-card-body">

                    <div class="mb-3">
                        <div class="detail-label">Tanggal Kedaluwarsa Invoice</div>
                        <div class="detail-value">
                            {{ $order->expires_at?->format('d F Y, H:i') ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Tanggal Pembayaran Berhasil</div>
                        <div class="detail-value">
                            {{ $order->paid_at?->format('d F Y, H:i') ?? '-' }}
                        </div>
                    </div>

                    <div class="detail-muted mt-3">
                        Informasi masa akses kursus mengikuti data enrollment.
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h5><i class="ri-bank-card-line me-2"></i>Riwayat Pembayaran</h5>
            <span class="detail-muted">
                {{ $order->payments->count() }} data pembayaran
            </span>
        </div>

        <div class="detail-card-body">

            @forelse($order->payments->sortByDesc('created_at') as $payment)

                @php
                    $proofPath = $payment->proof_image;
                    $extension = strtolower(pathinfo($proofPath ?? '', PATHINFO_EXTENSION));
                    $proofUrl = $proofPath ? asset('storage/' . $proofPath) : null;
                @endphp

                <div class="detail-payment">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">

                        <div>
                            <div class="fw-bold">
                                Pembayaran #{{ $payment->id }}
                            </div>
                            <div class="detail-muted">
                                {{ $payment->created_at?->format('d F Y, H:i') ?? '-' }}
                            </div>
                        </div>

                        @php
                            $paymentStatus = [
                                'waiting_verification' => ['Menunggu Verifikasi', 'status-waiting'],
                                'approved' => ['Disetujui', 'status-paid'],
                                'rejected' => ['Ditolak', 'status-rejected'],
                            ];

                            [$paymentLabel, $paymentClass] =
                                $paymentStatus[$payment->status] ?? [ucfirst($payment->status), 'status-pending'];
                        @endphp

                        <span class="detail-status {{ $paymentClass }}">
                            {{ $paymentLabel }}
                        </span>

                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div class="mb-3">
                                <div class="detail-label">Nama Pengirim</div>
                                <div class="detail-value">{{ $payment->sender_name }}</div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">Bank Pengirim</div>
                                <div class="detail-value">{{ $payment->bank_name }}</div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">Nama Pemilik Rekening Tujuan</div>
                                <div class="detail-value">
                                    {{ $payment->bank_account_name ?? '-' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">Nomor Rekening Tujuan</div>
                                <div class="detail-value">
                                    {{ $payment->bank_account_number ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Nominal Transfer</div>
                                <div class="detail-value text-primary fs-5">
                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-label mb-2">Bukti Transfer</div>

                            @if($proofUrl)

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp']))
                                    <a href="{{ $proofUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <img src="{{ $proofUrl }}"
                                             class="detail-proof-image"
                                             alt="Bukti transfer">
                                    </a>
                                @else
                                    <a href="{{ $proofUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="detail-proof-link">
                                        <i class="ri-file-pdf-line"></i>
                                        Buka Dokumen Bukti Transfer
                                    </a>
                                @endif

                            @else
                                <div class="text-danger">
                                    Bukti transfer tidak tersedia.
                                </div>
                            @endif

                        </div>

                    </div>

                    @if($payment->rejection_note)
                        <div class="alert alert-danger mt-3 mb-0">
                            <strong>Alasan Penolakan:</strong><br>
                            {{ $payment->rejection_note }}
                        </div>
                    @endif

                    @if($payment->verifier)
                        <div class="detail-muted mt-3">
                            Diverifikasi oleh:
                            {{ $payment->verifier->name ?? '-' }}
                            pada
                            {{ $payment->verified_at?->format('d/m/Y H:i') ?? '-' }}
                        </div>
                    @endif

                </div>

            @empty

                <div class="text-center text-muted py-4">
                    Belum ada data pembayaran.
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection
