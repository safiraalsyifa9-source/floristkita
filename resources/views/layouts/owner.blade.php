@extends('layouts.base')
@section('body')
@php
    $ownerStore = auth()->user()->store;
    $notifCount = unread_notif_count();
    $pendingCount = $ownerStore ? $ownerStore->orders()->whereIn('status', ['menunggu_pembayaran', 'menunggu_konfirmasi'])->count() : 0;
@endphp
<div class="panel-wrap">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar sidebar-owner">
        <a href="{{ route('home') }}" class="brand d-flex mb-2 text-decoration-none">
            <span class="brand-mark"><i class="fa-solid fa-spa"></i></span>
            <span>FLORISTKITA</span>
        </a>
        <div class="p-2 rounded-3 mb-2" style="background:var(--soft-pink-light);border:1px solid var(--border-soft)">
            <div class="small fw-bold text-truncate" style="color:var(--rose-deep)"><i class="fa-solid fa-store me-1"></i>{{ $ownerStore->name ?? 'Toko Saya' }}</div>
            <div style="font-size:0.72rem" class="text-muted">Panel Pemilik Toko</div>
        </div>

        <nav class="nav flex-column">
            <div class="nav-section">Ringkasan</div>
            <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}"><i class="fa-solid fa-gauge-high"></i>Dashboard Toko</a>
            <a class="nav-link {{ request()->routeIs('owner.store') ? 'active' : '' }}" href="{{ route('owner.store') }}"><i class="fa-solid fa-store"></i>Profil Toko</a>

            <div class="nav-section">Katalog &amp; Stok</div>
            <a class="nav-link {{ request()->routeIs('owner.products.index', 'owner.products.edit') ? 'active' : '' }}" href="{{ route('owner.products.index') }}"><i class="fa-solid fa-box-open"></i>Kelola Produk</a>
            <a class="nav-link {{ request()->routeIs('owner.products.create') ? 'active' : '' }}" href="{{ route('owner.products.create') }}"><i class="fa-solid fa-circle-plus"></i>Tambah Produk</a>
            <a class="nav-link {{ request()->routeIs('owner.categories') ? 'active' : '' }}" href="{{ route('owner.categories') }}"><i class="fa-solid fa-tags"></i>Kelola Kategori</a>
            <a class="nav-link {{ request()->routeIs('owner.stocks') ? 'active' : '' }}" href="{{ route('owner.stocks') }}"><i class="fa-solid fa-boxes-stacked"></i>Kelola Stok</a>

            <div class="nav-section">Transaksi</div>
            <a class="nav-link {{ request()->routeIs('owner.orders', 'owner.orders.show') ? 'active' : '' }}" href="{{ route('owner.orders') }}">
                <i class="fa-solid fa-clipboard-list"></i><span class="flex-fill">Kelola Pesanan</span>
                @if ($pendingCount > 0)<span class="badge rounded-pill" style="background:var(--dusty-rose-dark)">{{ $pendingCount }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('owner.transactions') ? 'active' : '' }}" href="{{ route('owner.transactions') }}"><i class="fa-solid fa-clock-rotate-left"></i>Riwayat Transaksi</a>
            <a class="nav-link {{ request()->routeIs('owner.report') ? 'active' : '' }}" href="{{ route('owner.report') }}"><i class="fa-solid fa-chart-line"></i>Laporan Penjualan</a>

            <div class="nav-section">Komunitas &amp; Akun</div>
            <a class="nav-link {{ request()->routeIs('owner.community') ? 'active' : '' }}" href="{{ route('owner.community') }}"><i class="fa-solid fa-feather-pointed"></i>Postingan Toko</a>
            <a class="nav-link {{ request()->routeIs('notifications') ? 'active' : '' }}" href="{{ route('notifications') }}">
                <i class="fa-regular fa-bell"></i><span class="flex-fill">Notifikasi</span>
                @if ($notifCount > 0)<span class="badge bg-danger rounded-pill">{{ $notifCount }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><i class="fa-solid fa-user-pen"></i>Profil Akun</a>
            <a class="nav-link" href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i>Lihat Marketplace</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <div class="panel-main">
        <header class="panel-top d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-cream btn-sm d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
                <h5 class="mb-0">@yield('heading', 'Dashboard Toko')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if ($ownerStore)
                    <a href="{{ route('stores.show', $ownerStore) }}" class="btn btn-soft-pink btn-sm d-none d-md-inline-flex"><i class="fa-solid fa-eye me-1"></i>Lihat Toko</a>
                @endif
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
                        <div style="font-size:0.7rem" class="text-muted">Pemilik Toko</div>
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
