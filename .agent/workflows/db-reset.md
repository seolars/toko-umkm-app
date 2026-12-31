---
description: Reset database TokoKita dengan php artisan migrate:fresh --seed, verifikasi seluruh tabel terbentuk, dan laporkan jumlah record per tabel.
---

# Workflow: Database Reset & Verifikasi (`db-reset`)

Workflow ini digunakan untuk mereset ulang basis data MySQL **TokoKita**, menjalankan seluruh 35 migration dan 10 seeder, memverifikasi bahwa seluruh **34 tabel domain** (sesuai [`docs/database/erd.dbml`](../../docs/database/erd.dbml)) berhasil dibuat, serta melaporkan jumlah record di setiap tabel sebagai konfirmasi.

> **Peringatan:** Perintah `migrate:fresh` akan **menghapus seluruh tabel dan data yang ada**. Pastikan `.env` mengarah ke database lokal/pengembangan (bukan produksi) sebelum melanjutkan.

## Langkah 1: Verifikasi Koneksi & Status Awal
1. Pastikan layanan **MySQL** aktif dan file `.env` sudah terkonfigurasi (`DB_CONNECTION=mysql`, `DB_DATABASE=tokokita_db`).
2. Pastikan perintah berjalan di root proyek Laravel (`artisan` tersedia).

## Langkah 2: Jalankan Migrasi Ulang & Seeding
// turbo
```bash
php artisan migrate:fresh --seed
```
- Jika terjadi error *Foreign Key constraint* atau SQL, **hentikan workflow** dan laporkan pesan error lengkap beserta file migration/seeder yang bermasalah.

## Langkah 3: Verifikasi Status Migration
// turbo
```bash
php artisan migrate:status
```
- Pastikan seluruh **35 file migration** (`2026_01_01_000001` s.d. `2026_01_01_000035`) berstatus **`Ran`**.

## Langkah 4: Verifikasi Keberadaan Tabel & Hitung Jumlah Record
Jalankan perintah berikut melalui `tinker` untuk memeriksa daftar seluruh tabel di database aktif sekaligus menghitung jumlah baris (`COUNT(*)`) masing-masing tabel:

```bash
php artisan tinker --execute="$tables = array_map(fn($t) => array_values((array)$t)[0], DB::select('SHOW TABLES')); sort($tables); foreach ($tables as $table) { $count = DB::table($table)->count(); echo sprintf('%-30s : %d', $table, $count) . PHP_EOL; }"
```

Verifikasi tambahan untuk memastikan target minimum data dummy terpenuhi:

```bash
php artisan tinker --execute="echo 'sellers=' . DB::table('users')->where('role','seller')->count() . ', buyers=' . DB::table('users')->where('role','buyer')->count() . ', products=' . DB::table('products')->count() . ', orders=' . DB::table('orders')->count() . PHP_EOL;"
```

## Langkah 5: Laporkan Konfirmasi ke Pengguna
Tampilkan hasil verifikasi dalam format ringkas berikut:
1. **Status Migration:** Jumlah file migration berstatus `Ran` (target: `35/35`).
2. **Daftar Tabel & Jumlah Record:** Tabel markdown berisi `Nama Tabel` dan `Jumlah Record` untuk seluruh tabel (31 tabel operasional + 3 tabel summary: `store_daily_summaries`, `product_daily_summaries`, `platform_daily_summaries`, plus tabel infrastruktur Laravel bila ada seperti `migrations`).
3. **Validasi Data Dummy Minimal:**
   - `users` (`role = seller`): minimal 3
   - `users` (`role = buyer`): minimal 10
   - `products`: minimal 50
   - `orders`: minimal 100
4. Jika ada tabel dari `docs/database/erd.dbml` yang **hilang** atau **kosong padahal seharusnya terisi seeder**, laporkan dengan jelas sebagai temuan yang perlu diperbaiki.
