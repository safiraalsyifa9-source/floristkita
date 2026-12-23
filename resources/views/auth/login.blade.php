@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="auth-wrap">
    <div class="row g-0">
        <div class="col-lg-5 auth-visual">
            <h2 class="text-white mb-2">Selamat Datang Kembali</h2>
            <p class="small opacity-90 mb-0">Masuk untuk berbelanja rangkaian bunga segar, mengelola toko florist Anda, dan berbagi inspirasi bersama komunitas FLORISTKITA.</p>
        </div>
        <div class="col-lg-7 p-4 p-md-5">
            <h3 class="mb-1">Masuk ke Akun</h3>
            <p class="small text-muted mb-4">Gunakan email dan password akun FLORISTKITA Anda.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" id="loginEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" id="loginPass" name="password" class="form-control" placeholder="••••••••" required>
                        <button class="btn btn-cream rounded-end-4" type="button" data-toggle-password="#loginPass"><i class="fa-regular fa-eye"></i></button>
                    </div>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="rem">
                    <label class="form-check-label small" for="rem">Ingat saya</label>
                </div>
                <button class="btn btn-rose w-100 py-2">Login</button>
            </form>
            <p class="text-center small mt-3 mb-4">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a></p>

            <div class="p-3 rounded-3 small" style="background:var(--cream);border:1px dashed var(--dusty-rose)">
                <div class="fw-semibold mb-2" style="color:var(--rose-deep)"><i class="fa-solid fa-key me-1"></i>Akun Demo Pengujian (password: <code>password123</code>)</div>
                <div class="d-flex flex-wrap gap-1">
                    <button type="button" class="btn btn-cream btn-sm" onclick="fillDemo('admin@floristkita.test')">Admin admin@floristkita.test</button>
                    <button type="button" class="btn btn-cream btn-sm" onclick="fillDemo('owner1@floristkita.test')">Owner 1 owner1@floristkita.test</button>
                    <button type="button" class="btn btn-cream btn-sm" onclick="fillDemo('owner2@floristkita.test')">Owner 2 owner2@floristkita.test</button>
                    <button type="button" class="btn btn-cream btn-sm" onclick="fillDemo('pelanggan1@floristkita.test')">Pelanggan pelanggan1@floristkita.test</button>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
function fillDemo(email) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPass').value = 'password123';
}
</script>
@endpush
@endsection
