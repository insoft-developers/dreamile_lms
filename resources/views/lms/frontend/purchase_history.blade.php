
@extends('lms.frontend.master')

@section('mcontent')

<style>


    .history-page {
        padding: 165px 0 60px;
        background: #f6f8fc;
        min-height: 600px;
    }

    .history-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(30,45,80,.035);
    }

    .history-title {
        font-size: 23px;
        font-weight: 750;
        color: #263248;
        margin-bottom: 5px;
    }

    .history-subtitle {
        color: #8490a3;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th {
        background: #f8faff;
        color: #8490a3;
        font-size: 12px;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #edf0f5;
        color: #39465b;
        font-size: 13px;
        vertical-align: middle;
    }

    .history-course {
        font-weight: 700;
        color: #263248;
        margin-bottom: 4px;
    }

    .history-number {
        color: #8490a3;
        font-size: 11px;
    }

    .history-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        color: #a87516;
        background: #fff5df;
    }

    .status-waiting_verification {
        color: #3567b7;
        background: #eaf2ff;
    }

    .status-paid {
        color: #159b65;
        background: #e8f8ef;
    }

    .status-rejected,
    .status-expired,
    .status-cancelled {
        color: #c34e4e;
        background: #fff0f0;
    }

    .history-btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 7px;
        background: #eef1ff;
        color: #4055b5;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .history-btn:hover {
        background: #4055b5;
        color: #fff;
    }

    .history-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .history-empty i {
        font-size: 42px;
        color: #c4ccda;
        margin-bottom: 15px;
    }

    .history-empty h5 {
        color: #263248;
        font-weight: 700;
    }

    .history-empty p {
        color: #8490a3;
        font-size: 14px;
    }

    @media(max-width: 767px) {
        .history-card {
            padding: 18px 14px;
        }

        .history-title {
            font-size: 20px;
        }
    }
</style>

<div class="history-page">
    <div class="container">
        <div class="row">

            {{-- SIDEBAR --}}
            @include('lms.frontend.partials.sidebar')

            {{-- KONTEN --}}
            <div class="col-lg-9">
                <div class="history-card">

                    <h3 class="history-title">
                        <i class="fas fa-receipt mr-2"
                           style="color:#4055b5;"></i>
                        Riwayat Pembelian
                    </h3>

                    <p class="history-subtitle">
                        Daftar transaksi dan status pembayaran kursus Anda.
                    </p>

                    @if($orders->count())

                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Invoice / Kursus</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($orders as $order)

                                @php
                                    $statusLabels = [
                                        'pending' => 'Menunggu Pembayaran',
                                        'waiting_verification' => 'Menunggu Verifikasi',
                                        'paid' => 'Lunas',
                                        'rejected' => 'Ditolak',
                                        'cancelled' => 'Dibatalkan',
                                        'expired' => 'Kedaluwarsa',
                                    ];

                                    $statusLabel = $statusLabels[$order->status]
                                        ?? ucfirst($order->status);
                                @endphp

                                <tr>
                                    <td>
                                        <div class="history-course">
                                            {{ $order->course?->title ?? 'Kursus tidak tersedia' }}
                                        </div>

                                        <div class="history-number">
                                            {{ $order->order_number }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        <strong>
                                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="history-status status-{{ $order->status }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('lms.mahasiswa.checkout.invoice', $order->order_number) }}"
                                           class="history-btn">
                                            <i class="fas fa-file-invoice mr-1"></i>
                                            Lihat Invoice
                                        </a>
                                    </td>
                                </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>

                    @else

                    <div class="history-empty">
                        <i class="fas fa-shopping-bag"></i>

                        <h5>Belum Ada Pembelian</h5>

                        <p>
                            Anda belum memiliki transaksi pembelian kursus.
                        </p>

                        <a href="{{ route('lms.mahasiswa.courses') }}"
                           class="history-btn">
                            <i class="fas fa-book mr-1"></i>
                            Jelajahi Katalog Kursus
                        </a>
                    </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
