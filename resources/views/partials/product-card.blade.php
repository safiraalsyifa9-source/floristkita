@php
    $isSaved = isset($wishlisted) && in_array($p->id, $wishlisted, true);
    $avgRating = $p->visible_reviews_avg_rating ?? null;
@endphp
<div class="card-soft card-product h-100 d-flex flex-column">
    <div class="product-thumb-wrap">
        @if ($p->is_featured)
            <span class="featured-ribbon"><i class="fa-solid fa-sparkles me-1"></i>Unggulan</span>
        @endif
        @auth
            <form method="POST" action="{{ route('wishlist.toggle', $p) }}" class="js-wishlist-form">
                @csrf
                <button type="submit" class="wishlist-float {{ $isSaved ? 'active' : '' }}" title="Simpan ke Wishlist" aria-label="Wishlist">
                    <i class="{{ $isSaved ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="wishlist-float" title="Login untuk simpan wishlist"><i class="fa-regular fa-heart"></i></a>
        @endauth
        <a href="{{ route('product.show', $p) }}">
            <img src="{{ $p->image_url }}" class="product-img" alt="{{ $p->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/products/default.svg') }}';">
        </a>
    </div>
    <div class="p-3 d-flex flex-column flex-fill">
        <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
            <span class="badge-soft text-truncate">{{ $p->category->name ?? 'Umum' }}</span>
            @if ($avgRating)
                <small class="text-nowrap"><i class="fa-solid fa-star star"></i> {{ number_format($avgRating, 1) }}</small>
            @endif
        </div>
        <h6 class="mb-1 lh-sm" style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700">
            <a class="text-decoration-none" style="color:var(--rose-deep)" href="{{ route('product.show', $p) }}">{{ $p->name }}</a>
        </h6>
        <div class="small text-muted mb-2 text-truncate"><i class="fa-solid fa-store me-1" style="color:var(--dusty-rose)"></i>{{ $p->store->name }}</div>
        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <span class="price">{{ rupiah($p->price) }}</span>
            <small class="{{ $p->stock > 0 ? 'text-success' : 'text-danger' }}">{{ $p->stock > 0 ? 'Stok ' . $p->stock : 'Habis' }}</small>
        </div>
        <div class="mt-auto d-flex gap-2">
            <a href="{{ route('product.show', $p) }}" class="btn btn-outline-rose btn-sm flex-fill">Detail</a>
            @if ($p->stock > 0)
                @if (auth()->check() && auth()->user()->isCustomer())
                    <form method="POST" action="{{ route('customer.cart.add', $p) }}">@csrf
                        <button class="btn btn-rose btn-sm px-3" title="Tambah ke Keranjang"><i class="fa-solid fa-cart-plus"></i></button>
                    </form>
                @elseif (!auth()->check())
                    <a href="{{ route('login') }}" class="btn btn-rose btn-sm px-3" title="Login untuk membeli"><i class="fa-solid fa-cart-plus"></i></a>
                @endif
            @endif
        </div>
    </div>
</div>
