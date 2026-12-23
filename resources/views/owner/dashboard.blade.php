@extends('layouts.owner')
@section('title', 'Dashboard Pemilik Toko')
@section('heading', 'Dashboard — ' . $store->name)
@section('content')
<div class="card-soft p-3 p-md-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background:linear-gradient(125deg,#FDEEF2,#FFF8F0)">
    <div class="d-flex align-items-center gap-3">
        @if ($store->logo_url)
            <img src="{{ $store->logo_url }}" class="avatar-circle" style="width:56px;height:56px" alt="">
        @else
            <div class="stat-ico" style="width:56px;height:56px;border-radius:16px"><i class="fa-solid fa-store"></i></div>
        @endif
        <div>
            <h4 class="mb-0">{{ $store->name }}</h4>
            <div class="small text-muted">{{ $store->city ?: 'Indonesia' }} · {{ $store->phone ?: '-' }} · <a href="{{ route('owner.store') }}">Ubah profil toko</a></div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('owner.products.create') }}" class="btn btn-rose btn-sm"><i class="fa-solid fa-plus me-1"></i>Tambah Produk</a>
        <a href="{{ route('owner.report') }}" class="btn btn-cream btn-sm"><i class="fa-solid fa-chart-line me-1"></i>Laporan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @include('partials.stat', ['icon' => 'fa-box-open', 'label' => 'Total Produk', 'value' => $totalProducts])
    @include('partials.stat', ['icon' => 'fa-boxes-stacked', 'label' => 'Total Stok', 'value' => $totalStock])
    @include('partials.stat', ['icon' => 'fa-receipt', 'label' => 'Total Pesanan', 'value' => $totalOrders])
    @include('partials.stat', ['icon' => 'fa-coins', 'label' => 'Total Pendapatan', 'value' => rupiah($revenue)])
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @include('partials.chart', ['chartId' => 'ownerMonthlyChart', 'chartTitle' => 'Grafik Penjualan Bulanan', 'labels' => $monthlyLabels, 'values' => $monthlyValues, 'chartType' => 'bar'])
    </div>
    <div class="col-lg-4">
        <div class="card-soft p-3 p-md-4 mb-4">
            <h5 class="mb-3">Produk Terlaris</h5>
            @forelse ($topProducts as $idx => $tp)
                <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:var(--border-soft)!important">
                    <div class="min-w-0">
                        <div class="small fw-semibold text-truncate">{{ $idx + 1 }}. {{ $tp->product_name }}</div>
                        <div class="text-muted" style="font-size:0.74rem">{{ $tp->qty }} terjual</div>
                    </div>
                    <span class="small fw-bold price text-nowrap">{{ rupiah($tp->revenue) }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada penjualan selesai.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Pesanan Terbaru</h5>
                <a href="{{ route('owner.orders') }}" class="small fw-semibold">Kelola semua →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr>
                                <td><a href="{{ route('owner.orders.show', $o) }}" class="fw-semibold text-decoration-none">{{ $o->code }}</a></td>
                                <td class="small">{{ $o->user?->name ?? '-' }}</td>
                                <td class="price small">{{ rupiah($o->total) }}</td>
                                <td><span class="fk-badge {{ badge_class($o->status) }}">{{ order_status_label($o->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-3">Belum ada pesanan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Stok Menipis (≤ 5)</h5>
                <a href="{{ route('owner.stocks') }}" class="small fw-semibold">Kelola stok →</a>
            </div>
            @forelse ($lowStock as $p)
                <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:var(--border-soft)!important">
                    <a href="{{ route('owner.products.edit', $p) }}" class="small fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $p->name }}</a>
                    <span class="fk-badge {{ $p->stock == 0 ? 'fk-badge-danger' : 'fk-badge-warn' }}">{{ $p->stock == 0 ? 'Habis' : $p->stock . ' tersisa' }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0"><i class="fa-solid fa-circle-check text-success me-1"></i>Semua stok produk dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
