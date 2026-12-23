@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Administrator')
@section('content')
<div class="row g-3 mb-4">
    @include('partials.stat', ['icon' => 'fa-users', 'label' => 'Total Pengguna', 'value' => $users, 'col' => 'col-xl-4 col-md-4'])
    @include('partials.stat', ['icon' => 'fa-shop', 'label' => 'Total Toko', 'value' => $stores, 'col' => 'col-xl-4 col-md-4'])
    @include('partials.stat', ['icon' => 'fa-box-open', 'label' => 'Total Produk', 'value' => $products, 'col' => 'col-xl-4 col-md-4'])
    @include('partials.stat', ['icon' => 'fa-receipt', 'label' => 'Total Transaksi', 'value' => $orderCount, 'col' => 'col-xl-4 col-md-4'])
    @include('partials.stat', ['icon' => 'fa-comments', 'label' => 'Postingan Komunitas', 'value' => $postCount, 'col' => 'col-xl-4 col-md-4'])
    @include('partials.stat', ['icon' => 'fa-coins', 'label' => 'Pendapatan Selesai', 'value' => rupiah($revenue), 'col' => 'col-xl-4 col-md-4'])
</div>

@if ($pendingReports > 0)
    <div class="alert border-0 rounded-4 shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4" style="background:#FEF3C7;color:#92400E">
        <div><i class="fa-solid fa-flag me-2"></i>Terdapat <strong>{{ $pendingReports }} laporan konten</strong> komunitas menunggu tinjauan Anda.</div>
        <a href="{{ route('admin.community') }}" class="btn btn-sm btn-warning rounded-pill fw-semibold">Tinjau Sekarang</a>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        @include('partials.chart', ['chartId' => 'admSalesChart', 'chartTitle' => 'Grafik Penjualan Bulanan', 'labels' => $monthlyLabels, 'values' => $monthlyValues, 'chartType' => 'bar', 'datasetLabel' => 'Pendapatan (Rp)'])
    </div>
    <div class="col-lg-5">
        @include('partials.chart', ['chartId' => 'admTxChart', 'chartTitle' => 'Grafik Transaksi Bulanan', 'labels' => $txLabels, 'values' => $txValues, 'chartType' => 'line', 'datasetLabel' => 'Jumlah Transaksi'])
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Transaksi Terbaru</h5>
                <a href="{{ route('admin.orders') }}" class="small fw-semibold">Lihat semua →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Toko</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-semibold text-decoration-none">{{ $o->code }}</a></td>
                                <td class="small">{{ $o->user?->name ?? '-' }}</td>
                                <td class="small text-muted">{{ $o->store?->name ?? '-' }}</td>
                                <td class="price small">{{ rupiah($o->total) }}</td>
                                <td><span class="fk-badge {{ badge_class($o->status) }}">{{ order_status_label($o->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted text-center py-3">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Produk Terbaru</h5>
                <a href="{{ route('admin.products') }}" class="small fw-semibold">Kelola →</a>
            </div>
            @foreach ($latest as $p)
                <div class="d-flex gap-2 align-items-center mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:var(--border-soft)!important">
                    <img src="{{ $p->image_url }}" width="46" height="46" class="rounded-3 border" style="object-fit:cover" alt="">
                    <div class="min-w-0 flex-fill">
                        <div class="small fw-semibold text-truncate">{{ $p->name }}</div>
                        <div class="text-muted" style="font-size:0.74rem">{{ $p->store?->name }} · {{ rupiah($p->price) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
