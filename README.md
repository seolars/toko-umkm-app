# TokoKita — Platform E-Commerce Multi-Toko untuk UMKM

**TokoKita** adalah aplikasi web e-commerce multi-vendor berbasis **Laravel 10** dan **MySQL** yang dirancang untuk membantu pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) membuka toko online, mengelola katalog produk & stok, memproses pesanan, mengelola saldo *wallet* dan pencairan dana (*payout*), serta menghasilkan **12 jenis laporan analitik** dalam format Dashboard, Grafik Chart.js, PDF, dan Excel (`.xlsx`).

---

## Daftar Fitur Utama

### 1. Autentikasi & Hak Akses Berbasis Peran (RBAC)
- Registrasi, login, logout, dan reset password (Laravel Breeze).
- Tiga peran utama: **Admin Platform**, **Penjual (UMKM)**, dan **Pembeli Umum** dengan isolasi route melalui middleware `auth` dan `role:*`.

### 2. Modul Admin Platform (`/admin`)
- Manajemen master **Kategori Produk** (hierarki 2 level), **Kota & Zona Pengiriman**, **Banner Promo**, **Kurir & Ekspedisi**, dan **Tarif Ongkos Kirim**.
- Verifikasi dan moderasi **Toko UMKM** (`Pending`, `Active`, `Rejected`, `Suspended`).
- Manajemen akun **Pengguna** (aktif/nonaktif).
- Verifikasi **Pembayaran** transaksi (`PaymentService`) & persetujuan **Pencairan Dana / Payout** (`PayoutService` atomik dengan pemotongan saldo wallet dan pencatatan ledger).
- **Pengaturan Platform** & pemantauan **Log Audit** (*append-only*).
- **Pusat Laporan PDF & Excel (`RPT-10` s.d. `RPT-12`)**.

### 3. Modul Penjual / Toko UMKM (`/seller`)
- Pendaftaran dan pengelolaan **Profil Toko** (logo, banner, rekening bank, status buka/tutup).
- Manajemen **Katalog Produk** (multi-kategori pivot 1NF, multi-foto, HPP/harga modal, pencarian nama, filter kategori & rentang harga via Query Scope `Product`, serta validasi real-time **Alpine.js**).
- Manajemen **Varian Produk 1 Tingkat** dengan harga, HPP, dan stok independen.
- Riwayat dan penyesuaian **Mutasi Stok** atomik (`StockService` + `lockForUpdate()`).
- **Voucher Promo Toko**, **Pesanan Masuk** (proses/kirim/resi/batal), **Komplain & Retur**, **Biaya Operasional Toko**, serta **Saldo Wallet & Pengajuan Payout**.
- **Cetak Invoice PDF**, **Label Pengiriman / Packing Slip PDF**, serta **Pusat Laporan PDF & Excel (`RPT-01` s.d. `RPT-09`)**.

### 4. Modul Pembeli Umum (`/buyer`)
- Multi **Alamat Pengiriman**, **Keranjang Belanja** (dikelompokkan per toko), dan **Wishlist**.
- Riwayat & detail **Pesanan** (termasuk konfirmasi pesanan diterima dan **Cetak Invoice PDF**).
- Pengajuan **Komplain/Retur** beserta unggahan bukti.
- CRUD **Ulasan & Rating** produk terverifikasi (tampil di halaman detail produk `/products/{id}`).

### 5. Dashboard Analitik Real-Time & Scheduler
- **Dashboard KPI Real-Time** per peran (`Admin`, `Seller`, `Buyer`) dengan grafik interaktif **Chart.js** (*Line*, *Bar*, *Doughnut*) dan *auto-refresh* setiap **5 menit** via Fetch API (`/dashboard/metrics`).
- **Scheduler Otomatis (`php artisan summary`)**: terdaftar di `app/Console/Kernel.php` untuk berjalan setiap hari pukul **01:00 dini hari**, mengisi tabel `store_daily_summaries`, `product_daily_summaries`, dan `platform_daily_summaries` secara idempoten.

---

## Tangkapan Layar Fitur Utama

### Halaman Login
![Halaman Login TokoKita](docs/screenshots/01-login.png)

### Dashboard Admin Platform (KPI Real-Time & Grafik Chart.js)
![Dashboard Admin TokoKita](docs/screenshots/02-dashboard-admin.png)

### Dashboard Toko UMKM (Penjual)
![Dashboard Seller TokoKita](docs/screenshots/03-dashboard-seller.png)

### Katalog Produk dengan Pencarian & Filter
![Katalog Produk Seller](docs/screenshots/04-katalog-produk.png)

### Pusat Laporan PDF & Excel (Admin)
![Pusat Laporan Admin](docs/screenshots/05-laporan-admin.png)

### Pusat Laporan PDF & Excel (Penjual)
![Pusat Laporan Seller](docs/screenshots/06-laporan-seller.png)

---

## Tumpukan Teknologi

| Lapisan | Teknologi |
| :--- | :--- |
| Backend | PHP 8.1+ (teruji pada PHP 8.2.4), Laravel 10 (`10.50.5`) |
| Basis Data | MySQL / MariaDB (34 tabel domain + tabel summary & index laporan) |
| Frontend | Blade, Tailwind CSS v3, Alpine.js v3, Vite v4 |
| Visualisasi | Chart.js v4 (di-bundle lokal via Vite) |
| Ekspor Dokumen | `barryvdh/laravel-dompdf` (PDF) & `maatwebsite/excel` (`.xlsx`) |
| Autentikasi | Laravel Breeze (Blade + Tailwind CSS) |
| Pengujian E2E | Playwright (`@playwright/test`, TypeScript, Chromium) |

---

## Langkah Instalasi (Dari Clone Hingga Berjalan)

### 1. Prasyarat
- PHP `>= 8.1` dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `bcmath`, `fileinfo`, `zip`, `gd`
- Composer `>= 2.x`
- Node.js `>= 18.x` & NPM
- MySQL / MariaDB (misal via XAMPP)

### 2. Clone & Pasang Dependensi
```bash
git clone https://github.com/seolars/toko-umkm-app.git toko-umkm-app
cd toko-umkm-app

composer install
npm install
```

### 3. Konfigurasi Environment
Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial basis data MySQL lokal Anda:
```bash
cp .env.example .env
php artisan key:generate
```
Pastikan database (default: `tokokita`) sudah dibuat di MySQL, lalu atur:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokokita
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi, Seeding & Storage Link
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 5. Build Aset Frontend & Jalankan Server
```bash
npm run build
php artisan serve
```
Buka browser di **`http://127.0.0.1:8000`**.

### 6. Akun Seeder Default (Pengujian)
Semua akun seeder menggunakan password **`password`**:

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@tokokita.id` | `password` |
| **Penjual (Seller)** | `budi.kopi@tokokita.id` | `password` |
| **Pembeli (Buyer)** | `rina.kartika@mail.id` | `password` |

---

## Scheduler & Perhitungan Summary Laporan
```bash
# Lihat jadwal aktif (berjalan setiap hari pukul 01:00)
php artisan schedule:list

# Uji manual perhitungan ringkasan harian
php artisan summary --date=2026-12-25
```

---

## Cara Menjalankan Test End-to-End (Playwright)

Pastikan server Laravel sudah aktif di `http://127.0.0.1:8000`, lalu jalankan:

```bash
# Pasang browser Chromium (cukup sekali saat setup awal)
npx playwright install chromium

# Jalankan seluruh skenario E2E (rekomendasi --workers=1 untuk php artisan serve)
npx playwright test --workers=1

# Jalankan satu file test spesifik
npx playwright test tests/e2e/seller/seller-products.spec.ts

# Jalankan dengan tampilan browser terlihat (debugging visual)
npx playwright test --headed

# Jalankan mode debug interaktif
npx playwright test --debug

# Buka laporan HTML beserta trace, screenshot gagal, dan video
npx playwright show-report docs/testing/playwright-report
```

Hasil artefak pengujian tersimpan pada:
- **Laporan HTML:** `docs/testing/playwright-report/index.html`
- **Video, Screenshot Gagal & Trace:** `docs/testing/test-results/`
- **Contoh Output Cetak PDF E2E:** `docs/testing/pdf-output/`

---

## Dokumentasi & Arsitektur Proyek
- `docs/01-deskripsi-sistem.md` — Analisis kebutuhan sistem
- `docs/02-scope-aplikasi.md` — Ruang lingkup skripsi & spesifikasi 12 laporan
- `docs/uml/` — Use Case, Activity, Sequence, dan Class Diagram (PlantUML)
- `docs/database/` — ERD (`erd.dbml`), dokumentasi relasi, dan analisis query laporan
- `.agent/` — Konvensi proyek, Skills (`laravel-setup`, `laravel-migration`, `laravel-model`, `laravel-e2e-testing`), dan Workflows (`db-reset`, `db-seed-laporan`, `generate-crud`, `run-scheduler`)

---

## Informasi Penulis
- **Nama:** Mutmainatul Zulfa
- **NPM:** 2310010387
- **Program Studi:** Teknik Informatika
- **Email Akademik:** `[email@kampus.ac.id]`

---

## Lisensi
Proyek ini dilisensikan di bawah lisensi **MIT** — lihat berkas [LICENSE](LICENSE) untuk detail lengkap.
