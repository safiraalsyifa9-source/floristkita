@extends('layouts.owner')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('heading', $product->exists ? 'Edit Produk' : 'Tambah Produk Baru')
@section('content')
<div class="card-soft p-4" style="max-width:860px">
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('owner.products.update', $product) : route('owner.products.store') }}">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Rangkaian Bunga</label>
                <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">SKU (opsional)</label>
                <input name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" placeholder="FK-101">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kategori Bunga</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih kategori...</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Harga (Rp)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="1000" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Stok</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Produk</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan jenis bunga, jumlah tangkai, pembungkus, dan kecocokan acara...">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Foto Utama (jpg/png/webp, maks 2 MB)</label>
                <input type="file" name="image" class="form-control" accept="image/*" data-preview="#mainPv">
                <img id="mainPv" src="{{ $product->exists ? $product->image_url : '' }}" class="{{ $product->exists ? '' : 'd-none' }} rounded-3 mt-2 border" width="140" height="140" style="object-fit:cover" alt="">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Foto Galeri Tambahan (bisa pilih banyak)</label>
                <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                <div class="small text-muted mt-1">Ditampilkan sebagai thumbnail tambahan di halaman detail produk.</div>
            </div>
            <div class="col-12 d-flex gap-4 flex-wrap">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_active" value="1" id="act" @checked(old('is_active', $product->exists ? $product->is_active : true))>
                    <label for="act" class="form-check-label small fw-semibold">Tampilkan di Katalog</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_featured" value="1" id="feat" @checked(old('is_featured', $product->is_featured))>
                    <label for="feat" class="form-check-label small fw-semibold">Ajukan sebagai Produk Unggulan</label>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-rose"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Produk</button>
            <a href="{{ route('owner.products.index') }}" class="btn btn-cream">Batal</a>
        </div>
    </form>

    @if ($product->exists && $product->images->count())
        <hr class="my-4">
        <h6 class="mb-3">Foto Galeri Tersimpan</h6>
        <div class="d-flex gap-3 flex-wrap">
            @foreach ($product->images as $img)
                <div class="text-center">
                    <img src="{{ $img->url }}" class="rounded-3 border d-block mb-1" width="90" height="90" style="object-fit:cover" alt="">
                    <form method="POST" action="{{ route('owner.products.image.delete', $img) }}" data-confirm="Hapus foto galeri ini?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
