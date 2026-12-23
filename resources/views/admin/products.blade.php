@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('heading', 'Kelola Seluruh Produk')
@section('content')
<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk..."></div>
        <div class="col-md-3">
            <select name="store" class="form-select"><option value="">Semua Toko</option>@foreach ($stores as $st)<option value="{{ $st->id }}" @selected(request('store') == $st->id)>{{ $st->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select"><option value="">Semua Kategori</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Filter</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Toko</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Unggulan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $p->image_url }}" width="44" height="44" class="rounded-3 border" style="object-fit:cover" alt="">
                                <a href="{{ route('product.show', $p) }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $p->name }}</a>
                            </div>
                        </td>
                        <td class="small">{{ $p->store?->name ?? '-' }}</td>
                        <td class="small">{{ $p->category?->name ?? '-' }}</td>
                        <td class="price text-nowrap">{{ rupiah($p->price) }}</td>
                        <td><span class="fk-badge {{ $p->stock == 0 ? 'fk-badge-danger' : ($p->stock <= 5 ? 'fk-badge-warn' : 'fk-badge-success') }}">{{ $p->stock }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.feature', $p) }}">@csrf @method('PUT')
                                <button class="btn btn-sm {{ $p->is_featured ? 'btn-rose' : 'btn-cream' }}">{{ $p->is_featured ? 'Ya' : 'Tidak' }}</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.products.toggle', $p) }}">@csrf @method('PUT')
                                <button class="btn btn-sm {{ $p->is_active ? 'btn-soft-pink' : 'btn-cream' }}">{{ $p->is_active ? 'Tampil' : 'Sembunyi' }}</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}" data-confirm="Hapus produk ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
