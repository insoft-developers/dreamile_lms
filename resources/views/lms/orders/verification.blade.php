@extends('crm.master')

@section('content')

<style>
    .verification-page {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
    }

    .verification-header {
        margin-bottom: 25px;
    }

    .verification-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .verification-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .verification-panel {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        overflow: hidden;
    }

    .verification-panel-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .verification-panel-header h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        color: #1e293b;
    }

    .verification-table {
        width: 100%;
        border-collapse: collapse;
    }

    .verification-table th {
        background: #f8fafc;
        padding: 14px 16px;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .verification-table td {
        padding: 16px;
        border-top: 1px solid #edf0f4;
        vertical-align: middle;
        font-size: 13px;
        color: #334155;
    }

    .verification-table tr:hover {
        background: #fafcff;
    }

    .verification-muted {
        color: #94a3b8;
        font-size: 12px;
    }

    .verification-invoice {
        color: #2563eb;
        font-weight: 700;
    }

    .verification-proof {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .verification-proof:hover {
        background: #2563eb;
        color: #fff;
    }

    .verification-approve {
        background: #059669;
        border: 0;
        color: white;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .verification-approve:hover {
        background: #047857;
    }

    .verification-reject {
        background: #fff;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .verification-reject:hover {
        background: #fef2f2;
    }

    .verification-empty {
        padding: 55px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .verification-empty i {
        font-size: 42px;
        display: block;
        margin-bottom: 12px;
    }

    .verification-filter {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .verification-filter .form-control {
        min-height: 40px;
        font-size: 13px;
    }

    @media(max-width: 991px) {
        .verification-page {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .verification-page {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="verification-page">

    <div class="verification-header">
        <h3>Verifikasi Pembayaran</h3>
        <p>Periksa bukti transfer dan konfirmasi pembayaran pembelian kursus.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="verification-panel">

        <div class="verification-panel-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5>Menunggu Verifikasi</h5>
                <span class="badge bg-warning text-dark">
                    {{ $payments->total() }} Pembayaran
                </span>
            </div>
        </div>

        <div class="p-3 border-bottom">
            <form method="GET"
                  action="{{ route('lms.admin.pembayaran.verification') }}"
                  class="verification-filter">

                <div style="flex:1;min-width:220px;">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari invoice, nama pengirim, atau kursus..."
                           value="{{ request('search') }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="ri-search-line me-1"></i> Cari
                </button>

                <a href="{{ route('lms.admin.pembayaran.verification') }}"
                   class="btn btn-light border">
                    Reset
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="verification-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pembeli / Kursus</th>
                        <th>Informasi Transfer</th>
                        <th>Nominal</th>
                        <th>Bukti Transfer</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        @php
                            $order = $payment->order;
                            $proofPath = $payment->proof_image;
                            $extension = strtolower(pathinfo($proofPath ?? '', PATHINFO_EXTENSION));
                            $proofUrl = $proofPath ? asset('storage/' . $proofPath) : null;
                        @endphp

                        <tr>
                            <td>
                                <div class="verification-invoice">
                                    {{ $order->order_number ?? '-' }}
                                </div>
                                <div class="verification-muted">
                                    Pembayaran #{{ $payment->id }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $order->studentAccount->display_name
                                        ?? $order->studentAccount->name
                                        ?? 'Pengguna LMS' }}
                                </div>

                                <div class="verification-muted mb-2">
                                    {{ $order->studentAccount->email ?? '-' }}
                                </div>

                                <div class="fw-semibold">
                                    {{ $order->course->title ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $payment->sender_name }}
                                </div>
                                <div class="verification-muted">
                                    {{ $payment->bank_name }}
                                </div>
                                <div class="verification-muted">
                                    {{ $payment->bank_account_name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-bold text-dark">
                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                @if($proofUrl)
                                    <a href="{{ $proofUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="verification-proof">
                                        <i class="ri-file-search-line"></i>
                                        Lihat Bukti
                                    </a>

                                    <div class="verification-muted mt-1">
                                        {{ strtoupper($extension) }}
                                    </div>
                                @else
                                    <span class="text-danger">Tidak tersedia</span>
                                @endif
                            </td>

                            <td>
                                {{ $payment->created_at
                                    ? $payment->created_at->format('d/m/Y') : '-' }}
                                <div class="verification-muted">
                                    {{ $payment->created_at
                                        ? $payment->created_at->format('H:i') : '' }}
                                </div>
                            </td>

                            <td>
                                <div class="d-flex flex-column gap-2">

                                    <form method="POST"
                                          action="{{ route('lms.admin.pembayaran.approve', $payment->id) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini?')">
                                        @csrf

                                        <button type="submit"
                                                class="verification-approve w-100">
                                            <i class="ri-check-line me-1"></i>
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button"
                                            class="verification-reject"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rejectModal{{ $payment->id }}">
                                        <i class="ri-close-line me-1"></i>
                                        Tolak
                                    </button>

                                </div>
                            </td>
                        </tr>

                        {{-- MODAL PENOLAKAN --}}
                        <div class="modal fade"
                             id="rejectModal{{ $payment->id }}"
                             tabindex="-1"
                             aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <form method="POST"
                                          action="{{ route('lms.admin.pembayaran.reject', $payment->id) }}">

                                        @csrf

                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">
                                                Tolak Pembayaran
                                            </h5>
                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <p class="text-muted small">
                                                Berikan alasan penolakan agar pembeli mengetahui
                                                mengapa pembayaran tidak disetujui.
                                            </p>

                                            <label class="form-label fw-semibold">
                                                Alasan Penolakan
                                            </label>

                                            <textarea name="rejection_note"
                                                      class="form-control"
                                                      rows="4"
                                                      maxlength="1000"
                                                      required
                                                      placeholder="Contoh: Bukti transfer tidak sesuai dengan nominal invoice."></textarea>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button"
                                                    class="btn btn-light border"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit"
                                                    class="btn btn-danger">
                                                Tolak Pembayaran
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="verification-empty">
                                    <i class="ri-checkbox-circle-line"></i>
                                    <div class="fw-semibold mb-1">
                                        Tidak ada pembayaran yang menunggu verifikasi
                                    </div>
                                    <div class="small">
                                        Pembayaran yang diunggah pengguna akan muncul di sini.
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if(method_exists($payments, 'links'))
            <div class="p-3 border-top">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
