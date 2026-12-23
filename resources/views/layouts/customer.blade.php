@extends('layouts.base')
@section('body')
@php
    $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
    $wishCount = auth()->user()->wishlists()->count();
    $notifCount = unread_notif_count();
@endphp
<div class="panel-wrap">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar sidebar-customer">
        <a href="{{ route('home') }}" class="brand d-flex mb-2 text-decoration-none">
            <span class="brand-mark"><i class="fa-solid fa-spa"></i></span>
            <span>FLORISTKITA</span>
        </a>
        <div class="small text-muted mb-2 ps-1">Akun Pelanggan</div>

        <nav class="nav flex-column">
            <div class="nav-section">Ringkasan</div>
            <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-gauge-high"></i>Dashboard</a>
            <a class="nav-link" href="{{ route('catalog') }}"><i class="fa-solid fa-seedling"></i>Jelajahi Katalog</a>

            <div class="nav-section">Belanja</div>
            <a class="nav-link {{ request()->routeIs('customer.cart', 'customer.checkout') ? 'active' : '' }}" href="{{ route('customer.cart') }}">
                <i class="fa-solid fa-cart-shopping"></i><span class="flex-fill">Keranjang</span>
                @if ($cartCount > 0)<span class="badge rounded-pill" style="background:var(--dusty-rose-dark)">{{ $cartCount }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('customer.orders*') ? 'active' : '' }}" href="{{ route('customer.orders') }}"><i class="fa-solid fa-bag-shopping"></i>Riwayat Pesanan</a>
            <a class="nav-link {{ request()->routeIs('customer.wishlist') ? 'active' : '' }}" href="{{ route('customer.wishlist') }}">
                <i class="fa-regular fa-heart"></i><span class="flex-fill">Wishlist</span>
                <span id="navWishlistBadge" class="badge rounded-pill {{ $wishCount < 1 ? 'd-none' : '' }}" style="background:var(--soft-pink);color:var(--rose-deep)">{{ $wishCount }}</span>
            </a>
            <a class="nav-link {{ request()->routeIs('customer.addresses') ? 'active' : '' }}" href="{{ route('customer.addresses') }}"><i class="fa-solid fa-location-dot"></i>Alamat Pengiriman</a>
            <a class="nav-link {{ request()->routeIs('customer.reviews') ? 'active' : '' }}" href="{{ route('customer.reviews') }}"><i class="fa-regular fa-star"></i>Ulasan Produk</a>

            <div class="nav-section">Komunitas &amp; Akun</div>
            <a class="nav-link {{ request()->routeIs('customer.community') ? 'active' : '' }}" href="{{ route('customer.community') }}"><i class="fa-solid fa-comments"></i>Komunitas Saya</a>
            <a class="nav-link {{ request()->routeIs('notifications') ? 'active' : '' }}" href="{{ route('notifications') }}">
                <i class="fa-regular fa-bell"></i><span class="flex-fill">Notifikasi</span>
                @if ($notifCount > 0)<span class="badge bg-danger rounded-pill">{{ $notifCount }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><i class="fa-solid fa-user-pen"></i>Profil Pengguna</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <div class="panel-main">
        <header class="panel-top d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-cream btn-sm d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
                <h5 class="mb-0">@yield('heading', 'Dashboard Pelanggan')</h5>
            </div>
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('customer.cart') }}" class="nav-icon-btn" title="Keranjang">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @if ($cartCount > 0)<span class="nav-badge">{{ $cartCount }}</span>@endif
                </a>
                <a href="{{ route('notifications') }}" class="nav-icon-btn" title="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                    @if ($notifCount > 0)<span class="nav-badge">{{ $notifCount }}</span>@endif
                </a>
                <div class="d-flex align-items-center gap-2">
                    @if (auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" class="avatar-circle" style="width:36px;height:36px" alt="">
                    @else
                        <span class="avatar-circle" style="width:36px;height:36px;font-size:0.78rem">{{ auth()->user()->initials() }}</span>
                    @endif
                    <div class="d-none d-sm-block lh-sm">
                        <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                        <div style="font-size:0.7rem" class="text-muted">Pelanggan</div>
                    </div>
                </div>
            </div>
        </header>
        <div class="p-3 p-md-4">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
@endsection
