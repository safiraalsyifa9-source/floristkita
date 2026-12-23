@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="section-eyebrow">Marketplace Bunga</div>
        <h2 class="section-title mb-0">Katalog Produk</h2>
    </div>
    <span class="small text-muted">Menampilkan {{ $products->total() }} rangkaian bunga</span>
</div>

<form method="GET" class="card-soft p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-12 col-md-3">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk atau toko...">
        </div>
        <div class="col-6 col-md-2">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="store" class="form-select">
                <option value="">Semua Toko</option>
                @foreach ($stores as $st)
                    <option value="{{ $st->id }}" @selected(request('store') == $st->id)>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-1">
            <input type="number" name="min" value="{{ request('min') }}" class="form-control px-2" placeholder="Min Rp" min="0">
        </div>
        <div class="col-6 col-md-1">
            <input type="number" name="max" value="{{ request('max') }}" class="form-control px-2" placeholder="Maks" min="0">
        </div>
        <div class="col-8 col-md-2">
            <select name="sort" class="form-select">
                <option value="newest" @selected(request('sort') === 'newest')>Terbaru</option>
                <option value="popular" @selected(request('sort') === 'popular')>Terlaris</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
            </select>
        </div>
        <div class="col-4 col-md-1 d-grid">
            <button class="btn btn-rose" title="Terapkan Filter"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
    </div>
    @if (request()->anyFilled(['q', 'category', 'store', 'min', 'max', 'sort']))
        <div class="mt-2"><a href="{{ route('catalog') }}" class="small text-decoration-none"><i class="fa-solid fa-rotate-left me-1"></i>Reset semua filter</a></div>
    @endif
</form>

<div class="row g-3 g-md-4">
    @forelse ($products as $p)
        <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
    @empty
        <div class="col-12">
            <div class="card-soft p-5 text-center text-muted">
                <i class="fa-solid fa-seedling fa-2x mb-2 opacity-50"></i>
                <p class="mb-3">Tidak ada produk yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('catalog') }}" class="btn btn-outline-rose btn-sm">Tampilkan Semua Produk</a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
@endsection
