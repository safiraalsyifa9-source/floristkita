<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostReport;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\Setting;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\User;
use App\Models\Wishlist;
use App\Notifications\FloristNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = 'password123';

        // 1. Akun Admin (1)
        $admin = User::firstOrCreate(
            ['email' => 'admin@floristkita.test'],
            [
                'name' => 'Admin FLORISTKITA',
                'password' => $pw,
                'role' => 'admin',
                'phone' => '081200000001',
                'bio' => 'Administrator platform komunitas dan marketplace FLORISTKITA.',
                'is_active' => true,
            ]
        );

        // 2. Akun Pemilik Toko (2)
        $o1 = User::firstOrCreate(
            ['email' => 'owner1@floristkita.test'],
            [
                'name' => 'Siti Aminah',
                'password' => $pw,
                'role' => 'pemilik',
                'phone' => '081200000002',
                'address' => 'Jl. Melati No. 10, Jakarta Selatan',
                'bio' => 'Florist berpengalaman 8 tahun spesialis buket mawar klasik dan dekorasi pernikahan.',
                'is_active' => true,
            ]
        );
        $o2 = User::firstOrCreate(
            ['email' => 'owner2@floristkita.test'],
            [
                'name' => 'Budi Santoso',
                'password' => $pw,
                'role' => 'pemilik',
                'phone' => '081200000003',
                'address' => 'Jl. Kenanga No. 25, Bandung',
                'bio' => 'Pengelola Pelangi Bunga yang gemar memadukan warna cerah dan tanaman hias modern.',
                'is_active' => true,
            ]
        );

        // 3. Toko Bunga (2)
        $s1 = Store::firstOrCreate(
            ['slug' => 'mawar-indah-florist'],
            [
                'user_id' => $o1->id,
                'name' => 'Mawar Indah Florist',
                'description' => 'Spesialis buket mawar segar, buket pernikahan, hampers elegan, dan bunga papan premium dengan kurasi bunga lokal dan impor terbaik.',
                'address' => 'Jl. Melati No. 10, Kemang',
                'city' => 'Jakarta Selatan',
                'phone' => '081200000002',
                'is_active' => true,
            ]
        );
        $s2 = Store::firstOrCreate(
            ['slug' => 'pelangi-bunga'],
            [
                'user_id' => $o2->id,
                'name' => 'Pelangi Bunga',
                'description' => 'Rangkaian bunga ceria untuk wisuda, bunga matahari, meja kerja, serta koleksi tanaman hias cantik untuk menghidupkan rumah Anda.',
                'address' => 'Jl. Kenanga No. 25, Dago',
                'city' => 'Bandung',
                'phone' => '081200000003',
                'is_active' => true,
            ]
        );
        $stores = [$s1, $s2];

        // 4. Akun Pelanggan (5 — melebihi minimal 3)
        $customerData = [
            ['Anisa Putri', 'Jakarta Selatan', 'Jl. Wijaya Timur No. 12', '12170'],
            ['Dewi Lestari', 'Bandung', 'Jl. Sukajadi No. 88', '40162'],
            ['Rizki Ramadhan', 'Yogyakarta', 'Jl. Kaliurang Km 5 No. 14', '55281'],
            ['Maya Sari', 'Surabaya', 'Jl. Dharmawangsa No. 45', '60286'],
            ['Fajar Nugroho', 'Semarang', 'Jl. Pandanaran No. 30', '50241'],
        ];
        $customers = [];
        foreach ($customerData as $i => [$name, $city, $addr, $zip]) {
            $u = User::firstOrCreate(
                ['email' => 'pelanggan' . ($i + 1) . '@floristkita.test'],
                [
                    'name' => $name,
                    'password' => $pw,
                    'role' => 'pelanggan',
                    'phone' => '0813000000' . ($i + 1),
                    'address' => $addr . ', ' . $city,
                    'bio' => 'Pecinta rangkaian bunga segar dan dekorasi rumah minimalis.',
                    'is_active' => true,
                ]
            );
            $customers[] = $u;

            Address::firstOrCreate(
                ['user_id' => $u->id, 'label' => 'Rumah'],
                [
                    'recipient_name' => $name,
                    'phone' => $u->phone,
                    'city' => $city,
                    'postal_code' => $zip,
                    'full_address' => $addr,
                    'is_default' => true,
                ]
            );
        }

        // 5. Kategori Produk (9 kategori wajib)
        $catData = [
            ['Buket Mawar', 'Rangkaian mawar romantis untuk hadiah spesial', 'fa-fan'],
            ['Buket Bunga Matahari', 'Buket cerah penuh semangat untuk momen ceria', 'fa-sun'],
            ['Buket Lily', 'Keanggunan lily harum untuk ucapan penuh kasih', 'fa-spa'],
            ['Buket Wisuda', 'Hadiah manis untuk merayakan kelulusan', 'fa-graduation-cap'],
            ['Buket Pernikahan', 'Hand bouquet dan rangkaian hari bahagia', 'fa-heart'],
            ['Bunga Papan', 'Ucapan selamat, duka cita, dan grand opening', 'fa-award'],
            ['Bunga Meja', 'Sentuhan segar untuk meja kerja dan ruang tamu', 'fa-seedling'],
            ['Tanaman Hias', 'Tanaman bunga hidup dalam pot cantik', 'fa-leaf'],
            ['Hampers Bunga', 'Bingkisan bunga eksklusif dengan kartu ucapan', 'fa-gift'],
        ];
        $cats = [];
        foreach ($catData as [$n, $d, $icon]) {
            $cats[$n] = Category::firstOrCreate(
                ['slug' => Str::slug($n)],
                ['name' => $n, 'description' => $d, 'icon' => $icon]
            );
        }

        // 6. Produk Bunga (18 produk mencakup semua 9 kategori)
        $list = [
            ['Buket Mawar Merah Romantis', 'Buket Mawar', 0, 185000, 25, 'mawar-merah', true, ['baby-rose', 'tulip-pink'], 'Buket 15 tangkai mawar merah segar dengan kertas linen krem dan pita satin dusty rose. Cocok untuk anniversary dan momen spesial.'],
            ['Buket Baby Rose Pastel', 'Buket Mawar', 1, 155000, 30, 'baby-rose', true, ['mawar-merah'], 'Perpaduan baby rose pink pastel dengan baby breath lembut dan pembungkus minimalis bergaya Korea.'],
            ['Buket Mawar Blush Pink', 'Buket Mawar', 0, 215000, 18, 'tulip-pink', false, ['hand-rose'], 'Rangkaian 12 tangkai mawar blush pilihan bernuansa lembut yang menenangkan.'],
            ['Buket Bunga Matahari Ceria', 'Buket Bunga Matahari', 1, 145000, 22, 'matahari', true, ['daisy'], 'Lima tangkai bunga matahari segar berpadu daisy putih, memberi energi positif untuk orang terkasih.'],
            ['Buket Sunflower Mini Sunshine', 'Buket Bunga Matahari', 1, 98000, 28, 'matahari', false, ['wisuda'], 'Buket matahari ukuran compact, ringan dibawa dan cantik untuk kado kejutan.'],
            ['Buket Lily Putih Elegan', 'Buket Lily', 0, 245000, 12, 'lily-putih', true, ['nikah'], 'Lily Casablanca putih harum dengan aksen daun eucalyptus segar dan pita krem satin.'],
            ['Buket Lily Pink Aroma Lembut', 'Buket Lily', 0, 260000, 10, 'peony-meja', false, ['lily-putih'], 'Lily pink premium dengan kelopak lebar yang tahan hingga 7 hari dalam vas air bersih.'],
            ['Buket Wisuda Rose & Sunflower', 'Buket Wisuda', 1, 175000, 20, 'wisuda', true, ['matahari', 'baby-rose'], 'Rangkaian favorit wisuda lengkap dengan pita satin, boneka/pin toga mini, dan kartu ucapan gratis.'],
            ['Buket Wisuda Pastel Signature', 'Buket Wisuda', 0, 195000, 16, 'wisuda', false, ['tulip-pink'], 'Nuansa pink lembut dan putih krem untuk mengabadikan foto kelulusan yang elegan.'],
            ['Hand Bouquet Pengantin Rose', 'Buket Pernikahan', 1, 355000, 8, 'hand-rose', true, ['nikah'], 'Hand bouquet mawar blush dan ranunculus putih yang dirancang ringan dan nyaman digenggam pengantin.'],
            ['Hand Bouquet Wedding Peony', 'Buket Pernikahan', 0, 425000, 6, 'nikah', true, ['hand-peony'], 'Hand bouquet peony krem-pink premium dengan pita sutra menjuntai lembut untuk hari bahagia Anda.'],
            ['Bunga Papan Selamat & Sukses', 'Bunga Papan', 0, 450000, 6, 'papan-sukses', false, ['papan-opening'], 'Bunga papan ukuran 2 x 1,2 meter dengan rangkaian bunga segar penuh warna dan ucapan kustom.'],
            ['Bunga Papan Grand Opening', 'Bunga Papan', 0, 500000, 5, 'papan-opening', false, ['papan-sukses'], 'Bunga papan megah bernuansa rose-emas untuk merayakan pembukaan kantor, kafe, atau butik baru.'],
            ['Bunga Papan Duka Cita Elegan', 'Bunga Papan', 1, 425000, 6, 'papan-duka', false, [], 'Bunga papan belasungkawa bernuansa putih bersih dan hijau sage sebagai ungkapan simpati mendalam.'],
            ['Rangkaian Meja Peony Vas Keramik', 'Bunga Meja', 0, 285000, 14, 'peony-meja', true, ['daisy'], 'Peony pink lembut dalam vas keramik putih matte, cocok mempercantik ruang tamu atau meja makan.'],
            ['Vas Mini Daisy Meja Kerja', 'Bunga Meja', 1, 95000, 40, 'daisy', false, ['anggrek-ungu'], 'Daisy mungil ceria dalam vas kaca bening untuk menghadirkan kesegaran di sudut meja kerja.'],
            ['Anggrek Bulan Pot Putih', 'Tanaman Hias', 0, 215000, 15, 'anggrek-pot', false, ['anggrek-ungu'], 'Tanaman anggrek bulan hidup lengkap dengan pot keramik putih minimalis dan panduan perawatan.'],
            ['Mawar Mini Pot Souvenir', 'Tanaman Hias', 1, 78000, 4, 'mawar-mini', false, [], 'Mawar mini hidup dalam pot terakota pastel, cocok untuk hadiah ramah lingkungan atau koleksi balkon.'],
            ['Hampers Bunga & Lilin Aromaterapi', 'Hampers Bunga', 0, 325000, 11, 'hampers', true, ['hand-peony', 'baby-rose'], 'Box hadiah eksklusif berisi rangkaian bunga kering-segar, lilin aromaterapi vanilla-rose, dan kartu ucapan.'],
            ['Hampers Bunga Pastel Gift Box', 'Hampers Bunga', 1, 290000, 9, 'hampers', false, ['tulip-pink'], 'Gift box manis dengan mawar pastel, coklat artisan, dan pita satin dusty rose siap dikirim sebagai kejutan.'],
        ];

        $products = [];
        foreach ($list as $idx => [$name, $catName, $storeIdx, $price, $stock, $img, $featured, $gallery, $desc]) {
            $slug = Str::slug($name);
            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'store_id' => $stores[$storeIdx]->id,
                    'category_id' => $cats[$catName]->id,
                    'sku' => 'FK-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT),
                    'name' => $name,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => "images/products/{$img}.svg",
                    'description' => $desc,
                    'is_active' => true,
                    'is_featured' => $featured,
                ]
            );
            $products[] = $product;

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => "images/products/{$img}.svg",
                    'sort_order' => 0,
                    'is_primary' => true,
                ]);
                foreach ($gallery as $gIdx => $gImg) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => "images/products/{$gImg}.svg",
                        'sort_order' => $gIdx + 1,
                        'is_primary' => false,
                    ]);
                }
            }

            if ($product->stockHistories()->count() === 0) {
                StockHistory::create([
                    'product_id' => $product->id,
                    'user_id' => $stores[$storeIdx]->user_id,
                    'change' => $stock,
                    'stock_after' => $stock,
                    'note' => 'Stok awal produk',
                ]);
            }
        }

        // 7. Wishlist contoh
        Wishlist::firstOrCreate(['user_id' => $customers[0]->id, 'product_id' => $products[0]->id]);
        Wishlist::firstOrCreate(['user_id' => $customers[0]->id, 'product_id' => $products[10]->id]);
        Wishlist::firstOrCreate(['user_id' => $customers[1]->id, 'product_id' => $products[7]->id]);

        // 8. Pesanan contoh lintas beberapa bulan (agar grafik bulanan & harian terisi)
        if (Order::count() === 0) {
            $orderSeeds = [
                [150, 'selesai', 'transfer', 0, [0, 5]],
                [120, 'selesai', 'cod', 1, [3, 7]],
                [95, 'selesai', 'transfer', 2, [10, 18]],
                [70, 'selesai', 'transfer', 3, [1, 15]],
                [50, 'selesai', 'cod', 4, [11, 12]],
                [35, 'selesai', 'transfer', 0, [14, 16]],
                [21, 'selesai', 'transfer', 1, [19, 3]],
                [10, 'selesai', 'cod', 2, [7, 17]],
                [6, 'selesai', 'transfer', 3, [0, 6]],
                [4, 'selesai', 'transfer', 4, [8, 14]],
                [3, 'dikirim', 'transfer', 0, [5]],
                [2, 'diproses', 'transfer', 1, [18]],
                [1, 'menunggu_konfirmasi', 'cod', 2, [3]],
                [0, 'menunggu_pembayaran', 'transfer', 3, [10]],
                [15, 'dibatalkan', 'transfer', 4, [12]],
            ];

            foreach ($orderSeeds as $idx => [$daysAgo, $status, $method, $custIdx, $prodIndexes]) {
                $cust = $customers[$custIdx];
                $firstProd = $products[$prodIndexes[0]];
                $storeId = $firstProd->store_id;
                $date = now()->subDays($daysAgo)->setTime(9 + ($idx % 9), 15 + ($idx * 3) % 40);
                $shippingMethod = $idx % 3 === 0 ? 'instan' : ($idx % 5 === 0 ? 'pickup' : 'reguler');
                $shippingCost = $shippingMethod === 'instan' ? 35000 : ($shippingMethod === 'pickup' ? 0 : 15000);

                $order = Order::create([
                    'code' => 'FK-' . $date->format('ymd') . '-D' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT),
                    'user_id' => $cust->id,
                    'store_id' => $storeId,
                    'subtotal' => 0,
                    'shipping_cost' => $shippingCost,
                    'shipping_method' => $shippingMethod,
                    'total' => 0,
                    'shipping_name' => $cust->name,
                    'shipping_phone' => $cust->phone,
                    'shipping_address' => $cust->address,
                    'notes' => $idx % 2 === 0 ? 'Mohon sertakan kartu ucapan hangat.' : null,
                    'payment_method' => $method,
                    'status' => $status,
                    'confirmed_at' => in_array($status, ['diproses', 'dikirim', 'selesai'], true) ? $date->copy()->addHours(2) : null,
                    'shipped_at' => in_array($status, ['dikirim', 'selesai'], true) ? $date->copy()->addHours(8) : null,
                    'completed_at' => $status === 'selesai' ? $date->copy()->addDay() : null,
                    'cancelled_at' => $status === 'dibatalkan' ? $date->copy()->addHours(3) : null,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                $subtotal = 0;
                foreach ($prodIndexes as $pIdx) {
                    $p = $products[$pIdx];
                    if ($p->store_id !== $storeId) {
                        continue;
                    }
                    $qty = 1 + ($idx % 2);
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
                }

                $total = $subtotal + $shippingCost;
                $order->update(['subtotal' => $subtotal, 'total' => $total]);

                $payStatus = match ($status) {
                    'selesai', 'dikirim', 'diproses' => 'lunas',
                    'dibatalkan' => 'dibatalkan',
                    'menunggu_pembayaran' => 'menunggu_pembayaran',
                    default => $method === 'transfer' ? 'menunggu_verifikasi' : 'belum_dibayar',
                };

                Payment::create([
                    'order_id' => $order->id,
                    'method' => $method,
                    'status' => $payStatus,
                    'amount' => $total,
                    'reference_code' => 'FKREF-' . strtoupper(substr(md5($order->code), 0, 8)),
                    'paid_at' => $payStatus === 'lunas' ? $date->copy()->addHour() : null,
                    'verified_by' => $payStatus === 'lunas' ? $stores[$storeId === $s1->id ? 0 : 1]->user_id : null,
                ]);

                if ($status === 'selesai') {
                    Review::firstOrCreate(
                        ['user_id' => $cust->id, 'product_id' => $firstProd->id],
                        [
                            'order_id' => $order->id,
                            'rating' => ($idx % 3 === 0) ? 5 : 4,
                            'comment' => [
                                'Bunganya sangat segar, harum, dan wrapping-nya super rapi. Penerima langsung jatuh cinta!',
                                'Pengiriman tepat waktu, warna buket persis seperti foto, dan kartu ucapannya cantik.',
                                'Pelayanan florist ramah banget. Pasti pesan lagi untuk momen spesial berikutnya!',
                                'Kualitas bunga premium, awet hampir seminggu di vas. Sangat direkomendasikan!',
                            ][$idx % 4],
                        ]
                    );
                }
            }
        }

        // 9. Kategori Komunitas (6 kategori wajib)
        $postCatData = [
            ['Inspirasi Buket', 'Kumpulan referensi warna dan gaya buket modern', 'fa-wand-magic-sparkles'],
            ['Tips Merawat Bunga', 'Panduan menjaga kesegaran bunga lebih lama', 'fa-droplet'],
            ['Tutorial Merangkai Bunga', 'Langkah demi langkah teknik florist pemula hingga mahir', 'fa-scissors'],
            ['Dekorasi Bunga', 'Ide menata bunga di rumah, kafe, dan acara spesial', 'fa-house-chimney'],
            ['Ide Bisnis Florist', 'Pengalaman dan strategi membangun usaha toko bunga', 'fa-lightbulb'],
            ['Kreasi dan Pengalaman', 'Cerita pribadi dan hasil karya komunitas FLORISTKITA', 'fa-heart'],
        ];
        $postCats = [];
        foreach ($postCatData as [$n, $d, $icon]) {
            $postCats[$n] = PostCategory::firstOrCreate(
                ['slug' => Str::slug($n)],
                ['name' => $n, 'description' => $d, 'icon' => $icon]
            );
        }

        // 10. Postingan Komunitas (16 postingan — melebihi minimal 15)
        $postSeeds = [
            [$o1, 'Inspirasi Buket', 'Padu Padan Soft Pink dan Cream untuk Buket Romantis', 'mawar-merah', 'Menggabungkan mawar blush, baby breath, dan kertas linen krem selalu menghasilkan kesan lembut dan elegan. Coba gunakan pita satin dusty rose sepanjang 1 meter agar siluet buket terasa lebih anggun.'],
            [$o2, 'Tutorial Merangkai Bunga', 'Teknik Spiral Dasar untuk Hand Bouquet yang Kokoh', 'hand-rose', 'Pegang 3 tangkai bunga utama sebagai titik tengah, lalu tambahkan bunga filler dengan sudut 45 derajat ke arah yang sama. Teknik spiral membuat buket mudah berdiri tegak dan tetap ringan di tangan.'],
            [$customers[0], 'Tips Merawat Bunga', '5 Cara Membuat Buket Mawar Awet Hingga 10 Hari', 'tulip-pink', 'Potong ujung batang 2 cm secara miring setiap dua hari, ganti air dingin bersih, buang daun yang terendam air, hindari sinar matahari langsung, dan tambahkan setengah sendok teh gula atau flower food.'],
            [$customers[1], 'Dekorasi Bunga', 'Menata Sudut Meja Makan dengan Tulip Pastel', 'peony-meja', 'Vas kaca bening berleher ramping sangat cocok untuk 7–9 tangkai tulip pastel. Letakkan di samping taplak linen putih agar warna kelopak menjadi titik fokus ruangan.'],
            [$o1, 'Ide Bisnis Florist', 'Menghitung Harga Jual Buket Bunga yang Sehat', 'hampers', 'Pastikan harga jual tidak hanya menghitung biaya bunga, tetapi juga kertas wrapping, pita, foam, tenaga perangkai, penyusutan stok layu sekitar 10%, dan margin keuntungan yang berkelanjutan.'],
            [$customers[2], 'Kreasi dan Pengalaman', 'Pengalaman Pertama Membuat Buket Wisuda untuk Adik', 'wisuda', 'Awalnya takut wrapping-nya berantakan, ternyata kuncinya adalah melipat kertas per lapisan kecil dengan sabar. Hasilnya adikku senang sekali dan jadi kenangan manis saat foto kelulusan!'],
            [$o2, 'Inspirasi Buket', 'Kombinasi Bunga Matahari dan Eucalyptus yang Segar', 'matahari', 'Kuning cerah bunga matahari berpadu sempurna dengan hijau keabuan daun eucalyptus. Gunakan kertas kraft krem polos agar nuansa alaminya semakin menonjol.'],
            [$customers[3], 'Tips Merawat Bunga', 'Tips Menyimpan Bunga Lily Agar Wanginya Tahan Lama', 'lily-putih', 'Buang serbuk sari orange secara perlahan saat kelopak mulai terbuka agar tidak menodai kelopak putih maupun pakaian. Simpan di ruang sejuk berventilasi baik.'],
            [$o1, 'Dekorasi Bunga', 'Centerpiece Pernikahan Minimalis Budget Friendly', 'nikah', 'Tidak perlu vas besar untuk menciptakan suasana hangat. Gunakan beberapa botol kaca kecil berisi 1 tangkai peony krem dan 2 tangkai baby breath di sepanjang meja tamu.'],
            [$customers[4], 'Ide Bisnis Florist', 'Pentingnya Foto Produk yang Cerah untuk Toko Bunga Online', 'baby-rose', 'Gunakan cahaya jendela pagi dari samping dengan latar krem atau putih polos. Konsistensi pencahayaan membantu pelanggan membayangkan warna asli bunga saat diterima.'],
            [$o2, 'Tips Merawat Bunga', 'Merawat Anggrek Bulan di Dalam Ruangan Ber-AC', 'anggrek-pot', 'Siram anggrek secukupnya 1–2 kali seminggu pada media tanam, bukan pada bunganya. Pastikan pot memiliki drainase baik agar akar tidak membusuk.'],
            [$customers[0], 'Kreasi dan Pengalaman', 'Eksperimen Hampers Bunga dan Lilin Aromaterapi', 'hampers', 'Saya mencoba membuat kado ulang tahun sendiri dengan menggabungkan box krem, bunga kering, dan lilin aroma vanilla. Kesan personalnya luar biasa!'],
            [$o1, 'Tutorial Merangkai Bunga', 'Cara Melipat Kertas Cellophane Korean Style Anti Kusut', 'tulip-pink', 'Potong kertas menjadi 4 bagian persegi, lalu bentuk lipatan segitiga asimetris di sisi kiri dan kanan atas. Pastikan tinggi kertas 8–10 cm di atas kepala bunga.'],
            [$customers[1], 'Inspirasi Buket', 'Inspirasi Vas Mini Daisy untuk Mood Booster Kerja', 'daisy', 'Sejak meletakkan vas mini daisy di dekat laptop, suasana kerja jadi jauh lebih tenang. Ganti air setiap tiga hari supaya kelopak putih tetap segar.'],
            [$o2, 'Ide Bisnis Florist', 'Membangun Pelanggan Setia Lewat Kartu Ucapan Personal', 'papan-opening', 'Selalu tanyakan pesan khusus dari pengirim dan cetak pada kartu bertekstur tebal dengan desain seragam merek toko. Sentuhan kecil ini meningkatkan repeat order secara signifikan.'],
            [$customers[2], 'Dekorasi Bunga', 'Sudut Balkon Mawar Mini yang Mudah Dirawat', 'mawar-mini', 'Tiga pot mawar mini di rak kayu tingkat sudah cukup mengubah balkon sempit menjadi taman mini yang menyenangkan untuk bersantai sore.'],
        ];

        $createdPosts = [];
        foreach ($postSeeds as $i => [$author, $catName, $title, $img, $body]) {
            $slug = Str::slug($title);
            $post = Post::firstOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $author->id,
                    'post_category_id' => $postCats[$catName]->id,
                    'title' => $title,
                    'type' => Str::slug($catName),
                    'body' => $body,
                    'image' => "images/products/{$img}.svg",
                    'status' => 'published',
                    'views_count' => 25 + ($i * 11),
                    'created_at' => now()->subDays(20 - $i),
                    'updated_at' => now()->subDays(20 - $i),
                ]
            );
            $createdPosts[] = $post;

            if ($post->likes()->count() === 0) {
                $likers = array_slice($customers, 0, 2 + ($i % 3));
                foreach ($likers as $liker) {
                    Like::firstOrCreate(['post_id' => $post->id, 'user_id' => $liker->id]);
                }
            }
            if ($post->comments()->count() === 0) {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $customers[($i + 1) % count($customers)]->id,
                    'body' => [
                        'Terima kasih banyak sudah berbagi, sangat menginspirasi!',
                        'Tipsnya langsung saya coba di rumah dan berhasil awet.',
                        'Warnanya lembut dan cantik sekali, suka banget!',
                        'Boleh share ukuran kertas wrapping yang dipakai juga?',
                    ][$i % 4],
                ]);
            }
        }

        // Contoh 1 laporan konten agar admin bisa menguji modul moderasi
        if (PostReport::count() === 0 && isset($createdPosts[15])) {
            PostReport::create([
                'post_id' => $createdPosts[15]->id,
                'user_id' => $customers[4]->id,
                'reason' => 'Lainnya (Uji Moderasi)',
                'description' => 'Contoh laporan konten untuk pengujian fitur moderasi dashboard admin.',
                'status' => 'pending',
            ]);
        }

        // 11. Notifikasi contoh
        if ($o1->notifications()->count() === 0) {
            $o1->notify(new FloristNotification(
                'Pesanan Baru Diterima',
                'Ada pesanan baru yang menunggu konfirmasi di Mawar Indah Florist.',
                '/toko-saya/pesanan',
                'fa-bag-shopping'
            ));
        }
        if ($customers[0]->notifications()->count() === 0) {
            $customers[0]->notify(new FloristNotification(
                'Selamat Datang di FLORISTKITA',
                'Temukan rangkaian bunga segar favorit Anda dan bagikan kreasi di komunitas kreatif.',
                '/katalog',
                'fa-spa'
            ));
        }
        if ($admin->notifications()->count() === 0) {
            $admin->notify(new FloristNotification(
                'Laporan Konten Menunggu Tinjauan',
                'Terdapat 1 laporan postingan komunitas yang perlu diperiksa.',
                '/admin/komunitas',
                'fa-flag'
            ));
        }

        // 12. Pengaturan Website
        foreach ([
            'site_name' => 'FLORISTKITA',
            'site_tagline' => 'Platform Komunitas Kreatif dan Marketplace Toko Bunga',
            'hero_title' => 'Rangkai Kebahagiaan di Setiap Kelopak Bunga',
            'hero_subtitle' => 'Temukan rangkaian bunga segar dari florist lokal pilihan dan bagikan inspirasi kreatif bersama ribuan pecinta bunga.',
            'contact_email' => 'halo@floristkita.test',
            'contact_phone' => '0812-0000-0001',
            'contact_address' => 'Jl. Taman Bunga No. 18, Jakarta Selatan',
            'bank_info' => 'Bank BCA 123-456-7890 a.n. FLORISTKITA (Rekening contoh — ubah di Pengaturan Admin)',
            'shipping_regular_cost' => '15000',
            'shipping_instant_cost' => '35000',
            'about_text' => 'FLORISTKITA adalah platform digital yang mempertemukan toko bunga, perangkai kreatif, dan pelanggan dalam satu ekosistem hangat. Pemilik toko dapat mengelola katalog, stok, pesanan, serta laporan penjualan dengan mudah, sementara pelanggan bebas berbelanja rangkaian bunga terbaik dan saling berbagi inspirasi.',
        ] as $k => $v) {
            Setting::put($k, $v);
        }
    }
}
