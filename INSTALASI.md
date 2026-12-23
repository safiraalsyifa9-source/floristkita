# FLORISTKITA — Panduan Instalasi (XAMPP + phpMyAdmin)

Platform Komunitas Kreatif dan Marketplace Toko Bunga Berbasis Web — Laravel 12, PHP 8.4, MySQL, Bootstrap 5.

## Prasyarat
- XAMPP dengan **PHP 8.4** (atau minimal 8.2), Apache + MySQL aktif
- **Composer** (https://getcomposer.org)
- Koneksi internet (Bootstrap, Font Awesome, Chart.js, dan Google Fonts dimuat lewat CDN)

## Langkah
1. Ekstrak ZIP ke `C:\xampp\htdocs\floristkita` (atau folder bebas).
2. Jalankan **XAMPP Control Panel** → Start **Apache** dan **MySQL**.
3. Buka phpMyAdmin (http://localhost/phpmyadmin) → **New** → buat database bernama `floristkita` dengan collation `utf8mb4_unicode_ci`.
4. Buka terminal di folder proyek, lalu jalankan:
   ```
   composer install
   copy .env.example .env        (Linux/Mac: cp .env.example .env)
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
   Pengaturan database di `.env` sudah: `DB_DATABASE=floristkita`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong, bawaan XAMPP). Ubah bila berbeda.
5. Buka **http://localhost:8000** di Google Chrome.

Alternatif tanpa `artisan serve`: arahkan Apache ke folder `public` (VirtualHost) atau akses `http://localhost/floristkita/public`; ubah `APP_URL` di `.env` sesuai alamat tersebut.

Jika Anda lebih suka impor manual lewat phpMyAdmin: jalankan `php artisan migrate --seed` sekali, lalu ekspor database `floristkita` dari phpMyAdmin (tab Export) untuk mendapatkan file SQL.

## Akun demo (password semuanya: `password123`)
| Role | Email |
|---|---|
| Admin | admin@floristkita.test |
| Pemilik Toko 1 (Mawar Indah Florist) | owner1@floristkita.test |
| Pemilik Toko 2 (Pelangi Bunga) | owner2@floristkita.test |
| Pelanggan 1–5 | pelanggan1@floristkita.test … pelanggan5@floristkita.test |

## Fitur yang tersedia
- 3 role (Admin, Pemilik Toko, Pelanggan) dengan middleware `role` dan redirect dashboard sesuai role
- Katalog: cari, filter kategori, filter harga, urut harga, pagination; detail produk; daftar & detail toko
- Keranjang, checkout (COD & transfer bank manual) dengan **transaksi database**, stok berkurang otomatis, stok tidak bisa negatif, harga/total dihitung ulang di server, pesanan dipecah per toko
- Pembatalan pesanan mengembalikan stok; riwayat stok tercatat (`stock_histories`)
- Pesanan menyimpan snapshot nama & harga produk, sehingga tetap utuh bila produk diedit/dihapus (produk memakai soft delete)
- Ulasan 1–5 bintang, hanya untuk pelanggan dengan pesanan **selesai** berisi produk tersebut
- Komunitas: posting (foto opsional), komentar, suka, hapus postingan sendiri
- Dashboard + grafik (Chart.js), laporan (transaksi, pendapatan, terlaris, stok, filter tanggal, cetak)
- Admin: kelola pengguna, toko, kategori, produk, transaksi, komunitas, dan informasi website

## Batasan (disebutkan terus terang)
- **Tidak ada payment gateway.** Transfer bank bersifat manual: status pembayaran baru menjadi *lunas* setelah pemilik toko menandainya. Nomor rekening di pengaturan adalah data contoh — ganti lewat Admin → Info Website.
- Foto produk demo berupa ilustrasi bunga (SVG) di `public/images/products`. Foto yang diunggah pemilik toko disimpan di `storage/app/public` (butuh `php artisan storage:link`).
- Bootstrap, Font Awesome, Chart.js, dan font dimuat dari CDN, jadi perlu internet saat dibuka.
- Folder `vendor` tidak disertakan; dibuat oleh `composer install`.
- Kode ini ditulis tanpa dapat dijalankan di lingkungan penyusunnya (PHP/Composer tidak tersedia), sehingga belum diuji langsung. Jika muncul error saat `migrate --seed` atau membuka halaman, kirim pesan error lengkapnya agar bisa diperbaiki.

## Struktur penting
- `database/migrations/2026_01_01_000000_create_floristkita_tables.php` — 14 tabel + `settings`
- `database/seeders/DatabaseSeeder.php` — data demo
- `app/Http/Controllers/` — Auth, Public, Community, Customer, Owner, Admin
- `app/Http/Middleware/RoleMiddleware.php`, `routes/web.php`
- `resources/views/` — Blade; `public/css`, `public/js` — aset
