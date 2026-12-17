# Kosan Anwar Boarding House Management System

A **Laravel 13** web application for managing **Kosan Anwar** (Kedaton, Bandar Lampung). It provides a public listing page for prospective tenants, a dedicated tenant portal, and an administration panel for the property owner.

---

## Key Features

### 1. Public Page / Prospective Tenants (`/`)
- Displays real-time room availability status.
- Lists available rooms with monthly pricing and facilities.
- Interactive room filters: **Kosong saja** (Available only), **Semua kamar** (All rooms), **Ber-AC** (AC rooms), and **Termurah dulu** (Lowest price first).
- Boarding house location details (with Google Maps link) and a direct WhatsApp contact button to the owner.

### 2. Tenant Area (`/penghuni`)
- Session-based authentication for registered tenants.
- **My Bills**: View monthly bills and upload payment slips.
- **Issue Reports**: Submit and track room maintenance/issue reports.
- **Announcements**: View the latest announcements from the owner.

### 3. Owner Panel (`/owner`)
- Restricted authentication for the property owner (`role:owner`).
- **Room Management**: Create, update, and delete rooms (`rooms`).
- **Tenant Management**: Create, view, update, and remove tenants (`tenants`).
- **Bill Verification**: Browse bills by month and approve or reject tenant payment slips.
- **Issue Management**: View tenant issue reports and update their resolution status.
- **Announcements**: Publish and delete announcements for tenants.

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend**: Blade Templates, Tailwind CSS `^4.0`, Vite `^8.0`, Vanilla JavaScript
- **Authentication**: Session-based (`auth:web`) with CSRF protection (`X-CSRF-TOKEN`) and login rate limiting (`5` attempts/minute)
- **Database**: SQLite (local default), compatible with other Laravel-supported databases
- **Testing & Code Style**: PHPUnit `^12.5`, Laravel Pint `^1.27`
- **Deployment**: Pre-configured for **Vercel** (`vercel.json`, `api/index.php`) and **Docker** (`compose.yaml`, `docker/`)

---

## Pages & API Endpoints

### Web Routes (`routes/web.php`)
| Path | Route Name | Description |
| :--- | :--- | :--- |
| `/` | `home` | Public page for prospective tenants |
| `/penghuni` | `login` | Tenant login & portal |
| `/owner` | `owner` | Owner management panel |

### API Endpoints (`routes/api.php`)
All endpoints use the `web` session middleware (without Sanctum):

- **Public**
  - `GET /api/rooms` — List rooms
  - `POST /api/login` — User login (rate limited: `throttle:5,1`)
- **Authenticated (`auth:web`)**
  - `POST /api/logout` — Log out current user
  - `GET /api/me` — Get current authenticated user
  - `GET /api/my/announcements` — List announcements
- **Owner Only (`role:owner`)**
  - `GET|POST|PUT|PATCH|DELETE /api/rooms` (except `index`) — Manage rooms
  - `GET|POST|PUT|PATCH|DELETE /api/tenants` — Manage tenants
  - `GET /api/bills`, `GET /api/bills/months` — List bills & available billing months
  - `PATCH /api/bills/{bill}/approve`, `PATCH /api/bills/{bill}/reject` — Approve or reject a payment slip
  - `GET /api/issues`, `PATCH /api/issues/{issue}/status` — List issues & update status
  - `POST /api/announcements`, `DELETE /api/announcements/{announcement}` — Create or delete announcements
- **Tenant Only (`role:tenant`)**
  - `GET /api/my/bills` — List personal bills
  - `POST /api/my/bills/{bill}/slip` — Upload payment slip
  - `GET /api/my/issues`, `POST /api/my/issues` — View & submit issue reports

---

## Local Setup & Installation

### Prerequisites
- PHP >= 8.3
- Composer
- Node.js & npm

### Quick Setup
Run the built-in Composer setup script:
```bash
composer setup
```

Or set it up step by step:
1. **Install PHP & JS dependencies**
   ```bash
   composer install
   npm install
   ```
2. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set the owner credentials in `.env` before running the seeders:
   ```env
   OWNER_EMAIL=owner@kost.com
   OWNER_PASSWORD=your_password
   ```
3. **Run migrations & seeders**
   Ensure `database/database.sqlite` exists if using SQLite, then run:
   ```bash
   php artisan migrate --seed
   ```
   This seeds the owner account along with sample rooms, tenants, bills, issues, and announcements.

4. **Build assets & start the dev server**
   - Run Laravel and Vite together:
     ```bash
     composer dev
     ```
   - Or run them separately:
     ```bash
     php artisan serve
     npm run dev
     ```

---

## Testing & Code Formatting

- **Run the test suite (PHPUnit):**
  ```bash
  composer test
  ```
- **Format PHP code (Laravel Pint):**
  ```bash
  vendor/bin/pint
  ```

---

## Deployment

- **Vercel**: Configured via [vercel.json](vercel.json) and [api/index.php](api/index.php) using the `vercel-php@0.8.0` runtime.
- **Docker**: Container setup available in [compose.yaml](compose.yaml) and the [docker/](docker/) directory.

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Pembaruan Terbaru (Announcement Deletion & Tenant Credential Management)
- **Perbaikan Hapus Pengumuman**: Menambahkan dialog konfirmasi sebelum penghapusan pengumuman di Panel Owner dan memastikan data tidak terhapus dari UI jika request gagal.
- **Pengaturan Akun Penghuni (`/penghuni` -> Tab Profil)**:
  - `PATCH /api/my/email` (rate-limited 5/menit): Penghuni dapat mengubah email login sendiri dengan verifikasi kata sandi saat ini tanpa memutus relasi kamar, kontrak, atau tagihan.
  - `PATCH /api/my/password` (rate-limited 5/menit): Penghuni dapat mengubah kata sandi (min. 8 karakter, konfirmasi sama, berbeda dari kata sandi lama) dengan `Hash::make()`, regenerasi session aktif, serta `Auth::logoutOtherDevices()` jika didukung driver session.
