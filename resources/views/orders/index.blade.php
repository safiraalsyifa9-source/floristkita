@extends('layouts.panel')
@section('title', 'Pesanan')
@section('heading', $role === 'owner' ? (request()->routeIs('owner.transactions') ? 'Riwayat Transaksi' : 'Kelola Pesanan') : ($role === 'admin' ? 'Kelola Pesanan & Transaksi' : 'Riwayat Pesanan'))
@php
    $showRoute = ['customer' => 'customer.orders.show', 'owner' => 'owner.orders.show', 'admin' => 'admin.orders.show'][$role];
    $invoiceRoute = ['customer' => 'customer.orders.invoice', 'owner' => 'owner.orders.invoice', 'admin' => 'admin.orders.invoice'][$role];
@endphp
@section('content')
@if (!request()->routeIs('owner.transactions'))
<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2 align-items-center">
        @if ($role !== 'customer')
            <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode pesanan atau nama pelanggan..."></div>
        @endif
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Order::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ order_status_label($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-rose flex-fill"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            <a href="{{ url()->current() }}" class="btn btn-cream">Reset</a>
        </div>
    </div>
</form>
@endif

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    @if ($role !== 'customer')<th>Pelanggan</th>@endif
                    @if ($role !== 'owner')<th>Toko</th>@endif
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td class="fw-semibold" style="color:var(--rose-deep)">{{ $o->code }}</td>
                        <td class="small">{{ $o->created_at->format('d M Y H:i') }}</td>
                        @if ($role !== 'customer')<td>{{ $o->user?->name ?? '-' }}</td>@endif
                        @if ($role !== 'owner')<td>{{ $o->store?->name ?? '-' }}</td>@endif
                        <td class="price text-nowrap">{{ rupiah($o->total) }}</td>
                        <td><span class="fk-badge {{ badge_class($o->payment->status ?? '') }}">{{ payment_status_label($o->payment->status ?? '-') }}</span></td>
                        <td><span class="fk-badge {{ badge_class($o->status) }}">{{ order_status_label($o->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route($showRoute, $o) }}" class="btn btn-sm btn-outline-rose">Detail</a>
                            <a href="{{ route($invoiceRoute, $o) }}" target="_blank" class="btn btn-sm btn-cream" title="Cetak Invoice"><i class="fa-solid fa-print"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
