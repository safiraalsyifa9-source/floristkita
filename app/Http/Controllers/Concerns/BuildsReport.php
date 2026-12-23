<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait BuildsReport
{
    protected function resolveDateRange(Request $request): array
    {
        $preset = $request->input('preset');
        $from = $request->input('from');
        $to = $request->input('to');

        if ($preset === 'today') {
            $from = now()->toDateString();
            $to = now()->toDateString();
        } elseif ($preset === 'week') {
            $from = now()->startOfWeek()->toDateString();
            $to = now()->toDateString();
        } elseif ($preset === 'month') {
            $from = now()->startOfMonth()->toDateString();
            $to = now()->toDateString();
        } elseif ($preset === 'year') {
            $from = now()->startOfYear()->toDateString();
            $to = now()->toDateString();
        } else {
            $from = $from ?: now()->subMonths(5)->startOfMonth()->toDateString();
            $to = $to ?: now()->toDateString();
        }

        return [$from, $to, $preset];
    }

    protected function reportView(Request $request, ?int $storeId, string $title, string $exportRoute)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'preset' => ['nullable', 'in:today,week,month,year,custom'],
        ]);

        [$from, $to, $preset] = $this->resolveDateRange($request);

        $orders = Order::with(['user', 'store', 'payment'])
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()
            ->get();

        $done = $orders->where('status', 'selesai');

        $top = OrderItem::selectRaw('product_name, SUM(quantity) as qty, SUM(subtotal) as revenue')
            ->whereIn('order_id', $done->pluck('id'))
            ->groupBy('product_name')
            ->orderByDesc('qty')
            ->take(10)
            ->get();

        $daily = $done->groupBy(fn ($o) => $o->created_at->format('Y-m-d'))
            ->map(fn ($g) => ['count' => $g->count(), 'total' => $g->sum('total')])
            ->sortKeys();

        $stock = Product::with('store')
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->orderBy('stock')
            ->get();

        [$chartLabels, $chartValues] = $this->monthlySales($storeId, 6);
        [$txLabels, $txValues] = $this->monthlyTransactions($storeId, 6);

        $storeSummary = !$storeId
            ? Store::withCount('products')
                ->get()
                ->map(function ($s) use ($orders, $done) {
                    return [
                        'name' => $s->name,
                        'products_count' => $s->products_count,
                        'orders_count' => $orders->where('store_id', $s->id)->count(),
                        'revenue' => $done->where('store_id', $s->id)->sum('total'),
                    ];
                })
                ->sortByDesc('revenue')
            : collect();

        return view('report', [
            'title' => $title,
            'from' => $from,
            'to' => $to,
            'preset' => $preset,
            'orders' => $orders,
            'done' => $done,
            'top' => $top,
            'daily' => $daily,
            'stock' => $stock,
            'storeSummary' => $storeSummary,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'txLabels' => $txLabels,
            'txValues' => $txValues,
            'communityCount' => !$storeId ? Post::count() : null,
            'action' => url()->current(),
            'exportUrl' => route($exportRoute, ['from' => $from, 'to' => $to, 'preset' => $preset]),
            'isAdmin' => !$storeId,
        ]);
    }

    protected function exportReportCsv(Request $request, ?int $storeId, string $filename): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRange($request);

        $orders = Order::with(['user', 'store', 'payment'])
            ->when($storeId, fn ($q) => $q->where('store_id', $storeId))
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'Toko', 'Metode Bayar', 'Status Bayar', 'Status Pesanan', 'Subtotal', 'Ongkir', 'Total']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->code,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->user?->name ?? '-',
                    $o->store?->name ?? '-',
                    payment_method_label($o->payment_method),
                    payment_status_label($o->payment?->status ?? '-'),
                    order_status_label($o->status),
                    $o->subtotal,
                    $o->shipping_cost,
                    $o->total,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Pendapatan 7 hari terakhir untuk grafik. */
    protected function weeklySales(?int $storeId): array
    {
        $labels = $values = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $labels[] = $d->format('d M');
            $values[] = (int) Order::when($storeId, fn ($q) => $q->where('store_id', $storeId))
                ->where('status', 'selesai')
                ->whereDate('created_at', $d->toDateString())
                ->sum('total');
        }
        return [$labels, $values];
    }

    /** Pendapatan bulanan (default 6 bulan terakhir) untuk grafik. */
    protected function monthlySales(?int $storeId, int $months = 6): array
    {
        $labels = $values = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = now()->subMonths($i)->startOfMonth();
            $labels[] = $m->translatedFormat('M Y');
            $values[] = (int) Order::when($storeId, fn ($q) => $q->where('store_id', $storeId))
                ->where('status', 'selesai')
                ->whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->sum('total');
        }
        return [$labels, $values];
    }

    /** Jumlah transaksi bulanan untuk grafik admin. */
    protected function monthlyTransactions(?int $storeId, int $months = 6): array
    {
        $labels = $values = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = now()->subMonths($i)->startOfMonth();
            $labels[] = $m->translatedFormat('M Y');
            $values[] = (int) Order::when($storeId, fn ($q) => $q->where('store_id', $storeId))
                ->whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->count();
        }
        return [$labels, $values];
    }

    /** Produk terlaris per toko atau global. */
    protected function topProducts(?int $storeId, int $limit = 5)
    {
        return OrderItem::selectRaw('product_id, product_name, SUM(quantity) as qty, SUM(subtotal) as revenue')
            ->whereHas('order', fn ($q) => $q->where('status', 'selesai')->when($storeId, fn ($w) => $w->where('store_id', $storeId)))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('qty')
            ->take($limit)
            ->get();
    }
}
