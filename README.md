# Kosan Anwar — Sistem Manajemen Kosan

Aplikasi web manajemen kosan berbasis **Laravel 13** untuk **Kosan Anwar** (Kedaton, Bandar Lampung). Aplikasi ini menyediakan halaman publik bagi calon penghuni, portal khusus penghuni, serta panel administrasi bagi pemilik kos (*owner*).

---

## Fitur Utama

### 1. Halaman Publik / Calon Penghuni (`/`)
- Menampilkan status ketersediaan kamar secara langsung.
- Daftar kamar lengkap dengan harga bulanan dan fasilitas.
- Filter kamar: **Kosong saja**, **Semua kamar**, **Ber-AC**, dan **Termurah dulu**.
- Informasi lokasi kosan (terintegrasi Google Maps) serta tombol kontak langsung ke pemilik via WhatsApp.

### 2. Area Penghuni (`/penghuni`)
- Autentikasi berbasis session untuk penghuni terdaftar.
- **Tagihan Saya**: Melihat daftar tagihan bulanan dan mengunggah bukti pembayaran (slip transfer).
- **Laporan Kendala**: Mengirim dan memantau status laporan kerusakan/kendala kamar.
- **Pengumuman**: Melihat pengumuman terbaru dari pemilik kos.

### 3. Panel Owner (`/owner`)
- Autentikasi khusus pemilik kos (`role:owner`).
- **Manajemen Kamar**: Tambah, ubah, dan hapus data kamar (`rooms`).
- **Manajemen Penghuni**: Tambah, ubah, lihat detail, dan hapus data penghuni (`tenants`).
- **Verifikasi Tagihan**: Melihat tagihan per bulan, menyetujui (*approve*) atau menolak (*reject*) bukti pembayaran penghuni.
- **Manajemen Kendala**: Memantau daftar laporan penghuni dan memperbarui status penanganannya.
- **Pengumuman**: Membuat dan menghapus pengumuman untuk penghuni.

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend**: Blade Templates, Tailwind CSS `^4.0`, Vite `^8.0`, Vanilla JavaScript
- **Autentikasi**: Session-based (`auth:web`) dengan proteksi CSRF (`X-CSRF-TOKEN`) dan rate-limiting login (`5` percobaan/menit)
- **Database**: SQLite (default lokal), mendukung koneksi database lain yang didukung Laravel
- **Testing & Formatter**: PHPUnit `^12.5`, Laravel Pint `^1.27`
- **Deployment**: Konfigurasi tersedia untuk **Vercel** (`vercel.json`, `api/index.php`) dan **Docker** (`compose.yaml`, `docker/`)

---

## Struktur Halaman & API

### Halaman Web (`routes/web.php`)
| Path | Nama Route | Deskripsi |
| :--- | :--- | :--- |
| `/` | `home` | Halaman publik untuk calon penghuni |
| `/penghuni` | `login` | Portal login & area penghuni |
| `/owner` | `owner` | Panel manajemen pemilik kos |

### Endpoint API (`routes/api.php`)
Seluruh endpoint menggunakan middleware session `web` (tanpa Sanctum):

- **Publik**
  - `GET /api/rooms` — Daftar kamar
  - `POST /api/login` — Login user (rate limit: `throttle:5,1`)
- **Terautentikasi (`auth:web`)**
  - `POST /api/logout` — Logout user
  - `GET /api/me` — Data profil user yang sedang login
  - `GET /api/my/announcements` — Daftar pengumuman
- **Khusus Owner (`role:owner`)**
  - `GET|POST|PUT|PATCH|DELETE /api/rooms` (kecuali `index`) — Kelola kamar
  - `GET|POST|PUT|PATCH|DELETE /api/tenants` — Kelola penghuni
  - `GET /api/bills`, `GET /api/bills/months` — Daftar tagihan & daftar bulan
  - `PATCH /api/bills/{bill}/approve`, `PATCH /api/bills/{bill}/reject` — Setujui / tolak pembayaran
  - `GET /api/issues`, `PATCH /api/issues/{issue}/status` — Kelola laporan kendala
  - `POST /api/announcements`, `DELETE /api/announcements/{announcement}` — Kelola pengumuman
- **Khusus Penghuni (`role:tenant`)**
  - `GET /api/my/bills` — Daftar tagihan pribadi
  - `POST /api/my/bills/{bill}/slip` — Unggah bukti pembayaran
  - `GET /api/my/issues`, `POST /api/my/issues` — Lihat & buat laporan kendala

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP >= 8.3
- Composer
- Node.js & npm

### Langkah Setup Cepat
Anda dapat menggunakan script Composer bawaan:
```bash
composer setup
```

Atau jalankan secara bertahap:
1. **Install dependensi PHP & JS**
   ```bash
   composer install
   npm install
   ```
2. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi akun owner pada file `.env` sebelum menjalankan seeder:
   ```env
   OWNER_EMAIL=owner@kost.com
   OWNER_PASSWORD=password_anda
   ```
3. **Migrasi & Seeding Database**
   Pastikan file `database/database.sqlite` tersedia jika menggunakan SQLite, lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```
   Seeder akan membuat akun owner beserta data awal untuk kamar, penghuni, tagihan, kendala, dan pengumuman.

4. **Build aset frontend & jalankan server**
   - Untuk mode pengembangan (menjalankan server Laravel & Vite secara bersamaan):
     ```bash
     composer dev
     ```
   - Atau jalankan terpisah:
     ```bash
     php artisan serve
     npm run dev
     ```

---

## Pengujian & Code Formatting

- **Menjalankan test suite (PHPUnit):**
  ```bash
  composer test
  ```
- **Merapikan gaya penulisan kode PHP (Laravel Pint):**
  ```bash
  vendor/bin/pint
  ```

---

## Deployment

- **Vercel**: Konfigurasi telah disediakan pada [vercel.json](vercel.json) dan entry point [api/index.php](api/index.php) dengan runtime `vercel-php@0.8.0`.
- **Docker**: Tersedia konfigurasi container pada [compose.yaml](compose.yaml) dan folder [docker/](docker/).

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
