---
description: Jalankan query SQL agregasi untuk menghitung dan mengisi ulang tabel summary laporan dari data orders dan order_items yang sudah ada.
---

# Workflow: Seed Summary Laporan via SQL (`db-seed-laporan`)

Workflow ini digunakan untuk menghitung dan mengisi (atau memperbarui secara *idempotent*) ketiga tabel summary pelaporan **TokoKita** berdasarkan data transaksi aktual pada `orders`, `order_items`, dan tabel terkait lainnya:
1. `store_daily_summaries` (`RPT-01`, `RPT-02`, `RPT-03`, `RPT-07`, `RPT-08`, `RPT-11`)
2. `product_daily_summaries` (`RPT-04`)
3. `platform_daily_summaries` (`RPT-10`, `RPT-12`)

## Langkah 1: Pastikan Data Transaksi Tersedia
Pastikan layanan **MySQL** aktif dan tabel `orders` serta `order_items` sudah memiliki data:

```bash
php artisan tinker --execute="echo 'orders=' . DB::table('orders')->count() . ', order_items=' . DB::table('order_items')->count() . PHP_EOL;"
```

## Langkah 2: Reset Tabel Summary (Opsional untuk Rekalkulasi Penuh)
Jika ingin menghitung ulang seluruh riwayat dari awal tanpa sisa baris lama:

```sql
TRUNCATE TABLE product_daily_summaries;
TRUNCATE TABLE store_daily_summaries;
TRUNCATE TABLE platform_daily_summaries;
```

## Langkah 3: Isi `product_daily_summaries` dari `orders` & `order_items`
Query SQL berikut menggunakan `COALESCE(oi.variant_id, 0)` sebagai `variant_key` agar `UNIQUE` MySQL tetap efektif untuk produk tanpa varian:

```sql
INSERT INTO product_daily_summaries (
    store_id,
    product_id,
    variant_id,
    variant_key,
    summary_date,
    orders_count,
    units_sold,
    gross_revenue,
    cogs_total,
    estimated_profit,
    created_at,
    updated_at
)
SELECT
    o.store_id,
    oi.product_id,
    oi.variant_id,
    COALESCE(oi.variant_id, 0) AS variant_key,
    DATE(o.completed_at) AS summary_date,
    COUNT(DISTINCT o.id) AS orders_count,
    SUM(oi.qty) AS units_sold,
    SUM(oi.line_total) AS gross_revenue,
    SUM(oi.cost_price * oi.qty) AS cogs_total,
    SUM(oi.line_total - (oi.cost_price * oi.qty)) AS estimated_profit,
    NOW(),
    NOW()
FROM orders o
INNER JOIN order_items oi ON oi.order_id = o.id
WHERE o.status = 'completed'
  AND o.completed_at IS NOT NULL
GROUP BY o.store_id, oi.product_id, oi.variant_id, COALESCE(oi.variant_id, 0), DATE(o.completed_at)
ON DUPLICATE KEY UPDATE
    orders_count = VALUES(orders_count),
    units_sold = VALUES(units_sold),
    gross_revenue = VALUES(gross_revenue),
    cogs_total = VALUES(cogs_total),
    estimated_profit = VALUES(estimated_profit),
    updated_at = NOW();
```

## Langkah 4: Isi `store_daily_summaries` dari `orders`, `order_items` & `store_expenses`
Query SQL berikut menghitung omzet, diskon, ongkir, HPP, komisi platform, pengeluaran operasional, laba kotor, dan laba bersih harian per toko:

```sql
-- 4a. Agregasi pesanan selesai (completed) beserta HPP dari order_items
INSERT INTO store_daily_summaries (
    store_id,
    summary_date,
    completed_orders_count,
    items_sold_count,
    gross_sales,
    discount_total,
    shipping_total,
    net_sales,
    cogs_total,
    platform_fee_total,
    gross_profit,
    net_profit,
    created_at,
    updated_at
)
SELECT
    o.store_id,
    DATE(o.completed_at) AS summary_date,
    COUNT(DISTINCT o.id) AS completed_orders_count,
    COALESCE(SUM(item_agg.units_sold), 0) AS items_sold_count,
    SUM(o.subtotal) AS gross_sales,
    SUM(o.discount_amount) AS discount_total,
    SUM(o.shipping_cost) AS shipping_total,
    SUM(o.subtotal - o.discount_amount) AS net_sales,
    COALESCE(SUM(item_agg.cogs), 0) AS cogs_total,
    SUM(o.platform_fee) AS platform_fee_total,
    SUM(o.subtotal - o.discount_amount) - COALESCE(SUM(item_agg.cogs), 0) AS gross_profit,
    SUM(o.subtotal - o.discount_amount) - COALESCE(SUM(item_agg.cogs), 0) - SUM(o.platform_fee) AS net_profit,
    NOW(),
    NOW()
FROM orders o
LEFT JOIN (
    SELECT
        order_id,
        SUM(qty) AS units_sold,
        SUM(cost_price * qty) AS cogs
    FROM order_items
    GROUP BY order_id
) item_agg ON item_agg.order_id = o.id
WHERE o.status = 'completed'
  AND o.completed_at IS NOT NULL
GROUP BY o.store_id, DATE(o.completed_at)
ON DUPLICATE KEY UPDATE
    completed_orders_count = VALUES(completed_orders_count),
    items_sold_count = VALUES(items_sold_count),
    gross_sales = VALUES(gross_sales),
    discount_total = VALUES(discount_total),
    shipping_total = VALUES(shipping_total),
    net_sales = VALUES(net_sales),
    cogs_total = VALUES(cogs_total),
    platform_fee_total = VALUES(platform_fee_total),
    gross_profit = VALUES(gross_profit),
    net_profit = VALUES(gross_profit) - VALUES(platform_fee_total) - operating_expenses_total,
    updated_at = NOW();

-- 4b. Agregasi jumlah pesanan dibatalkan (cancelled)
INSERT INTO store_daily_summaries (
    store_id,
    summary_date,
    cancelled_orders_count,
    created_at,
    updated_at
)
SELECT
    store_id,
    DATE(created_at) AS summary_date,
    COUNT(*) AS cancelled_orders_count,
    NOW(),
    NOW()
FROM orders
WHERE status = 'cancelled'
GROUP BY store_id, DATE(created_at)
ON DUPLICATE KEY UPDATE
    cancelled_orders_count = VALUES(cancelled_orders_count),
    updated_at = NOW();

-- 4c. Sinkronisasi pengeluaran operasional toko (store_expenses) & hitung ulang net_profit
INSERT INTO store_daily_summaries (
    store_id,
    summary_date,
    operating_expenses_total,
    net_profit,
    created_at,
    updated_at
)
SELECT
    store_id,
    expense_date AS summary_date,
    SUM(amount) AS operating_expenses_total,
    -SUM(amount) AS net_profit,
    NOW(),
    NOW()
FROM store_expenses
GROUP BY store_id, expense_date
ON DUPLICATE KEY UPDATE
    operating_expenses_total = VALUES(operating_expenses_total),
    net_profit = gross_profit - platform_fee_total - VALUES(operating_expenses_total),
    updated_at = NOW();
```

## Langkah 5: Isi `platform_daily_summaries`
Query SQL berikut mengisi ringkasan harian makro platform untuk `RPT-10` dan `RPT-12`:

```sql
INSERT INTO platform_daily_summaries (
    summary_date,
    completed_orders_count,
    gmv_total,
    platform_fee_total,
    created_at,
    updated_at
)
SELECT
    DATE(completed_at) AS summary_date,
    COUNT(*) AS completed_orders_count,
    SUM(total_amount) AS gmv_total,
    SUM(platform_fee) AS platform_fee_total,
    NOW(),
    NOW()
FROM orders
WHERE status = 'completed'
  AND completed_at IS NOT NULL
GROUP BY DATE(completed_at)
ON DUPLICATE KEY UPDATE
    completed_orders_count = VALUES(completed_orders_count),
    gmv_total = VALUES(gmv_total),
    platform_fee_total = VALUES(platform_fee_total),
    updated_at = NOW();

INSERT INTO platform_daily_summaries (
    summary_date,
    cancelled_orders_count,
    created_at,
    updated_at
)
SELECT
    DATE(created_at) AS summary_date,
    COUNT(*) AS cancelled_orders_count,
    NOW(),
    NOW()
FROM orders
WHERE status = 'cancelled'
GROUP BY DATE(created_at)
ON DUPLICATE KEY UPDATE
    cancelled_orders_count = VALUES(cancelled_orders_count),
    updated_at = NOW();

INSERT INTO platform_daily_summaries (
    summary_date,
    manual_payment_total,
    midtrans_payment_total,
    created_at,
    updated_at
)
SELECT
    DATE(paid_at) AS summary_date,
    SUM(CASE WHEN method = 'manual_transfer' THEN grand_total ELSE 0 END) AS manual_payment_total,
    SUM(CASE WHEN method = 'midtrans_snap' THEN grand_total ELSE 0 END) AS midtrans_payment_total,
    NOW(),
    NOW()
FROM payments
WHERE status = 'paid'
  AND paid_at IS NOT NULL
GROUP BY DATE(paid_at)
ON DUPLICATE KEY UPDATE
    manual_payment_total = VALUES(manual_payment_total),
    midtrans_payment_total = VALUES(midtrans_payment_total),
    updated_at = NOW();

INSERT INTO platform_daily_summaries (
    summary_date,
    payout_approved_total,
    created_at,
    updated_at
)
SELECT
    DATE(processed_at) AS summary_date,
    SUM(amount) AS payout_approved_total,
    NOW(),
    NOW()
FROM payout_requests
WHERE status = 'approved'
  AND processed_at IS NOT NULL
GROUP BY DATE(processed_at)
ON DUPLICATE KEY UPDATE
    payout_approved_total = VALUES(payout_approved_total),
    updated_at = NOW();
```

## Langkah 6: Verifikasi Hasil Agregasi
Jalankan pemeriksaan berikut untuk memastikan jumlah baris dan total omzet pada tabel summary cocok dengan data operasional di `orders`:

```bash
php artisan tinker --execute="
echo 'store_daily_summaries    : ' . DB::table('store_daily_summaries')->count() . PHP_EOL;
echo 'product_daily_summaries  : ' . DB::table('product_daily_summaries')->count() . PHP_EOL;
echo 'platform_daily_summaries : ' . DB::table('platform_daily_summaries')->count() . PHP_EOL;
echo 'GMV orders (completed)   : ' . DB::table('orders')->where('status','completed')->sum('total_amount') . PHP_EOL;
echo 'GMV platform_daily_sum   : ' . DB::table('platform_daily_summaries')->sum('gmv_total') . PHP_EOL;
"
```

Laporkan kepada pengguna jumlah record ketiga tabel summary beserta perbandingan total GMV antara `orders` dan `platform_daily_summaries`.
