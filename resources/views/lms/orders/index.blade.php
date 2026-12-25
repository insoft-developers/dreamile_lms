
@extends('crm.master')

@section('content')

<style>
    .order-page {
        padding: 90px 35px 40px;
        margin-left: 235px;
        width: calc(100% - 235px);
        min-height: 100vh;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .order-header h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .order-header p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .order-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .order-stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .order-stat-value {
        font-size: 25px;
        font-weight: 700;
        color: #1e293b;
    }

    .order-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .order-panel {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        overflow: hidden;
    }

    .order-panel-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .order-panel-header h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        color: #1e293b;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 14px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f4;
    }

    .order-table td {
        padding: 16px;
        border-bottom: 1px solid #f0f2f5;
        vertical-align: middle;
        font-size: 13px;
        color: #334155;
    }

    .order-table tbody tr:hover {
        background: #fafcff;
    }

    .order-number {
        font-weight: 700;
        color: #2563eb;
    }

    .order-course {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .order-muted {
        color: #94a3b8;
        font-size: 12px;
    }

    .order-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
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

    .order-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .order-action:hover {
        background: #2563eb;
        color: #fff;
    }

    .order-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .order-filter .form-control,
    .order-filter .form-select {
        min-height: 40px;
        font-size: 13px;
        border-color: #e2e8f0;
    }

    .order-filter .btn {
        min-height: 40px;
        font-size: 13px;
    }

    .order-empty {
        padding: 50px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .order-empty i {
        font-size: 38px;
        display: block;
        margin-bottom: 12px;
    }

    @media(max-width: 991px) {
        .order-page {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .order-page {
            padding: 85px 12px 25px;
        }

        .order-header h3 {
            font-size: 20px;
        }
    }
</style>

<div class="order-page">

    {{-- HEADER --}}
    <div class="order-header">
        <div>
            <h3>Daftar Pembelian</h3>
            <p>Kelola seluruh transaksi pembelian kursus Dreamile Circle.</p>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="order-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="order-stat-label">Total Pembelian</div>
                        <div class="order-stat-value">
                            {{ number_format($totalOrders ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="order-stat-icon" style="background:#eff6ff;color:#2563eb;">
                        <i class="ri-shopping-bag-3-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="order-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="order-stat-label">Menunggu Pembayaran</div>
                        <div class="order-stat-value">
                            {{ number_format($pendingOrders ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="order-stat-icon" style="background:#fff7ed;color:#ea580c;">
                        <i class="ri-time-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="order-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="order-stat-label">Menunggu Verifikasi</div>
                        <div class="order-stat-value">
                            {{ number_format($waitingOrders ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="order-stat-icon" style="background:#fefce8;color:#ca8a04;">
                        <i class="ri-file-search-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="order-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="order-stat-label">Pembelian Berhasil</div>
                        <div class="order-stat-value">
                            {{ number_format($paidOrders ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="order-stat-icon" style="background:#ecfdf5;color:#059669;">
                        <i class="ri-checkbox-circle-line"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="order-panel">

        <div class="order-panel-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5>Data Transaksi</h5>
                <span class="order-muted">
                    Daftar seluruh pembelian kursus
                </span>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="p-3 border-bottom">
            <form action="{{ route('lms.admin.pembelian.index') }}"
                  method="GET"
                  class="order-filter">

                <div style="flex:1;min-width:220px;">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari invoice, pembeli, atau kursus..."
                           value="{{ request('search') }}">
                </div>

                <div style="min-width:170px;">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') == 'pending')>
                            Menunggu Pembayaran
                        </option>
                        <option value="waiting_verification" @selected(request('status') == 'waiting_verification')>
                            Menunggu Verifikasi
                        </option>
                        <option value="paid" @selected(request('status') == 'paid')>
                            Lunas
                        </option>
                        <option value="rejected" @selected(request('status') == 'rejected')>
                            Ditolak
                        </option>
                        <option value="cancelled" @selected(request('status') == 'cancelled')>
                            Dibatalkan
                        </option>
                        <option value="expired" @selected(request('status') == 'expired')>
                            Kedaluwarsa
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="ri-search-line me-1"></i> Cari
                </button>

                <a href="{{ route('lms.admin.pembelian.index') }}"
                   class="btn btn-light border">
                    Reset
                </a>

            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pembeli</th>
                        <th>Kursus</th>
                        <th>Total Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)

                        @php
                            $latestPayment = $order->payments
                                ->sortByDesc('created_at')
                                ->first();

                            $statusClass = match($order->status) {
                                'pending' => 'status-pending',
                                'waiting_verification' => 'status-waiting',
                                'paid' => 'status-paid',
                                'rejected', 'cancelled', 'expired' => 'status-rejected',
                                default => 'status-pending',
                            };

                            $statusLabel = match($order->status) {
                                'pending' => 'Menunggu Pembayaran',
                                'waiting_verification' => 'Menunggu Verifikasi',
                                'paid' => 'Lunas',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                'expired' => 'Kedaluwarsa',
                                default => ucfirst($order->status),
                            };
                        @endphp

                        <tr>
                            <td>
                                <div class="order-number">
                                    {{ $order->order_number }}
                                </div>
                                <div class="order-muted">
                                    ID: {{ $order->id }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $order->studentAccount->display_name
                                        ?? $order->studentAccount->name
                                        ?? 'Pengguna LMS' }}
                                </div>
                                <div class="order-muted">
                                    {{ $order->studentAccount->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="order-course">
                                    {{ $order->course->title ?? 'Kursus tidak ditemukan' }}
                                </div>
                                <div class="order-muted">
                                    Harga: Rp{{ number_format($order->course_price, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-bold">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>

                                @if($order->discount_amount > 0)
                                    <div class="order-muted">
                                        Diskon Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $order->created_at
                                    ? $order->created_at->format('d/m/Y') : '-' }}
                                <div class="order-muted">
                                    {{ $order->created_at
                                        ? $order->created_at->format('H:i') : '' }}
                                </div>
                            </td>

                            <td>
                                <span class="order-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('lms.admin.pembelian.show', $order->id) }}"
                                   class="order-action">
                                    <i class="ri-eye-line"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="order-empty">
                                    <i class="ri-shopping-bag-3-line"></i>
                                    <div class="fw-semibold mb-1">
                                        Belum ada transaksi pembelian
                                    </div>
                                    <div class="small">
                                        Data transaksi akan muncul di halaman ini.
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if(method_exists($orders, 'links'))
            <div class="p-3 border-top">
                {{ $orders->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
