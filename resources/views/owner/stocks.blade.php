@extends('layouts.owner')
@section('title', 'Kelola Stok')
@section('heading', 'Kelola Stok & Riwayat')
@section('content')
<div class="card-soft p-3 p-md-4 mb-4">
    <h5 class="mb-3">Penyesuaian Stok Produk</h5>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Stok Saat Ini</th><th style="min-width:340px">Penyesuaian Cepat</th></tr></thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $p->image_url }}" width="42" height="42" class="rounded-3 border" style="object-fit:cover" alt="">
                                <span class="fw-semibold">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="small">{{ $p->category->name ?? '-' }}</td>
                        <td><span class="fk-badge {{ $p->stock == 0 ? 'fk-badge-danger' : ($p->stock <= 5 ? 'fk-badge-warn' : 'fk-badge-success') }}">{{ $p->stock }} unit</span></td>
                        <td>
                            <form method="POST" action="{{ route('owner.stocks.adjust', $p) }}" class="d-flex gap-1 align-items-center flex-wrap flex-md-nowrap">
                                @csrf
                                <select name="mode" class="form-select form-select-sm" style="width:98px">
                                    <option value="add">+ Tambah</option>
                                    <option value="subtract">- Kurang</option>
                                    <option value="set">= Atur</option>
                                </select>
                                <input type="number" name="amount" min="0" value="5" class="form-control form-control-sm" style="width:72px" required>
                                <input name="note" class="form-control form-control-sm" placeholder="Catatan (mis. restok pagi)" required>
                                <button class="btn btn-sm btn-rose text-nowrap">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>

<div class="card-soft p-3 p-md-4">
    <h5 class="mb-3">Riwayat Perubahan Stok Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Waktu</th><th>Produk</th><th>Perubahan</th><th>Stok Akhir</th><th>Catatan</th></tr></thead>
            <tbody>
                @forelse ($histories as $h)
                    <tr>
                        <td class="small text-muted text-nowrap">{{ $h->created_at->format('d M Y H:i') }}</td>
                        <td class="fw-semibold small">{{ $h->product?->name ?? '-' }}</td>
                        <td><span class="fk-badge {{ $h->change >= 0 ? 'fk-badge-success' : 'fk-badge-danger' }}">{{ $h->change >= 0 ? '+' : '' }}{{ $h->change }}</span></td>
                        <td class="small fw-semibold">{{ $h->stock_after }}</td>
                        <td class="small text-muted">{{ $h->note }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
