@extends('layouts.base')
@section('body')
@php
    $pendingReports = 0;
    try { $pendingReports = \App\Models\PostReport::where('status', 'pending')->count(); } catch (\Throwable $e) {}
    $notifCount = unread_notif_count();
@endphp
<div class="panel-wrap">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar sidebar-admin">
        <a href="{{ route('home') }}" class="brand d-flex mb-1 text-decoration-none">
            <span class="brand-mark"><i class="fa-solid fa-spa"></i></span>
            <span class="sidebar-title">FLORISTKITA</span>
        </a>
        <div class="small mb-3" style="color:#E7CBD2"><i class="fa-solid fa-shield-halved me-1"></i>Panel Administrator</div>

        <nav class="nav flex-column">
            <div class="nav-section">Ikhtisar</div>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high"></i>Dashboard Admin</a>
            <a class="nav-link {{ request()->routeIs('admin.report') ? 'active' : '' }}" href="{{ route('admin.report') }}"><i class="fa-solid fa-chart-pie"></i>Laporan Sistem</a>

            <div class="nav-section">Pengguna &amp; Toko</div>
            <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="fa-solid fa-users"></i>Kelola Pengguna</a>
            <a class="nav-link {{ request()->routeIs('admin.owners') ? 'active' : '' }}" href="{{ route('admin.owners') }}"><i class="fa-solid fa-user-tie"></i>Pemilik Toko</a>
            <a class="nav-link {{ request()->routeIs('admin.stores') ? 'active' : '' }}" href="{{ route('admin.stores') }}"><i class="fa-solid fa-shop"></i>Kelola Toko</a>

            <div class="nav-section">Marketplace</div>
            <a class="nav-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}"><i class="fa-solid fa-tags"></i>Kelola Kategori</a>
            <a class="nav-link {{ request()->routeIs('admin.products') ? 'active' : '' }}" href="{{ route('admin.products') }}"><i class="fa-solid fa-box-open"></i>Kelola Produk</a>
            <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}"><i class="fa-solid fa-receipt"></i>Kelola Pesanan</a>

            <div class="nav-section">Komunitas</div>
            <a class="nav-link {{ request()->routeIs('admin.community') ? 'active' : '' }}" href="{{ route('admin.community') }}">
                <i class="fa-solid fa-comments"></i><span class="flex-fill">Kelola Komunitas</span>
                @if ($pendingReports > 0)<span class="badge bg-danger rounded-pill">{{ $pendingReports }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.comments') ? 'active' : '' }}" href="{{ route('admin.comments') }}"><i class="fa-regular fa-comment-dots"></i>Kelola Komentar</a>

            <div class="nav-section">Sistem</div>
            <a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear"></i>Pengaturan Website</a>
            <a class="nav-link {{ request()->routeIs('notifications') ? 'active' : '' }}" href="{{ route('notifications') }}">
                <i class="fa-regular fa-bell"></i><span class="flex-fill">Notifikasi</span>
                @if ($notifCount > 0)<span class="badge bg-warning text-dark rounded-pill">{{ $notifCount }}</span>@endif
            </a>
            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><i class="fa-solid fa-user-pen"></i>Profil Akun</a>
            <a class="nav-link" href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i>Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <div class="panel-main">
        <header class="panel-top d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-cream btn-sm d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
                <h5 class="mb-0">@yield('heading', 'Dashboard Admin')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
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
                        <div style="font-size:0.7rem" class="text-muted">Administrator</div>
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
