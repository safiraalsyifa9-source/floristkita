@extends('layouts.app')
@section('title', $store->name)
@section('content')
<div class="card-soft overflow-hidden mb-4">
    <div style="height:170px;background:{{ $store->banner_url ? "url('{$store->banner_url}') center/cover" : 'linear-gradient(125deg,#FDEEF2,#FFF8F0,#F4A7B9)' }}"></div>
    <div class="p-4 d-flex flex-column flex-md-row align-items-md-center gap-3 justify-content-between">
        <div class="d-flex align-items-center gap-3">
            @if ($store->logo_url)
                <img src="{{ $store->logo_url }}" class="avatar-circle" style="width:76px;height:76px;border:4px solid #fff;margin-top:-44px" alt="{{ $store->name }}">
            @else
                <div class="stat-ico" style="width:76px;height:76px;border-radius:50%;font-size:1.8rem;border:4px solid #fff;margin-top:-44px"><i class="fa-solid fa-store"></i></div>
            @endif
            <div>
                <h2 class="h3 mb-1">{{ $store->name }}</h2>
                <div class="small text-muted">
                    <i class="fa-solid fa-location-dot me-1"></i>{{ $store->address ?: '-' }} {{ $store->city ? '· ' . $store->city : '' }}
                    &nbsp;·&nbsp; <i class="fa-solid fa-phone me-1"></i>{{ $store->phone ?: '-' }}
                    @if ($rating > 0)
                        &nbsp;·&nbsp; <i class="fa-solid fa-star star"></i> {{ number_format($rating, 1) }}
                    @endif
                </div>
            </div>
        </div>
        <span class="badge-soft align-self-start align-self-md-center">{{ $products->total() }} Produk</span>
    </div>
    @if ($store->description)
        <div class="px-4 pb-4 small text-muted">{{ $store->description }}</div>
    @endif
</div>

<div class="row g-3 g-md-4">
    @forelse ($products as $p)
        <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card', ['p' => $p])</div>
    @empty
        <div class="col-12"><div class="card-soft p-5 text-center text-muted">Toko ini belum memiliki produk aktif.</div></div>
    @endforelse
</div>
<div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
@endsection
