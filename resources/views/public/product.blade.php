@extends('layouts.app')
@section('title', $product->name)
@section('content')
<nav aria-label="breadcrumb" class="small mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
        @if ($product->category)
            <li class="breadcrumb-item"><a href="{{ route('catalog', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
</nav>

@php
    $gallery = $product->galleryUrls();
    $avg = round((float) $product->visibleReviews->avg('rating'), 1);
@endphp

<div class="card-soft p-3 p-md-4 mb-5">
    <div class="row g-4">
        <div class="col-md-5">
            <img id="productMainPhoto" src="{{ $gallery[0] }}" class="product-main-photo mb-3" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/products/default.svg') }}'">
            @if (count($gallery) > 1)
                <div class="d-flex gap-2 flex-wrap">
                    @foreach ($gallery as $idx => $url)
                        <img src="{{ $url }}" data-src="{{ $url }}" class="gallery-thumb {{ $idx === 0 ? 'active' : '' }}" alt="Foto {{ $idx + 1 }}">
                    @endforeach
                </div>
            @endif
        </div>
        <div class="col-md-7 d-flex flex-column">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                <span class="badge-soft">{{ $product->category->name ?? 'Umum' }}</span>
                @if ($product->is_featured)<span class="fk-badge fk-badge-primary"><i class="fa-solid fa-sparkles me-1"></i>Produk Unggulan</span>@endif
                @if ($product->sku)<small class="text-muted">SKU: {{ $product->sku }}</small>@endif
            </div>
            <h1 class="h2 mb-2">{{ $product->name }}</h1>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="star">@for ($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= round($avg) ? 'solid' : 'regular' }} fa-star"></i>@endfor</span>
                <small class="text-muted">{{ $avg > 0 ? number_format($avg, 1) : 'Belum ada rating' }} ({{ $product->visibleReviews->count() }} ulasan)</small>
            </div>
            <div class="price fs-2 mb-3">{{ rupiah($product->price) }}</div>
            <p class="text-muted mb-3">{{ $product->description ?: 'Rangkaian bunga segar pilihan dirangkai dengan penuh perhatian oleh tim florist.' }}</p>

            <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:var(--cream);border:1px solid var(--border-soft)">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-ico" style="width:40px;height:40px;border-radius:12px;font-size:1rem"><i class="fa-solid fa-store"></i></span>
                    <div class="lh-sm">
                        <a href="{{ route('stores.show', $product->store) }}" class="fw-semibold text-decoration-none">{{ $product->store->name }}</a>
                        <div class="small text-muted">{{ $product->store->city ?: $product->store->address ?: 'Indonesia' }}</div>
                    </div>
                </div>
                <span class="fk-badge {{ $product->stock > 5 ? 'fk-badge-success' : ($product->stock > 0 ? 'fk-badge-warn' : 'fk-badge-danger') }}">
                    {{ $product->stock > 0 ? 'Stok Tersedia: ' . $product->stock : 'Stok Habis' }}
                </span>
            </div>

            <div class="mt-auto d-flex flex-wrap gap-2 align-items-center">
                @if ($product->stock > 0)
                    @if (auth()->check() && auth()->user()->isCustomer())
                        <form method="POST" action="{{ route('customer.cart.add', $product) }}" class="d-flex gap-2 align-items-center">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control qty-input">
                            <button class="btn btn-rose"><i class="fa-solid fa-cart-plus me-2"></i>Tambah ke Keranjang</button>
                        </form>
                    @elseif (!auth()->check())
                        <a href="{{ route('login') }}" class="btn btn-rose"><i class="fa-solid fa-right-to-bracket me-2"></i>Login untuk Membeli</a>
                    @endif
                @endif

                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="js-wishlist-form">
                        @csrf
                        <button class="btn btn-outline-rose {{ $inWishlist ? 'active' : '' }}" type="submit">
                            <i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart me-1"></i>{{ $inWishlist ? 'Di Wishlist' : 'Wishlist' }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</div>

{{-- ULASAN PELANGGAN --}}
<div class="card-soft p-3 p-md-4 mb-5">
    <h4 class="mb-3">Ulasan Pelanggan ({{ $product->visibleReviews->count() }})</h4>
    @forelse ($product->visibleReviews->sortByDesc('created_at') as $r)
        <div class="p-3 rounded-3 mb-2" style="background:var(--cream);border:1px solid var(--border-soft)">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <strong>{{ $r->user?->name ?? 'Pelanggan' }}</strong>
                <small class="text-muted">{{ $r->created_at->diffForHumans() }}</small>
            </div>
            <div class="star small mb-1">@for ($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= $r->rating ? 'solid' : 'regular' }} fa-star"></i>@endfor</div>
            <p class="mb-0 small">{{ $r->comment }}</p>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada ulasan. Ulasan hanya dapat ditulis oleh pelanggan dengan pesanan berstatus selesai.</p>
    @endforelse
</div>

@if ($related->count())
    <h4 class="section-title mb-3">Rangkaian Serupa</h4>
    <div class="row g-3 g-md-4">
        @foreach ($related as $p)
            <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
        @endforeach
    </div>
@endif
@endsection
