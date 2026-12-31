# Analisis Kebutuhan Query Pelaporan, Tabel Summary & Optimasi Index: TokoKita

**Dokumen:** `docs/database/laporan-query.md`  
**Referensi:** [`docs/uml/use-case.puml`](../uml/use-case.puml), [`docs/02-scope-aplikasi.md`](../02-scope-aplikasi.md), [`docs/database/erd.dbml`](./erd.dbml)  

Dokumen ini menganalisis pola query basis data MySQL untuk seluruh **12 jenis laporan** (`RPT-01` s.d. `RPT-12`), mengidentifikasi potensi *bottleneck* agregasi, serta mendefinisikan **3 tabel summary harian** dan **18 indeks tambahan** beserta file migration-nya.

---

## 1. Analisis Kebutuhan Query per Jenis Laporan (`RPT-01` s.d. `RPT-12`)

### A. Laporan Pemilik Toko UMKM (`UC-36` s.d. `UC-44` & `UC-45`)

| Kode | Use Case | Kebutuhan Query & Filter Utama | Potensi Bottleneck | Strategi Optimasi (Summary & Index) |
| :--- | :--- | :--- | :--- | :--- |
| **`RPT-01`** | `UC-36`: Ringkasan Eksekutif & KPI | Agregasi Omzet Kotor, Net Sales, jumlah order `completed`, total item terjual, AOV, saldo wallet, perbandingan terhadap periode sebelumnya, serta deret waktu harian/bulanan untuk Line/Area Chart. | `GROUP BY DATE(completed_at)` dan `JOIN order_items` pada rentang 30–365 hari memicu pemindaian ribuan baris & fungsi non-*sargable*. | **Summary:** `store_daily_summaries` (`gross_sales`, `net_sales`, `completed_orders_count`, `items_sold_count`).<br>**Index:** `idx_orders_store_status_completed(store_id, status, completed_at)` untuk data *real-time* hari berjalan. |
| **`RPT-02`** | `UC-37`: Penjualan Detail | Daftar transaksi per invoice milik toko dengan filter rentang tanggal, `orders.status`, dan `payments.method` (`manual_transfer`/`midtrans_snap`), serta Bar Chart penjualan harian. | `JOIN payments` untuk filter `method` tanpa indeks gabungan metode+status+tanggal pembayaran. | **Summary:** `store_daily_summaries` untuk Bar Chart tren harian.<br>**Index:** `idx_payments_method_status_paid(method, status, paid_at)` + indeks eksisting `idx_orders_store_status_date`. |
| **`RPT-03`** | `UC-38`: Laba Rugi Sederhana | Pendapatan terealisasi (`completed`), Total HPP (`SUM(order_items.cost_price * qty)`), Biaya Platform (`SUM(platform_fee)`), rincian `store_expenses` per kategori (`expense_date`), Laba Kotor, Laba Bersih, & Combo Chart bulanan. | Menggabungkan `orders` → `order_items` + `store_expenses` per bulan secara berulang saat merender grafik Combo Chart 12 bulan. | **Summary:** `store_daily_summaries` (`cogs_total`, `platform_fee_total`, `operating_expenses_total`, `gross_profit`, `net_profit`).<br>**Index:** *Covering index* `idx_order_items_covering(order_id, product_id, variant_id, qty, sell_price, cost_price, line_total)` + `idx_store_expenses_date_cat`. |
| **`RPT-04`** | `UC-39`: Performa Produk | Peringkat *Best-Selling* (unit, omzet, estimasi profit, rating), daftar *Slow-Moving* (produk aktif terjual 0/terendah pada periode), & Pie Chart kontribusi omzet per kategori utama (`category_product.is_primary`). | `JOIN` 4 tabel (`orders` → `order_items` → `products` → `category_product`) + `GROUP BY product_id, variant_id` untuk setiap muatan halaman. | **Summary:** `product_daily_summaries` (`units_sold`, `gross_revenue`, `cogs_total`, `estimated_profit`).<br>**Index:** `idx_products_store_perf(store_id, status, rating_avg, total_sold)` + `idx_category_product_primary`. |
| **`RPT-05`** | `UC-40`: Posisi & Valuasi Inventaris Stok | Posisi stok terkini produk & varian, klasifikasi *Aman / Menipis (`<= min_stock_threshold`) / Habis (`= 0`)*, serta valuasi modal (`stock * cost_price`) & jual (`stock * sell_price`). | Filter stok kritis tanpa indeks pada `stock` dan `min_stock_threshold` di `products` maupun `product_variants`. | **Index:** `idx_products_store_stock(store_id, status, stock, min_stock_threshold)` dan `idx_variants_product_stock(product_id, stock, min_stock_threshold)`. |
| **`RPT-06`** | `UC-41`: Riwayat Mutasi Stok | Log kronologis `stock_movements` berdasarkan `store_id`, rentang `created_at`, `product_id`, dan `type` (`restock`/`opname`/`sale_reserve`/dll.), beserta total masuk/keluar periode. | Indeks eksisting `(store_id, created_at)` tidak menyertakan `type`, sehingga filter jenis mutasi melakukan penyaringan baris manual. | **Index:** `idx_stock_movements_store_type_date(store_id, type, created_at)`. |
| **`RPT-07`** | `UC-42`: Status Pesanan & Pembatalan | Rekap jumlah & nilai per status, *Fulfillment Rate*, *Cancellation Rate*, rata-rata waktu proses (`paid_at` → `shipped_at`), Pie Chart status, & Bar Chart `cancel_reason`. | Agregasi `TIMESTAMPDIFF(HOUR, paid_at, shipped_at)` membaca penuh kolom lebar (`json`, `text`) di `orders` jika tidak ada indeks tercover. | **Summary:** `store_daily_summaries` (`completed_orders_count`, `cancelled_orders_count`).<br>**Index:** `idx_orders_store_paid_shipped(store_id, paid_at, shipped_at)`. |
| **`RPT-08`** | `UC-43`: Pelanggan & Retensi Pembeli | Agregasi `orders` (`completed`) `GROUP BY user_id` milik `store_id`: frekuensi order, total belanja, tanggal order terakhir, serta segmentasi *New vs Repeat Buyer*. | Tidak ada indeks pada `orders` yang menempatkan `(store_id, status, user_id, completed_at)` untuk `GROUP BY user_id` per toko. | **Summary:** `store_daily_summaries` (`new_customers_count`, `repeat_customers_count`).<br>**Index:** `idx_orders_store_customer(store_id, status, user_id, completed_at)`. |
| **`RPT-09`** | `UC-44`: Mutasi Saldo & Payout Toko | Saldo tertahan *escrow*, saldo tersedia, filter `wallet_transactions` per `store_id`, `type`, & `created_at`, plus riwayat `payout_requests`. | `wallet_transactions` belum mengindeks `type` bersama `store_id` & `created_at`. | **Index:** `idx_wallet_tx_store_type_date(store_id, type, created_at)` + indeks eksisting `idx_payouts_store_status`. |

---

### B. Laporan Admin Platform (`UC-54` s.d. `UC-56` & `UC-57`)

| Kode | Use Case | Kebutuhan Query & Filter Utama | Potensi Bottleneck | Strategi Optimasi (Summary & Index) |
| :--- | :--- | :--- | :--- | :--- |
| **`RPT-10`** | `UC-54`: Pertumbuhan Platform & GMV | Pertumbuhan bulanan `users` baru (`buyer`), `stores` aktif/baru, pesanan sukses, total **GMV**, & total komisi platform untuk Multi-Line Chart. | Agregasi lintas jutaan baris `users`, `stores`, & `orders` setiap membuka Dashboard Admin; `stores` belum mengindeks `verified_at` & `created_at`. | **Summary:** `platform_daily_summaries` (agregat makro harian siap jumlah per bulan).<br>**Index:** `idx_stores_status_verified(status, verified_at)` & `idx_stores_created_at(created_at)`. |
| **`RPT-11`** | `UC-55`: Performa & Peringkat Toko UMKM | Peringkat seluruh toko berdasarkan omzet, komisi, jumlah produk aktif, jumlah pesanan selesai, rating, serta jumlah komplain/batal dalam periode terpilih (Top 10). | Mengagregasi seluruh `orders` & `complaints` untuk setiap toko secara *real-time* sekaligus. | **Summary:** Agregasi `store_daily_summaries` per `store_id` dalam rentang tanggal, lalu `JOIN stores`.<br>**Index:** `idx_complaints_store_created(store_id, created_at, status)`. |
| **`RPT-12`** | `UC-56`: Rekonsiliasi Pembayaran & Payout | Total dana masuk (`manual_transfer` vs `midtrans_snap`), dana *escrow*, komisi platform, payout `approved` per `processed_at`, dan transaksi bermasalah/`pending_refund`. | `payout_requests` hanya mengindeks `(status, created_at)`, belum `(status, processed_at)`; `orders` belum mengindeks `refund_status`. | **Summary:** `platform_daily_summaries` (`manual_payment_total`, `midtrans_payment_total`, `payout_approved_total`, `refund_total`).<br>**Index:** `idx_payouts_status_processed(status, processed_at)` & `idx_orders_refund_status(refund_status, status, updated_at)`. |

---

## 2. Daftar Tabel Summary & Index Tambahan yang Ditambahkan

### 2.1. 3 Tabel Summary Baru (`TableGroup reporting_summaries`)

1. **`store_daily_summaries`** ([Migration 000033](../../database/migrations/2026_01_01_000033_create_store_daily_summaries_table.php))
   - **Kunci Unik:** `uq_store_daily_summary(store_id, summary_date)`
   - **Kolom Agregat:** `completed_orders_count`, `cancelled_orders_count`, `items_sold_count`, `gross_sales`, `discount_total`, `shipping_total`, `net_sales`, `cogs_total`, `platform_fee_total`, `operating_expenses_total`, `gross_profit`, `net_profit`, `new_customers_count`, `repeat_customers_count`.
   - **Kegunaan:** Mempercepat `RPT-01`, `RPT-02`, `RPT-03`, `RPT-07`, `RPT-08`, dan `RPT-11`.

2. **`product_daily_summaries`** ([Migration 000034](../../database/migrations/2026_01_01_000034_create_product_daily_summaries_table.php))
   - **Kunci Unik:** `uq_product_daily_summary(store_id, product_id, variant_key, summary_date)` *(kolom `variant_key` bernilai `0` jika produk tanpa varian, atau sama dengan `variant_id`, sehingga keunikan indeks MySQL tetap terjaga meski `variant_id` bernilai `NULL`)*.
   - **Kolom Agregat:** `orders_count`, `units_sold`, `gross_revenue`, `cogs_total`, `estimated_profit`.
   - **Kegunaan:** Mempercepat `RPT-04` (*Top 10 Best-Selling*, *Slow-Moving*, dan agregasi kategori).

3. **`platform_daily_summaries`** ([Migration 000035](../../database/migrations/2026_01_01_000035_create_platform_daily_summaries_table.php))
   - **Kunci Unik:** `summary_date` (unique)
   - **Kolom Agregat:** `new_buyers_count`, `new_stores_count`, `active_stores_count`, `completed_orders_count`, `cancelled_orders_count`, `gmv_total`, `platform_fee_total`, `manual_payment_total`, `midtrans_payment_total`, `payout_approved_total`, `refund_total`.
   - **Kegunaan:** Mempercepat `RPT-10` dan `RPT-12` di Dashboard Admin Platform.

> **Strategi Pembaruan Data Summary:**
> - **Data Historis (H-1 dan sebelumnya):** Dihitung/disinkronkan oleh *Artisan Command* terjadwal harian (`reports:aggregate-daily`) via Laravel Scheduler menggunakan `upsert()` agar bersifat *idempotent*.
> - **Data Hari Berjalan (Real-Time Today):** Diperbarui secara *incremental* saat pesanan selesai (`completed`), dibatalkan (`cancelled`), pengeluaran toko dicatat, atau digabungkan dengan query rentang hari ini menggunakan indeks komposit baru.

---

### 2.2. 18 Index Tambahan pada Tabel Operasional Eksisting

Diterapkan melalui [Migration 000032 (`add_reporting_indexes_to_existing_tables`)](../../database/migrations/2026_01_01_000032_add_reporting_indexes_to_existing_tables.php):

| No | Tabel | Nama Index | Kolom Index | Tujuan Laporan |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `stores` | `idx_stores_status_verified` | `(status, verified_at)` | `RPT-10` pertumbuhan toko aktif |
| 2 | `stores` | `idx_stores_created_at` | `(created_at)` | `RPT-10` pendaftar toko baru |
| 3 | `products` | `idx_products_store_stock` | `(store_id, status, stock, min_stock_threshold)` | `RPT-05` & *Low Stock Alert* |
| 4 | `products` | `idx_products_store_perf` | `(store_id, status, rating_avg, total_sold)` | `RPT-04` pengurutan performa |
| 5 | `product_variants` | `idx_variants_product_stock` | `(product_id, stock, min_stock_threshold)` | `RPT-05` stok kritis varian |
| 6 | `stock_movements` | `idx_stock_movements_store_type_date` | `(store_id, type, created_at)` | `RPT-06` filter jenis mutasi |
| 7 | `payments` | `idx_payments_method_status_paid` | `(method, status, paid_at)` | `RPT-02` & `RPT-12` rekonsiliasi |
| 8 | `orders` | `idx_orders_store_status_completed` | `(store_id, status, completed_at)` | `RPT-01`, `RPT-03` omzet terealisasi |
| 9 | `orders` | `idx_orders_store_customer` | `(store_id, status, user_id, completed_at)` | `RPT-08` retensi pelanggan |
| 10 | `orders` | `idx_orders_store_paid_shipped` | `(store_id, paid_at, shipped_at)` | `RPT-07` rata-rata waktu proses |
| 11 | `orders` | `idx_orders_refund_status` | `(refund_status, status, updated_at)` | `RPT-12` antrean refund |
| 12 | `order_items` | `idx_order_items_covering` | `(order_id, product_id, variant_id, qty, sell_price, cost_price, line_total)` | `RPT-03` & `RPT-04` (*covering index*) |
| 13 | `complaints` | `idx_complaints_store_created` | `(store_id, created_at, status)` | `RPT-11` rasio komplain toko |
| 14 | `wallet_transactions` | `idx_wallet_tx_store_type_date` | `(store_id, type, created_at)` | `RPT-09` filter mutasi wallet |
| 15 | `payout_requests` | `idx_payouts_status_processed` | `(status, processed_at)` | `RPT-12` payout per tgl transfer |
| 16 | `users` | `idx_users_role_created` | `(role, created_at)` | `RPT-10` pertumbuhan pembeli baru per periode |
| 17 | `orders` | `idx_orders_store_customer_spend` | `(store_id, status, user_id, completed_at, total_amount)` | `RPT-08` *covering index* agregasi belanja pelanggan |
| 18 | `store_expenses` | `idx_store_expenses_covering` | `(store_id, expense_date, category, amount)` | `RPT-03` *covering index* `SUM(amount)` per kategori |
