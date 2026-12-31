---
description: Generate modul CRUD lengkap (Migration, Model, Form Request, Controller, Route, dan View Blade) secara otomatis dan konsisten dengan standar TokoKita.
---

# Workflow: Generate CRUD Modul (`generate-crud`)

Workflow ini menerima **nama entitas** (dan opsional: **role pemilik modul** `admin` / `seller` / `buyer`, serta daftar kolom) sebagai input, lalu secara otomatis membuat seluruh komponen CRUD Laravel 10 yang 100% konsisten dengan arsitektur dan konvensi proyek **TokoKita**.

## Input yang Dibutuhkan
Tanyakan atau pastikan informasi berikut tersedia sebelum membuat file:
- **Nama Entitas** (`PascalCase` singular), contoh: `Brand`, `PromoBanner`, `SupplierNote`
- **Role / Area Akses:** `admin`, `seller`, atau `buyer` (default: `admin`)
- **Daftar Kolom:** nama (`snake_case`), tipe data MySQL, nullable/default, dan relasi foreign key (jika ada)
- **Opsi Tambahan:** apakah memakai `SoftDeletes`, unggahan file/gambar, atau enum status

### Aturan Penamaan Otomatis
Turunkan seluruh nama secara konsisten berdasarkan [`.agent/rules/laravel-conventions.md`](../rules/laravel-conventions.md):
- Model: `{Entity}` (contoh: `Brand`)
- Tabel: `{entities}` (`snake_case` plural, contoh: `brands`)
- Route URL: `{entity-plural-kebab}` (`kebab-case`, contoh: `brands` atau `promo-banners`)
- Namespace Controller: `App\Http\Controllers\{Role}\{Entity}Controller`
- Namespace Form Request: `App\Http\Requests\{Role}\Store{Entity}Request` & `Update{Entity}Request`
- Folder View Blade: `resources/views/{role}/{entity-plural-kebab}/` (`index`, `create`, `edit`, `show`)

## Langkah 1: Baca Aturan & Referensi Proyek
Sebelum menulis kode, pastikan mengikuti standar berikut:
1. [`.agent/rules/laravel-conventions.md`](../rules/laravel-conventions.md) — penamaan, PHP 8.1+, Form Request, Eloquent relationships, keamanan.
2. [`.agent/rules/documentation-standards.md`](../rules/documentation-standards.md) — header komentar tujuan file dan PHPDoc dalam Bahasa Indonesia.
3. [`.agent/skills/laravel-migration/SKILL.md`](../skills/laravel-migration/SKILL.md) — standar migration MySQL, index, foreign key, soft delete, dan timestamps.
4. [`.agent/skills/laravel-model/SKILL.md`](../skills/laravel-model/SKILL.md) — standar `$fillable`, `$casts`, enum, relasi Eloquent, dan scope.

## Langkah 2: Buat File Migration
1. Buat file di `database/migrations/` dengan format timestamp terbaru:
   ```bash
   php artisan make:migration create_{entities}_table
   ```
2. Lengkapi definisi kolom sesuai aturan `laravel-migration`:
   - Gunakan tipe data MySQL yang tepat (`string`, `text`, `integer`, `decimal(15,2)`, `boolean`, `date`, `dateTime`, `json`, dll.).
   - Tambahkan `foreignId(...)->constrained()->cascadeOnDelete()` / `restrictOnDelete()` untuk relasi.
   - Tambahkan index tunggal maupun komposit yang relevan untuk filter & query laporan.
   - Sertakan `$table->timestamps();` dan `$table->softDeletes();` bila diperlukan.
   - Sertakan header komentar tujuan file dalam Bahasa Indonesia.

## Langkah 3: Buat Model Eloquent
Buat `app/Models/{Entity}.php` mengikuti `laravel-model`:
- Header komentar tujuan file (Bahasa Indonesia).
- Gunakan `HasFactory` (dan `SoftDeletes` jika tabel memiliki `deleted_at`).
- Definisikan `$fillable` secara eksplisit (hindari `$guarded = []`).
- Definisikan `$casts` (termasuk `BackedEnum` untuk status, `'decimal:2'` untuk uang, `'boolean'`, `'date'`/`'datetime'`).
- Definisikan relasi Eloquent (`belongsTo`, `hasMany`, `belongsToMany`) lengkap dengan return type dan PHPDoc Bahasa Indonesia.

## Langkah 4: Buat Form Request Validasi
Buat dua file di `app/Http/Requests/{Role}/`:
1. `Store{Entity}Request.php`
2. `Update{Entity}Request.php`

Ketentuan wajib:
- Header komentar tujuan file dan PHPDoc Bahasa Indonesia pada `authorize()` dan `rules()`.
- `authorize(): bool` memeriksa peran pengguna (`$this->user()?->isAdmin()`, `isSeller()`, atau `isBuyer()`) serta kepemilikan record saat `update`.
- `rules(): array` menggunakan aturan validasi Laravel yang ketat (termasuk `Rule::unique(...)->ignore($id)` pada `Update` dan `Rule::enum(...)` bila ada enum). Untuk unggahan yang menerima **gambar maupun PDF**, gunakan aturan `'file', 'mimes:jpg,jpeg,png,pdf'` (bukan `'image'`).
- Hindari inline `$request->validate()` di dalam Controller — selalu bungkus dalam Form Request.

## Langkah 5: Buat Service Layer (Jika Ada Logika Bisnis)
Apabila modul melibatkan **transaksi database (`DB::transaction`)**, **kalkulasi bisnis/agregasi**, **sinkronisasi pivot**, **perubahan status lintas tabel**, atau **pengelolaan unggahan/penghapusan file**, pindahkan seluruh logika tersebut ke `app/Services/{Entity}Service.php`:
- Header komentar tujuan file dan PHPDoc Bahasa Indonesia pada setiap method `public`.
- Gunakan fitur PHP 8.1+ (typed properties, named arguments, `match`, enum).
- Inject service ke dalam Controller menggunakan constructor property promotion (`private readonly {Entity}Service $service`).
- Untuk modul CRUD sederhana tanpa logika bisnis khusus, Service class bersifat opsional.

## Langkah 6: Buat Resource Controller
Buat `app/Http/Controllers/{Role}/{Entity}Controller.php` yang **tipis (thin controller)**:
- Header komentar tujuan file (Bahasa Indonesia).
- Delegasikan logika bisnis, transaksi atomik, dan manipulasi file ke `{Entity}Service` (jika ada).
- Sediakan method standar CRUD dengan tipe return eksplisit (`View` / `RedirectResponse`):
  - `index()`: query Eloquent dengan eager loading (`with(...)`) dan `paginate(...)->withQueryString()` agar filter/pencarian tetap aktif saat berpindah halaman.
  - `create()`: kirim data dropdown relasi bila ada.
  - `store(Store{Entity}Request $request)`: panggil Service atau simpan data tervalidasi, redirect ke route `index` dengan flash `success`.
  - `show({Entity} $model)`: cek kepemilikan (`abort_if(...)` untuk `seller`/`buyer`), load relasi terkait.
  - `edit({Entity} $model)`: cek kepemilikan, kirim data form.
  - `update(Update{Entity}Request $request, {Entity} $model)`: panggil Service atau perbarui data tervalidasi, redirect dengan flash `success`.
  - `destroy({Entity} $model)`: cek kepemilikan, panggil Service atau hapus record, redirect dengan flash `success`.
- Gunakan PHPDoc Bahasa Indonesia pada setiap method `public`.
- Hindari raw SQL; selalu gunakan Eloquent.

## Langkah 7: Daftarkan Route & Menu Navigasi
1. Tambahkan route resource pada grup role yang sesuai di [`routes/web.php`](../../routes/web.php):
   ```php
   Route::resource('{entity-plural-kebab}', {Role}{Entity}Controller::class);
   ```
   Pastikan berada di dalam grup `Route::middleware(['auth', 'role:{role}'])->prefix('{role}')->name('{role}.')`.
2. Tambahkan tautan menu baru di sidebar / navigasi atas pada [`resources/views/layouts/app.blade.php`](../../resources/views/layouts/app.blade.php) agar langsung terhubung dan memiliki highlight menu aktif (`request()->routeIs('{role}.{entity-plural-kebab}.*')`).

## Langkah 8: Buat 4 Halaman View Blade CRUD
Buat file berikut di `resources/views/{role}/{entity-plural-kebab}/` yang semuanya `@extends('layouts.app')` dan menggunakan komponen/kelas Tailwind CSS konsisten dengan proyek (tema `emerald-600`, kartu `bg-white rounded-xl border border-gray-200 shadow-sm`):
1. `index.blade.php` — header judul + tombol `+ Tambah`, tabel responsif (`overflow-x-auto`), badge status, aksi `Detail` / `Ubah` / `Hapus` (dengan konfirmasi), empty state, dan pagination `links()`.
2. `create.blade.php` — form `POST` dengan `@csrf`, `old(...)` pada semua input, dukungan `enctype="multipart/form-data"` bila ada upload, tombol `Batal` & `Simpan`.
3. `edit.blade.php` — form `PUT` (`@csrf` + `@method('PUT')`) terisi nilai awal `$model`, tombol `Batal` & `Perbarui`.
4. `show.blade.php` — kartu detail (`<dl>`), badge status, tombol `Ubah` dan `Kembali`.

## Langkah 9: Verifikasi Akhir
Jalankan pemeriksaan berikut untuk memastikan seluruh file baru valid:
1. Cek sintaks PHP pada seluruh file baru:
   ```powershell
   php -l app/Models/{Entity}.php
   php -l app/Http/Requests/{Role}/Store{Entity}Request.php
   php -l app/Http/Requests/{Role}/Update{Entity}Request.php
   php -l app/Http/Controllers/{Role}/{Entity}Controller.php
   php -l routes/web.php
   ```
2. Verifikasi route terdaftar tanpa error:
   ```bash
   php artisan route:list --path={role}/{entity-plural-kebab}
   ```
3. Verifikasi kompilasi Blade dan build Tailwind CSS:
   ```powershell
   npm run build; php artisan view:cache; php artisan view:clear
   ```
4. Opsional (jika user meminta): jalankan `php artisan migrate` (pastikan koneksi MySQL aktif) untuk menerapkan tabel baru ke basis data.

## Langkah 10: Laporkan Hasil ke Pengguna
Sajikan ringkasan file yang dibuat (tautan ke Migration, Model, Form Request, Controller, Route, dan 4 View Blade), serta hasil verifikasi (`php -l`, `route:list`, `view:cache`, `npm run build`).
