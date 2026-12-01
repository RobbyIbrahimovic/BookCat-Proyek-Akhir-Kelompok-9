# BookCat

BookCat adalah aplikasi katalog dan pemesanan menu. Pengelola dapat mengatur menu, memproses status pesanan, dan melihat laporan.

## Menjalankan aplikasi secara lokal

1. Jalankan MySQL dari Laragon.
2. Jika file `.env` belum ada, buat dari `.env.example`:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Di `.env`, pastikan `APP_ENV=local` dan atur koneksi MySQL sesuai Laragon. Buat database `bookcat` terlebih dahulu jika belum ada.
4. Dari folder proyek, jalankan perintah berikut:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

   `composer install` biasanya hanya diperlukan saat penyiapan awal. Jalankan `php artisan key:generate` saat pertama kali menyiapkan proyek jika `APP_KEY` masih kosong. Setelah itu, jalankan `php artisan serve` untuk membuka aplikasi.
5. Biarkan terminal yang menjalankan server tetap terbuka, lalu buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Pelanggan | `customer@bookcat.test` | `password` |
| Admin | `admin@bookcat.test` | `password` |

Akun dan pesanan demo dibuat saat seeder dijalankan di lingkungan lokal. Empat pesanan contoh tersedia untuk dicoba di panel admin.

## Mencoba pemesanan dan panel admin

<<<<<<< HEAD
1. Buka [halaman pemesanan](http://127.0.0.1:8000/pemesanan) untuk mencoba membuat pesanan sebagai pelanggan. Di lingkungan lokal, aplikasi akan masuk otomatis sebagai pelanggan demo bila belum ada sesi login.
2. Buka [halaman masuk](http://127.0.0.1:8000/login) untuk masuk menggunakan formulir email dan kata sandi biasa.
3. Masuk dengan akun admin, atau gunakan pintasan lokal [http://127.0.0.1:8000/dev/admin-login](http://127.0.0.1:8000/dev/admin-login).
4. Buka [panel admin](http://127.0.0.1:8000/admin/dashboard) untuk melihat dan mengubah status pesanan. Laporan tersedia di [halaman laporan](http://127.0.0.1:8000/admin/report).
=======
1. Buka [katalog menu](http://127.0.0.1:8000/catalog), lalu tekan **Pesan Menu Ini** pada menu pilihan.
2. Isi jumlah, kontak, tanggal, dan slot pengambilan di modal. Tekan **Lanjut ke pembayaran** untuk membuat pesanan dan masuk ke halaman checkout.
3. Checkout menggunakan simulasi DANA/GoPay. Isi nomor e-wallet dan PIN enam digit apa pun selain `000000` untuk simulasi berhasil; PIN `000000` mensimulasikan pembayaran gagal.
4. Alternatifnya, buka [halaman pemesanan](http://127.0.0.1:8000/pemesanan). Di lingkungan lokal, aplikasi akan masuk otomatis sebagai pelanggan demo bila belum ada sesi login.
5. Untuk mengelola pesanan, masuk lewat [formulir login](http://127.0.0.1:8000/login) dengan akun admin, atau gunakan pintasan lokal [http://127.0.0.1:8000/dev/admin-login](http://127.0.0.1:8000/dev/admin-login). Buka [panel admin](http://127.0.0.1:8000/admin/dashboard) untuk memperbarui status; laporan ada di [halaman laporan](http://127.0.0.1:8000/admin/report).
>>>>>>> dc21a83 (Testing (bisa harusnya))

Halaman lain yang bisa dicoba:

- [Halaman utama](http://127.0.0.1:8000/)
- [Katalog menu](http://127.0.0.1:8000/catalog)
- [Formulir masuk](http://127.0.0.1:8000/login)

Pintasan `/dev/admin-login` hanya tersedia saat `APP_ENV=local`. Pintasan pelanggan `/dev/login` mengarah ke halaman menu pengembangan `/dev/menu`; gunakan `/login` untuk formulir masuk biasa.

## Menjalankan tes

Tes otomatis menggunakan database MySQL terpisah bernama `bookcat_testing`, sesuai pengaturan di `phpunit.xml`. Buat database tersebut di MySQL sebelum menjalankan:

```bash
php artisan test
```

Jangan arahkan tes ke database aplikasi `bookcat`, karena tes dapat menghapus dan membuat ulang tabel.

## Catatan untuk produksi

Akun demo tidak dibuat di luar lingkungan lokal. Di produksi, berikan peran `admin` hanya kepada akun tepercaya. Contoh melalui Tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'admin@example.com')->firstOrFail();
$user->role = 'admin';
$user->save();
```
