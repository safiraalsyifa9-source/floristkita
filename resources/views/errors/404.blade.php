@extends('layouts.base')
@section('title', '404 — Halaman Tidak Ditemukan')
@section('body')
<div class="container py-5 text-center" style="max-width:560px;min-height:80vh;display:flex;flex-direction:column;justify-content:center">
    <div class="card-soft p-5">
        <div class="display-3 fw-bold mb-2" style="color:var(--dusty-rose)">404</div>
        <h3 class="mb-2">Halaman Tidak Ditemukan</h3>
        <p class="small text-muted mb-4">Sepertinya halaman atau rangkaian bunga yang Anda cari telah berpindah atau tidak tersedia.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ url('/') }}" class="btn btn-rose">Ke Beranda</a>
            <a href="{{ url('/katalog') }}" class="btn btn-cream">Lihat Katalog</a>
        </div>
    </div>
</div>
@endsection
