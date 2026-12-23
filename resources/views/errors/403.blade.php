@extends('layouts.base')
@section('title', '403 — Akses Ditolak')
@section('body')
<div class="container py-5 text-center" style="max-width:560px;min-height:80vh;display:flex;flex-direction:column;justify-content:center">
    <div class="card-soft p-5">
        <div class="display-3 fw-bold mb-2" style="color:var(--dusty-rose)">403</div>
        <h3 class="mb-2">Akses Dibatasi</h3>
        <p class="small text-muted mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ url('/') }}" class="btn btn-rose">Kembali ke Beranda</a>
            <a href="{{ url()->previous() }}" class="btn btn-cream">Halaman Sebelumnya</a>
        </div>
    </div>
</div>
@endsection
