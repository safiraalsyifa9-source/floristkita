@extends('layouts.panel')
@section('title', 'Laporan')
@section('heading', $title)
@section('content')
<form method="GET" action="{{ $action }}" class="no-print card-soft p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold">Periode Cepat</label>
            <select name="preset" class="form-select" onchange="this.form.submit()">
                <option value="custom" @selected(!$preset || $preset === 'custom')>Kustom</option>
                <option value="today" @selected($preset === 'today')>Hari Ini</option>
                <option value="week" @selected($preset === 'week')>Minggu Ini</option>
                <option value="month" @selected($preset === 'month')>Bulan Ini</option>
                <option value="year" @selected($preset === 'year')>Tahun Ini</option>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="form-control">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ $to }}" class="form-control">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2 flex-wrap">
            <button class="btn btn-rose flex-fill"><i class="fa-solid fa-filter me-1"></i>Terapkan</button>
            <a href="{{ $exportUrl }}" class="btn btn-soft-pink" title="Unduh CSV"><i class="fa-solid fa-file-csv"></i> CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-outline-rose"><i class="fa-solid fa-print"></i> Cetak</button>
        </div>
    </div>
</form>

<p class="small text-muted mb-3">Periode <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong> – <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>. Total pendapatan dihitung dari pesanan berstatus <em>Selesai</em>.</p>

<div class="row g-3 mb-4">
    @include('partials.stat', ['icon' => 'fa-receipt', 'label' => 'Total Pesanan', 'value' => $orders->count()])
    @include('partials.stat', ['icon' => 'fa-circle-check', 'label' => 'Pesanan Selesai', 'value' => $done->count()])
    @include('partials.stat', ['icon' => 'fa-ban', 'label' => 'Dibatalkan', 'value' => $orders->where('status', 'dibatalkan')->count()])
    @include('partials.stat', ['icon' => 'fa-coins', 'label' => 'Pendapatan', 'value' => rupiah($done->sum('total'))])
</div>

<div class="row g-4 mb-2">
    <div class="col-lg-7">
        @include('partials.chart', ['chartId' => 'repSales', 'chartTitle' => 'Tren Penjualan (6 Bulan)', 'labels' => $chartLabels, 'values' => $chartValues, 'chartType' => 'bar', 'datasetLabel' => 'Pendapatan (Rp)'])
    </div>
    <div class="col-lg-5">
        @include('partials.chart', ['chartId' => 'repTx', 'chartTitle' => 'Jumlah Transaksi (6 Bulan)', 'labels' => $txLabels, 'values' => $txValues, 'chartType' => 'line', 'datasetLabel' => 'Jumlah Pesanan'])
    </div>
</div>

<div class="row g-4">
    @if ($isAdmin && $storeSummary->count())
        <div class="col-12">
            <div class="card-soft p-3 p-md-4">
                <h5 class="mb-3">Perbandingan Kinerja Toko</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Toko</th><th>Produk</th><th>Pesanan</th><th class="text-end">Pendapatan Selesai</th></tr></thead>
                        <tbody>
                            @foreach ($storeSummary as $st)
                                <tr>
                                    <td class="fw-semibold">{{ $st['name'] }}</td>
                                    <td>{{ $st['products_count'] }}</td>
                                    <td>{{ $st['orders_count'] }}</td>
                                    <td class="text-end price">{{ rupiah($st['revenue']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="col-lg-6">
        <div class="card-soft p-3 p-md-4 h-100">
            <h5 class="mb-3">Rekap Penjualan Harian</h5>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Pesanan</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($daily as $d => $r)
                            <tr><td>{{ \Carbon\Carbon::parse($d)->format('d M Y') }}</td><td>{{ $r['count'] }}</td><td class="text-end">{{ rupiah($r['total']) }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center py-3">Tidak ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft p-3 p-md-4 h-100">
            <h5 class="mb-3">Produk Terlaris</h5>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Produk</th><th>Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($top as $t)
                            <tr><td>{{ $t->product_name }}</td><td>{{ $t->qty }}</td><td class="text-end">{{ rupiah($t->revenue) }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center py-3">Belum ada data produk terlaris.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card-soft p-3 p-md-4">
            <h5 class="mb-3">Daftar Transaksi</h5>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Toko</th><th>Bayar</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr>
                                <td class="fw-semibold">{{ $o->code }}</td>
                                <td>{{ $o->created_at->format('d/m/Y') }}</td>
                                <td>{{ $o->user?->name ?? '-' }}</td>
                                <td>{{ $o->store?->name ?? '-' }}</td>
                                <td>{{ payment_status_label($o->payment->status ?? '-') }}</td>
                                <td><span class="fk-badge {{ badge_class($o->status) }}">{{ order_status_label($o->status) }}</span></td>
                                <td class="text-end">{{ rupiah($o->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted text-center py-3">Tidak ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card-soft p-3 p-md-4">
            <h5 class="mb-3">Laporan Stok Produk</h5>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Produk</th><th>Toko</th><th>Stok</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($stock as $p)
                            <tr>
                                <td>{{ $p->name }}</td>
                                <td>{{ $p->store?->name ?? '-' }}</td>
                                <td class="fw-bold">{{ $p->stock }}</td>
                                <td><span class="fk-badge {{ $p->stock == 0 ? 'fk-badge-danger' : ($p->stock <= 5 ? 'fk-badge-warn' : 'fk-badge-success') }}">{{ $p->stock == 0 ? 'Habis' : ($p->stock <= 5 ? 'Menipis' : 'Aman') }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
