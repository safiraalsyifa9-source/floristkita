@extends('layouts.app')
@section('title', 'Registrasi')
@section('content')
<div class="auth-wrap">
    <div class="row g-0">
        <div class="col-lg-5 auth-visual">
            <h2 class="text-white mb-2">Bergabung dengan FLORISTKITA</h2>
            <p class="small opacity-90 mb-0">Daftar sebagai pelanggan untuk berbelanja dan berkarya, atau sebagai pemilik toko untuk mulai memasarkan rangkaian bunga Anda.</p>
        </div>
        <div class="col-lg-7 p-4 p-md-5">
            <h3 class="mb-1">Buat Akun Baru</h3>
            <p class="small text-muted mb-4">Gratis dan hanya membutuhkan beberapa detik.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                        <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812...">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Daftar Sebagai</label>
                        <select name="role" id="roleSelect" class="form-select">
                            <option value="pelanggan" @selected(old('role') === 'pelanggan')>Pelanggan / Pecinta Bunga</option>
                            <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik Toko Bunga (Florist)</option>
                        </select>
                    </div>
                    <div class="col-md-6 store-field" style="display:none">
                        <label class="form-label small fw-semibold">Nama Toko Bunga</label>
                        <input name="store_name" value="{{ old('store_name') }}" class="form-control" placeholder="Contoh: Melati Florist">
                    </div>
                    <div class="col-md-6 store-field" style="display:none">
                        <label class="form-label small fw-semibold">Kota Toko</label>
                        <input name="store_city" value="{{ old('store_city') }}" class="form-control" placeholder="Contoh: Bandung">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-rose w-100 py-2 mt-4">Daftar Sekarang</button>
            </form>
            <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Login di sini</a></p>
        </div>
    </div>
</div>
@push('scripts')
<script>
const roleSel = document.getElementById('roleSelect');
function syncStoreFields() {
    const show = roleSel.value === 'pemilik';
    document.querySelectorAll('.store-field').forEach(el => el.style.display = show ? 'block' : 'none');
}
roleSel.addEventListener('change', syncStoreFields);
syncStoreFields();
</script>
@endpush
@endsection
