---
name: laravel-migration
description: >-
  Panduan membuat file migration Laravel 10 yang konsisten 100% dengan ERD
  TokoKita di docs/database/erd.dbml: urutan pembuatan tabel, pemetaan tipe
  data MySQL, index tunggal dan komposit, foreign key, soft delete, dan timestamps.
---

# Skill: Laravel 10 Migration (TokoKita)

Gunakan skill ini setiap kali membuat atau memodifikasi file migration di `database/migrations/` agar skema MySQL selalu sinkron dengan [`docs/database/erd.dbml`](../../../docs/database/erd.dbml), [`docs/database/README.md`](../../../docs/database/README.md), [`.agent/rules/laravel-conventions.md`](../../rules/laravel-conventions.md), dan [`.agent/rules/documentation-standards.md`](../../rules/documentation-standards.md).

---

## 1. Alur Kerja Wajib

1. **Periksa ERD terlebih dahulu:** Baca definisi tabel, tipe kolom, enum, nilai default, `indexes`, `Ref:`, dan `Note` di `docs/database/erd.dbml` sebelum menulis migration.
2. **Gunakan Anonymous Migration Class (Laravel 10):** Gunakan `return new class extends Migration` dengan method `up(): void` dan `down(): void`.
3. **Wajib Header Komentar Bahasa Indonesia:** Sesuai `documentation-standards.md`, setiap file PHP harus memiliki header komentar tujuan file dan komentar penjelas pada bagian kompleks (misal alasan `restrictOnDelete`, kolom signed, atau indeks komposit laporan).
4. **Satu Tabel Utama per File Migration:** Penamaan file mengikuti standar `YYYY_MM_DD_HHMMSS_create_<nama_tabel>_table.php` dengan selisih detik/menit berurutan sesuai **Urutan Ketergantungan Tabel** di Bagian 2.

---

## 2. Urutan Pembuatan Tabel (Dependency Order — 31 Tabel)

Pastikan timestamp file migration mengikuti 6 tahap berikut agar perintah `php artisan migrate:fresh` berjalan tanpa error *Foreign Key constraint* (`errno 150`):

| Tahap | Urutan | Nama Tabel | Ketergantungan FK |
| :---: | :---: | :--- | :--- |
| **1** | 1 | `users` | Independen |
| | 2 | `password_reset_tokens` | Independen |
| | 3 | `notifications` | Independen (polimorfik) |
| | 4 | `cities` | Independen |
| | 5 | `categories` | *Self-referencing* (`parent_id` → `categories.id`) |
| | 6 | `banners` | Independen |
| | 7 | `platform_settings` | Independen |
| | 8 | `couriers` | Independen |
| **2** | 9 | `audit_logs` | `users` |
| | 10 | `user_addresses` | `users`, `cities` |
| | 11 | `shipping_rates` | `couriers`, `cities` (`origin_zone` & `destination_zone`) |
| | 12 | `stores` | `users`, `categories`, `cities` |
| **3** | 13 | `products` | `stores` |
| | 14 | `category_product` | `categories`, `products` (pivot 1NF) |
| | 15 | `product_images` | `products` |
| | 16 | `product_variants` | `products` |
| | 17 | `stock_movements` | `stores`, `products`, `product_variants`, `users` |
| **4** | 18 | `cart_items` | `users`, `stores`, `products`, `product_variants` |
| | 19 | `wishlists` | `users`, `products` |
| | 20 | `vouchers` | `stores` |
| **5** | 21 | `payments` | `users` |
| | 22 | `orders` | `payments`, `users`, `stores`, `vouchers`, `couriers` |
| | 23 | `voucher_usages` | `vouchers`, `users`, `orders` *(wajib setelah `orders`!)* |
| | 24 | `order_items` | `orders`, `products`, `product_variants` |
| | 25 | `order_status_histories` | `orders`, `users` |
| **6** | 26 | `complaints` | `orders`, `users`, `stores` |
| | 27 | `complaint_messages` | `complaints`, `users` |
| | 28 | `product_reviews` | `products`, `order_items`, `users` |
| | 29 | `store_expenses` | `stores` |
| | 30 | `wallet_transactions` | `stores` |
| | 31 | `payout_requests` | `stores`, `users` |

> **Catatan Queue:** Jika menggunakan `QUEUE_CONNECTION=database`, jalankan juga `php artisan queue:table` untuk tabel infrastruktur `jobs` dan sertakan `failed_jobs` bawaan Laravel.

---

## 3. Pemetaan Tipe Data DBML → Laravel Schema Builder (MySQL)

| Tipe di `erd.dbml` | Method Laravel `$table->...` | Catatan Penting |
| :--- | :--- | :--- |
| `bigint [pk, increment]` | `$table->id();` | `BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY` |
| `bigint` (Foreign Key) | `$table->foreignId('col')->constrained(...)` | Tipe otomatis `BIGINT UNSIGNED` agar cocok dengan `id()` |
| `char(36) [pk]` | `$table->uuid('id')->primary();` | Khusus tabel `notifications` |
| `varchar(N)` | `$table->string('col', N);` | Pertahankan panjang N sesuai ERD (misal `50`, `60`, `100`, `150`, `255`) |
| `text` | `$table->text('col');` | Gunakan `->nullable()` jika `[null]` di ERD |
| `decimal(15,2)` | `$table->decimal('col', 15, 2);` | **Wajib** untuk semua nilai uang; **jangan** gunakan `float`/`double` |
| `decimal(12,2)` | `$table->decimal('rate_per_kg', 12, 2);` | Untuk `shipping_rates.rate_per_kg` |
| `decimal(3,2)` | `$table->decimal('rating_avg', 3, 2)->default(0.00);` | Untuk rata-rata rating (`0.00` s.d. `5.00`) |
| `int` (bisa negatif) | `$table->integer('qty_change');` | `stock_movements.qty_change` **signed** (bisa negatif saat keluar) |
| `int` (non-negatif) | `$table->unsignedInteger('col');` atau `$table->integer('col');` | Untuk `stock`, `weight_grams`, `qty`, `quota`, `sort_order` |
| `tinyint` | `$table->unsignedTinyInteger('rating');` | Untuk `product_reviews.rating` (skala `1`–`5`) |
| `boolean` | `$table->boolean('col')->default(...);` | Selalu tetapkan nilai `->default(true/false)` sesuai ERD |
| `enum` | `$table->enum('col', [...])->default('...');` | Salin persis daftar nilai `Enum` dari bagian atas `erd.dbml` |
| `json` | `$table->json('col');` | Untuk `shipping_address_snapshot`, `bank_snapshot`, `old_values`, `new_values` |
| `date` | `$table->date('expense_date');` | Untuk tanggal akuntansi/operasional |
| `timestamp` | `$table->timestamp('col')->nullable();` | Gunakan `->nullable()` untuk timestamp opsional di MySQL |

---

## 4. Aturan Foreign Key, Soft Delete, Timestamps & Index

### 4.1. Foreign Key & Referential Integrity
Ikuti aksi `delete:` di `erd.dbml` secara persis:
- `[delete: restrict]` → `->restrictOnDelete()` (wajib untuk melindungi riwayat transaksi pada `orders`, `order_items`, `stores`, `products`, `users`, `cities`, `categories`).
- `[delete: cascade]` → `->cascadeOnDelete()` (untuk entitas turunan langsung seperti `product_images`, `product_variants`, `category_product`, `order_items`, `order_status_histories`, `complaint_messages`, `user_addresses`, `cart_items`, `wishlists`).
- `[delete: set null]` → `->nullable()->constrained(...)->nullOnDelete()` (untuk referensi opsional atau aktor pengubah/verifikator seperti `audit_logs.user_id`, `orders.voucher_id`, `orders.courier_id`, `payments.verified_by`).
- **Kolom FK dengan nama tidak standar:** Sebutkan nama tabel tujuan secara eksplisit di `constrained('nama_tabel')`, contoh:
  ```php
  $table->foreignId('origin_zone')->constrained('cities')->restrictOnDelete();
  $table->foreignId('destination_zone')->constrained('cities')->restrictOnDelete();
  ```

### 4.2. Timestamps & Soft Deletes
- **Timestamps Penuh (`$table->timestamps();`):** Digunakan oleh semua tabel master dan transaksional yang dapat diperbarui (`users`, `user_addresses`, `notifications`, `cities`, `categories`, `banners`, `platform_settings`, `couriers`, `shipping_rates`, `stores`, `products`, `product_images`, `product_variants`, `cart_items`, `vouchers`, `payments`, `orders`, `order_items`, `complaints`, `product_reviews`, `store_expenses`, `payout_requests`).
- **Append-Only (`created_at` saja):**
  - Gunakan `$table->timestamp('created_at')->nullable();` pada `password_reset_tokens`, `audit_logs`, `stock_movements`, `wishlists`, `order_status_histories`, `complaint_messages`, dan `wallet_transactions`.
  - Khusus `voucher_usages`, gunakan `$table->timestamp('used_at');` sesuai `erd.dbml`.
- **Soft Deletes (`$table->softDeletes();`):** Hanya diterapkan pada 5 tabel sesuai `erd.dbml`:
  `users`, `categories`, `stores`, `products`, dan `vouchers`.

### 4.3. Index, Unique & Polimorfik
- Beri nama eksplisit pada index sesuai `erd.dbml` (`idx_*` / `uq_*`) agar mudah dipelihara dan panjang identifier MySQL tetap ≤ 64 karakter.
- Untuk kolom polimorfik (`notifications`, `audit_logs`, `stock_movements`, `wallet_transactions`), **jangan** tambahkan Foreign Key fisik; buat kolom `*_type` + `*_id` (atau `morphs`/`nullableMorphs`) beserta indeks kompositnya.

---

## 5. Contoh Pola Implementasi

### Pola A: Tabel Transaksi Kompleks (`orders`)
Menunjukkan penggunaan multi-FK (`restrictOnDelete` & `nullOnDelete`), *JSON snapshot*, kolom uang `decimal(15, 2)`, multiple `enum`, `timestamps()`, serta beberapa indeks komposit untuk pelaporan (`RPT-01` s.d. `RPT-12`).

```php
<?php

/**
 * Tujuan file: Membuat tabel orders untuk menyimpan pesanan terpisah per toko (split-order)
 * beserta snapshot alamat, biaya layanan platform, status pesanan, dan indeks pelaporan.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel orders.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi utama ke parent payment, pembeli, dan toko UMKM (dilindungi restrictOnDelete)
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();

            // Relasi opsional ke voucher toko dan master kurir (nullOnDelete jika master dihapus)
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('couriers')->nullOnDelete();

            $table->string('invoice_number', 60)->unique();
            $table->json('shipping_address_snapshot');
            $table->string('courier_name', 150);

            // Nilai keuangan menggunakan decimal(15,2) agar presisi tanpa rounding error
            $table->decimal('shipping_cost', 15, 2)->default(0.00);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('platform_fee', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2);

            $table->text('buyer_note')->nullable();
            $table->enum('status', [
                'pending_payment',
                'waiting_verification',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
                'disputed',
                'refunded',
            ])->default('pending_payment');
            $table->enum('refund_status', [
                'none',
                'pending_refund',
                'approved',
                'refunded',
            ])->default('none');

            $table->text('cancel_reason')->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Indeks komposit untuk query dashboard dan 12 laporan analitik
            $table->index(['store_id', 'status', 'created_at'], 'idx_orders_store_status_date');
            $table->index(['user_id', 'status', 'created_at'], 'idx_orders_user_status_date');
            $table->index(['status', 'completed_at'], 'idx_orders_completed_at');
            $table->index('payment_id', 'idx_orders_payment');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
```

### Pola B: Tabel Pivot Many-to-Many 1NF (`category_product`)
Menunjukkan tabel pivot alfabetis Laravel dengan `cascadeOnDelete()`, penanda `is_primary`, hanya `created_at` (tanpa `updated_at`), serta indeks unik komposit.

```php
<?php

/**
 * Tujuan file: Membuat tabel pivot category_product untuk relasi Many-to-Many (1NF)
 * antara tabel categories dan products serta penanda kategori utama untuk RPT-04.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel pivot category_product.
     */
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamp('created_at')->nullable();

            // Mencegah duplikasi pasangan kategori-produk yang sama
            $table->unique(['category_id', 'product_id'], 'uq_category_product');
            $table->index(['product_id', 'is_primary'], 'idx_category_product_primary');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel category_product.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
```

### Pola C: Tabel Ledger / Log dengan Index Komposit & Polimorfik (`stock_movements`)
Menunjukkan tabel *append-only* dengan kolom signed (`qty_change`), relasi polimorfik opsional (`reference_type`, `reference_id`), serta indeks komposit untuk audit dan laporan mutasi stok (`RPT-06`).

```php
<?php

/**
 * Tujuan file: Membuat tabel stock_movements sebagai log audit kronologis setiap
 * perubahan stok produk maupun varian untuk mendukung modul inventaris dan RPT-06.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel stock_movements.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();

            $table->enum('type', [
                'initial',
                'restock',
                'opname',
                'sale_reserve',
                'cancel_restock',
                'expired_restock',
                'seller_reject_restock',
            ]);

            // qty_change menggunakan signed integer karena bernilai positif (masuk) atau negatif (keluar)
            $table->integer('qty_change');
            $table->integer('stock_before');
            $table->integer('stock_after');

            // Referensi polimorfik ke Order atau null untuk penyesuaian manual
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            // Indeks komposit untuk filter laporan mutasi stok per toko, item, dan referensi
            $table->index(['store_id', 'created_at'], 'idx_stock_movements_store_date');
            $table->index(['product_id', 'variant_id', 'created_at'], 'idx_stock_movements_item_date');
            $table->index(['reference_type', 'reference_id'], 'idx_stock_movements_ref');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel stock_movements.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
```

---

## 6. Checklist Verifikasi Sebelum Commit Migration

- [ ] Urutan timestamp seluruh file migration mengikuti 6 tahap dependensi pada Bagian 2.
- [ ] Seluruh nilai uang memakai `decimal(15, 2)` (atau `decimal(12, 2)` untuk `rate_per_kg`), dan kolom bertanda (`stock_movements.qty_change`, `wallet_transactions.amount`) tidak memakai `unsigned`.
- [ ] Semua `Enum` dan nilai `default` sama persis dengan `docs/database/erd.dbml`.
- [ ] Setiap `down()` menghapus tabel/kolom yang dibuat di `up()`.
- [ ] Teruji bersih saat dijalankan berulang dengan `php artisan migrate:fresh`.
