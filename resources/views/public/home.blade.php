@extends('layouts.app')
@section('title', 'Platform Komunitas Kreatif & Marketplace Toko Bunga')
@section('content')

{{-- HERO SECTION --}}
<section class="hero-section mb-5">
    <div class="row align-items-center g-4 g-lg-5 position-relative">
        <div class="col-lg-6">
            <span class="badge-soft d-inline-flex align-items-center gap-2 mb-3 px-3 py-2">
                <i class="fa-solid fa-spa" style="color:var(--dusty-rose-dark)"></i>
                <span>Marketplace &amp; Komunitas Florist Indonesia</span>
            </span>
            <h1 class="display-5 fw-bold lh-sm mb-3">
                {{ site('hero_title', 'Rangkai Kebahagiaan di Setiap Kelopak Bunga') }}
            </h1>
            <p class="text-muted fs-6 mb-4" style="max-width:520px">
                {{ site('hero_subtitle', 'Temukan rangkaian bunga segar dari florist lokal pilihan dan bagikan inspirasi kreatif bersama pecinta bunga.') }}
            </p>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('catalog') }}" class="btn btn-rose btn-lg"><i class="fa-solid fa-bag-shopping me-2"></i>Belanja Sekarang</a>
                <a href="{{ route('community') }}" class="btn btn-outline-rose btn-lg"><i class="fa-solid fa-users me-2"></i>Gabung Komunitas</a>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <div class="hero-stat-pill"><strong style="color:var(--rose-deep)">{{ $stats['products'] }}+</strong><span class="text-muted">Rangkaian</span></div>
                <div class="hero-stat-pill"><strong style="color:var(--rose-deep)">{{ $stats['stores'] }}</strong><span class="text-muted">Toko Florist</span></div>
                <div class="hero-stat-pill"><strong style="color:var(--rose-deep)">{{ $stats['posts'] }}+</strong><span class="text-muted">Inspirasi Komunitas</span></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="hero-img-wrap">
                <img src="{{ asset('images/hero-bouquet.jpg') }}" alt="Rangkaian Bunga Segar FLORISTKITA" onerror="this.src='{{ asset('images/products/peony-meja.svg') }}'">
                <div class="hero-floating-card d-flex align-items-center gap-2">
                    <span class="stat-ico" style="width:36px;height:36px;border-radius:11px;font-size:0.95rem"><i class="fa-solid fa-shield-heart"></i></span>
                    <div>
                        <div class="fw-bold" style="color:var(--rose-deep)">Bunga Segar Pilihan</div>
                        <div class="text-muted" style="font-size:0.72rem">Dirangkai oleh florist lokal terpercaya</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- DESKRIPSI FLORISTKITA --}}
<section class="mb-5">
    <div class="card-soft p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <img src="{{ asset('images/about-atelier.jpg') }}" class="img-fluid rounded-4 shadow-sm w-100" style="aspect-ratio:16/10;object-fit:cover" alt="Studio FLORISTKITA" onerror="this.src='{{ asset('images/products/hampers.svg') }}'">
            </div>
            <div class="col-lg-7">
                <div class="section-eyebrow">Tentang FLORISTKITA</div>
                <h2 class="section-title mb-3">Satu Tempat untuk Belanja Bunga &amp; Berbagi Inspirasi</h2>
                <p class="text-muted mb-3">{{ site('about_text') }}</p>
                <div class="row g-2 small mb-3">
                    <div class="col-sm-4"><div class="p-2 rounded-3 text-center" style="background:var(--cream)"><strong style="color:var(--rose-deep)">Marketplace</strong><div class="text-muted">Beli &amp; jual mudah</div></div></div>
                    <div class="col-sm-4"><div class="p-2 rounded-3 text-center" style="background:var(--cream)"><strong style="color:var(--rose-deep)">Kelola Toko</strong><div class="text-muted">Stok &amp; laporan rapi</div></div></div>
                    <div class="col-sm-4"><div class="p-2 rounded-3 text-center" style="background:var(--cream)"><strong style="color:var(--rose-deep)">Komunitas</strong><div class="text-muted">Ide &amp; tutorial bunga</div></div></div>
                </div>
                <a href="{{ route('about') }}" class="btn btn-soft-pink btn-sm">Kenali Kami Lebih Dekat →</a>
            </div>
        </div>
    </div>
</section>

{{-- KATEGORI BUNGA --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <div>
            <div class="section-eyebrow">Pilihan Lengkap</div>
            <h2 class="section-title mb-0">Kategori Rangkaian Bunga</h2>
        </div>
        <a href="{{ route('catalog') }}" class="small fw-semibold text-decoration-none">Lihat seluruh katalog →</a>
    </div>
    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-lg-5">
        @foreach ($categories as $c)
            <div class="col">
                <a class="cat-card" href="{{ route('catalog', ['category' => $c->id]) }}">
                    <div class="cat-icon"><i class="fa-solid {{ $c->icon ?: 'fa-spa' }}"></i></div>
                    <div class="fw-semibold small" style="color:var(--rose-deep)">{{ $c->name }}</div>
                    <div class="text-muted" style="font-size:0.74rem">{{ $c->products_count }} produk</div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- PRODUK UNGGULAN --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <div>
            <div class="section-eyebrow">Kurasi Terbaik</div>
            <h2 class="section-title mb-0">Produk Bunga Unggulan</h2>
        </div>
        <a href="{{ route('catalog', ['sort' => 'popular']) }}" class="small fw-semibold text-decoration-none">Lihat selengkapnya →</a>
    </div>
    <div class="row g-3 g-md-4">
        @foreach ($featured as $p)
            <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
        @endforeach
    </div>
</section>

{{-- TOKO BUNGA PILIHAN --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <div>
            <div class="section-eyebrow">Mitra Terpercaya</div>
            <h2 class="section-title mb-0">Toko Bunga Pilihan</h2>
        </div>
        <a href="{{ route('stores') }}" class="small fw-semibold text-decoration-none">Semua toko bunga →</a>
    </div>
    <div class="row g-3 g-md-4">
        @foreach ($stores as $s)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('stores.show', $s) }}" class="text-decoration-none">
                    <div class="card-soft card-store h-100 p-4 text-center">
                        @if ($s->logo_url)
                            <img src="{{ $s->logo_url }}" class="avatar-circle mx-auto mb-3" style="width:66px;height:66px" alt="{{ $s->name }}">
                        @else
                            <div class="stat-ico mx-auto mb-3" style="width:66px;height:66px;border-radius:50%;font-size:1.5rem"><i class="fa-solid fa-store"></i></div>
                        @endif
                        <h6 class="mb-1">{{ $s->name }}</h6>
                        <div class="small text-muted mb-2"><i class="fa-solid fa-location-dot me-1"></i>{{ $s->city ?: 'Indonesia' }}</div>
                        <span class="badge-soft">{{ $s->products_count }} rangkaian</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- KEUNGGULAN PLATFORM --}}
<section class="mb-5">
    <div class="text-center mb-4">
        <div class="section-eyebrow">Mengapa FLORISTKITA</div>
        <h2 class="section-title">Keunggulan Platform Kami</h2>
    </div>
    <div class="row g-3 g-md-4">
        <div class="col-md-6 col-lg-3">
            <div class="feature-card">
                <div class="feature-ico"><i class="fa-solid fa-seedling"></i></div>
                <h6 class="fw-bold mb-2">Bunga Segar Berkualitas</h6>
                <p class="small text-muted mb-0">Setiap rangkaian dikurasi dari toko bunga lokal terpercaya dengan stok yang selalu terpantau.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card">
                <div class="feature-ico"><i class="fa-solid fa-shield-halved"></i></div>
                <h6 class="fw-bold mb-2">Transaksi Aman &amp; Transparan</h6>
                <p class="small text-muted mb-0">Total pembayaran dihitung aman di server, tersedia metode Transfer Bank dan COD.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card">
                <div class="feature-ico"><i class="fa-solid fa-chart-line"></i></div>
                <h6 class="fw-bold mb-2">Dasbor Pintar Florist</h6>
                <p class="small text-muted mb-0">Pemilik toko mudah mengelola produk, stok, status pesanan, dan laporan penjualan cetak.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card">
                <div class="feature-ico"><i class="fa-solid fa-heart"></i></div>
                <h6 class="fw-bold mb-2">Komunitas Kreatif Hangat</h6>
                <p class="small text-muted mb-0">Berbagi inspirasi buket, tutorial merangkai, tips perawatan, hingga ide bisnis florist.</p>
            </div>
        </div>
    </div>
</section>

{{-- PREVIEW KOMUNITAS --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <div>
            <div class="section-eyebrow">Inspirasi Harian</div>
            <h2 class="section-title mb-0">Terbaru dari Komunitas Kreatif</h2>
        </div>
        <a href="{{ route('community') }}" class="small fw-semibold text-decoration-none">Jelajahi komunitas →</a>
    </div>
    <div class="row g-3 g-md-4">
        @foreach ($posts as $post)
            <div class="col-md-6 col-lg-3">@include('partials.post-card', ['post' => $post])</div>
        @endforeach
    </div>
</section>

{{-- TESTIMONI --}}
@if ($testimonials->count())
<section class="mb-5">
    <div class="text-center mb-4">
        <div class="section-eyebrow">Cerita Pelanggan</div>
        <h2 class="section-title">Apa Kata Mereka</h2>
    </div>
    <div class="row g-3 g-md-4">
        @foreach ($testimonials as $t)
            <div class="col-md-4">
                <div class="testimonial-card d-flex flex-column">
                    <div class="star mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fa-{{ $i <= $t->rating ? 'solid' : 'regular' }} fa-star"></i>
                        @endfor
                    </div>
                    <p class="small text-muted flex-fill mb-3">“{{ $t->comment }}”</p>
                    <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color:var(--border-soft)!important">
                        <span class="avatar-circle" style="width:36px;height:36px;font-size:0.75rem">{{ $t->user?->initials() ?? 'P' }}</span>
                        <div class="lh-sm">
                            <div class="small fw-semibold">{{ $t->user?->name ?? 'Pelanggan' }}</div>
                            <div class="text-muted" style="font-size:0.72rem">{{ $t->product?->name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- CALL TO ACTION --}}
<section class="hero-section text-center py-5">
    <h2 class="mb-2">Punya Toko Bunga atau Hobi Merangkai?</h2>
    <p class="text-muted mx-auto mb-4" style="max-width:560px">Bergabunglah bersama FLORISTKITA untuk menjangkau lebih banyak pelanggan dan saling berbagi kreasi indah bersama komunitas.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="{{ route('register') }}" class="btn btn-rose btn-lg">Daftar Gratis Sekarang</a>
        <a href="{{ route('catalog') }}" class="btn btn-cream btn-lg">Lihat Katalog Bunga</a>
    </div>
</section>
@endsection
