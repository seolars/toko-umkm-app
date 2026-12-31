---
description: Jalankan dan uji scheduler Laravel secara manual, termasuk perintah php artisan summary untuk agregasi laporan harian.
---

# Workflow: Jalankan & Uji Scheduler (`run-scheduler`)

Workflow ini digunakan untuk memverifikasi jadwal tugas otomatis Laravel pada [`app/Console/Kernel.php`](../../app/Console/Kernel.php) serta menguji eksekusi manual perintah `php artisan summary` (agregasi tabel `store_daily_summaries`, `product_daily_summaries`, dan `platform_daily_summaries`).

## Langkah 1: Periksa Daftar Jadwal Aktif
// turbo
```bash
php artisan schedule:list
```
- Pastikan perintah **`summary`** terdaftar dengan jadwal **`0 1 * * *`** (setiap hari pukul **01:00** dini hari).

## Langkah 2: Jalankan Uji Manual `php artisan summary`
1. Untuk tanggal **kemarin** (perilaku default scheduler):
   ```bash
   php artisan summary
   ```
2. Untuk **tanggal tertentu** (misal saat pengujian data dummy):
   ```bash
   php artisan summary --date=2026-12-25
   ```

## Langkah 3: Jalankan Scheduler Runner Secara Manual
```bash
php artisan schedule:run
```
- Untuk pengujian lokal tanpa menunggu pukul 01:00, jalankan langsung `php artisan summary --date=YYYY-MM-DD`.

## Langkah 4: Verifikasi Hasil di Database
Pastikan baris summary terbaru telah terbentuk/diperbarui:
- `store_daily_summaries` (`store_id`, `summary_date`, `net_sales`, `net_profit`)
- `product_daily_summaries` (`product_id`, `variant_key`, `units_sold`, `estimated_profit`)
- `platform_daily_summaries` (`summary_date`, `gmv_total`, `platform_fee_total`)

## Langkah 5: Laporkan Hasil ke Pengguna
Sajikan:
1. Output `php artisan schedule:list` (konfirmasi jadwal `0 1 * * *`).
2. Output eksekusi `php artisan summary`.
3. Jumlah baris summary yang terbentuk atau diperbarui pada ketiga tabel.
