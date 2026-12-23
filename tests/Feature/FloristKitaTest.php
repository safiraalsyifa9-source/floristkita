<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FloristKitaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_without_errors(): void
    {
        $product = Product::firstOrFail();
        $store = Store::firstOrFail();
        $post = Post::firstOrFail();
        $author = User::where('role', 'pemilik')->firstOrFail();

        $urls = [
            '/',
            '/beranda',
            '/tentang-kami',
            '/katalog',
            '/katalog?q=Mawar&min=50000&max=300000&sort=price_asc',
            '/produk/' . $product->slug,
            '/toko',
            '/toko/' . $store->id,
            '/komunitas',
            '/komunitas/' . $post->id,
            '/anggota/' . $author->id,
            '/login',
            '/registrasi',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_registration_login_and_role_access_guards(): void
    {
        // Guest redirected from protected panels
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/toko-saya/dashboard')->assertRedirect('/login');
        $this->get('/pelanggan/dashboard')->assertRedirect('/login');

        // Register new customer
        $res = $this->post('/registrasi', [
            'name' => 'Rina Tester',
            'email' => 'rina@example.test',
            'phone' => '08123456789',
            'role' => 'pelanggan',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);
        $res->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/pelanggan/dashboard')->assertOk();
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/toko-saya/dashboard')->assertForbidden();

        // Logout & login as owner
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', ['email' => 'owner1@floristkita.test', 'password' => 'password123'])
            ->assertRedirect('/dashboard');
        $this->get('/toko-saya/dashboard')->assertOk();
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_pages_all_accessible(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($admin);
        foreach ([
            '/admin/dashboard',
            '/admin/pengguna',
            '/admin/pemilik-toko',
            '/admin/toko',
            '/admin/kategori',
            '/admin/produk',
            '/admin/transaksi',
            '/admin/transaksi/' . $order->id,
            '/admin/transaksi/' . $order->id . '/invoice',
            '/admin/komunitas',
            '/admin/komentar',
            '/admin/laporan',
            '/admin/laporan/export',
            '/admin/pengaturan',
            '/notifikasi',
            '/profil',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_owner_crud_product_upload_stock_isolation_and_pages(): void
    {
        Storage::fake('public');

        $owner1 = User::where('email', 'owner1@floristkita.test')->firstOrFail();
        $owner2 = User::where('email', 'owner2@floristkita.test')->firstOrFail();
        $cat = Category::firstOrFail();

        $this->actingAs($owner1);
        foreach ([
            '/toko-saya/dashboard',
            '/toko-saya/profil-toko',
            '/toko-saya/produk',
            '/toko-saya/produk/tambah',
            '/toko-saya/kategori',
            '/toko-saya/stok',
            '/toko-saya/pesanan',
            '/toko-saya/riwayat-transaksi',
            '/toko-saya/laporan',
            '/toko-saya/laporan/export',
            '/toko-saya/komunitas',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Create product with uploaded image + gallery
        $this->post('/toko-saya/produk', [
            'name' => 'Buket Uji Spesial',
            'category_id' => $cat->id,
            'price' => 175000,
            'stock' => 10,
            'description' => 'Produk pengujian otomatis',
            'image' => UploadedFile::fake()->image('main.jpg'),
            'gallery' => [UploadedFile::fake()->image('gal1.jpg')],
            'is_active' => 1,
        ])->assertRedirect('/toko-saya/produk');

        $product = Product::where('name', 'Buket Uji Spesial')->firstOrFail();
        $this->assertEquals(2, $product->images()->count());
        Storage::disk('public')->assertExists($product->image);

        // Adjust stock via stock page
        $this->post('/toko-saya/stok/' . $product->id, [
            'mode' => 'add',
            'amount' => 5,
            'note' => 'Restok pagi',
        ])->assertRedirect();
        $this->assertEquals(15, $product->fresh()->stock);

        // Cross-store isolation: owner2 cannot edit/delete owner1's product
        $this->actingAs($owner2);
        $this->get('/toko-saya/produk/' . $product->id . '/edit')->assertForbidden();
        $this->delete('/toko-saya/produk/' . $product->id)->assertForbidden();
    }

    public function test_full_marketplace_checkout_server_price_proof_status_cancel_and_review(): void
    {
        Storage::fake('public');

        $customer = User::where('email', 'pelanggan1@floristkita.test')->firstOrFail();
        $owner1 = User::where('email', 'owner1@floristkita.test')->firstOrFail();
        $product = Product::where('store_id', $owner1->store->id)->firstOrFail();
        $initialStock = $product->stock;

        // Customer pages load cleanly
        $this->actingAs($customer);
        foreach ([
            '/pelanggan/dashboard',
            '/pelanggan/keranjang',
            '/pelanggan/pesanan',
            '/pelanggan/alamat',
            '/pelanggan/wishlist',
            '/pelanggan/ulasan',
            '/pelanggan/komunitas',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Wishlist toggle JSON
        $this->postJson('/wishlist/' . $product->id)
            ->assertOk()
            ->assertJsonStructure(['saved', 'count']);

        // Add to cart & checkout (tampered price/total fields must be ignored by server)
        $this->post('/pelanggan/keranjang/tambah/' . $product->id, ['quantity' => 2])->assertRedirect();
        $this->get('/pelanggan/checkout')->assertOk();

        $this->post('/pelanggan/checkout', [
            'shipping_name' => 'Anisa Tester',
            'shipping_phone' => '081399999999',
            'shipping_address' => 'Jl. Anggrek No. 5, Jakarta',
            'shipping_method' => 'reguler',
            'payment_method' => 'transfer',
            'total' => 1, // attempt to manipulate total
            'price' => 1, // attempt to manipulate price
        ])->assertRedirect();

        $order = Order::where('shipping_name', 'Anisa Tester')->firstOrFail();
        $expectedSubtotal = $product->price * 2;
        $this->assertEquals($expectedSubtotal, $order->subtotal);
        $this->assertEquals($expectedSubtotal + 15000, $order->total);
        $this->assertEquals('menunggu_pembayaran', $order->status);
        $this->assertEquals($initialStock - 2, $product->fresh()->stock);

        // Customer uploads payment proof
        $this->post('/pelanggan/pesanan/' . $order->id . '/bukti-bayar', [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
            'notes' => 'Transfer BCA',
        ])->assertRedirect();
        $this->assertEquals('menunggu_konfirmasi', $order->fresh()->status);
        $this->assertEquals('menunggu_verifikasi', $order->fresh()->payment->status);

        // Owner verifies payment -> diproses -> dikirim -> selesai
        $this->actingAs($owner1);
        $this->post('/toko-saya/pesanan/' . $order->id . '/lunas')->assertRedirect();
        $this->assertEquals('lunas', $order->fresh()->payment->status);
        $this->assertEquals('diproses', $order->fresh()->status);

        $this->put('/toko-saya/pesanan/' . $order->id . '/status', ['status' => 'selesai'])->assertRedirect();
        $this->assertEquals('selesai', $order->fresh()->status);

        // Customer can review completed product
        $this->actingAs($customer);
        $this->post('/pelanggan/ulasan/' . $product->id, [
            'rating' => 5,
            'comment' => 'Sangat segar dan elegan!',
        ])->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'rating' => 5,
        ]);

        // Cancel flow restores stock
        $this->post('/pelanggan/keranjang/tambah/' . $product->id, ['quantity' => 1]);
        $this->post('/pelanggan/checkout', [
            'shipping_name' => 'Batal Test',
            'shipping_phone' => '081399999999',
            'shipping_address' => 'Jl. Melati No. 8',
            'shipping_method' => 'pickup',
            'payment_method' => 'cod',
        ]);
        $cancelOrder = Order::where('shipping_name', 'Batal Test')->firstOrFail();
        $this->assertEquals($initialStock - 3, $product->fresh()->stock);
        $this->post('/pelanggan/pesanan/' . $cancelOrder->id . '/batal')->assertRedirect();
        $this->assertEquals('dibatalkan', $cancelOrder->fresh()->status);
        $this->assertEquals($initialStock - 2, $product->fresh()->stock);
    }

    public function test_community_crud_like_comment_report_and_admin_moderation(): void
    {
        Storage::fake('public');

        $customer = User::where('email', 'pelanggan2@floristkita.test')->firstOrFail();
        $other = User::where('email', 'pelanggan3@floristkita.test')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $cat = PostCategory::firstOrFail();

        $this->actingAs($customer);
        $this->post('/komunitas', [
            'title' => 'Tips Buket Pastel Segar',
            'post_category_id' => $cat->id,
            'body' => 'Gunakan bunga segar dengan potongan batang miring setiap dua hari.',
            'image' => UploadedFile::fake()->image('post.jpg'),
        ])->assertRedirect();

        $post = Post::where('title', 'Tips Buket Pastel Segar')->firstOrFail();

        // Other user likes, comments, and reports
        $this->actingAs($other);
        $this->postJson('/komunitas/' . $post->id . '/suka')
            ->assertOk()
            ->assertJson(['liked' => true, 'count' => 1]);

        $this->post('/komunitas/' . $post->id . '/komentar', ['body' => 'Keren banget tipsnya!'])->assertRedirect();
        $this->assertDatabaseHas('comments', ['post_id' => $post->id, 'body' => 'Keren banget tipsnya!']);

        $this->post('/komunitas/' . $post->id . '/laporkan', [
            'reason' => 'Spam atau Promosi Berlebihan',
            'description' => 'Uji laporan konten',
        ])->assertRedirect();
        $this->assertDatabaseHas('post_reports', ['post_id' => $post->id, 'status' => 'pending']);

        // Other user cannot edit/delete customer's post
        $this->get('/komunitas/' . $post->id . '/edit')->assertForbidden();
        $this->delete('/komunitas/' . $post->id)->assertForbidden();

        // Author can edit
        $this->actingAs($customer);
        $this->put('/komunitas/' . $post->id, [
            'title' => 'Tips Buket Pastel Segar Updated',
            'post_category_id' => $cat->id,
            'body' => 'Konten diperbarui dengan detail lengkap merangkai bunga.',
        ])->assertRedirect('/komunitas/' . $post->id);

        // Admin can hide via report resolution
        $report = $post->reports()->firstOrFail();
        $this->actingAs($admin);
        $this->post('/admin/laporan-konten/' . $report->id, [
            'action' => 'hide_post',
            'admin_note' => 'Disembunyikan untuk pemeriksaan.',
        ])->assertRedirect();
        $this->assertEquals('hidden', $post->fresh()->status);
        $this->assertEquals('resolved', $report->fresh()->status);
    }

    public function test_seed_meets_minimum_dummy_data_counts(): void
    {
        $this->assertGreaterThanOrEqual(1, User::where('role', 'admin')->count());
        $this->assertGreaterThanOrEqual(2, User::where('role', 'pemilik')->count());
        $this->assertGreaterThanOrEqual(3, User::where('role', 'pelanggan')->count());
        $this->assertGreaterThanOrEqual(2, Store::count());
        $this->assertGreaterThanOrEqual(9, Category::count());
        $this->assertGreaterThanOrEqual(10, Product::count());
        $this->assertGreaterThanOrEqual(6, PostCategory::count());
        $this->assertGreaterThanOrEqual(15, Post::count());
    }
}
