@extends('layouts.base')
@section('body')
@php
    $navCartCount = 0;
    $navWishCount = 0;
    $navNotifCount = 0;
    if (auth()->check()) {
        $navNotifCount = unread_notif_count();
        if (auth()->user()->isCustomer()) {
            $navCartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
            $navWishCount = auth()->user()->wishlists()->count();
        }
    }
@endphp
<nav class="navbar navbar-expand-lg navbar-fk sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">
            <span class="brand-mark"><i class="fa-solid fa-spa"></i></span>
            <span>{{ site('site_name', 'FLORISTKITA') }}</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#fkNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="fkNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalog', 'product.show') ? 'active' : '' }}" href="{{ route('catalog') }}">Katalog</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('stores', 'stores.show') ? 'active' : '' }}" href="{{ route('stores') }}">Toko Bunga</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('community*', 'author.show') ? 'active' : '' }}" href="{{ route('community') }}">Komunitas</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
            </ul>
            <div class="d-flex gap-2 align-items-center flex-wrap">
                @auth
                    @if (auth()->user()->isCustomer())
                        <a class="nav-icon-btn" href="{{ route('customer.wishlist') }}" title="Wishlist">
                            <i class="fa-regular fa-heart"></i>
                            <span id="navWishlistBadge" class="nav-badge {{ $navWishCount < 1 ? 'd-none' : '' }}">{{ $navWishCount }}</span>
                        </a>
                        <a class="nav-icon-btn" href="{{ route('customer.cart') }}" title="Keranjang">
                            <i class="fa-solid fa-cart-shopping"></i>
                            @if ($navCartCount > 0)<span class="nav-badge">{{ $navCartCount }}</span>@endif
                        </a>
                    @endif
                    <a class="nav-icon-btn" href="{{ route('notifications') }}" title="Notifikasi">
                        <i class="fa-regular fa-bell"></i>
                        @if ($navNotifCount > 0)<span class="nav-badge">{{ $navNotifCount }}</span>@endif
                    </a>
                    <a class="btn btn-rose btn-sm" href="{{ route('dashboard') }}">
                        <i class="fa-solid fa-gauge-high me-1"></i>Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
                        <button class="btn btn-cream btn-sm" title="Keluar"><i class="fa-solid fa-right-from-bracket"></i></button>
                    </form>
                @else
                    <a class="btn btn-outline-rose btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-rose btn-sm" href="{{ route('register') }}">Registrasi</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="site-footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="brand text-white mb-2">
                    <span class="brand-mark"><i class="fa-solid fa-spa"></i></span>
                    <span class="text-white">{{ site('site_name', 'FLORISTKITA') }}</span>
                </a>
                <p class="small opacity-75 mt-2 mb-3">{{ site('site_tagline', 'Platform Komunitas Kreatif dan Marketplace Toko Bunga') }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('community') }}" class="btn btn-sm btn-outline-light rounded-circle btn-icon" aria-label="Komunitas"><i class="fa-solid fa-comments"></i></a>
                    <a href="{{ route('catalog') }}" class="btn btn-sm btn-outline-light rounded-circle btn-icon" aria-label="Katalog"><i class="fa-solid fa-store"></i></a>
                    <a href="{{ route('about') }}" class="btn btn-sm btn-outline-light rounded-circle btn-icon" aria-label="Tentang"><i class="fa-solid fa-circle-info"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white mb-3">Marketplace</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}">Katalog Produk</a></li>
                    <li><a href="{{ route('stores') }}">Toko Bunga</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white mb-3">Komunitas & Info</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('community') }}">Komunitas Kreatif</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('register') }}">Gabung Jadi Florist</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white mb-3">Kontak</h6>
                <ul class="list-unstyled small d-grid gap-2 opacity-85">
                    <li><i class="fa-solid fa-envelope me-2"></i>{{ site('contact_email') }}</li>
                    <li><i class="fa-solid fa-phone me-2"></i>{{ site('contact_phone') }}</li>
                    <li><i class="fa-solid fa-location-dot me-2"></i>{{ site('contact_address', 'Pidie, Sigli') }}</li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between small opacity-75 gap-2">
            <span>&copy; {{ date('Y') }} {{ site('site_name', 'FLORISTKITA') }}. Seluruh hak cipta dilindungi.</span>
            <span></span>
        </div>
    </div>
</footer>
@endsection
