@extends('layouts.customer')
@section('title', 'Ulasan Produk')
@section('heading', 'Ulasan Produk')
@section('content')
<p class="small text-muted mb-3">Berikan rating dan ulasan untuk produk dari pesanan Anda yang sudah selesai.</p>
@forelse ($products as $p)
    @php $r = $mine[$p->id] ?? null; @endphp
    <div class="card-soft p-3 p-md-4 mb-3">
        <div class="d-flex flex-column flex-md-row gap-3">
            <img src="{{ $p->image_url }}" width="78" height="78" class="rounded-3 border" style="object-fit:cover" alt="">
            <form method="POST" action="{{ route('customer.reviews.store', $p) }}" class="flex-fill">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                    <div>
                        <strong style="color:var(--rose-deep)">{{ $p->name }}</strong>
                        <span class="small text-muted">· {{ $p->store?->name }}</span>
                    </div>
                    @if ($r)<span class="fk-badge fk-badge-success">Sudah diulas ({{ $r->rating }} ★)</span>@endif
                </div>
                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="rating" class="form-select">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(($r->rating ?? 5) == $i)>{{ $i }} Bintang ★</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-7">
                        <input name="comment" class="form-control" value="{{ $r->comment ?? '' }}" placeholder="Ceritakan pengalaman Anda tentang kesegaran bunga & pengiriman...">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-rose">{{ $r ? 'Perbarui' : 'Kirim' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@empty
    <div class="card-soft p-5 text-center text-muted">
        <i class="fa-regular fa-star fa-2x mb-2 opacity-50"></i>
        <p class="mb-0">Belum ada produk dari pesanan selesai yang dapat diulas.</p>
    </div>
@endforelse
@endsection
