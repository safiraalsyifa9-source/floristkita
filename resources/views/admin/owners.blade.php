@extends('layouts.admin')
@section('title', 'Pemilik Toko')
@section('heading', 'Kelola Akun Pemilik Toko')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="small text-muted mb-0">Daftar akun pemilik toko bunga beserta ringkasan toko, produk, dan transaksi.</p>
    <a href="{{ route('admin.users') }}" class="btn btn-rose btn-sm"><i class="fa-solid fa-user-plus me-1"></i>Tambah di Kelola Pengguna</a>
</div>

<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-10"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email pemilik toko..."></div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Cari</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Pemilik</th><th>Toko</th><th>Kota</th><th class="text-center">Produk</th><th class="text-center">Pesanan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($owners as $o)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $o->name }}</div>
                            <div class="small text-muted">{{ $o->email }} · {{ $o->phone ?: '-' }}</div>
                        </td>
                        <td>
                            @if ($o->store)
                                <a href="{{ route('stores.show', $o->store) }}" target="_blank" class="fw-semibold text-decoration-none">{{ $o->store->name }}</a>
                            @else
                                <span class="text-muted">Belum ada toko</span>
                            @endif
                        </td>
                        <td class="small">{{ $o->store?->city ?: '-' }}</td>
                        <td class="text-center">{{ $o->store?->products_count ?? 0 }}</td>
                        <td class="text-center">{{ $o->store?->orders_count ?? 0 }}</td>
                        <td><span class="fk-badge {{ $o->is_active ? 'fk-badge-success' : 'fk-badge-danger' }}">{{ $o->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.users.toggle', $o) }}" class="d-inline">@csrf @method('PUT')
                                <button class="btn btn-sm btn-outline-rose">{{ $o->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pemilik toko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $owners->links() }}</div>
</div>
@endsection
