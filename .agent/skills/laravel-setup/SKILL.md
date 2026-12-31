---
name: laravel-setup
description: >-
  Panduan instalasi dan konfigurasi awal proyek Laravel 10 untuk TokoKita:
  persyaratan versi PHP & ekstensi, daftar package wajib, konfigurasi .env
  untuk database tokokita, serta setup autentikasi Laravel Breeze (Blade + Tailwind CSS).
---

# Skill: Laravel 10 Setup (TokoKita)

Gunakan skill ini saat menginisialisasi proyek **Laravel 10** untuk aplikasi e-commerce UMKM **TokoKita**, khususnya karena workspace ini sudah memiliki `database/migrations/`, `database/seeders/`, `docs/`, dan `.agent/`.

> **Keamanan Kredensial:** Jangan pernah menyimpan password, API key, atau file kredensial di dalam kode atau repository Git. Folder `.agent/skills/laravel-setup/credentials/` sudah dikecualikan di `.gitignore`.

---

## 1. Persyaratan Sistem & Versi PHP Minimum

| Komponen | Versi Minimum | Rekomendasi |
| :--- | :--- | :--- |
| **PHP** | **PHP 8.1** | PHP 8.2 (cocok dengan Laravel 10.x & fitur enum/match) |
| **Composer** | 2.2+ | 2.6+ |
| **Node.js & npm** | Node 18 LTS / npm 9+ | Node 20 LTS |
| **MySQL / MariaDB** | MySQL 8.0 / MariaDB 10.4+ | XAMPP / Laragon lokal |

### Ekstensi PHP Wajib (di `php.ini`)
Pastikan ekstensi berikut aktif:
- `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`
- **`gd`** dan **`zip`** *(wajib untuk `barryvdh/laravel-dompdf` dan `maatwebsite/excel`)*

Cek versi & ekstensi:
```bash
php -v
composer -V
node -v && npm -v
php -m
```

---

## 2. Instalasi Proyek Laravel 10 (Tanpa Menimpa File yang Ada)

Karena direktori kerja (`toko-umkm-app`) sudah berisi `docs/`, `.agent/`, `database/migrations/`, dan `database/seeders/`, **jangan** menjalankan `composer create-project` langsung ke folder yang tidak kosong. Gunakan folder sementara lalu salin kerangka Laravel 10:

```bash
# 1. Buat proyek Laravel 10 di folder sementara
composer create-project laravel/laravel:^10.0 ../toko-umkm-temp

# 2. Salin file proyek Laravel ke root workspace TANPA menimpa docs/, .agent/, database/migrations/, database/seeders/, .gitignore, dan .env.example
# (PowerShell / File Explorer: salin app, bootstrap, config, public, resources, routes, storage, tests, artisan, composer.json, composer.lock, package.json, vite.config.js, phpunit.xml)

# 3. Hapus folder sementara setelah selesai
```

Setelah disalin, jalankan:
```bash
php artisan --version
php artisan storage:link
```

---

## 3. Package Wajib yang Harus Diinstal

### 3.1. Backend Packages (Composer)
```bash
# Autentikasi starter kit (dev dependency)
composer require laravel/breeze:^1.29 --dev

# Export laporan ke PDF (RPT-01 s.d. RPT-12, Invoice, Packing Slip)
composer require barryvdh/laravel-dompdf:^2.0

# Export laporan ke Excel (.xlsx)
composer require maatwebsite/excel:^3.1

# Payment Gateway Midtrans Sandbox (opsional jika pengujian online)
composer require midtrans/midtrans-php:^2.5
```

> **Catatan:** Setelah memasang `barryvdh/laravel-dompdf` dan `maatwebsite/excel`, publikasikan file konfigurasi bila diperlukan:
> ```bash
> php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
> php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
> ```

### 3.2. Frontend Packages (npm)
```bash
# Visualisasi grafik pada 12 laporan (Line, Bar, Pie, Doughnut, Stacked Bar)
npm install chart.js
```

---

## 4. Konfigurasi `.env` & Database `tokokita`

1. Salin template `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
2. Generate `APP_KEY`:
   ```bash
   php artisan key:generate
   ```
3. Pastikan konfigurasi database dan aplikasi di `.env` sesuai dengan kebutuhan TokoKita:
   ```env
   APP_NAME=TokoKita
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tokokita
   DB_USERNAME=root
   DB_PASSWORD=

   FILESYSTEM_DISK=public
   QUEUE_CONNECTION=database
   SESSION_DRIVER=file
   ```
4. Tambahkan placeholder kredensial Midtrans Sandbox & default platform (jangan commit `.env` ke Git):
   ```env
   MIDTRANS_MERCHANT_ID=
   MIDTRANS_CLIENT_KEY=
   MIDTRANS_SERVER_KEY=
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANITIZED=true
   MIDTRANS_IS_3DS=true

   TOKOKITA_PLATFORM_FEE_PERCENT=3
   TOKOKITA_MIN_PAYOUT_AMOUNT=50000
   TOKOKITA_PAYMENT_DEADLINE_HOURS=24
   ```
5. Buat database kosong di MySQL:
   ```sql
   CREATE DATABASE tokokita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

---

## 5. Setup Autentikasi dengan Laravel Breeze (Blade + Tailwind CSS)

1. Instal scaffold **Laravel Breeze** dengan stack **Blade** (otomatis mengonfigurasi Tailwind CSS, Alpine.js, dan Vite):
   ```bash
   php artisan breeze:install blade
   ```
2. **Penting:** Breeze akan menambahkan file migration bawaan (`create_users_table`, `create_password_reset_tokens_table`, `create_failed_jobs_table`, `create_personal_access_tokens_table`).
   - **Hapus** file migration `users` dan `password_reset_tokens` bawaan Breeze yang duplikat, karena TokoKita sudah memiliki migration lengkap di:
     - `database/migrations/2026_01_01_000001_create_users_table.php`
     - `database/migrations/2026_01_01_000002_create_password_reset_tokens_table.php`
3. Instal dependency npm dan kompilasi aset Tailwind CSS + Vite:
   ```bash
   npm install
   npm run build
   ```
   *(Untuk mode pengembangan dengan hot-reload, gunakan `npm run dev`.)*
4. Sesuaikan registrasi & redirect login Breeze agar mendukung **multi-role TokoKita**:
   - Tambahkan field `phone` dan pilihan awal peran (`buyer` / `seller`) pada `RegisterRequest` dan `RegisteredUserController`.
   - Arahkan user setelah login berdasarkan `role`:
     - `admin` → `/admin/dashboard`
     - `seller` → `/seller/dashboard`
     - `buyer` → `/` (beranda etalase)

---

## 6. Menjalankan Migrasi & Seeder TokoKita

Setelah database `tokokita` dibuat dan konfigurasi `.env` selesai:
```bash
php artisan migrate:fresh --seed
```

Verifikasi bahwa seluruh **35 file migration** berstatus `Ran` dan data dummy awal berhasil terisi (dapat menggunakan workflow `.agent/workflows/db-reset.md`).

---

## 7. Checklist Verifikasi Setup

- [ ] `php -v` menunjukkan PHP 8.1+ dengan ekstensi `pdo_mysql`, `gd`, `zip`, `mbstring`, dan `curl` aktif.
- [ ] `composer.json` berisi `laravel/framework: ^10.0`, `laravel/breeze`, `barryvdh/laravel-dompdf`, `maatwebsite/excel` (dan `midtrans/midtrans-php` bila diaktifkan).
- [ ] `.env` sudah memiliki `APP_KEY` dan `DB_DATABASE=tokokita`, serta tidak terlacak oleh Git (`git status`).
- [ ] Tidak ada file migration `users` / `password_reset_tokens` ganda dari Breeze.
- [ ] `npm run build` berjalan sukses tanpa error Vite/Tailwind CSS.
- [ ] `php artisan migrate:fresh --seed` berhasil tanpa error *Foreign Key constraint*.
- [ ] Halaman `/login` dan `/register` tampil rapi dengan styling Tailwind CSS.
