@extends('layouts.panel')
@section('title', 'Profil Akun')
@section('heading', 'Profil Pengguna')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-soft p-4 text-center">
            @if (auth()->user()->avatar_url)
                <img src="{{ auth()->user()->avatar_url }}" class="avatar-circle avatar-lg mx-auto mb-3" alt="Avatar">
            @else
                <div class="avatar-circle avatar-lg mx-auto mb-3">{{ auth()->user()->initials() }}</div>
            @endif
            <h5 class="mb-1">{{ auth()->user()->name }}</h5>
            <span class="badge-soft mb-2 d-inline-block">{{ auth()->user()->roleLabel() }}</span>
            <p class="small text-muted mb-2">{{ auth()->user()->email }}</p>
            @if (auth()->user()->bio)
                <p class="small mb-3">{{ auth()->user()->bio }}</p>
            @endif
            <a href="{{ route('author.show', auth()->user()) }}" class="btn btn-outline-rose btn-sm">Lihat Profil Publik</a>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft p-4">
            <h5 class="mb-3">Edit Informasi Akun</h5>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. HP</label>
                        <input name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Foto Profil (maks 2 MB)</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*" data-preview="#avPrev">
                        <img id="avPrev" class="d-none rounded-circle mt-2" width="56" height="56" style="object-fit:cover" alt="">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address', auth()->user()->address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Bio Singkat (tampil di profil komunitas)</label>
                        <textarea name="bio" rows="2" class="form-control" maxlength="600">{{ old('bio', auth()->user()->bio) }}</textarea>
                    </div>
                </div>
                <hr class="my-4">
                <p class="small text-muted mb-2">Ubah Password (kosongkan jika tidak ingin mengganti)</p>
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Password baru (min. 8 karakter)"></div>
                    <div class="col-md-6"><input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password baru"></div>
                </div>
                <button class="btn btn-rose"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
