@extends('layouts.customer')
@section('title', 'Alamat Pengiriman')
@section('heading', 'Alamat Pengiriman')
@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-soft p-4">
            <h5 class="mb-3">Tambah Alamat Baru</h5>
            <form method="POST" action="{{ route('customer.addresses.store') }}">
                @csrf
                <div class="mb-2"><label class="form-label small fw-semibold">Label Alamat</label><input name="label" class="form-control" placeholder="Rumah / Kantor / Kampus" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Nama Penerima</label><input name="recipient_name" class="form-control" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">No. HP</label><input name="phone" class="form-control" required></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-8"><label class="form-label small fw-semibold">Kota / Kabupaten</label><input name="city" class="form-control" required></div>
                    <div class="col-4"><label class="form-label small fw-semibold">Kode Pos</label><input name="postal_code" class="form-control"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Alamat Lengkap</label><textarea name="full_address" rows="3" class="form-control" required></textarea></div>
                <div class="form-check mb-3"><input type="checkbox" name="is_default" value="1" class="form-check-input" id="defAddr"><label class="form-check-label small" for="defAddr">Jadikan alamat utama</label></div>
                <button class="btn btn-rose w-100"><i class="fa-solid fa-plus me-1"></i>Simpan Alamat</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="d-grid gap-3">
            @forelse ($addresses as $addr)
                <div class="card-soft p-3 p-md-4 {{ $addr->is_default ? 'border-2' : '' }}" style="{{ $addr->is_default ? 'border-color:var(--dusty-rose)' : '' }}">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <strong style="color:var(--rose-deep)">{{ $addr->label }}</strong>
                            @if ($addr->is_default)<span class="badge-soft ms-1">Utama</span>@endif
                            <div class="small fw-semibold mt-1">{{ $addr->recipient_name }} · {{ $addr->phone }}</div>
                            <div class="small text-muted">{{ $addr->formatted() }}</div>
                        </div>
                        <div class="d-flex gap-1">
                            @if (!$addr->is_default)
                                <form method="POST" action="{{ route('customer.addresses.default', $addr) }}">@csrf @method('PUT')
                                    <button class="btn btn-sm btn-soft-pink" title="Jadikan Utama">Utama</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('customer.addresses.destroy', $addr) }}" data-confirm="Hapus alamat ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card-soft p-5 text-center text-muted">Belum ada alamat tersimpan.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
