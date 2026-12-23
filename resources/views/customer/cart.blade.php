@extends('layouts.customer')
@section('title', 'Keranjang Belanja')
@section('heading', 'Keranjang Belanja')
@section('content')
@if ($cart->items->isEmpty())
    <div class="card-soft p-5 text-center">
        <i class="fa-solid fa-cart-shopping fa-3x mb-3 opacity-25" style="color:var(--dusty-rose-dark)"></i>
        <h5>Keranjang Anda masih kosong</h5>
        <p class="small text-muted mb-4">Temukan buket mawar, bunga matahari, lily, dan rangkaian segar lainnya di katalog kami.</p>
        <a href="{{ route('catalog') }}" class="btn btn-rose">Mulai Berbelanja</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach ($grouped as $storeId => $items)
                @php $storeName = $items->first()->product->store->name ?? 'Toko Bunga'; @endphp
                <div class="card-soft p-3 mb-3">
                    <div class="fw-semibold mb-2 pb-2 border-bottom" style="color:var(--rose-deep);border-color:var(--border-soft)!important">
                        <i class="fa-solid fa-store me-1" style="color:var(--dusty-rose)"></i>{{ $storeName }}
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <tbody>
                                @foreach ($items as $i)
                                    <tr>
                                        <td style="min-width:220px">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img src="{{ $i->product->image_url }}" width="62" height="62" class="rounded-3 border" style="object-fit:cover" alt="">
                                                <div>
                                                    <a href="{{ route('product.show', $i->product) }}" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $i->product->name }}</a>
                                                    <div class="small text-muted">{{ rupiah($i->product->price) }} · Stok: {{ $i->product->stock }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="width:155px">
                                            <form method="POST" action="{{ route('customer.cart.update', $i) }}" class="d-flex gap-1">
                                                @csrf @method('PUT')
                                                <input type="number" name="quantity" value="{{ $i->quantity }}" min="1" max="{{ max($i->product->stock, 1) }}" class="form-control form-control-sm">
                                                <button class="btn btn-sm btn-outline-rose" title="Perbarui jumlah"><i class="fa-solid fa-rotate"></i></button>
                                            </form>
                                        </td>
                                        <td class="text-end price text-nowrap">{{ rupiah($i->product->price * $i->quantity) }}</td>
                                        <td class="text-end" style="width:48px">
                                            <form method="POST" action="{{ route('customer.cart.remove', $i) }}" data-confirm="Hapus produk ini dari keranjang?">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div class="card-soft p-4 position-sticky" style="top:90px">
                <h5 class="mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Total Barang ({{ $cart->items->sum('quantity') }})</span>
                    <span>{{ rupiah($cart->total()) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Jumlah Toko</span>
                    <span>{{ $grouped->count() }} toko</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <strong>Subtotal</strong>
                    <strong class="price fs-4">{{ rupiah($cart->total()) }}</strong>
                </div>
                <p class="small text-muted mb-3">Ongkos kirim dihitung pada halaman checkout. Jika berisi produk dari beberapa toko, pesanan otomatis dipisah per toko.</p>
                <a href="{{ route('customer.checkout') }}" class="btn btn-rose w-100 mb-2">Lanjut ke Checkout →</a>
                <a href="{{ route('catalog') }}" class="btn btn-cream w-100">Lanjut Belanja</a>
            </div>
        </div>
    </div>
@endif
@endsection
