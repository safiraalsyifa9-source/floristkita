@extends('layouts.panel')
@section('title', 'Detail Pesanan ' . $order->code)
@section('heading', 'Pesanan ' . $order->code)
@php
    $invoiceRoute = ['customer' => 'customer.orders.invoice', 'owner' => 'owner.orders.invoice', 'admin' => 'admin.orders.invoice'][$role];
    $backRoute = ['customer' => 'customer.orders', 'owner' => 'owner.orders', 'admin' => 'admin.orders'][$role];
    $step = $order->stepIndex();
    $steps = ['Menunggu Bayar', 'Konfirmasi', 'Diproses', 'Dikirim', 'Selesai'];
@endphp
@section('content')
<div class="card-soft p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <span class="fk-badge {{ badge_class($order->status) }} me-2">{{ order_status_label($order->status) }}</span>
            <small class="text-muted">Dipesan {{ $order->created_at->format('d M Y, H:i') }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route($invoiceRoute, $order) }}" target="_blank" class="btn btn-outline-rose btn-sm"><i class="fa-solid fa-print me-1"></i>Cetak Invoice</a>
            <a href="{{ route($backRoute) }}" class="btn btn-cream btn-sm">← Kembali</a>
        </div>
    </div>

    @if ($step >= 0)
        <div class="order-stepper">
            @foreach ($steps as $idx => $label)
                <div class="step-item {{ $idx < $step ? 'done' : ($idx === $step ? 'current' : '') }}">
                    <div class="step-dot">{!! $idx < $step ? '<i class="fa-solid fa-check"></i>' : ($idx + 1) !!}</div>
                    <div class="step-label">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-danger rounded-4 border-0 mb-0"><i class="fa-solid fa-ban me-2"></i>Pesanan ini telah dibatalkan. Stok produk telah dikembalikan otomatis.</div>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-soft p-3 p-md-4 mb-4">
            <h5 class="mb-3">Rincian Produk</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $it)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $it->product_name }}</div>
                                    @if (!$it->product || $it->product->trashed())
                                        <span class="fk-badge fk-badge-soft">produk tidak lagi tersedia</span>
                                    @endif
                                    @if ($role === 'customer' && $order->status === 'selesai' && $it->product_id && !in_array($it->product_id, $reviewed))
                                        <div><a href="{{ route('customer.reviews') }}" class="small"><i class="fa-regular fa-star me-1"></i>Tulis ulasan</a></div>
                                    @endif
                                </td>
                                <td>{{ rupiah($it->price) }}</td>
                                <td>{{ $it->quantity }}</td>
                                <td class="text-end fw-semibold">{{ rupiah($it->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end text-muted">Subtotal Produk</td><td class="text-end">{{ rupiah($order->subtotal ?: $order->items->sum('subtotal')) }}</td></tr>
                        <tr><td colspan="3" class="text-end text-muted">Ongkos Kirim ({{ ucfirst($order->shipping_method) }})</td><td class="text-end">{{ $order->shipping_cost > 0 ? rupiah($order->shipping_cost) : 'Gratis' }}</td></tr>
                        <tr><th colspan="3" class="text-end fs-6">Total Pembayaran</th><th class="text-end price fs-5">{{ rupiah($order->total) }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if ($order->payment_method === 'transfer' && $role === 'customer' && !$order->isFinal())
            <div class="card-soft p-3 p-md-4">
                <h5 class="mb-2">Pembayaran Transfer Bank</h5>
                <div class="p-3 rounded-3 mb-3 small" style="background:var(--cream);border:1px solid var(--border-soft)">
                    <div class="fw-semibold mb-1"><i class="fa-solid fa-building-columns me-1"></i>Rekening Tujuan</div>
                    <div>{{ site('bank_info') }}</div>
                    <div class="mt-1 text-muted">Kode Referensi: <strong>{{ $order->payment?->reference_code ?? $order->code }}</strong> · Nominal: <strong class="price">{{ rupiah($order->total) }}</strong></div>
                </div>
                @if ($order->payment?->proof_url)
                    <div class="mb-3">
                        <div class="small fw-semibold mb-1">Bukti Transfer Terunggah:</div>
                        <a href="{{ $order->payment->proof_url }}" target="_blank">
                            <img src="{{ $order->payment->proof_url }}" class="rounded-3 border" style="max-height:200px" alt="Bukti transfer">
                        </a>
                    </div>
                @endif
                @if (($order->payment->status ?? '') !== 'lunas')
                    <form method="POST" action="{{ route('customer.orders.proof', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">{{ $order->payment?->proof_image ? 'Ganti Bukti Transfer' : 'Unggah Bukti Transfer' }} (jpg/png/webp, maks 2 MB)</label>
                            <input type="file" name="proof_image" class="form-control" accept="image/*" required data-preview="#proofPrev">
                            <img id="proofPrev" class="d-none rounded-3 mt-2" style="max-height:160px" alt="Preview">
                        </div>
                        <div class="mb-3">
                            <input name="notes" class="form-control" placeholder="Catatan transfer (mis. nama pengirim / bank)">
                        </div>
                        <button class="btn btn-rose"><i class="fa-solid fa-upload me-1"></i>Kirim Bukti Pembayaran</button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card-soft p-3 p-md-4 mb-3 small">
            <h6 class="mb-3">Informasi Transaksi</h6>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Metode Bayar</span><strong>{{ payment_method_label($order->payment_method) }}</strong></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Status Bayar</span><span class="fk-badge {{ badge_class($order->payment->status ?? '') }}">{{ payment_status_label($order->payment->status ?? '-') }}</span></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Toko</span><strong>{{ $order->store?->name ?? '-' }}</strong></div>
            @if ($role !== 'customer')
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Pelanggan</span><strong>{{ $order->user?->name ?? '-' }}</strong></div>
            @endif
            <hr>
            <h6 class="mb-2">Pengiriman</h6>
            <div class="fw-semibold">{{ $order->shipping_name }} · {{ $order->shipping_phone }}</div>
            <div class="text-muted">{{ $order->shipping_address }}</div>
            @if ($order->notes)
                <div class="mt-2 p-2 rounded-3" style="background:var(--light-gray)"><strong>Catatan:</strong> {{ $order->notes }}</div>
            @endif

            @if ($role !== 'customer' && $order->payment?->proof_url)
                <hr>
                <h6 class="mb-2">Bukti Pembayaran Pelanggan</h6>
                <a href="{{ $order->payment->proof_url }}" target="_blank">
                    <img src="{{ $order->payment->proof_url }}" class="img-fluid rounded-3 border" alt="Bukti transfer">
                </a>
                @if ($order->payment->notes)<div class="mt-1 text-muted">{{ $order->payment->notes }}</div>@endif
            @endif
        </div>

        @if ($role === 'customer' && $order->canBeCancelledByCustomer())
            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini? Stok produk akan dikembalikan.">
                @csrf
                <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-xmark me-1"></i>Batalkan Pesanan</button>
            </form>
        @endif

        @if ($role === 'owner' && !$order->isFinal())
            <div class="card-soft p-3 p-md-4">
                <h6 class="mb-3">Kelola Pesanan</h6>
                <form method="POST" action="{{ route('owner.orders.status', $order) }}">
                    @csrf @method('PUT')
                    <label class="form-label small fw-semibold">Perbarui Status Pesanan</label>
                    <select name="status" class="form-select mb-2">
                        @foreach (\App\Models\Order::STATUSES as $s)
                            <option value="{{ $s }}" @selected($order->status === $s)>{{ order_status_label($s) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-rose w-100"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Status</button>
                </form>
                @if (($order->payment->status ?? '') !== 'lunas')
                    <form method="POST" action="{{ route('owner.orders.paid', $order) }}" class="mt-2" data-confirm="Konfirmasi bahwa pembayaran sudah diterima?">
                        @csrf
                        <button class="btn btn-outline-rose w-100"><i class="fa-solid fa-circle-check me-1"></i>Verifikasi Lunas &amp; Proses</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
