@extends('layouts.owner')
@section('title', 'Kelola Produk')
@section('heading', 'Kelola Produk')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="{{ route('owner.products.create') }}" class="btn btn-rose"><i class="fa-solid fa-plus me-1"></i>Tambah Produk</a>
    <a href="{{ route('owner.stocks') }}" class="btn btn-outline-rose btn-sm"><i class="fa-solid fa-boxes-stacked me-1"></i>Kelola Stok Massal</a>
</div>

<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="stock" class="form-select">
                <option value="">Semua Stok</option>
                <option value="low" @selected(request('stock') === 'low')>Stok Menipis (1–5)</option>
                <option value="empty" @selected(request('stock') === 'empty')>Stok Habis (0)</option>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Filter</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $p->image_url }}" width="52" height="52" class="rounded-3 border" style="object-fit:cover" alt="{{ $p->name }}" onerror="this.onerror=null;this.src='{{ asset('images/products/default.svg') }}';">
                                <div>
                                    <div class="fw-semibold" style="color:var(--rose-deep)">{{ $p->name }}</div>
                                    @if ($p->sku)<small class="text-muted">SKU: {{ $p->sku }}</small>@endif
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $p->category->name ?? '-' }}</td>
                        <td class="price text-nowrap">{{ rupiah($p->price) }}</td>
                        <td><span class="fk-badge {{ $p->stock == 0 ? 'fk-badge-danger' : ($p->stock <= 5 ? 'fk-badge-warn' : 'fk-badge-success') }}">{{ $p->stock }}</span></td>
                        <td><span class="fk-badge {{ $p->is_active ? 'fk-badge-success' : 'fk-badge-soft' }}">{{ $p->is_active ? 'Tampil' : 'Sembunyi' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('owner.products.edit', $p) }}" class="btn btn-sm btn-outline-rose" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('owner.products.destroy', $p) }}" class="d-inline" data-confirm="Hapus produk ini? Riwayat pesanan tetap utuh.">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
