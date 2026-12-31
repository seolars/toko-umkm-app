---
name: laravel-model
description: >-
  Konvensi dan panduan pembuatan Model Eloquent Laravel 10 untuk TokoKita
  berdasarkan docs/uml/class-diagram.puml, docs/database/erd.dbml,
  .agent/rules/laravel-conventions.md, dan .agent/rules/documentation-standards.md.
---

# Skill: Laravel 10 Eloquent Model (TokoKita)

Gunakan skill ini setiap kali membuat atau memodifikasi Model Eloquent di `app/Models/` agar seluruh model konsisten dengan skema database di [`docs/database/erd.dbml`](../../../docs/database/erd.dbml), [`docs/uml/class-diagram.puml`](../../../docs/uml/class-diagram.puml), [`.agent/rules/laravel-conventions.md`](../../rules/laravel-conventions.md), dan [`.agent/rules/documentation-standards.md`](../../rules/documentation-standards.md).

> **Catatan Status Workspace:** Saat skill ini dibuat, direktori `app/Models/` baru berisi `User.php` bawaan Laravel Breeze. Pola pada dokumen ini disintesis dari desain 30 Model Domain di `class-diagram.puml` serta 34 tabel (31 operasional + 3 summary) di `erd.dbml` dan `database/migrations/`.

---

## 1. Konvensi Penamaan & Struktur File

- **Nama Class & File:** `PascalCase` singular (`User`, `Store`, `Product`, `OrderItem`, `StoreDailySummary`).
- **Nama Tabel:** Otomatis `snake_case` plural. Definisikan `protected $table` hanya jika nama tabel tidak mengikuti konvensi jamak standar Laravel (misal tabel pivot `category_product` bila dibuat modelnya).
- **Header Komentar (Wajib):** Setiap file PHP harus memiliki header komentar Bahasa Indonesia yang menjelaskan tujuan model.
- **PHPDoc (Wajib):** Tambahkan PHPDoc Bahasa Indonesia beserta *return type* PHP 8.1+ (`HasMany`, `BelongsTo`, `BelongsToMany`, `HasOne`, `MorphMany`, `MorphTo`) pada setiap method `public`.
- **Urutan Isi Class:**
  1. `use` Traits (`HasFactory`, `SoftDeletes`, `Notifiable`, dll.)
  2. Konfigurasi tabel/timestamps (`$table`, `$timestamps`, `const UPDATED_AT = null;`, `$primaryKey`, `$incrementing`, `$keyType`)
  3. `$fillable` (eksplisit, hindari `$guarded = []`)
  4. `$hidden` (untuk kolom sensitif seperti `password`, `remember_token`)
  5. `$casts` (gunakan casting PHP/Laravel & Backed Enum PHP 8.1+)
  6. `$appends` (jika ada accessor yang wajib ikut serialisasi JSON/array)
  7. Relasi Eloquent (`belongsTo`, `hasMany`, `hasOne`, `belongsToMany`, `morphTo`, `morphMany`)
  8. Query Scopes (`scopeActive`, `scopeForStore`, dll.)
  9. Accessor / Mutator / Helper Domain (`isAdmin()`, `syncTotalStock()`, `recalculateRating()`)

---

## 2. Konvensi Timestamps & Soft Deletes

Cocokkan konfigurasi timestamps dan `SoftDeletes` dengan `erd.dbml`:

| Pola | Tabel / Model Terkait | Konfigurasi Wajib di Model |
| :--- | :--- | :--- |
| **Timestamps Penuh** | `users`, `user_addresses`, `cities`, `categories`, `banners`, `platform_settings`, `couriers`, `shipping_rates`, `stores`, `products`, `product_images`, `product_variants`, `cart_items`, `vouchers`, `payments`, `orders`, `order_items`, `complaints`, `product_reviews`, `store_expenses`, `payout_requests`, `*_daily_summaries` | Default Laravel (`$timestamps = true`) |
| **Append-Only (`created_at` saja)** | `audit_logs`, `stock_movements`, `wishlists`, `order_status_histories`, `complaint_messages`, `wallet_transactions` | `public const UPDATED_AT = null;` |
| **Timestamp Kustom** | `voucher_usages` (`used_at`) | `public $timestamps = false;` + cast `'used_at' => 'datetime'` |
| **Soft Deletes (`deleted_at`)** | **`User`, `Category`, `Store`, `Product`, `Voucher`** | `use SoftDeletes;` |

---

## 3. Konvensi `$casts` & PHP 8.1+ Backed Enums

1. **Nilai Uang (`decimal(15,2)` / `decimal(12,2)`):** Selalu cast sebagai `'decimal:2'` (bukan `float`) agar presisi nominal Rupiah terjaga.
2. **Rating (`decimal(3,2)`):** Cast sebagai `'decimal:2'`.
3. **Boolean (`is_active`, `is_open`, `is_default`, `is_primary`, `has_variants`, `is_hidden`, `is_fallback`):** Selalu cast sebagai `'boolean'`.
4. **JSON Snapshot (`shipping_address_snapshot`, `bank_snapshot`, `old_values`, `new_values`):** Cast sebagai `'array'` agar mudah diakses sebagai array asosiatif PHP.
5. **Tanggal & Waktu:**
   - Kolom `date` (`expense_date`, `summary_date`) → `'date'`
   - Kolom `datetime` / `timestamp` (`email_verified_at`, `verified_at`, `start_at`, `end_at`, `payment_deadline`, `uploaded_at`, `paid_at`, `shipped_at`, `completed_at`, `resolved_at`, `replied_at`, `processed_at`, `read_at`) → `'datetime'`
6. **Enum (`app/Enums/`):** Gunakan **PHP 8.1+ String Backed Enum** sesuai daftar `Enum` di `erd.dbml` (contoh: `UserRole`, `StoreStatus`, `ProductStatus`, `PaymentStatus`, `OrderStatus`, `OrderRefundStatus`, `StockMovementType`, `ComplaintStatus`, `PayoutStatus`).

---

## 4. Konvensi Relasi Penting TokoKita

- **Relasi 1-to-1:**
  - `User::store()` → `hasOne(Store::class)`
  - `Order::complaint()` → `hasOne(Complaint::class)`
  - `OrderItem::review()` → `hasOne(ProductReview::class)`
- **Relasi Self-Referencing (Kategori 2 Level):**
  - `Category::parent()` → `belongsTo(self::class, 'parent_id')`
  - `Category::children()` → `hasMany(self::class, 'parent_id')`
- **Relasi Many-to-Many (1NF Pivot):**
  - `Product::categories()` → `belongsToMany(Category::class)->withPivot('is_primary')->withTimestamps('created_at', null)` *(atau gunakan `->withPivot(['is_primary', 'created_at'])`)*
  - `Category::products()` → `belongsToMany(Product::class)->withPivot('is_primary')`
  - `User::wishlists()` → `hasMany(Wishlist::class)` dan/atau `belongsToMany(Product::class, 'wishlists')->withPivot('created_at')`
- **Foreign Key Tidak Standar:**
  - `ShippingRate::originCity()` → `belongsTo(City::class, 'origin_zone')`
  - `ShippingRate::destinationCity()` → `belongsTo(City::class, 'destination_zone')`
  - `StockMovement::creator()` → `belongsTo(User::class, 'created_by')`
  - `Payment::verifier()` → `belongsTo(User::class, 'verified_by')`
  - `OrderStatusHistory::changer()` → `belongsTo(User::class, 'changed_by')`
  - `Complaint::resolver()` → `belongsTo(User::class, 'resolved_by')`
  - `ComplaintMessage::sender()` → `belongsTo(User::class, 'sender_id')`
  - `PayoutRequest::processor()` → `belongsTo(User::class, 'processed_by')`
- **Relasi Polimorfik:**
  - `AuditLog::auditable()` → `morphTo()`
  - `StockMovement::reference()` → `morphTo()`
  - `WalletTransaction::reference()` → `morphTo()`
- **Relasi Pelaporan Summary:**
  - `Store::dailySummaries()` → `hasMany(StoreDailySummary::class)`
  - `Product::dailySummaries()` → `hasMany(ProductDailySummary::class)`

---

## 5. Contoh Template Model TokoKita (`Order`)

```php
<?php

/**
 * Tujuan file: Model Eloquent untuk tabel orders yang merepresentasikan pesanan
 * terpisah per toko (split-order) beserta snapshot alamat, biaya, dan status pesanan.
 */

namespace App\Models;

use App\Enums\OrderRefundStatus;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_id',
        'user_id',
        'store_id',
        'voucher_id',
        'courier_id',
        'invoice_number',
        'shipping_address_snapshot',
        'courier_name',
        'shipping_cost',
        'subtotal',
        'discount_amount',
        'platform_fee',
        'total_amount',
        'buyer_note',
        'status',
        'refund_status',
        'cancel_reason',
        'tracking_number',
        'paid_at',
        'shipped_at',
        'completed_at',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'shipping_address_snapshot' => 'array',
        'shipping_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => OrderStatus::class,
        'refund_status' => OrderRefundStatus::class,
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Relasi ke transaksi pembayaran induk (parent payment).
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Relasi ke pengguna pembeli.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke toko UMKM pemilik pesanan.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke seluruh snapshot item pesanan.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke timeline riwayat perubahan status pesanan.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /**
     * Relasi 1-to-1 ke pengajuan komplain (jika ada).
     */
    public function complaint(): HasOne
    {
        return $this->hasOne(Complaint::class);
    }

    /**
     * Scope untuk memfilter pesanan yang sudah selesai.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::Completed);
    }
}
```

---

## 6. Checklist Verifikasi Model

- [ ] Nama class `PascalCase` singular sesuai tabel `snake_case` plural di `erd.dbml`.
- [ ] Header komentar & PHPDoc method `public` ditulis dalam Bahasa Indonesia.
- [ ] Seluruh kolom yang boleh diisi massal terdaftar di `$fillable`.
- [ ] Kolom uang dicast `'decimal:2'`, JSON `'array'`, boolean `'boolean'`, enum menggunakan Backed Enum PHP 8.1+.
- [ ] `SoftDeletes` hanya dipasang pada `User`, `Category`, `Store`, `Product`, dan `Voucher`.
- [ ] Tabel *append-only* mendefinisikan `public const UPDATED_AT = null;`.
- [ ] Semua foreign key tidak standar disebutkan secara eksplisit pada definisi relasi.
