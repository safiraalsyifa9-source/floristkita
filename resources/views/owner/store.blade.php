@extends('layouts.owner')
@section('title', 'Kelola Profil Toko')
@section('heading', 'Profil Toko Bunga')
@section('content')
<div class="card-soft p-4" style="max-width:780px">
    <form method="POST" action="{{ route('owner.store.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Toko</label>
                <input name="name" class="form-control" value="{{ old('name', $store->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kota</label>
                <input name="city" class="form-control" value="{{ old('city', $store->city) }}" placeholder="Jakarta Selatan">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Toko</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $store->description) }}</textarea>
            </div>
            <div class="col-md-7">
                <label class="form-label small fw-semibold">Alamat Lengkap</label>
                <input name="address" class="form-control" value="{{ old('address', $store->address) }}">
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
                <input name="phone" class="form-control" value="{{ old('phone', $store->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Logo Toko (maks 2 MB)</label>
                <input type="file" name="logo" class="form-control" accept="image/*" data-preview="#logoPrev">
                <img id="logoPrev" src="{{ $store->logo_url }}" class="{{ $store->logo_url ? '' : 'd-none' }} rounded-circle mt-2 border" width="84" height="84" style="object-fit:cover" alt="">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Banner Toko (maks 3 MB)</label>
                <input type="file" name="banner" class="form-control" accept="image/*" data-preview="#bannerPrev">
                <img id="bannerPrev" src="{{ $store->banner_url }}" class="{{ $store->banner_url ? '' : 'd-none' }} rounded-3 mt-2 border w-100" style="max-height:100px;object-fit:cover" alt="">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-rose"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Profil Toko</button>
            <a href="{{ route('stores.show', $store) }}" target="_blank" class="btn btn-cream">Lihat Halaman Toko</a>
        </div>
    </form>
</div>
@endsection
