# Sistem Informasi Inventaris Barang Kampus/Lab (Laravel 12)

Starter source untuk tugas Pemrograman Web 2. Buat project Laravel baru, lalu salin folder/file dari paket ini ke project Laravel sesuai strukturnya.

## Persyaratan
- PHP 8.2+
- Composer
- MySQL/MariaDB (XAMPP)
- Laravel 12

## Instalasi
1. `composer create-project laravel/laravel inventaris-lab`
2. Masuk folder: `cd inventaris-lab`
3. Buat database `inventaris_lab` di phpMyAdmin.
4. Atur `.env`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306` (sesuaikan port), `DB_DATABASE=inventaris_lab`, `DB_USERNAME=root`, `DB_PASSWORD=`.
5. Salin isi paket starter ke folder project Laravel (gabungkan folder `app`, `database`, `resources`, `routes`).
6. Daftarkan middleware alias `role` di `bootstrap/app.php` seperti contoh di bawah.
7. Jalankan `php artisan migrate --seed`
8. Jalankan `php artisan serve`
9. Buka `http://127.0.0.1:8000/login`

## Alias middleware Laravel 11/12
Di `bootstrap/app.php`, pada `->withMiddleware(function (Middleware $middleware) { ... })`, tambahkan:
```php
$middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
```
Pastikan import `use Illuminate\Foundation\Configuration\Middleware;` ada di bagian atas.

## Akun demo
- Admin: admin@kampus.test / password
- Laboran: laboran@kampus.test / password
- Peminjam: peminjam@kampus.test / password

## Fitur
Login dan role; dashboard; kategori; lokasi; data barang; pengajuan peminjaman; persetujuan/penolakan; pengembalian; mutasi lokasi barang; laporan dan cetak browser.

## Catatan pengembangan
- Ganti password akun demo sebelum digunakan sungguhan.
- Mutasi barang sudah disiapkan tabel/model, tetapi form dan controller mutasi perlu ditambahkan sebagai pengembangan berikutnya.
- Untuk laporan yang lebih rapi, dapat ditambahkan export PDF/Excel.
- Gunakan GitHub untuk version control. Jangan commit `.env` atau folder `vendor`.
- Cantumkan penggunaan AI/tutorial di laporan sesuai ketentuan dosen.
