@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')
<div class="row align-items-center g-4 mb-5">
    <div class="col-lg-6">
        <div class="section-eyebrow">Cerita Kami</div>
        <h1 class="display-6 fw-bold mb-3">Tentang {{ site('site_name', 'FLORISTKITA') }}</h1>
        <p class="text-muted mb-3">{{ site('about_text') }}</p>
        <p class="text-muted small mb-4">Kami percaya setiap rangkaian bunga membawa pesan tulus. Karena itu FLORISTKITA hadir menghubungkan keahlian florist lokal, kemudahan transaksi online, dan kehangatan komunitas pecinta bunga di seluruh Indonesia.</p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('catalog') }}" class="btn btn-rose">Jelajahi Katalog</a>
            <a href="{{ route('community') }}" class="btn btn-outline-rose">Gabung Komunitas</a>
        </div>
    </div>
    <div class="col-lg-6">
        <img src="{{ asset('images/about-atelier.jpg') }}" class="img-fluid rounded-4 shadow-sm w-100" alt="Atelier FLORISTKITA" onerror="this.src='{{ asset('images/products/peony-meja.svg') }}'">
    </div>
</div>

<div class="row g-3 mb-5">
    @include('partials.stat', ['icon' => 'fa-box-open', 'label' => 'Produk Aktif', 'value' => $stats['products']])
    @include('partials.stat', ['icon' => 'fa-store', 'label' => 'Toko Bunga Mitra', 'value' => $stats['stores']])
    @include('partials.stat', ['icon' => 'fa-users', 'label' => 'Anggota Aktif', 'value' => $stats['members']])
    @include('partials.stat', ['icon' => 'fa-comments', 'label' => 'Postingan Komunitas', 'value' => $stats['posts']])
</div>

<div class="card-soft p-4 p-md-5">
    <h3 class="mb-4 text-center">Tiga Pilar Utama FLORISTKITA</h3>
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <div class="feature-ico mx-auto"><i class="fa-solid fa-bag-shopping"></i></div>
            <h6>Marketplace Kurasi</h6>
            <p class="small text-muted mb-0">Belanja buket mawar, lily, bunga matahari, wisuda, pernikahan, hingga hampers bunga dengan transparan.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="feature-ico mx-auto"><i class="fa-solid fa-store"></i></div>
            <h6>Dukungan Pemilik Toko</h6>
            <p class="small text-muted mb-0">Sistem pengelolaan produk, stok, pesanan, dan laporan penjualan terpadu untuk mengembangkan usaha florist.</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="feature-ico mx-auto"><i class="fa-solid fa-heart"></i></div>
            <h6>Komunitas Kreatif</h6>
            <p class="small text-muted mb-0">Wadah berbagi tips perawatan, tutorial merangkai, dekorasi bunga, serta pengalaman bisnis florist.</p>
        </div>
    </div>
    <hr class="my-4">
    <div class="row g-3 text-center small text-muted">
        <div class="col-md-4"><i class="fa-solid fa-envelope me-2" style="color:var(--dusty-rose-dark)"></i>{{ site('contact_email') }}</div>
        <div class="col-md-4"><i class="fa-solid fa-phone me-2" style="color:var(--dusty-rose-dark)"></i>{{ site('contact_phone') }}</div>
        <div class="col-md-4"><i class="fa-solid fa-location-dot me-2" style="color:var(--dusty-rose-dark)"></i>{{ site('contact_address', 'Jakarta Selatan') }}</div>
    </div>
</div>
@endsection
