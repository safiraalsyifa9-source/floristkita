<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\BuildsReport;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostReport;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    use BuildsReport;

    public function dashboard()
    {
        [$monthlyLabels, $monthlyValues] = $this->monthlySales(null, 6);
        [$txLabels, $txValues] = $this->monthlyTransactions(null, 6);

        return view('admin.dashboard', [
            'users' => User::count(),
            'ownersCount' => User::where('role', 'pemilik')->count(),
            'stores' => Store::count(),
            'products' => Product::count(),
            'orderCount' => Order::count(),
            'postCount' => Post::count(),
            'pendingReports' => PostReport::where('status', 'pending')->count(),
            'revenue' => (int) Order::where('status', 'selesai')->sum('total'),
            'orders' => Order::with(['user', 'store', 'payment'])->latest()->take(6)->get(),
            'latest' => Product::with('store')->latest()->take(5)->get(),
            'latestUsers' => User::latest()->take(5)->get(),
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => $monthlyValues,
            'txLabels' => $txLabels,
            'txValues' => $txValues,
        ]);
    }

    /* ---------- Pengguna ---------- */
    public function users(Request $request)
    {
        $q = User::latest();
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        if ($request->filled('role')) {
            $q->where('role', $request->role);
        }
        if ($request->status === 'active') {
            $q->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $q->where('is_active', false);
        }

        return view('admin.users', ['users' => $q->paginate(15)->withQueryString()]);
    }

    public function userStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,pemilik,pelanggan'],
            'phone' => ['nullable', 'string', 'max:30'],
            'store_name' => ['required_if:role,pemilik', 'nullable', 'string', 'max:120'],
            'store_city' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);
            if ($user->role === 'pemilik') {
                $user->store()->create([
                    'name' => $data['store_name'],
                    'city' => $data['store_city'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'is_active' => true,
                ]);
            }
        });

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function userToggle(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menonaktifkan akun sendiri.');
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status akun diperbarui.');
    }

    public function userDestroy(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menghapus akun sendiri.');
        $user->delete();
        return back()->with('success', 'Pengguna dihapus.');
    }

    /* ---------- Pemilik Toko ---------- */
    public function owners(Request $request)
    {
        $q = User::where('role', 'pemilik')->with(['store' => fn ($s) => $s->withCount(['products', 'orders'])])->latest();
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        return view('admin.owners', ['owners' => $q->paginate(15)->withQueryString()]);
    }

    /* ---------- Toko ---------- */
    public function stores(Request $request)
    {
        $q = Store::with('user')->withCount(['products', 'orders'])->latest();
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('city', 'like', "%{$s}%"));
        }
        return view('admin.stores', ['stores' => $q->paginate(15)->withQueryString()]);
    }

    public function storeToggle(Store $store)
    {
        $store->update(['is_active' => !$store->is_active]);
        return back()->with('success', 'Status toko diperbarui.');
    }

    public function storeDestroy(Store $store)
    {
        if ($store->orders()->exists()) {
            $store->update(['is_active' => false]);
            return back()->with('error', 'Toko memiliki riwayat pesanan, sehingga dinonaktifkan agar data transaksi tetap utuh.');
        }
        $store->delete();
        return back()->with('success', 'Toko dihapus.');
    }

    /* ---------- Kategori Produk & Kategori Komunitas ---------- */
    public function categories()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'postCategories' => PostCategory::withCount('posts')->orderBy('name')->get(),
        ]);
    }

    public function categoryStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        Category::create($data + ['slug' => Str::slug($data['name'])]);
        return back()->with('success', 'Kategori produk ditambahkan.');
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        $category->update($data + ['slug' => Str::slug($data['name'])]);
        return back()->with('success', 'Kategori produk diperbarui.');
    }

    public function categoryDestroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori produk dihapus.');
    }

    public function postCategoryStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:post_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        PostCategory::create($data + ['slug' => Str::slug($data['name'])]);
        return back()->with('success', 'Kategori komunitas ditambahkan.');
    }

    public function postCategoryUpdate(Request $request, PostCategory $postCategory)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('post_categories', 'name')->ignore($postCategory->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        $postCategory->update($data + ['slug' => Str::slug($data['name'])]);
        return back()->with('success', 'Kategori komunitas diperbarui.');
    }

    public function postCategoryDestroy(PostCategory $postCategory)
    {
        $postCategory->delete();
        return back()->with('success', 'Kategori komunitas dihapus.');
    }

    /* ---------- Produk ---------- */
    public function products(Request $request)
    {
        $q = Product::with(['store', 'category'])->latest();
        if ($s = trim((string) $request->q)) {
            $q->where('name', 'like', "%{$s}%");
        }
        if ($request->filled('store')) {
            $q->where('store_id', $request->store);
        }
        if ($request->filled('category')) {
            $q->where('category_id', $request->category);
        }
        return view('admin.products', [
            'products' => $q->paginate(15)->withQueryString(),
            'stores' => Store::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function productToggle(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Status tampil produk diperbarui.');
    }

    public function productFeature(Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);
        return back()->with('success', 'Status unggulan produk diperbarui.');
    }

    public function productDestroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }

    /* ---------- Pesanan / Transaksi ---------- */
    public function orders(Request $request)
    {
        $q = Order::with(['user', 'store', 'payment'])->latest();
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('code', 'like', "%{$s}%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
        }
        return view('orders.index', ['orders' => $q->paginate(15)->withQueryString(), 'role' => 'admin']);
    }

    public function orderShow(Order $order)
    {
        $order->load(['items.product', 'user', 'store', 'payment']);
        return view('orders.show', ['order' => $order, 'role' => 'admin', 'reviewed' => []]);
    }

    public function orderInvoice(Order $order)
    {
        $order->load(['items.product', 'user', 'store', 'payment']);
        return view('orders.invoice', compact('order'));
    }

    /* ---------- Komunitas & Moderasi Laporan ---------- */
    public function community(Request $request)
    {
        $q = Post::with(['user', 'category'])->withCount(['comments', 'likes', 'reports'])->latest();
        if ($s = trim((string) $request->q)) {
            $q->where('title', 'like', "%{$s}%");
        }
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $reports = PostReport::with(['post.user', 'user'])
            ->latest()
            ->take(20)
            ->get();

        return view('admin.community', [
            'posts' => $q->paginate(12)->withQueryString(),
            'reports' => $reports,
        ]);
    }

    public function postToggle(Post $post)
    {
        $post->update(['status' => $post->status === 'published' ? 'hidden' : 'published']);
        return back()->with('success', 'Status visibilitas postingan diperbarui.');
    }

    public function reportResolve(Request $request, PostReport $report)
    {
        $data = $request->validate([
            'action' => ['required', 'in:hide_post,delete_post,dismiss'],
            'admin_note' => ['nullable', 'string', 'max:300'],
        ]);

        DB::transaction(function () use ($report, $data) {
            if ($data['action'] === 'hide_post' && $report->post) {
                $report->post->update(['status' => 'hidden']);
                $status = 'resolved';
            } elseif ($data['action'] === 'delete_post' && $report->post) {
                $report->post->delete();
                $status = 'resolved';
            } else {
                $status = 'dismissed';
            }

            $report->update([
                'status' => $status,
                'reviewed_by' => auth()->id(),
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', 'Laporan konten berhasil ditindaklanjuti.');
    }

    /* ---------- Komentar ---------- */
    public function comments(Request $request)
    {
        $q = Comment::with(['user', 'post'])->latest();
        if ($s = trim((string) $request->q)) {
            $q->where('body', 'like', "%{$s}%");
        }
        return view('admin.comments', ['comments' => $q->paginate(15)->withQueryString()]);
    }

    public function commentToggle(Comment $comment)
    {
        $comment->update(['is_hidden' => !$comment->is_hidden]);
        return back()->with('success', 'Status visibilitas komentar diperbarui.');
    }

    public function commentDestroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Komentar dihapus.');
    }

    /* ---------- Laporan & Pengaturan ---------- */
    public function report(Request $request)
    {
        return $this->reportView($request, null, 'Laporan Sistem & Penjualan — Seluruh Toko', 'admin.report.export');
    }

    public function reportExport(Request $request)
    {
        return $this->exportReportCsv($request, null, 'laporan-sistem-floristkita-' . now()->format('Ymd') . '.csv');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:60'],
            'site_tagline' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:300'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'bank_info' => ['nullable', 'string', 'max:300'],
            'shipping_regular_cost' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'shipping_instant_cost' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'about_text' => ['nullable', 'string', 'max:2000'],
        ]);

        foreach ($data as $k => $v) {
            Setting::put($k, $v);
        }
        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
