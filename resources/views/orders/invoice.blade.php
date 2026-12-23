@extends('layouts.base')
@section('title', 'Invoice ' . $order->code)
@section('body')
<div class="container py-4" style="max-width:780px">
    <div class="no-print d-flex justify-content-between mb-3">
        <a href="javascript:history.back()" class="btn btn-cream btn-sm">← Kembali</a>
        <button onclick="window.print()" class="btn btn-rose btn-sm"><i class="fa-solid fa-print me-1"></i>Cetak / Simpan PDF</button>
    </div>
    <div class="card-soft p-4 p-md-5 bg-white">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 border-bottom">
            <div>
                <h3 class="mb-0" style="color:var(--rose-deep)"><i class="fa-solid fa-spa me-1"></i>{{ site('site_name', 'FLORISTKITA') }}</h3>
                <div class="small text-muted">{{ $order->store?->name }} · {{ $order->store?->city ?: site('contact_address') }}</div>
            </div>
            <div class="text-md-end">
                <div class="fw-bold fs-5">INVOICE</div>
                <div class="small">{{ $order->code }}</div>
                <div class="small text-muted">{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>

        <div class="row g-3 my-3 small">
            <div class="col-6">
                <div class="text-muted text-uppercase fw-bold" style="font-size:0.7rem">Penerima</div>
                <div class="fw-semibold">{{ $order->shipping_name }}</div>
                <div>{{ $order->shipping_phone }}</div>
                <div>{{ $order->shipping_address }}</div>
            </div>
            <div class="col-6 text-end">
                <div class="text-muted text-uppercase fw-bold" style="font-size:0.7rem">Pembayaran</div>
                <div class="fw-semibold">{{ payment_method_label($order->payment_method) }}</div>
                <div>Status Bayar: <strong>{{ payment_status_label($order->payment->status ?? '-') }}</strong></div>
                <div>Status Pesanan: <strong>{{ order_status_label($order->status) }}</strong></div>
            </div>
        </div>

        <table class="table table-bordered align-middle mt-3">
            <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
                @foreach ($order->items as $it)
                    <tr>
                        <td>{{ $it->product_name }}</td>
                        <td class="text-end">{{ rupiah($it->price) }}</td>
                        <td class="text-center">{{ $it->quantity }}</td>
                        <td class="text-end">{{ rupiah($it->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ rupiah($order->subtotal ?: $order->items->sum('subtotal')) }}</td></tr>
                <tr><td colspan="3" class="text-end">Ongkos Kirim ({{ ucfirst($order->shipping_method) }})</td><td class="text-end">{{ $order->shipping_cost > 0 ? rupiah($order->shipping_cost) : 'Gratis' }}</td></tr>
                <tr><th colspan="3" class="text-end fs-6">Total</th><th class="text-end fs-5" style="color:var(--rose-deep)">{{ rupiah($order->total) }}</th></tr>
            </tfoot>
        </table>

        @if ($order->notes)
            <div class="small mt-3 p-2 rounded-3" style="background:var(--cream)"><strong>Catatan / Kartu Ucapan:</strong> {{ $order->notes }}</div>
        @endif
        <p class="small text-muted text-center mt-4 mb-0">Terima kasih telah berbelanja di {{ site('site_name', 'FLORISTKITA') }}. Hubungi {{ site('contact_email') }} bila memerlukan bantuan.</p>
    </div>
</div>
@endsection
