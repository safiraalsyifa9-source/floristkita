@extends('layouts.customer')
@section('title', 'Dashboard Pelanggan')
@section('heading', 'Dashboard Pelanggan')
@section('content')
<div class="card-soft p-4 mb-4" style="background:linear-gradient(125deg,#FDEEF2,#FFF8F0)">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="mb-1">Halo, {{ auth()->user()->name }}!</h4>
            <p class="small text-muted mb-0">Temukan rangkaian bunga segar untuk momen spesial Anda atau bagikan kreasi terbaru di komunitas.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('catalog') }}" class="btn btn-rose btn-sm"><i class="fa-solid fa-seedling me-1"></i>Belanja Bunga</a>
            <a href="{{ route('customer.community') }}" class="btn btn-cream btn-sm"><i class="fa-solid fa-feather me-1"></i>Komunitas Saya</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    @include('partials.stat', ['icon' => 'fa-bag-shopping', 'label' => 'Total Pesanan', 'value' => $totalOrders])
    @include('partials.stat', ['icon' => 'fa-circle-check', 'label' => 'Pesanan Selesai', 'value' => $completedOrders])
    @include('partials.stat', ['icon' => 'fa-cart-shopping', 'label' => 'Produk di Keranjang', 'value' => $cart->items->count()])
    @include('partials.stat', ['icon' => 'fa-heart', 'label' => 'Produk Wishlist', 'value' => $wishlistCount])
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-soft p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Pesanan Terbaru</h5>
                <a href="{{ route('customer.orders') }}" class="small fw-semibold">Lihat semua →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Toko</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr>
                                <td><a href="{{ route('customer.orders.show', $o) }}" class="fw-semibold text-decoration-none">{{ $o->code }}</a></td>
                                <td class="small">{{ $o->store?->name ?? '-' }}</td>
                                <td class="price small">{{ rupiah($o->total) }}</td>
                                <td><span class="fk-badge {{ badge_class($o->status) }}">{{ order_status_label($o->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-4">Belum ada pesanan. Yuk mulai berbelanja!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Aktivitas Komunitas</h5>
                <a href="{{ route('community') }}" class="small fw-semibold">Buka komunitas →</a>
            </div>
            @forelse ($posts as $po)
                <a href="{{ route('community.show', $po) }}" class="d-block p-2 rounded-3 text-decoration-none mb-2" style="background:var(--cream)">
                    <div class="small fw-semibold" style="color:var(--rose-deep)">{{ $po->title }}</div>
                    <div class="text-muted" style="font-size:0.74rem">{{ $po->user->name }} · {{ $po->category->name ?? ucfirst($po->type) }} · {{ $po->created_at->diffForHumans() }}</div>
                </a>
            @empty
                <p class="small text-muted mb-0">Belum ada postingan komunitas.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Rekomendasi Produk Untuk Anda</h5>
    <a href="{{ route('catalog') }}" class="small fw-semibold">Lihat katalog →</a>
</div>
<div class="row g-3">
    @foreach ($recommended as $p)
        <div class="col-6 col-xl-3">@include('partials.product-card', ['p' => $p, 'wishlisted' => $wishlisted])</div>
    @endforeach
</div>
@endsection
