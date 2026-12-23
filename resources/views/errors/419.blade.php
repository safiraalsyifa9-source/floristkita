@extends('layouts.base')
@section('title', '419 — Sesi Berakhir')
@section('body')
<div class="container py-5 text-center" style="max-width:560px;min-height:80vh;display:flex;flex-direction:column;justify-content:center">
    <div class="card-soft p-5">
        <div class="display-3 fw-bold mb-2" style="color:var(--dusty-rose)">419</div>
        <h3 class="mb-2">Sesi Formulir Berakhir</h3>
        <p class="small text-muted mb-4">Demi keamanan, token sesi telah kedaluwarsa. Silakan muat ulang halaman lalu kirim kembali formulir Anda.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="javascript:location.reload()" class="btn btn-rose">Muat Ulang</a>
            <a href="{{ url('/') }}" class="btn btn-cream">Beranda</a>
        </div>
    </div>
</div>
@endsection
