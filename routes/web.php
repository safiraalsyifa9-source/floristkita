<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK ====================
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/beranda', 'beranda')->name('beranda');
    Route::get('/katalog', 'catalog')->name('catalog');
    Route::get('/produk/{product:slug}', 'product')->name('product.show');
    Route::get('/toko', 'stores')->name('stores');
    Route::get('/toko/{store}', 'store')->name('stores.show');
    Route::get('/tentang-kami', 'about')->name('about');
    Route::get('/anggota/{user}', 'author')->name('author.show');
});

// ==================== KOMUNITAS KREATIF ====================
Route::get('/komunitas', [CommunityController::class, 'index'])->name('community');
Route::get('/komunitas/{post}', [CommunityController::class, 'show'])->whereNumber('post')->name('community.show');

// ==================== AUTENTIKASI ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/registrasi', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registrasi', [AuthController::class, 'register']);
});

// ==================== ROUTE TERAUTENTIKASI (SEMUA ROLE) ====================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');

    Route::get('/notifikasi', [AuthController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi/{id}/baca', [AuthController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [AuthController::class, 'markAllNotificationsRead'])->name('notifications.readAll');

    Route::post('/komunitas', [CommunityController::class, 'store'])->name('community.store');
    Route::get('/komunitas/{post}/edit', [CommunityController::class, 'edit'])->whereNumber('post')->name('community.edit');
    Route::put('/komunitas/{post}', [CommunityController::class, 'update'])->whereNumber('post')->name('community.update');
    Route::delete('/komunitas/{post}', [CommunityController::class, 'destroy'])->whereNumber('post')->name('community.destroy');
    Route::post('/komunitas/{post}/komentar', [CommunityController::class, 'comment'])->whereNumber('post')->name('community.comment');
    Route::delete('/komentar/{comment}', [CommunityController::class, 'commentDestroy'])->whereNumber('comment')->name('community.comment.destroy');
    Route::post('/komunitas/{post}/suka', [CommunityController::class, 'like'])->whereNumber('post')->name('community.like');
    Route::post('/komunitas/{post}/laporkan', [CommunityController::class, 'report'])->whereNumber('post')->name('community.report');

    Route::post('/wishlist/{product}', [CustomerController::class, 'wishlistToggle'])->name('wishlist.toggle');
});

// ==================== PELANGGAN (CUSTOMER) ====================
Route::middleware('role:pelanggan')->prefix('pelanggan')->name('customer.')->controller(CustomerController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/keranjang', 'cartIndex')->name('cart');
    Route::post('/keranjang/tambah/{product}', 'cartAdd')->name('cart.add');
    Route::put('/keranjang/{item}', 'cartUpdate')->name('cart.update');
    Route::delete('/keranjang/{item}', 'cartRemove')->name('cart.remove');

    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/checkout', 'checkoutStore')->name('checkout.store');

    Route::get('/pesanan', 'orders')->name('orders');
    Route::get('/pesanan/{order}', 'orderShow')->name('orders.show');
    Route::get('/pesanan/{order}/invoice', 'orderInvoice')->name('orders.invoice');
    Route::post('/pesanan/{order}/batal', 'orderCancel')->name('orders.cancel');
    Route::post('/pesanan/{order}/bukti-bayar', 'uploadPaymentProof')->name('orders.proof');

    Route::get('/alamat', 'addresses')->name('addresses');
    Route::post('/alamat', 'addressStore')->name('addresses.store');
    Route::put('/alamat/{address}', 'addressUpdate')->name('addresses.update');
    Route::put('/alamat/{address}/utama', 'addressDefault')->name('addresses.default');
    Route::delete('/alamat/{address}', 'addressDestroy')->name('addresses.destroy');

    Route::get('/wishlist', 'wishlist')->name('wishlist');
    Route::get('/ulasan', 'reviews')->name('reviews');
    Route::post('/ulasan/{product}', 'reviewStore')->name('reviews.store');
    Route::get('/komunitas', 'myCommunity')->name('community');
});

// ==================== PEMILIK TOKO (OWNER) ====================
Route::middleware('role:pemilik')->prefix('toko-saya')->name('owner.')->controller(OwnerController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/profil-toko', 'storeEdit')->name('store');
    Route::put('/profil-toko', 'storeUpdate')->name('store.update');

    Route::get('/produk', 'products')->name('products.index');
    Route::get('/produk/tambah', 'productCreate')->name('products.create');
    Route::post('/produk', 'productStore')->name('products.store');
    Route::get('/produk/{product}/edit', 'productEdit')->name('products.edit');
    Route::put('/produk/{product}', 'productUpdate')->name('products.update');
    Route::delete('/produk-foto/{image}', 'productImageDelete')->name('products.image.delete');
    Route::delete('/produk/{product}', 'productDestroy')->name('products.destroy');

    Route::get('/kategori', 'categories')->name('categories');
    Route::post('/kategori', 'categoryStore')->name('categories.store');

    Route::get('/stok', 'stocks')->name('stocks');
    Route::post('/stok/{product}', 'stockAdjust')->name('stocks.adjust');

    Route::get('/pesanan', 'orders')->name('orders');
    Route::get('/riwayat-transaksi', 'orders')->name('transactions');
    Route::get('/pesanan/{order}', 'orderShow')->name('orders.show');
    Route::get('/pesanan/{order}/invoice', 'orderInvoice')->name('orders.invoice');
    Route::put('/pesanan/{order}/status', 'orderStatus')->name('orders.status');
    Route::post('/pesanan/{order}/lunas', 'paymentPaid')->name('orders.paid');

    Route::get('/laporan', 'report')->name('report');
    Route::get('/laporan/export', 'reportExport')->name('report.export');
    Route::get('/komunitas', 'community')->name('community');
});

// ==================== ADMIN ====================
Route::middleware('role:admin')->prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/pengguna', 'users')->name('users');
    Route::post('/pengguna', 'userStore')->name('users.store');
    Route::put('/pengguna/{user}/status', 'userToggle')->name('users.toggle');
    Route::delete('/pengguna/{user}', 'userDestroy')->name('users.destroy');

    Route::get('/pemilik-toko', 'owners')->name('owners');

    Route::get('/toko', 'stores')->name('stores');
    Route::put('/toko/{store}/status', 'storeToggle')->name('stores.toggle');
    Route::delete('/toko/{store}', 'storeDestroy')->name('stores.destroy');

    Route::get('/kategori', 'categories')->name('categories');
    Route::post('/kategori', 'categoryStore')->name('categories.store');
    Route::put('/kategori/{category}', 'categoryUpdate')->name('categories.update');
    Route::delete('/kategori/{category}', 'categoryDestroy')->name('categories.destroy');
    Route::post('/kategori-komunitas', 'postCategoryStore')->name('post-categories.store');
    Route::put('/kategori-komunitas/{postCategory}', 'postCategoryUpdate')->name('post-categories.update');
    Route::delete('/kategori-komunitas/{postCategory}', 'postCategoryDestroy')->name('post-categories.destroy');

    Route::get('/produk', 'products')->name('products');
    Route::put('/produk/{product}/status', 'productToggle')->name('products.toggle');
    Route::put('/produk/{product}/unggulan', 'productFeature')->name('products.feature');
    Route::delete('/produk/{product}', 'productDestroy')->name('products.destroy');

    Route::get('/transaksi', 'orders')->name('orders');
    Route::get('/pesanan', 'orders')->name('orders.alias');
    Route::get('/transaksi/{order}', 'orderShow')->name('orders.show');
    Route::get('/transaksi/{order}/invoice', 'orderInvoice')->name('orders.invoice');

    Route::get('/komunitas', 'community')->name('community');
    Route::put('/komunitas/{post}/status', 'postToggle')->name('posts.toggle');
    Route::post('/laporan-konten/{report}', 'reportResolve')->name('reports.resolve');

    Route::get('/komentar', 'comments')->name('comments');
    Route::put('/komentar/{comment}/status', 'commentToggle')->name('comments.toggle');
    Route::delete('/komentar/{comment}', 'commentDestroy')->name('comments.destroy');

    Route::get('/laporan', 'report')->name('report');
    Route::get('/laporan/export', 'reportExport')->name('report.export');

    Route::get('/pengaturan', 'settings')->name('settings');
    Route::put('/pengaturan', 'settingsUpdate')->name('settings.update');
});
