<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    private function wishlistedIds(): array
    {
        return auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->all()
            : [];
    }

    public function home()
    {
        $featured = Product::with(['store', 'category'])
            ->withAvg('visibleReviews', 'rating')
            ->active()
            ->featured()
            ->latest()
            ->take(8)
            ->get();

        if ($featured->count() < 4) {
            $featured = Product::with(['store', 'category'])
                ->withAvg('visibleReviews', 'rating')
                ->active()
                ->latest()
                ->take(8)
                ->get();
        }

        return view('public.home', [
            'featured' => $featured,
            'latest' => Product::with(['store', 'category'])->withAvg('visibleReviews', 'rating')->active()->latest()->take(8)->get(),
            'categories' => Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('name')->get(),
            'stores' => Store::active()->withCount(['products' => fn ($q) => $q->active()])->take(4)->get(),
            'posts' => Post::published()->with(['user', 'category'])->withCount(['likes', 'visibleComments'])->latest()->take(4)->get(),
            'testimonials' => Review::visible()->with(['user', 'product'])->whereNotNull('comment')->orderByDesc('rating')->latest()->take(3)->get(),
            'stats' => [
                'products' => Product::active()->count(),
                'stores' => Store::active()->count(),
                'members' => User::where('is_active', true)->count(),
                'posts' => Post::published()->count(),
            ],
            'wishlisted' => $this->wishlistedIds(),
        ]);
    }

    public function beranda()
    {
        return view('public.beranda', [
            'categories' => Category::withCount(['products' => fn ($q) => $q->active()])->get(),
            'popular' => Product::with(['store', 'category'])
                ->withAvg('visibleReviews', 'rating')
                ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', 'selesai'))], 'quantity')
                ->active()
                ->orderByDesc('sold_qty')
                ->take(8)
                ->get(),
            'latest' => Product::with(['store', 'category'])->withAvg('visibleReviews', 'rating')->active()->latest()->take(8)->get(),
            'stores' => Store::active()->withCount(['products' => fn ($q) => $q->active()])->take(6)->get(),
            'posts' => Post::published()->with(['user', 'category'])->withCount(['likes', 'visibleComments'])->latest()->take(6)->get(),
            'wishlisted' => $this->wishlistedIds(),
        ]);
    }

    public function catalog(Request $request)
    {
        $request->validate([
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,popular'],
            'category' => ['nullable', 'integer'],
            'store' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $q = Product::with(['store', 'category'])
            ->withAvg('visibleReviews', 'rating')
            ->withCount('visibleReviews')
            ->withSum(['orderItems as sold_qty' => fn ($w) => $w->whereHas('order', fn ($o) => $o->where('status', 'selesai'))], 'quantity')
            ->active();

        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%")
                ->orWhereHas('store', fn ($st) => $st->where('name', 'like', "%{$s}%")));
        }
        if ($request->filled('category')) {
            $q->where('category_id', $request->category);
        }
        if ($request->filled('store')) {
            $q->where('store_id', $request->store);
        }
        if ($request->filled('min')) {
            $q->where('price', '>=', (int) $request->min);
        }
        if ($request->filled('max')) {
            $q->where('price', '<=', (int) $request->max);
        }

        match ($request->sort) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'popular' => $q->orderByDesc('sold_qty')->orderByDesc('id'),
            default => $q->latest(),
        };

        return view('public.catalog', [
            'products' => $q->paginate(12)->withQueryString(),
            'categories' => Category::withCount(['products' => fn ($w) => $w->active()])->get(),
            'stores' => Store::active()->orderBy('name')->get(),
            'wishlisted' => $this->wishlistedIds(),
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['store', 'category', 'images', 'visibleReviews.user']);
        $related = Product::with(['store', 'category'])
            ->withAvg('visibleReviews', 'rating')
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $inWishlist = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists()
            : false;

        return view('public.product', [
            'product' => $product,
            'related' => $related,
            'inWishlist' => $inWishlist,
            'wishlisted' => $this->wishlistedIds(),
        ]);
    }

    public function stores(Request $request)
    {
        $q = Store::active()->withCount(['products' => fn ($w) => $w->active()]);
        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%")->orWhere('city', 'like', "%{$s}%"));
        }
        if ($city = trim((string) $request->city)) {
            $q->where('city', $city);
        }

        $cities = Store::active()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');

        return view('public.stores', [
            'stores' => $q->latest()->paginate(9)->withQueryString(),
            'cities' => $cities,
        ]);
    }

    public function store(Store $store)
    {
        abort_unless($store->is_active || (auth()->check() && (auth()->user()->isAdmin() || $store->user_id === auth()->id())), 404);
        return view('public.store', [
            'store' => $store,
            'rating' => $store->averageRating(),
            'products' => $store->products()->with(['category', 'store'])->withAvg('visibleReviews', 'rating')->active()->latest()->paginate(12),
            'wishlisted' => $this->wishlistedIds(),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'stats' => [
                'products' => Product::active()->count(),
                'stores' => Store::active()->count(),
                'members' => User::where('is_active', true)->count(),
                'posts' => Post::published()->count(),
            ],
        ]);
    }

    public function author(User $user)
    {
        $user->load('store');
        $posts = Post::published()
            ->where('user_id', $user->id)
            ->with('category')
            ->withCount(['likes', 'visibleComments'])
            ->latest()
            ->paginate(9);

        return view('public.author', compact('user', 'posts'));
    }
}
