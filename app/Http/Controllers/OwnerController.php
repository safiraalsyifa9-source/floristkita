<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\BuildsReport;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\StoreRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\StockHistory;
use App\Models\Store;
use App\Notifications\FloristNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OwnerController extends Controller
{
    use BuildsReport;

    private function store(): Store
    {
        return auth()->user()->store ?? auth()->user()->store()->create([
            'name' => 'Toko ' . auth()->user()->name,
            'is_active' => true,
        ]);
    }

    public function dashboard()
    {
        $store = $this->store();
        [$monthlyLabels, $monthlyValues] = $this->monthlySales($store->id, 6);
        [$weeklyLabels, $weeklyValues] = $this->weeklySales($store->id);

        return view('owner.dashboard', [
            'store' => $store,
            'totalProducts' => $store->products()->count(),
            'totalStock' => (int) $store->products()->sum('stock'),
            'totalOrders' => $store->orders()->count(),
            'pendingOrders' => $store->orders()->whereIn('status', ['menunggu_pembayaran', 'menunggu_konfirmasi'])->count(),
            'revenue' => (int) $store->orders()->where('status', 'selesai')->sum('total'),
            'lowStock' => $store->products()->where('stock', '<=', 5)->orderBy('stock')->take(6)->get(),
            'topProducts' => $this->topProducts($store->id, 5),
            'orders' => $store->orders()->with(['user', 'payment'])->latest()->take(6)->get(),
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => $monthlyValues,
            'weeklyLabels' => $weeklyLabels,
            'weeklyValues' => $weeklyValues,
            'notifications' => auth()->user()->notifications()->latest()->take(4)->get(),
        ]);
    }

    public function storeEdit()
    {
        return view('owner.store', ['store' => $this->store()]);
    }

    public function storeUpdate(StoreRequest $request)
    {
        $store = $this->store();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($store->logo && !str_starts_with($store->logo, 'images/')) {
                Storage::disk('public')->delete($store->logo);
            }
            $data['logo'] = $request->file('logo')->store('stores', 'public');
        }
        if ($request->hasFile('banner')) {
            if ($store->banner && !str_starts_with($store->banner, 'images/')) {
                Storage::disk('public')->delete($store->banner);
            }
            $data['banner'] = $request->file('banner')->store('stores', 'public');
        }

        if ($data['name'] !== $store->name) {
            $data['slug'] = Store::uniqueSlug($data['name'], $store->id);
        }

        $store->update($data);
        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    /* ---------- Produk ---------- */
    public function products(Request $request)
    {
        $q = $this->store()->products()->with('category')->latest();
        if ($s = trim((string) $request->q)) {
            $q->where('name', 'like', "%{$s}%");
        }
        if ($request->filled('category')) {
            $q->where('category_id', $request->category);
        }
        if ($request->stock === 'low') {
            $q->where('stock', '<=', 5)->where('stock', '>', 0);
        } elseif ($request->stock === 'empty') {
            $q->where('stock', 0);
        }

        return view('owner.products', [
            'products' => $q->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function productCreate()
    {
        return view('owner.product-form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function productStore(ProductRequest $request)
    {
        $data = $request->safe()->except(['gallery', 'image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['store_id'] = $this->store()->id;
        $data['slug'] = Product::uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        DB::transaction(function () use ($request, $data) {
            $p = Product::create($data);

            if ($p->image) {
                ProductImage::create([
                    'product_id' => $p->id,
                    'path' => $p->image,
                    'sort_order' => 0,
                    'is_primary' => true,
                ]);
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $idx => $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $p->id,
                        'path' => $path,
                        'sort_order' => $idx + 1,
                        'is_primary' => false,
                    ]);
                }
            }

            StockHistory::create([
                'product_id' => $p->id,
                'user_id' => auth()->id(),
                'change' => $p->stock,
                'stock_after' => $p->stock,
                'note' => 'Stok awal produk',
            ]);
        });

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    private function mine(Product $product): Product
    {
        abort_unless($product->store_id === $this->store()->id, 403);
        return $product;
    }

    public function productEdit(Product $product)
    {
        $product = $this->mine($product)->load('images');
        return view('owner.product-form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function productUpdate(ProductRequest $request, Product $product)
    {
        $this->mine($product);
        $data = $request->safe()->except(['gallery', 'image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'images/')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $oldStock = $product->stock;
        $product->update($data);

        if ($request->hasFile('gallery')) {
            $nextSort = (int) $product->images()->max('sort_order') + 1;
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'sort_order' => $nextSort++,
                    'is_primary' => false,
                ]);
            }
        }

        $diff = $product->stock - $oldStock;
        if ($diff !== 0) {
            StockHistory::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'change' => $diff,
                'stock_after' => $product->stock,
                'note' => 'Penyesuaian stok melalui edit produk',
            ]);
        }

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function productImageDelete(ProductImage $image)
    {
        $product = $image->product;
        abort_unless($product && $product->store_id === $this->store()->id, 403);
        if (!str_starts_with($image->path, 'images/')) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete();
        return back()->with('success', 'Foto galeri dihapus.');
    }

    public function productDestroy(Product $product)
    {
        $this->mine($product)->delete(); // soft delete: riwayat pesanan tetap utuh
        return back()->with('success', 'Produk dihapus. Riwayat pesanan lama tetap tersimpan.');
    }

    /* ---------- Kategori (lihat & tambah tanpa mengganggu toko lain) ---------- */
    public function categories()
    {
        $storeId = $this->store()->id;
        $categories = Category::withCount([
            'products as store_products_count' => fn ($q) => $q->where('store_id', $storeId),
            'products as total_products_count',
        ])->orderBy('name')->get();

        return view('owner.categories', compact('categories'));
    }

    public function categoryStore(CategoryRequest $request)
    {
        $data = $request->validated();
        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? 'fa-spa',
        ]);
        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /* ---------- Manajemen Stok ---------- */
    public function stocks(Request $request)
    {
        $store = $this->store();
        $products = $store->products()->with('category')->orderBy('stock')->paginate(12);
        $histories = StockHistory::with(['product', 'user'])
            ->whereHas('product', fn ($q) => $q->withTrashed()->where('store_id', $store->id))
            ->latest()
            ->take(20)
            ->get();

        return view('owner.stocks', compact('products', 'histories'));
    }

    public function stockAdjust(Request $request, Product $product)
    {
        $this->mine($product);
        $data = $request->validate([
            'mode' => ['required', 'in:add,subtract,set'],
            'amount' => ['required', 'integer', 'min:0', 'max:10000'],
            'note' => ['required', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($product, $data) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            $old = $locked->stock;
            $new = match ($data['mode']) {
                'add' => $old + $data['amount'],
                'subtract' => max(0, $old - $data['amount']),
                'set' => $data['amount'],
            };
            $diff = $new - $old;
            $locked->update(['stock' => $new]);
            if ($diff !== 0) {
                StockHistory::create([
                    'product_id' => $locked->id,
                    'user_id' => auth()->id(),
                    'change' => $diff,
                    'stock_after' => $new,
                    'note' => $data['note'],
                ]);
            }
        });

        return back()->with('success', 'Stok “' . $product->name . '” berhasil diperbarui.');
    }

    /* ---------- Pesanan & Transaksi ---------- */
    public function orders(Request $request)
    {
        $q = $this->store()->orders()->with(['user', 'payment'])->latest();
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('code', 'like', "%{$s}%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
        }
        if ($request->routeIs('owner.transactions')) {
            $q->whereIn('status', ['selesai', 'dibatalkan']);
        }
        return view('orders.index', ['orders' => $q->paginate(12)->withQueryString(), 'role' => 'owner']);
    }

    private function myOrder(Order $order): Order
    {
        abort_unless($order->store_id === $this->store()->id, 403);
        return $order;
    }

    public function orderShow(Order $order)
    {
        $this->myOrder($order)->load(['items.product', 'user', 'payment', 'store']);
        return view('orders.show', ['order' => $order, 'role' => 'owner', 'reviewed' => []]);
    }

    public function orderInvoice(Order $order)
    {
        $this->myOrder($order)->load(['items.product', 'user', 'payment', 'store']);
        return view('orders.invoice', compact('order'));
    }

    public function orderStatus(Request $request, Order $order)
    {
        $this->myOrder($order);
        $data = $request->validate(['status' => ['required', 'in:' . implode(',', Order::STATUSES)]]);
        if ($order->isFinal()) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }

        if ($data['status'] === 'dibatalkan') {
            $order->cancel(auth()->id(), 'dibatalkan oleh penjual');
        } else {
            DB::transaction(function () use ($order, $data) {
                $updates = ['status' => $data['status']];
                if ($data['status'] === 'diproses' && !$order->confirmed_at) {
                    $updates['confirmed_at'] = now();
                } elseif ($data['status'] === 'dikirim') {
                    $updates['shipped_at'] = now();
                } elseif ($data['status'] === 'selesai') {
                    $updates['completed_at'] = now();
                    if ($order->payment && $order->payment->status !== 'lunas') {
                        $order->payment->update([
                            'status' => 'lunas',
                            'paid_at' => now(),
                            'verified_by' => auth()->id(),
                        ]);
                    }
                }
                $order->update($updates);
            });
        }

        if ($order->user) {
            $order->user->notify(new FloristNotification(
                'Status Pesanan ' . $order->code,
                'Pesanan Anda kini berstatus: ' . order_status_label($data['status']) . '.',
                route('customer.orders.show', $order, false),
                'fa-truck'
            ));
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi ' . order_status_label($data['status']) . '.');
    }

    public function paymentPaid(Order $order)
    {
        $this->myOrder($order);
        abort_if($order->status === 'dibatalkan', 422);

        DB::transaction(function () use ($order) {
            $order->payment?->update([
                'status' => 'lunas',
                'paid_at' => now(),
                'verified_by' => auth()->id(),
            ]);
            if (in_array($order->status, ['menunggu', 'menunggu_pembayaran', 'menunggu_konfirmasi'], true)) {
                $order->update(['status' => 'diproses', 'confirmed_at' => now()]);
            }
        });

        if ($order->user) {
            $order->user->notify(new FloristNotification(
                'Pembayaran Diverifikasi',
                'Pembayaran pesanan ' . $order->code . ' telah lunas dan pesanan mulai diproses.',
                route('customer.orders.show', $order, false),
                'fa-circle-check'
            ));
        }

        return back()->with('success', 'Pembayaran diverifikasi lunas dan pesanan siap diproses.');
    }

    /* ---------- Laporan Penjualan ---------- */
    public function report(Request $request)
    {
        return $this->reportView($request, $this->store()->id, 'Laporan Penjualan — ' . $this->store()->name, 'owner.report.export');
    }

    public function reportExport(Request $request)
    {
        return $this->exportReportCsv($request, $this->store()->id, 'laporan-penjualan-' . Str::slug($this->store()->name) . '-' . now()->format('Ymd') . '.csv');
    }

    /* ---------- Kelola Postingan Inspirasi Toko ---------- */
    public function community()
    {
        return view('owner.community', [
            'posts' => auth()->user()->posts()->with('category')->withCount(['likes', 'visibleComments'])->latest()->paginate(10),
            'categories' => PostCategory::orderBy('name')->get(),
        ]);
    }
}
