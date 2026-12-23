<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Like;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\Review;
use App\Models\StockHistory;
use App\Models\Wishlist;
use App\Notifications\FloristNotification;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    private function cart(Request $r): Cart
    {
        return Cart::firstOrCreate(['user_id' => $r->user()->id]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $cart = $this->cart($request)->load('items.product');
        $wishlistCount = $user->wishlists()->count();
        $wishlisted = $user->wishlists()->pluck('product_id')->all();

        return view('customer.dashboard', [
            'recommended' => Product::with(['store', 'category'])->withAvg('visibleReviews', 'rating')->active()->where('stock', '>', 0)->inRandomOrder()->take(4)->get(),
            'latest' => Product::with(['store', 'category'])->withAvg('visibleReviews', 'rating')->active()->latest()->take(4)->get(),
            'orders' => $user->orders()->with(['store', 'payment'])->latest()->take(5)->get(),
            'totalOrders' => $user->orders()->count(),
            'completedOrders' => $user->orders()->where('status', 'selesai')->count(),
            'cart' => $cart,
            'wishlistCount' => $wishlistCount,
            'wishlisted' => $wishlisted,
            'posts' => Post::published()->with(['user', 'category'])->latest()->take(3)->get(),
            'notifications' => $user->notifications()->latest()->take(4)->get(),
        ]);
    }

    /* ---------- Keranjang ---------- */
    public function cartIndex(Request $request)
    {
        $cart = $this->cart($request)->load('items.product.store');
        $grouped = $cart->items->filter(fn ($i) => $i->product)->groupBy(fn ($i) => $i->product->store_id);
        return view('customer.cart', compact('cart', 'grouped'));
    }

    public function cartAdd(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:99']]);
        abort_unless($product->is_active && !$product->trashed(), 404);
        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $item = CartItem::firstOrNew(['cart_id' => $this->cart($request)->id, 'product_id' => $product->id]);
        $item->quantity = min(($item->quantity ?? 0) + ($data['quantity'] ?? 1), $product->stock);
        $item->save();

        return back()->with('success', '“' . $product->name . '” ditambahkan ke keranjang.');
    }

    public function cartUpdate(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        if (!$item->product || $item->product->trashed() || $item->product->stock < 1) {
            $item->delete();
            return back()->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }
        $qty = min($data['quantity'], $item->product->stock);
        $item->update(['quantity' => $qty]);
        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function cartRemove(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
        $item->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    /* ---------- Checkout ---------- */
    public function checkout(Request $request, PaymentGatewayService $gateway)
    {
        $cart = $this->cart($request)->load('items.product.store');
        if ($cart->items->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang Anda masih kosong.');
        }
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();
        $shippingOptions = shipping_method_options();
        $storeCount = $cart->items->pluck('product.store_id')->unique()->count();

        return view('customer.checkout', [
            'cart' => $cart,
            'addresses' => $addresses,
            'shippingOptions' => $shippingOptions,
            'storeCount' => $storeCount,
            'gatewayConfigured' => $gateway->isConfigured(),
        ]);
    }

    public function checkoutStore(CheckoutRequest $request, PaymentGatewayService $gateway)
    {
        $data = $request->validated();
        $user = $request->user();
        $cart = $this->cart($request);

        if ($data['payment_method'] === 'gateway' && !$gateway->isConfigured()) {
            return back()->withInput()->with('error', 'Payment gateway otomatis belum dikonfigurasi. Silakan pilih Transfer Bank atau COD.');
        }

        // Validasi kepemilikan address_id jika dipilih
        $addressId = null;
        if (!empty($data['address_id'])) {
            $addr = Address::where('id', $data['address_id'])->where('user_id', $user->id)->first();
            if (!$addr) {
                abort(403, 'Alamat tidak valid.');
            }
            $addressId = $addr->id;
        } elseif ($request->boolean('save_address')) {
            $newAddr = $user->addresses()->create([
                'label' => 'Alamat Baru',
                'recipient_name' => $data['shipping_name'],
                'phone' => $data['shipping_phone'],
                'city' => '-',
                'full_address' => $data['shipping_address'],
                'is_default' => $user->addresses()->count() === 0,
            ]);
            $addressId = $newAddr->id;
        }

        $shippingOptions = shipping_method_options();
        $shippingCostPerStore = (int) ($shippingOptions[$data['shipping_method']]['cost'] ?? 15000);

        $createdOrders = DB::transaction(function () use ($cart, $data, $user, $addressId, $shippingCostPerStore, $gateway) {
            $items = $cart->items()->get();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
            }

            $byStore = [];
            foreach ($items as $ci) {
                // Lock baris produk agar stok tidak race-condition; harga selalu dari server
                $p = Product::lockForUpdate()->find($ci->product_id);
                if (!$p || !$p->is_active) {
                    throw ValidationException::withMessages(['cart' => 'Ada produk yang sudah tidak tersedia.']);
                }
                if ($p->stock < $ci->quantity) {
                    throw ValidationException::withMessages(['cart' => "Stok “{$p->name}” tidak cukup (tersisa {$p->stock})."]);
                }
                $byStore[$p->store_id][] = [$p, $ci->quantity];
            }

            $orders = [];
            foreach ($byStore as $storeId => $lines) {
                $initialStatus = $data['payment_method'] === 'cod' ? 'menunggu_konfirmasi' : 'menunggu_pembayaran';
                $order = Order::create([
                    'code' => 'FK-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
                    'user_id' => $user->id,
                    'store_id' => $storeId,
                    'address_id' => $addressId,
                    'subtotal' => 0,
                    'shipping_cost' => $shippingCostPerStore,
                    'shipping_method' => $data['shipping_method'],
                    'total' => 0,
                    'shipping_name' => $data['shipping_name'],
                    'shipping_phone' => $data['shipping_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'notes' => $data['notes'] ?? null,
                    'payment_method' => $data['payment_method'],
                    'status' => $initialStatus,
                ]);

                $subtotal = 0;
                foreach ($lines as [$p, $qty]) {
                    $line = $p->price * $qty;
                    $subtotal += $line;
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $p->id,
                        'product_name' => $p->name,
                        'price' => $p->price,
                        'quantity' => $qty,
                        'subtotal' => $line,
                    ]);
                    $p->decrement('stock', $qty);
                    $p->refresh();
                    StockHistory::create([
                        'product_id' => $p->id,
                        'user_id' => $user->id,
                        'change' => -$qty,
                        'stock_after' => $p->stock,
                        'note' => 'Pesanan ' . $order->code,
                    ]);
                }

                $total = $subtotal + $shippingCostPerStore;
                $order->update(['subtotal' => $subtotal, 'total' => $total]);

                $meta = $gateway->prepare($order);
                Payment::create([
                    'order_id' => $order->id,
                    'method' => $data['payment_method'],
                    'status' => $data['payment_method'] === 'cod' ? 'belum_dibayar' : 'menunggu_pembayaran',
                    'amount' => $total,
                    'reference_code' => $meta['reference_code'],
                    'gateway_provider' => $meta['provider'],
                    'gateway_snap_token' => $meta['snap_token'],
                ]);

                $orders[] = $order->load('store.user');
            }

            $cart->items()->delete();
            return $orders;
        });

        foreach ($createdOrders as $order) {
            if ($order->store?->user) {
                $order->store->user->notify(new FloristNotification(
                    'Pesanan Baru ' . $order->code,
                    $user->name . ' memesan senilai ' . rupiah($order->total) . '.',
                    route('owner.orders.show', $order, false),
                    'fa-bag-shopping'
                ));
            }
        }

        $codes = collect($createdOrders)->pluck('code')->implode(', ');
        if (count($createdOrders) === 1) {
            return redirect()->route('customer.orders.show', $createdOrders[0])->with(
                'success',
                'Pesanan ' . $codes . ' berhasil dibuat! ' .
                ($data['payment_method'] === 'transfer'
                    ? 'Silakan lakukan transfer dan unggah bukti pembayaran.'
                    : 'Pesanan akan segera dikonfirmasi oleh toko (COD).')
            );
        }

        return redirect()->route('customer.orders')->with(
            'success',
            'Pesanan berhasil dibuat (dipecah per toko): ' . $codes . '.'
        );
    }

    /* ---------- Pesanan ---------- */
    public function orders(Request $request)
    {
        $q = $request->user()->orders()->with(['store', 'payment'])->latest();
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        return view('orders.index', [
            'orders' => $q->paginate(10)->withQueryString(),
            'role' => 'customer',
        ]);
    }

    public function orderShow(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load(['items.product', 'store', 'payment']);
        $reviewed = Review::where('user_id', $request->user()->id)->pluck('product_id')->all();
        return view('orders.show', ['order' => $order, 'role' => 'customer', 'reviewed' => $reviewed]);
    }

    public function orderInvoice(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load(['items.product', 'store', 'payment', 'user']);
        return view('orders.invoice', compact('order'));
    }

    public function orderCancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        if (!$order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Pesanan yang sedang diproses/dikirim tidak dapat dibatalkan.');
        }
        $order->cancel($request->user()->id, 'dibatalkan oleh pelanggan');

        if ($order->store?->user) {
            $order->store->user->notify(new FloristNotification(
                'Pesanan Dibatalkan',
                'Pelanggan membatalkan pesanan ' . $order->code . '. Stok telah dikembalikan.',
                route('owner.orders.show', $order, false),
                'fa-ban'
            ));
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        if ($order->payment_method !== 'transfer' || $order->isFinal()) {
            return back()->with('error', 'Bukti transfer tidak dapat diunggah untuk pesanan ini.');
        }

        $data = $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $payment = $order->payment;
        if ($payment->proof_image && !str_starts_with($payment->proof_image, 'images/')) {
            Storage::disk('public')->delete($payment->proof_image);
        }

        $path = $request->file('proof_image')->store('payments', 'public');
        DB::transaction(function () use ($payment, $order, $path, $data) {
            $payment->update([
                'proof_image' => $path,
                'status' => 'menunggu_verifikasi',
                'notes' => $data['notes'] ?? $payment->notes,
            ]);
            if (in_array($order->status, ['menunggu', 'menunggu_pembayaran'], true)) {
                $order->update(['status' => 'menunggu_konfirmasi']);
            }
        });

        if ($order->store?->user) {
            $order->store->user->notify(new FloristNotification(
                'Bukti Pembayaran Diunggah',
                'Pelanggan mengunggah bukti transfer untuk pesanan ' . $order->code . '.',
                route('owner.orders.show', $order, false),
                'fa-file-invoice-dollar'
            ));
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi dari penjual.');
    }

    /* ---------- Alamat Pengiriman ---------- */
    public function addresses(Request $request)
    {
        return view('customer.addresses', [
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function addressStore(AddressRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        DB::transaction(function () use ($user, $data, $isDefault) {
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }
            $user->addresses()->create($data + ['is_default' => $isDefault]);
        });

        return back()->with('success', 'Alamat pengiriman ditambahkan.');
    }

    public function addressUpdate(AddressRequest $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $data = $request->validated();
        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($request, $address, $data, $isDefault) {
            if ($isDefault) {
                $request->user()->addresses()->update(['is_default' => false]);
            }
            $address->update($data + ['is_default' => $isDefault ?: $address->is_default]);
        });

        return back()->with('success', 'Alamat diperbarui.');
    }

    public function addressDefault(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });
        return back()->with('success', 'Alamat utama diperbarui.');
    }

    public function addressDestroy(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $address->delete();
        return back()->with('success', 'Alamat dihapus.');
    }

    /* ---------- Wishlist ---------- */
    public function wishlist(Request $request)
    {
        $items = Wishlist::with(['product.store', 'product.category'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('customer.wishlist', compact('items'));
    }

    public function wishlistToggle(Request $request, Product $product)
    {
        $existing = Wishlist::where('user_id', $request->user()->id)->where('product_id', $product->id)->first();
        if ($existing) {
            $existing->delete();
            $saved = false;
            $msg = 'Produk dihapus dari wishlist.';
        } else {
            Wishlist::create(['user_id' => $request->user()->id, 'product_id' => $product->id]);
            $saved = true;
            $msg = 'Produk ditambahkan ke wishlist!';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => $saved,
                'message' => $msg,
                'count' => $request->user()->wishlists()->count(),
            ]);
        }

        return back()->with('success', $msg);
    }

    /* ---------- Ulasan ---------- */
    public function reviewStore(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);
        $user = $request->user();

        $order = Order::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->first();

        if (!$order) {
            return back()->with('error', 'Anda hanya dapat mengulas produk dari pesanan yang sudah selesai.');
        }

        Review::updateOrCreate(
            ['user_id' => $user->id, 'product_id' => $product->id],
            [
                'order_id' => $order->id,
                'rating' => $data['rating'],
                'comment' => isset($data['comment']) ? strip_tags($data['comment']) : null,
            ]
        );

        return back()->with('success', 'Terima kasih, ulasan Anda berhasil disimpan.');
    }

    public function reviews(Request $request)
    {
        $user = $request->user();
        $productIds = OrderItem::whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'selesai'))
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->unique();

        return view('customer.reviews', [
            'products' => Product::withTrashed()->with('store')->whereIn('id', $productIds)->get(),
            'mine' => Review::where('user_id', $user->id)->get()->keyBy('product_id'),
        ]);
    }

    /* ---------- Komunitas Saya ---------- */
    public function myCommunity(Request $request)
    {
        $user = $request->user();
        $myPosts = $user->posts()->with('category')->withCount(['likes', 'visibleComments'])->latest()->paginate(8, ['*'], 'posts_page');
        $likedIds = Like::where('user_id', $user->id)->pluck('post_id');
        $likedPosts = Post::published()->whereIn('id', $likedIds)->with(['user', 'category'])->withCount(['likes', 'visibleComments'])->latest()->take(6)->get();
        $categories = PostCategory::orderBy('name')->get();

        return view('customer.community', compact('myPosts', 'likedPosts', 'categories'));
    }
}
