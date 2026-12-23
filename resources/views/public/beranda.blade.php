@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="card-soft p-4 mb-4" style="background:linear-gradient(125deg,#FDEEF2,#FFF8F0)">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="section-eyebrow">Beranda FLORISTKITA</div>
            <h2 class="mb-1">Temukan Rangkaian Bunga Favoritmu</h2>
            <p class="small text-muted mb-0">Telusuri produk terpopuler, rilisan terbaru, dan inspirasi kreatif dari sesama pecinta bunga.</p>
        </div>
        <div class="col-lg-4">
            <form method="GET" action="{{ route('catalog') }}" class="d-flex gap-2">
                <input name="q" class="form-control" placeholder="Cari buket, lily, mawar...">
                <button class="btn btn-rose px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mb-4">
    @foreach ($categories as $c)
        <a href="{{ route('catalog', ['category' => $c->id]) }}" class="btn btn-cream btn-sm">
            <i class="fa-solid {{ $c->icon ?: 'fa-spa' }} me-1" style="color:var(--dusty-rose-dark)"></i>{{ $c->name }}
        </a>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
    <h3 class="section-title mb-0">Rangkaian Terpopuler</h3>
    <a href="{{ route('catalog', ['sort' => 'popular']) }}" class="small fw-semibold">Lihat semua →</a>
</div>
<div class="row g-3 g-md-4 mb-5">
    @foreach ($popular as $p)
        <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
    <h3 class="section-title mb-0">Terbaru di Marketplace</h3>
    <a href="{{ route('catalog') }}" class="small fw-semibold">Lihat semua →</a>
</div>
<div class="row g-3 g-md-4 mb-5">
    @foreach ($latest as $p)
        <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
    <h3 class="section-title mb-0">Postingan Komunitas Pilihan</h3>
    <a href="{{ route('community') }}" class="small fw-semibold">Buka komunitas →</a>
</div>
<div class="row g-3 g-md-4">
    @foreach ($posts as $post)
        <div class="col-md-6 col-lg-4">@include('partials.post-card', ['post' => $post])</div>
    @endforeach
</div>
@endsection
