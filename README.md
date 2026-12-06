# BookCat

BookCat adalah aplikasi katalog dan pemesanan menu catering berbasis Laravel. Pelanggan dapat mencari menu, memilih jadwal pengambilan, membuat pesanan, dan mencoba simulasi pembayaran. Admin dapat mengelola menu, memantau pesanan, mengubah status pemenuhan, serta melihat laporan pendapatan.

## Fitur

- Katalog menu dengan pencarian dan filter menu rekomendasi.
- Pemesanan berdasarkan tanggal dan slot pengambilan.
- Pengecekan kapasitas slot pengambilan.
- Simulasi pembayaran DANA dan GoPay.
- Pembatalan pesanan sebelum pembayaran.
- Login pelanggan dan admin.
- Dashboard admin untuk mengelola menu dan pesanan.
- Laporan pesanan, pendapatan, dan status pemenuhan.
- Data demo untuk akun, menu, dan pesanan.

## Teknologi

- PHP 8.3+
- Laravel 13
- SQLite untuk pengembangan bawaan
- Tailwind CSS 4
- Vite
- PHPUnit 12

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Laragon atau lingkungan PHP/SQLite yang mendukung Laravel

## Menjalankan Secara Lokal

### Windows dan Laragon

1. Pastikan Laragon telah terpasang.
2. Buka terminal pada folder proyek.
3. Salin konfigurasi lingkungan:

```powershell
Copy-Item .env.example .env
```

4. Instal dependency PHP dan JavaScript:

```powershell
composer install
npm install
```

5. Buat application key:

```powershell
php artisan key:generate
```

6. Jalankan migrasi dan seeder:

```powershell
php artisan migrate --seed
```

7. Jalankan Vite dan Laravel:

```powershell
php artisan serve
```

Buka terminal baru untuk menjalankan aset frontend:

```powershell
npm run dev
```

Aplikasi tersedia di `http://127.0.0.1:8000`.

Catatan: `.env.example` menggunakan SQLite. Pastikan file `database/database.sqlite` tersedia:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

Untuk konfigurasi MySQL Laragon, ubah pengaturan database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookcat
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `bookcat` di Laragon terlebih dahulu.

## Akun Demo

Akun demo dibuat saat seeding dijalankan dengan `APP_ENV=local`.

| Peran | Email | Password |
| --- | --- | --- |
| Pelanggan | `customer@bookcat.test` | `password` |
| Admin | `admin@bookcat.test` | `password` |

Seeding juga membuat data menu dan empat pesanan contoh dengan berbagai status.

## Cara Mencoba

### Sebagai Pelanggan

1. Buka `http://127.0.0.1:8000/catalog`.
2. Cari atau pilih menu dari katalog.
3. Isi jumlah, nomor telepon, alamat, tanggal, dan slot pengambilan.
4. Lanjutkan ke halaman checkout.
5. Pilih DANA atau GoPay dan isi nomor e-wallet serta PIN 6 digit.

Untuk simulasi checkout:

- PIN apa pun selain `000000` dianggap berhasil.
- PIN `000000` mensimulasikan pembayaran gagal.
- Pembayaran ini bukan integrasi DANA atau GoPay asli.

Di lingkungan lokal, pengguna demo dapat dibuat otomatis saat membuka halaman pemesanan.

### Sebagai Admin

Masuk melalui:

- `http://127.0.0.1:8000/login`
- Shortcut lokal `http://127.0.0.1:8000/dev/admin-login`

Gunakan akun admin demo, lalu buka:

- Dashboard: `http://127.0.0.1:8000/admin/dashboard`
- Laporan: `http://127.0.0.1:8000/admin/report`

Shortcut `/dev/admin-login` hanya tersedia saat `APP_ENV=local`.

## Halaman Utama

| Halaman | URL |
| --- | --- |
| Beranda | `/` |
| Katalog | `/catalog` |
| Login | `/login` |
| Pemesanan | `/pemesanan` |
| Dashboard admin | `/admin/dashboard` |
| Laporan admin | `/admin/report` |

## Perintah Berguna

### Migrasi dan seeding

```powershell
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed
```

### Jalankan aplikasi

```powershell
php artisan serve
npm run dev
```

Untuk menjalankan build aset frontend:

```powershell
npm run build
```

### Bersihkan cache

```powershell
php artisan optimize:clear
```

## Menjalankan Tes

Pengujian Laravel menggunakan database MySQL `bookcat_testing` yang dikonfigurasi di `phpunit.xml`.

1. Buat database MySQL bernama `bookcat_testing`.
2. Jalankan tes:

```powershell
php artisan test
```

Jangan jalankan tes menggunakan database aplikasi utama karena tes dapat menghapus dan membuat ulang tabel.

## Struktur Folder Penting

```text
app/Http/Controllers/  # Controller aplikasi
app/Models/            # Model Menu, Order, OrderDetail, dan User
database/migrations/   # Struktur tabel database
database/seeders/      # Data demo dan menu
resources/views/       # Template Blade
routes/web.php         # Definisi route web
tests/                 # Unit dan feature test
public/storage/        # File publik hasil storage link
```

Jika gambar menu tidak dapat diakses, buat storage link:

```powershell
php artisan storage:link
```

## Catatan Produksi

- Ubah `APP_ENV=production` dan `APP_DEBUG=false`.
- Gunakan `APP_KEY` yang aman dan rahasia.
- Gunakan database produksi yang terpisah dari database pengembangan.
- Berikan role `admin` hanya kepada akun tepercaya.
- Pastikan HTTPS, konfigurasi session, dan izin folder `storage` serta `bootstrap/cache` sudah benar.
- Simulasi pembayaran tidak boleh dianggap sebagai integrasi pembayaran nyata.
