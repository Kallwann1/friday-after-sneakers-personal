# Friday After Sneakers

Friday After Sneakers adalah aplikasi katalog dan pengelolaan penjualan sepatu berbasis Laravel. Pengunjung dapat melihat koleksi sepatu, mencari dan menyaring produk, serta membuka halaman detail produk. Admin dapat mengelola produk, stok, pesanan, dan laporan penjualan bulanan melalui dashboard.

## Fitur

### Pengunjung

- Melihat produk unggulan pada halaman beranda.
- Menelusuri seluruh katalog sepatu.
- Memfilter sepatu berdasarkan nama, kategori, dan rentang harga.
- Mengurutkan sepatu berdasarkan harga atau nama.
- Melihat detail produk beserta gambar, deskripsi, ukuran, harga, dan stok.
- Login sebagai admin atau pelanggan.

### Admin

- Menambah, mengubah, dan menghapus data sepatu beserta gambar.
- Mengelola kategori, ukuran, harga, deskripsi, dan jumlah stok sepatu.
- Menambah, mengubah, dan menghapus data pesanan.
- Mengurangi stok secara otomatis saat pesanan dibuat.
- Memantau laporan penjualan berdasarkan bulan dan tahun.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL
- Blade Template
- Tailwind CSS 4
- Vite 8
- Pest 4 dan PHPUnit 12

## Struktur Database

| Tabel | Keterangan |
| --- | --- |
| `users` | Data pengguna, termasuk nama, email, telepon, password, dan role |
| `kategori_sepatu` | Kategori sepatu |
| `sepatu` | Data produk, gambar, harga, ukuran, deskripsi, dan stok |
| `pesanan` | Pesanan beserta jumlah, bulan, tahun, dan total harga |
| `laporan_penjualan_bulanan` | Ringkasan penjualan berdasarkan bulan dan tahun |

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB

## Instalasi

1. Masuk ke direktori proyek:

   ```bash
   cd "Friday-After-Sneakers"
   ```

2. Instal dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Buat berkas lingkungan:

   ```bash
   copy .env.example .env
   ```

4. Generate application key:

   ```bash
   php artisan key:generate
   ```

5. Atur koneksi MySQL pada berkas `.env`, misalnya:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=friday_after_sneakers
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

7. Buat symbolic link penyimpanan untuk gambar sepatu:

   ```bash
   php artisan storage:link
   ```

8. Jalankan Vite dan server Laravel:

   ```bash
   npm run dev
   php artisan serve
   ```

Atau jalankan server aplikasi beserta queue dan Vite sekaligus:

```bash
composer run dev
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

## Perintah Pengujian

```bash
php artisan test
```

## Build Asset Produksi

```bash
npm run build
```
