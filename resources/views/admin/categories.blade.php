@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('heading', 'Kelola Kategori Bunga & Komunitas')
@section('content')
<h5 class="mb-3">Kategori Produk Bunga</h5>
<div class="row g-4 mb-5">
    <div class="col-lg-4">
        <div class="card-soft p-4">
            <h6 class="mb-3">Tambah Kategori Produk</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <input name="name" class="form-control mb-2" placeholder="Nama kategori" required>
                <input name="description" class="form-control mb-2" placeholder="Deskripsi singkat">
                <input name="icon" class="form-control mb-3" placeholder="Ikon FA (mis. fa-spa)" value="fa-spa">
                <button class="btn btn-rose w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Ikon</th><th>Produk</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $c)
                            <tr>
                                <td><input form="cf{{ $c->id }}" name="name" value="{{ $c->name }}" class="form-control form-control-sm"></td>
                                <td><input form="cf{{ $c->id }}" name="description" value="{{ $c->description }}" class="form-control form-control-sm"></td>
                                <td><input form="cf{{ $c->id }}" name="icon" value="{{ $c->icon }}" class="form-control form-control-sm" style="width:105px"></td>
                                <td><span class="badge-soft">{{ $c->products_count }}</span></td>
                                <td class="text-end text-nowrap">
                                    <form id="cf{{ $c->id }}" method="POST" action="{{ route('admin.categories.update', $c) }}" class="d-inline">@csrf @method('PUT')
                                        <button class="btn btn-sm btn-outline-rose" title="Simpan"><i class="fa-solid fa-floppy-disk"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm="Hapus kategori produk ini?">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-3">Kategori Komunitas Kreatif</h5>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-soft p-4">
            <h6 class="mb-3">Tambah Kategori Komunitas</h6>
            <form method="POST" action="{{ route('admin.post-categories.store') }}">
                @csrf
                <input name="name" class="form-control mb-2" placeholder="Nama kategori komunitas" required>
                <input name="description" class="form-control mb-2" placeholder="Deskripsi singkat">
                <input name="icon" class="form-control mb-3" placeholder="Ikon FA (mis. fa-lightbulb)" value="fa-feather">
                <button class="btn btn-rose w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Ikon</th><th>Post</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($postCategories as $pc)
                            <tr>
                                <td><input form="pcf{{ $pc->id }}" name="name" value="{{ $pc->name }}" class="form-control form-control-sm"></td>
                                <td><input form="pcf{{ $pc->id }}" name="description" value="{{ $pc->description }}" class="form-control form-control-sm"></td>
                                <td><input form="pcf{{ $pc->id }}" name="icon" value="{{ $pc->icon }}" class="form-control form-control-sm" style="width:105px"></td>
                                <td><span class="badge-soft">{{ $pc->posts_count }}</span></td>
                                <td class="text-end text-nowrap">
                                    <form id="pcf{{ $pc->id }}" method="POST" action="{{ route('admin.post-categories.update', $pc) }}" class="d-inline">@csrf @method('PUT')
                                        <button class="btn btn-sm btn-outline-rose"><i class="fa-solid fa-floppy-disk"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.post-categories.destroy', $pc) }}" class="d-inline" data-confirm="Hapus kategori komunitas ini?">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
