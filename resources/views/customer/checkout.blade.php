@extends('layouts.customer')
@section('title', 'Checkout')
@section('heading', 'Checkout Pesanan')
@section('content')
@php
    $subtotal = $cart->total();
    $defaultShip = old('shipping_method', 'reguler');
    $defaultShipCost = (int) ($shippingOptions[$defaultShip]['cost'] ?? 15000) * max($storeCount, 1);
@endphp
<form method="POST" action="{{ route('customer.checkout.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-soft p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Data Penerima &amp; Alamat</h5>
                    <a href="{{ route('customer.addresses') }}" class="small">Kelola Alamat</a>
                </div>

                @if ($addresses->count())
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih dari Alamat Tersimpan</label>
                        <div class="d-grid gap-2">
                            @foreach ($addresses as $addr)
                                <label class="p-3 rounded-3 border d-flex gap-2 align-items-start" style="cursor:pointer;background:var(--cream);border-color:var(--border-soft)!important">
                                    <input class="form-check-input mt-1 js-address-pick" type="radio" name="address_id" value="{{ $addr->id }}"
                                           data-name="{{ $addr->recipient_name }}"
                                           data-phone="{{ $addr->phone }}"
                                           data-address="{{ $addr->formatted() }}"
                                           @checked(old('address_id', $addr->is_default ? $addr->id : null) == $addr->id)>
                                    <div class="small">
                                        <strong>{{ $addr->label }}</strong> — {{ $addr->recipient_name }} ({{ $addr->phone }})
                                        @if ($addr->is_default)<span class="badge-soft ms-1">Utama</span>@endif
                                        <div class="text-muted">{{ $addr->formatted() }}</div>
                                    </div>
                                </label>
                            @endforeach
                            <label class="p-2 px-3 rounded-3 border d-flex gap-2 align-items-center small" style="cursor:pointer">
                                <input class="form-check-input js-address-pick" type="radio" name="address_id" value="" data-name="" data-phone="" data-address="">
                                <span>Gunakan alamat baru</span>
                            </label>
                        </div>
                    </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Penerima</label>
                        <input name="shipping_name" id="shipName" class="form-control" value="{{ old('shipping_name', $addresses->first()?->recipient_name ?? auth()->user()->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. HP Penerima</label>
                        <input name="shipping_phone" id="shipPhone" class="form-control" value="{{ old('shipping_phone', $addresses->first()?->phone ?? auth()->user()->phone) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap Pengiriman</label>
                        <textarea name="shipping_address" id="shipAddress" rows="3" class="form-control" required>{{ old('shipping_address', $addresses->first()?->formatted() ?? auth()->user()->address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_address" value="1" id="saveAddr">
                            <label class="form-check-label small" for="saveAddr">Simpan alamat baru ke buku alamat saya</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan / Pesan Kartu Ucapan (opsional)</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Mis. Selamat ulang tahun! Kirim sebelum jam 14.00">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card-soft p-4 mb-4">
                <h5 class="mb-3">Metode Pengiriman</h5>
                <div class="d-grid gap-2">
                    @foreach ($shippingOptions as $key => $opt)
                        <label class="p-3 rounded-3 border d-flex justify-content-between align-items-center" style="cursor:pointer;background:var(--cream);border-color:var(--border-soft)!important">
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-check-input" type="radio" name="shipping_method" value="{{ $key }}" data-cost="{{ $opt['cost'] }}" @checked($defaultShip === $key)>
                                <i class="fa-solid {{ $opt['icon'] }}" style="color:var(--dusty-rose-dark)"></i>
                                <span class="small fw-semibold">{{ $opt['label'] }}</span>
                            </div>
                            <span class="small fw-bold">{{ $opt['cost'] === 0 ? 'Gratis' : rupiah($opt['cost']) }}@if ($storeCount > 1 && $opt['cost'] > 0) <small class="text-muted">× {{ $storeCount }} toko</small>@endif</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card-soft p-4">
                <h5 class="mb-3">Metode Pembayaran</h5>
                <div class="d-grid gap-2">
                    <label class="p-3 rounded-3 border d-flex gap-2 align-items-start" style="cursor:pointer;background:var(--cream);border-color:var(--border-soft)!important">
                        <input class="form-check-input mt-1" type="radio" name="payment_method" value="transfer" @checked(old('payment_method', 'transfer') === 'transfer')>
                        <div class="small">
                            <strong>Transfer Bank Manual</strong>
                            <div class="text-muted">{{ site('bank_info') }}. Anda dapat mengunggah bukti transfer pada halaman detail pesanan.</div>
                        </div>
                    </label>
                    <label class="p-3 rounded-3 border d-flex gap-2 align-items-start" style="cursor:pointer;background:var(--cream);border-color:var(--border-soft)!important">
                        <input class="form-check-input mt-1" type="radio" name="payment_method" value="cod" @checked(old('payment_method') === 'cod')>
                        <div class="small">
                            <strong>COD (Bayar di Tempat)</strong>
                            <div class="text-muted">Bayar tunai langsung saat rangkaian bunga diterima.</div>
                        </div>
                    </label>
                    @if ($gatewayConfigured)
                        <label class="p-3 rounded-3 border d-flex gap-2 align-items-start" style="cursor:pointer;background:var(--cream);border-color:var(--border-soft)!important">
                            <input class="form-check-input mt-1" type="radio" name="payment_method" value="gateway" @checked(old('payment_method') === 'gateway')>
                            <div class="small">
                                <strong>Payment Gateway Otomatis (Midtrans)</strong>
                                <div class="text-muted">Bayar menggunakan QRIS, Virtual Account, atau e-wallet.</div>
                            </div>
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft p-4 position-sticky" style="top:90px">
                <h5 class="mb-3">Ringkasan Pesanan</h5>
                @foreach ($cart->items as $i)
                    <div class="d-flex justify-content-between align-items-center small mb-2 gap-2">
                        <div class="text-truncate">
                            <strong>{{ $i->product->name }}</strong>
                            <div class="text-muted" style="font-size:0.74rem">{{ $i->product->store->name }} × {{ $i->quantity }}</div>
                        </div>
                        <span class="text-nowrap">{{ rupiah($i->product->price * $i->quantity) }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Subtotal Produk</span>
                    <span id="coSubtotal" data-value="{{ $subtotal }}" data-stores="{{ max($storeCount, 1) }}">{{ rupiah($subtotal) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Ongkos Kirim ({{ $storeCount }} toko)</span>
                    <span id="coShipping">{{ $defaultShipCost === 0 ? 'Gratis' : rupiah($defaultShipCost) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <strong>Total Pembayaran</strong>
                    <strong id="coTotal" class="price fs-4">{{ rupiah($subtotal + $defaultShipCost) }}</strong>
                </div>
                <button class="btn btn-rose w-100 py-2 mb-2"><i class="fa-solid fa-lock me-2"></i>Buat Pesanan Sekarang</button>
                <p class="small text-muted text-center mb-0">Harga dan total pembayaran diverifikasi ulang di server untuk mencegah manipulasi.</p>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.querySelectorAll('.js-address-pick').forEach(r => {
    r.addEventListener('change', () => {
        if (r.value) {
            document.getElementById('shipName').value = r.dataset.name;
            document.getElementById('shipPhone').value = r.dataset.phone;
            document.getElementById('shipAddress').value = r.dataset.address;
        }
    });
});
</script>
@endpush
@endsection
