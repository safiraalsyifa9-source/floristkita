@extends('layouts.base')
@section('title', '500 — Gangguan Server')
@section('body')
<div class="container py-5 text-center" style="max-width:560px;min-height:80vh;display:flex;flex-direction:column;justify-content:center">
    <div class="card-soft p-5">
        <div class="display-3 fw-bold mb-2" style="color:var(--dusty-rose)">500</div>
        <h3 class="mb-2">Terjadi Gangguan Sistem</h3>
        <p class="small text-muted mb-4">Maaf atas ketidaknyamanan ini. Tim kami sedang memeriksa kendala teknis. Silakan coba beberapa saat lagi.</p>
        <a href="{{ url('/') }}" class="btn btn-rose">Kembali ke Beranda</a>
    </div>
</div>
@endsection
