# Kosan Anwar

> Sistem manajemen kos untuk **Kosan Anwar**, Kedaton, Bandar Lampung.

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Aplikasi web ini memudahkan calon penghuni mencari kamar, penghuni mengelola kebutuhan hariannya, dan pemilik kos mengelola operasional properti dari satu tempat.

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Mulai Cepat](#mulai-cepat)
- [Halaman Aplikasi](#halaman-aplikasi)
- [API](#api)
- [Pengujian](#pengujian)
- [Deployment](#deployment)
- [Lisensi](#lisensi)

## Fitur

### Untuk calon penghuni

- Melihat ketersediaan kamar secara langsung, harga bulanan, dan fasilitasnya.
- Memfilter kamar: hanya tersedia, semua kamar, ber-AC, atau harga termurah.
- Mengakses lokasi kos melalui Google Maps dan menghubungi pemilik lewat WhatsApp.

### Untuk penghuni

- Login aman berbasis sesi.
- Melihat tagihan, mengunggah bukti pembayaran, dan memantau status verifikasi.
- Melaporkan kendala kamar dan memantau progres penanganannya.
- Membaca pengumuman terbaru.
- Memperbarui email dan kata sandi akun dari halaman profil.

### Untuk pemilik

- Mengelola data kamar dan penghuni.
- Meninjau tagihan per bulan serta menyetujui atau menolak bukti pembayaran.
- Menangani laporan kendala penghuni.
- Menerbitkan dan menghapus pengumuman.

## Teknologi

| Area | Teknologi |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, Vite, JavaScript |
| Autentikasi | Session (`auth:web`), CSRF, rate limiting |
| Database | SQLite secara default; mendukung database yang didukung Laravel |
| Kualitas kode | PHPUnit, Laravel Pint |
| Deployment | Vercel dan Docker |

## Mulai Cepat

### Prasyarat

- PHP 8.3 atau lebih baru
- [Composer](https://getcomposer.org/)
- Node.js dan npm

### Instalasi

1. Pasang dependensi dan siapkan aplikasi.

   ```bash
   composer setup
   ```

   Perintah ini memasang dependensi, membuat `.env` bila belum ada, membuat application key, menjalankan migrasi, dan membangun aset frontend.

2. Atur kredensial pemilik di `.env`.

   ```env
   OWNER_EMAIL=owner@kost.com
   OWNER_PASSWORD=ganti_dengan_password_aman
   ```

3. Isi data awal aplikasi.

   ```bash
   php artisan migrate --seed
   ```

   Untuk SQLite, pastikan `database/database.sqlite` tersedia sebelum menjalankan migrasi.

4. Jalankan server pengembangan.

   ```bash
   composer dev
   ```

   Atau jalankan Laravel dan Vite secara terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

## Halaman Aplikasi

| Halaman | URL | Keterangan |
| --- | --- | --- |
| Publik | `/` | Daftar kamar dan informasi Kosan Anwar |
| Portal penghuni | `/penghuni` | Login dan area mandiri penghuni |
| Panel pemilik | `/owner` | Pengelolaan operasional kos |

## API

Endpoint API tersedia dengan prefix `/api`. Endpoint yang memerlukan autentikasi menggunakan sesi aplikasi.

| Akses | Endpoint utama | Kegunaan |
| --- | --- | --- |
| Publik | `GET /api/rooms` | Melihat daftar kamar |
| Publik | `POST /api/login` | Masuk ke aplikasi; dibatasi 5 percobaan/menit |
| Pengguna masuk | `POST /api/logout`, `GET /api/me`, `PUT /api/me` | Sesi dan profil pengguna |
| Penghuni | `GET /api/my/bills`, `POST /api/my/bills/{bill}/slip` | Tagihan dan bukti pembayaran |
| Penghuni | `GET|POST /api/my/issues` | Melihat dan membuat laporan kendala |
| Penghuni | `PATCH /api/my/email`, `PATCH /api/my/password` | Kredensial akun; dibatasi 5 permintaan/menit |
| Pengguna masuk | `GET /api/my/announcements` | Membaca pengumuman |
| Pemilik | `GET|POST|PUT|PATCH|DELETE /api/rooms` | Mengelola kamar |
| Pemilik | `GET|POST|PUT|PATCH|DELETE /api/tenants` | Mengelola penghuni |
| Pemilik | `GET /api/bills`, `GET /api/bills/months`, `PATCH /api/bills/{bill}/approve`, `PATCH /api/bills/{bill}/reject` | Verifikasi tagihan |
| Pemilik | `GET /api/issues`, `PATCH /api/issues/{issue}/status` | Penanganan laporan kendala |
| Pemilik | `POST /api/announcements`, `DELETE /api/announcements/{announcement}` | Mengelola pengumuman |

## Pengujian

Jalankan seluruh test suite:

```bash
composer test
```

Format kode PHP dengan Laravel Pint:

```bash
vendor/bin/pint
```

## Deployment

- **Vercel:** konfigurasi tersedia di [vercel.json](vercel.json) dan entry point [api/index.php](api/index.php).
- **Docker:** gunakan [compose.yaml](compose.yaml) dan konfigurasi dalam direktori [docker](docker/).

## Lisensi

Proyek ini dirilis di bawah [Lisensi MIT](LICENSE).
