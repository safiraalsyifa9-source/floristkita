@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('heading', 'Pengaturan Informasi Website')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-soft p-4">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Nama Website</label><input name="site_name" class="form-control" value="{{ old('site_name', site('site_name', 'FLORISTKITA')) }}" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Tagline</label><input name="site_tagline" class="form-control" value="{{ old('site_tagline', site('site_tagline')) }}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Judul Hero Landing Page</label><input name="hero_title" class="form-control" value="{{ old('hero_title', site('hero_title')) }}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Subjudul Hero</label><textarea name="hero_subtitle" rows="2" class="form-control">{{ old('hero_subtitle', site('hero_subtitle')) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email Kontak</label><input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', site('contact_email')) }}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Telepon Kontak</label><input name="contact_phone" class="form-control" value="{{ old('contact_phone', site('contact_phone')) }}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Alamat Kontak</label><input name="contact_address" class="form-control" value="{{ old('contact_address', site('contact_address')) }}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Info Rekening Transfer Bank</label><input name="bank_info" class="form-control" value="{{ old('bank_info', site('bank_info')) }}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Ongkir Reguler Default (Rp)</label><input type="number" name="shipping_regular_cost" class="form-control" min="0" value="{{ old('shipping_regular_cost', site('shipping_regular_cost', '15000')) }}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Ongkir Instan Same-Day (Rp)</label><input type="number" name="shipping_instant_cost" class="form-control" min="0" value="{{ old('shipping_instant_cost', site('shipping_instant_cost', '35000')) }}"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Deskripsi Tentang Kami</label><textarea name="about_text" rows="4" class="form-control">{{ old('about_text', site('about_text')) }}</textarea></div>
                </div>
                <button class="btn btn-rose mt-4"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Pengaturan</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-soft p-4 small">
            <h6 class="mb-2"><i class="fa-solid fa-credit-card me-1" style="color:var(--dusty-rose-dark)"></i>Status Payment Gateway</h6>
            @php $gw = app(\App\Services\PaymentGatewayService::class); @endphp
            <div class="mb-2">
                <span class="fk-badge {{ $gw->isConfigured() ? 'fk-badge-success' : 'fk-badge-warn' }}">
                    {{ $gw->isConfigured() ? 'Midtrans Aktif' : 'Mode Manual (Transfer + COD)' }}
                </span>
            </div>
            <p class="text-muted mb-0">Untuk mengaktifkan pembayaran otomatis Midtrans, isi variabel <code>MIDTRANS_ENABLED=true</code>, <code>MIDTRANS_SERVER_KEY</code>, dan <code>MIDTRANS_CLIENT_KEY</code> pada file <code>.env</code> serta pasang SDK Midtrans sesuai panduan di <code>DEPLOYMENT.md</code>.</p>
        </div>
    </div>
</div>
@endsection
