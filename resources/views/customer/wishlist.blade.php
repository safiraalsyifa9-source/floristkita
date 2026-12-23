@extends('layouts.customer')
@section('title', 'Wishlist')
@section('heading', 'Wishlist Saya')
@section('content')
@if ($items->isEmpty())
    <div class="card-soft p-5 text-center">
        <i class="fa-regular fa-heart fa-3x mb-3 opacity-25" style="color:var(--dusty-rose-dark)"></i>
        <h5>Wishlist Anda masih kosong</h5>
        <p class="small text-muted mb-4">Simpan rangkaian bunga favorit Anda dengan menekan tombol hati di halaman katalog.</p>
        <a href="{{ route('catalog') }}" class="btn btn-rose">Jelajahi Katalog</a>
    </div>
@else
    <div class="row g-3 g-md-4">
        @foreach ($items as $w)
            @if ($w->product)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('partials.product-card', ['p' => $w->product, 'wishlisted' => [$w->product_id]])
                </div>
            @endif
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $items->links() }}</div>
@endif
@endsection
