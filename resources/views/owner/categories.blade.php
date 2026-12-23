@extends('layouts.owner')
@section('title', 'Kelola Kategori')
@section('heading', 'Kategori Produk Bunga')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-soft p-4">
            <h5 class="mb-3">Usulkan / Tambah Kategori</h5>
            <p class="small text-muted">Tambahkan kategori baru bila jenis rangkaian Anda belum tersedia. Perubahan/penghapusan kategori dikelola oleh Admin agar produk toko lain tetap aman.</p>
            <form method="POST" action="{{ route('owner.categories.store') }}">
                @csrf
                <div class="mb-2"><label class="form-label small fw-semibold">Nama Kategori</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="description" rows="2" class="form-control"></textarea></div>
                <button class="btn btn-rose w-100"><i class="fa-solid fa-plus me-1"></i>Tambah Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft p-3 p-md-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Kategori</th><th>Deskripsi</th><th class="text-center">Produk Toko Saya</th><th class="text-center">Total Marketplace</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $c)
                            <tr>
                                <td class="fw-semibold" style="color:var(--rose-deep)"><i class="fa-solid {{ $c->icon ?: 'fa-spa' }} me-2" style="color:var(--dusty-rose)"></i>{{ $c->name }}</td>
                                <td class="small text-muted">{{ $c->description ?: '-' }}</td>
                                <td class="text-center"><span class="badge-soft">{{ $c->store_products_count }}</span></td>
                                <td class="text-center small text-muted">{{ $c->total_products_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
