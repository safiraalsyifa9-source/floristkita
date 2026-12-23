@extends('layouts.admin')
@section('title', 'Kelola Toko')
@section('heading', 'Kelola Toko Bunga')
@section('content')
<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-10"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama toko atau kota..."></div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Cari</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Toko</th><th>Pemilik</th><th>Kota / Alamat</th><th class="text-center">Produk</th><th class="text-center">Pesanan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($stores as $s)
                    <tr>
                        <td><a href="{{ route('stores.show', $s) }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $s->name }}</a></td>
                        <td class="small">{{ $s->user?->name ?? '-' }}</td>
                        <td class="small text-muted">{{ $s->city ?: '-' }} · {{ \Illuminate\Support\Str::limit($s->address, 36) }}</td>
                        <td class="text-center">{{ $s->products_count }}</td>
                        <td class="text-center">{{ $s->orders_count }}</td>
                        <td><span class="fk-badge {{ $s->is_active ? 'fk-badge-success' : 'fk-badge-danger' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.stores.toggle', $s) }}" class="d-inline">@csrf @method('PUT')
                                <button class="btn btn-sm btn-outline-rose">{{ $s->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.stores.destroy', $s) }}" class="d-inline" data-confirm="Hapus toko ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada toko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $stores->links() }}</div>
</div>
@endsection
