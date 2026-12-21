# Kosan Anwar

> Boarding house management system for **Kosan Anwar**, Kedaton, Bandar Lampung.

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

This web application helps prospective tenants find rooms, tenants manage their day-to-day needs, and the property owner run operations from one place.

## Table of Contents

- [Features](#features)
- [Technology](#technology)
- [Quick Start](#quick-start)
- [Application Pages](#application-pages)
- [API](#api)
- [Testing](#testing)
- [Deployment](#deployment)
- [License](#license)

## Features

### For prospective tenants

- View live room availability, monthly prices, and facilities.
- Filter rooms by availability, all rooms, air conditioning, or lowest price.
- Open the boarding house location in Google Maps and contact the owner through WhatsApp.

### For tenants

- Secure session-based sign-in.
- View bills, upload payment slips, and track verification status.
- Report room issues and follow their resolution progress.
- Read the latest announcements.
- Update account email and password from the profile page.

### For the owner

- Manage rooms and tenant records.
- Review monthly bills and approve or reject payment slips.
- Handle tenant issue reports.
- Publish and delete announcements.

## Technology

| Area | Technology |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, Vite, JavaScript |
| Authentication | Session (`auth:web`), CSRF, rate limiting |
| Database | SQLite by default; supports Laravel-compatible databases |
| Code quality | PHPUnit, Laravel Pint |
| Deployment | Vercel and Docker |

## Quick Start

### Prerequisites

- PHP 8.3 or later
- [Composer](https://getcomposer.org/)
- Node.js and npm

### Installation

1. Install dependencies and prepare the application.

   ```bash
   composer setup
   ```

   This command installs dependencies, creates `.env` if needed, generates the application key, runs migrations, and builds the frontend assets.

2. Set the owner credentials in `.env`.

   ```env
   OWNER_EMAIL=owner@kost.com
   OWNER_PASSWORD=replace_with_a_secure_password
   ```

3. Seed the initial application data.

   ```bash
   php artisan migrate --seed
   ```

   When using SQLite, ensure `database/database.sqlite` exists before running migrations.

4. Start the development server.

   ```bash
   composer dev
   ```

   Or run Laravel and Vite separately:

   ```bash
   php artisan serve
   npm run dev
   ```

## Application Pages

| Page | URL | Description |
| --- | --- | --- |
| Public | `/` | Room listings and Kosan Anwar information |
| Tenant portal | `/penghuni` | Tenant sign-in and self-service area |
| Owner panel | `/owner` | Property operations management |

## API

API endpoints are available under the `/api` prefix. Endpoints that require authentication use the application's session.

| Access | Main endpoints | Purpose |
| --- | --- | --- |
| Public | `GET /api/rooms` | View room listings |
| Public | `POST /api/login` | Sign in; limited to 5 attempts per minute |
| Authenticated | `POST /api/logout`, `GET /api/me`, `PUT /api/me` | User session and profile |
| Tenant | `GET /api/my/bills`, `POST /api/my/bills/{bill}/slip` | Bills and payment slips |
| Tenant | `GET|POST /api/my/issues` | View and submit issue reports |
| Tenant | `PATCH /api/my/email`, `PATCH /api/my/password` | Account credentials; limited to 5 requests per minute |
| Authenticated | `GET /api/my/announcements` | Read announcements |
| Owner | `GET|POST|PUT|PATCH|DELETE /api/rooms` | Manage rooms |
| Owner | `GET|POST|PUT|PATCH|DELETE /api/tenants` | Manage tenants |
| Owner | `GET /api/bills`, `GET /api/bills/months`, `PATCH /api/bills/{bill}/approve`, `PATCH /api/bills/{bill}/reject` | Verify bills |
| Owner | `GET /api/issues`, `PATCH /api/issues/{issue}/status` | Manage issue reports |
| Owner | `POST /api/announcements`, `DELETE /api/announcements/{announcement}` | Manage announcements |

## Testing

Run the full test suite:

```bash
composer test
```

Format PHP code with Laravel Pint:

```bash
vendor/bin/pint
```

## Deployment

- **Vercel:** configuration is available in [vercel.json](vercel.json) and the [api/index.php](api/index.php) entry point.
- **Docker:** use [compose.yaml](compose.yaml) and the configuration in the [docker](docker/) directory.

## License

This project is released under the [MIT License](LICENSE).
