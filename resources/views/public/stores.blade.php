@extends('layouts.app')
@section('title', 'Daftar Toko Bunga')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="section-eyebrow">Mitra Florist</div>
        <h2 class="section-title mb-0">Daftar Toko Bunga</h2>
    </div>
</div>

<form method="GET" class="card-soft p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama toko atau deskripsi..."></div>
        <div class="col-md-4">
            <select name="city" class="form-select">
                <option value="">Semua Kota</option>
                @foreach ($cities as $c)
                    <option value="{{ $c }}" @selected(request('city') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Cari</button></div>
    </div>
</form>

<div class="row g-4">
    @forelse ($stores as $s)
        <div class="col-md-6 col-lg-4">
            <div class="card-soft card-store h-100 overflow-hidden d-flex flex-column">
                <div style="height:100px;background:{{ $s->banner_url ? "url('{$s->banner_url}') center/cover" : 'linear-gradient(125deg,#FDEEF2,#F9EFE4)' }}"></div>
                <div class="p-4 pt-3 d-flex flex-column flex-fill">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        @if ($s->logo_url)
                            <img src="{{ $s->logo_url }}" class="avatar-circle" style="width:52px;height:52px;margin-top:-32px;border:3px solid #fff" alt="">
                        @else
                            <div class="stat-ico" style="width:52px;height:52px;border-radius:50%;margin-top:-32px;border:3px solid #fff"><i class="fa-solid fa-store"></i></div>
                        @endif
                        <div>
                            <h5 class="mb-0">{{ $s->name }}</h5>
                            <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i>{{ $s->city ?: 'Indonesia' }}</small>
                        </div>
                    </div>
                    <p class="small text-muted flex-fill">{{ \Illuminate\Support\Str::limit($s->description, 120) }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color:var(--border-soft)!important">
                        <span class="badge-soft">{{ $s->products_count }} produk</span>
                        <a href="{{ route('stores.show', $s) }}" class="btn btn-outline-rose btn-sm">Kunjungi Toko</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">Toko bunga tidak ditemukan.</div>
    @endforelse
</div>
<div class="mt-4 d-flex justify-content-center">{{ $stores->links() }}</div>
@endsection
