# TICKNOW — Cinema Ticketing System

Aplikasi web pemesanan tiket bioskop berbasis **Laravel 10**. Pelanggan bisa memilih film, jadwal, dan kursi, lalu mengunduh e-ticket PDF dengan QR code. Admin mengelola film, jadwal tayang, bioskop, menu makanan, promo, dan laporan penjualan.

Proyek UAS mata kuliah **Sistem Informasi Manajemen**, D4 Manajemen Informatika, Universitas Negeri Surabaya.

## Fitur

**Pelanggan**
- Beranda dengan film *Now Showing* / *Coming Soon* dan promo aktif
- Detail film, daftar bioskop per kota
- Registrasi & login
- Pilih kursi per jadwal tayang (seat map studio)
- E-ticket dengan **QR code**, bisa diunduh sebagai **PDF** (DomPDF)
- Riwayat pemesanan tiket
- **M-Food**: pesan makanan/minuman, struk, dan riwayat pesanan

**Admin** (`/admin`)
- Dashboard ringkasan (total pelanggan, pemesanan, dll.)
- CRUD film, jadwal tayang, bioskop, menu makanan, dan promo
- Kelola status pemesanan
- Laporan penjualan
- Pengaturan situs

## Tech Stack

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL (Eloquent ORM + migrations/seeder) |
| Frontend | Blade templates |
| PDF & QR | barryvdh/laravel-dompdf, simplesoftwareio/simple-qrcode |

## Struktur Data

`cities` → `cinemas` → `studios` → `showtimes` ← `movies`; `bookings` (user, showtime, kursi); `foods` → `food_orders` → `food_order_items`; `promos`; `settings`; `users` (role: admin / customer).

## Menjalankan Secara Lokal

```bash
composer install
cp .env.example .env        # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Akun contoh dari seeder (hanya untuk demo lokal, **bukan kredensial sungguhan**):

| Role | Email | Password |
|---|---|---|
| Admin | admin@ticknow.com | admin123 |

## Catatan

- Rute `/admin` saat ini hanya dilindungi middleware `auth` (belum ada pengecekan role), jadi perlu middleware admin sebelum dipakai di produksi.
- Ganti seluruh akun seeder sebelum deploy.

## Tim

Proyek **kelompok** (Kelompok 5). Repo ini dipublikasikan oleh M. Fikkan El Haq sebagai bagian dari portofolio; pengerjaan dilakukan bersama anggota kelompok.

## Lisensi

MIT — lihat [LICENSE](LICENSE).