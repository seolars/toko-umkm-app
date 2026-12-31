# Desain Basis Data & ERD: TokoKita

Direktori ini berisi perancangan basis data relasional **MySQL 8.0 / MariaDB 10.4+** untuk aplikasi **TokoKita (Laravel 10)** yang diturunkan langsung dari **30 Model Domain** pada [`docs/uml/class-diagram.puml`](../uml/class-diagram.puml) dan mengikuti konvensi penamaan pada [`.agent/rules/laravel-conventions.md`](../../.agent/rules/laravel-conventions.md).

- **Berkas ERD (DBML):** [`erd.dbml`](./erd.dbml)

---

## 1. Ringkasan Struktur Tabel (34 Tabel dalam 7 Kelompok)

Seluruh tabel utama menggunakan konvensi Laravel **`snake_case` jamak (*plural*)** (serta konvensi tabel pivot alfabetis **`category_product`**) dan nama kolom **`snake_case`**. *(3 tabel summary harian pelaporan dijelaskan secara rinci pada [`laporan-query.md`](./laporan-query.md).)*

### 1.1. Autentikasi, Pengguna, Notifikasi & Audit (5 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `users` | Data akun `buyer`, `seller`, dan `admin`. | `created_at`, `updated_at`, `deleted_at` |
| `password_reset_tokens` | Token pemulihan kata sandi standar Laravel 10. | `created_at` |
| `user_addresses` | Multi-alamat pengiriman pembeli (`is_default`). | `created_at`, `updated_at` |
| `notifications` | Notifikasi *in-app* polimorfik standar Laravel (UUID PK). | `created_at`, `updated_at` |
| `audit_logs` | Log aktivitas krusial platform (*append-only*) beserta JSON `old_values`/`new_values`. | `created_at` |

### 1.2. Master Data Wilayah, Kategori, Kurir & Pengaturan (6 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `cities` | Master kota/kabupaten dan kode zona pengiriman internal (`zone_code`). | `created_at`, `updated_at` |
| `categories` | Kategori produk global hierarki 2 level (`parent_id`). | `created_at`, `updated_at`, `deleted_at` |
| `banners` | Banner promosi pada halaman beranda platform. | `created_at`, `updated_at` |
| `platform_settings` | Pengaturan global (*key-value*): persentase komisi platform, minimal *payout*, dll. | `created_at`, `updated_at` |
| `couriers` | Master ekspedisi/kurir pengiriman yang tersedia. | `created_at`, `updated_at` |
| `shipping_rates` | Master tarif ongkir per kg berdasarkan rute kota asal-tujuan & kurir. | `created_at`, `updated_at` |

### 1.3. Toko UMKM, Katalog Produk, Varian & Inventaris Stok (6 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `stores` | Profil toko UMKM, status verifikasi (`pending`/`active`/`rejected`/`suspended`), rekening bank, dan `wallet_balance`. | `created_at`, `updated_at`, `deleted_at` |
| `products` | Katalog produk toko (SKU unik per toko, harga jual, **HPP/`cost_price`**, stok, ambang min. stok). | `created_at`, `updated_at`, `deleted_at` |
| `category_product` | Tabel pivot *Many-to-Many* (1NF) antara `categories` dan `products`, lengkap dengan `is_primary` untuk pengelompokan laporan kategori. | `created_at` |
| `product_images` | Galeri multi-foto produk (maksimal 5 foto, penanda `is_primary`). | `created_at`, `updated_at` |
| `product_variants` | Varian produk 1 tingkat (misal ukuran/rasa) dengan SKU, harga, HPP, dan stok independen. | `created_at`, `updated_at` |
| `stock_movements` | Log audit kronologis mutasi stok (*Restock*, *Opname*, *Penjualan*, *Auto-Restock*) untuk `RPT-06`. | `created_at` |

### 1.4. Keranjang, Wishlist & Promosi Voucher (4 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `cart_items` | Item keranjang belanja pembeli yang dikelompokkan per `store_id`. | `created_at`, `updated_at` |
| `wishlists` | Daftar produk favorit pembeli (unik per `user_id` & `product_id`). | `created_at` |
| `vouchers` | Voucher diskon mandiri milik toko (`percentage` / `fixed_amount`, kuota, periode). | `created_at`, `updated_at`, `deleted_at` |
| `voucher_usages` | Riwayat penggunaan voucher per pesanan & pembeli. | `used_at` |

### 1.5. Pembayaran, Split-Order & Siklus Pesanan (4 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `payments` | Transaksi pembayaran induk (*Parent Payment*) untuk 1 checkout (Manual Transfer / Midtrans Snap). | `created_at`, `updated_at` |
| `orders` | Pesanan terpisah per toko (*split-order*) beserta total, komisi platform, status, & nomor resi. | `created_at`, `updated_at` |
| `order_items` | Detail item pesanan dengan *snapshot* nama, SKU, harga jual, dan HPP saat transaksi terjadi. | `created_at`, `updated_at` |
| `order_status_histories` | Kronologi perubahan status pesanan (*order timeline*, *append-only*). | `created_at` |

### 1.6. Komplain/Retur, Ulasan, Pengeluaran & Keuangan Toko (6 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `complaints` | Pengajuan komplain/retur barang oleh pembeli beserta hasil mediasi Admin. | `created_at`, `updated_at` |
| `complaint_messages` | Riwayat pesan diskusi pada ruang penyelesaian komplain (*append-only*). | `created_at` |
| `product_reviews` | Rating (1–5) & ulasan terverifikasi per `order_item_id` beserta balasan penjual. | `created_at`, `updated_at` |
| `store_expenses` | Catatan pengeluaran operasional toko per kategori biaya untuk perhitungan laba bersih (`RPT-03`). | `created_at`, `updated_at` |
| `wallet_transactions` | Buku besar (*ledger*) arus dana masuk/keluar *Store Wallet* untuk `RPT-09`. | `created_at` |
| `payout_requests` | Pengajuan pencairan dana (*withdrawal*) toko UMKM dan bukti transfer dari Admin. | `created_at`, `updated_at` |

### 1.7. Tabel Summary Pelaporan & Analitik (3 Tabel)
| Tabel | Tujuan | Timestamps & Soft Delete |
| :--- | :--- | :--- |
| `store_daily_summaries` | Agregasi harian KPI, omzet, HPP, biaya operasional, laba rugi, dan pelanggan per toko (`RPT-01`, `RPT-02`, `RPT-03`, `RPT-07`, `RPT-08`, `RPT-11`). | `created_at`, `updated_at` |
| `product_daily_summaries` | Agregasi harian unit terjual, omzet, HPP, dan profit per produk/varian (`RPT-04`). | `created_at`, `updated_at` |
| `platform_daily_summaries` | Agregasi harian pertumbuhan buyer/toko, GMV, komisi, pembayaran, payout, dan refund (`RPT-10`, `RPT-12`). | `created_at`, `updated_at` |

---

## 2. Penjelasan Relasi Antar Tabel

### 2.1. Relasi One-to-One (`1 : 1` / `1 : 0..1`)
- **`users` — `stores` (`stores.user_id` UNIQUE):** Satu pengguna maksimal memiliki satu toko UMKM (`0..1`).
- **`orders` — `complaints` (`complaints.order_id` UNIQUE):** Satu pesanan toko maksimal memiliki satu pengajuan komplain aktif/historis.
- **`order_items` — `product_reviews` (`product_reviews.order_item_id` UNIQUE):** Menegakkan aturan bisnis *1 ulasan terverifikasi per item pesanan* ketika pesanan berstatus `completed`.

### 2.2. Relasi One-to-Many (`1 : N`) Utama
- **Pengguna & Alamat:** `users` → `user_addresses` (`ON DELETE CASCADE`), `users` → `payments` / `orders` / `product_reviews` / `complaints` (`ON DELETE RESTRICT` agar riwayat transaksi tetap terjaga).
- **Master Wilayah & Pengiriman:**
  - `cities` → `user_addresses` (kota tujuan) dan `cities` → `stores` (kota asal).
  - `cities` → `shipping_rates` melalui dua FK terpisah: `origin_zone` dan `destination_zone`.
  - `couriers` → `shipping_rates` (`ON DELETE CASCADE`) dan `couriers` → `orders` (`ON DELETE SET NULL`, dengan `courier_name` sebagai *snapshot* teks).
- **Hierarki Kategori (*Self-Referencing*):** `categories.parent_id` merujuk ke `categories.id` untuk mendukung kategori induk dan subkategori (2 tingkat).
- **Toko & Katalog:**
  - `stores` → `products`, `vouchers`, `store_expenses`, `wallet_transactions`, `payout_requests`, `stock_movements`.
  - `products` → `product_images` (`CASCADE`), `product_variants` (`CASCADE`), `stock_movements` (`RESTRICT`), `product_reviews` (`RESTRICT`).
- **Checkout Multi-Toko (*Split-Order*):**
  - Satu `payments` (*Parent Payment*) membawahi `1..N` baris pada `orders` (`orders.payment_id`).
  - Satu `orders` memiliki `1..N` baris `order_items` (`CASCADE`) dan `1..N` baris `order_status_histories` (`CASCADE`).
  - `vouchers` terhubung ke `orders` (`SET NULL`) dan dicatat pemakaiannya di `voucher_usages` (`voucher_id`, `user_id`, `order_id`).
- **Komplain & Diskusi:** `complaints` memiliki banyak `complaint_messages` (`CASCADE`), dengan `sender_id` merujuk ke `users.id`.

### 2.3. Relasi Many-to-Many (`N : M`)
- **`categories` — `products` (melalui pivot `category_product`):** Satu produk dapat dikaitkan dengan satu atau beberapa kategori/subkategori secara atomik sesuai aturan Normalisasi Bentuk Pertama (**1NF**) tanpa menyimpan daftar ID dalam kolom JSON (`category_ids`). Kombinasi `(category_id, product_id)` dijaga unik oleh indeks `uq_category_product`, dengan kolom `is_primary` untuk menentukan kategori utama saat agregasi laporan (`RPT-04`). Penghapusan kategori atau produk secara fisik akan meneruskan `ON DELETE CASCADE` pada baris pivot.
- **`users` — `products` (melalui `wishlists`):** Satu pengguna dapat menyimpan banyak produk favorit, dan satu produk dapat disukai oleh banyak pengguna. Kombinasi `(user_id, product_id)` dijaga unik oleh indeks `uq_wishlists_user_product`, dengan `ON DELETE CASCADE` saat pengguna atau produk dihapus secara fisik.

### 2.4. Relasi Polimorfik (Tanpa Foreign Key Fisik)
Tabel berikut menggunakan konvensi polimorfik Laravel (`*_type` + `*_id`) dengan indeks komposit agar dapat merujuk ke lebih dari satu model secara fleksibel:
1. **`notifications` (`notifiable_type`, `notifiable_id`):** Merujuk ke `App\Models\User`.
2. **`audit_logs` (`auditable_type`, `auditable_id`):** Merujuk ke `Store`, `Product`, `ProductReview`, `Payment`, `PayoutRequest`, `Complaint`, `User`, atau `PlatformSetting`.
3. **`stock_movements` (`reference_type`, `reference_id`):** Merujuk ke `App\Models\Order` jika mutasi dipicu oleh transaksi pesanan, atau `NULL` jika penyesuaian stok manual (*Restock*/*Opname*).
4. **`wallet_transactions` (`reference_type`, `reference_id`):** Merujuk ke `App\Models\Order` (`order_earning`) atau `App\Models\PayoutRequest` (`payout_hold`/`payout_completed`/`payout_refund`).

---

## 3. Strategi Integritas Data, Timestamps & Performa Laporan

1. **Perlindungan Data Historis (*Soft Deletes* & *Snapshot*):**
   - `users`, `categories`, `stores`, `products`, dan `vouchers` menggunakan **`deleted_at` (*SoftDeletes*)** serta `ON DELETE RESTRICT` pada tabel transaksi (`orders`, `order_items`, `stock_movements`, `product_reviews`).
   - `order_items` menyimpan *snapshot* `product_name`, `variant_name`, `sku`, `weight_grams`, `sell_price`, dan `cost_price` (HPP), sementara `orders` menyimpan `shipping_address_snapshot` dan `courier_name`, serta `payout_requests` menyimpan `bank_snapshot`. Dengan demikian, perubahan harga, HPP, atau rekening toko di masa depan tidak merusak akurasi invoice maupun laporan keuangan historis (`RPT-02`, `RPT-03`).
2. **Strategi *Timestamps*:**
   - Tabel master & transaksional yang dapat diperbarui memiliki `created_at` dan `updated_at`.
   - Tabel *ledger*/log yang bersifat *append-only* (`audit_logs`, `stock_movements`, `order_status_histories`, `complaint_messages`, `wallet_transactions`, `wishlists`, `password_reset_tokens`) hanya menyimpan `created_at` (dan `voucher_usages` menyimpan `used_at`).
3. **Indeks MySQL untuk 12 Laporan (`RPT-01` s.d. `RPT-12`):**
   - Indeks komposit seperti `orders(store_id, status, created_at)`, `orders(status, completed_at)`, `stock_movements(store_id, created_at)`, `store_expenses(store_id, expense_date, category)`, dan `wallet_transactions(store_id, created_at)` dirancang agar kueri agregasi dashboard, grafik Chart.js, serta ekspor PDF/Excel tetap cepat saat volume transaksi membesar.

---

## 4. Cara Melihat Visualisasi ERD

1. Buka [dbdiagram.io](https://dbdiagram.io/d).
2. Salin seluruh isi berkas [`erd.dbml`](./erd.dbml) dan tempelkan ke editor DBML di sisi kiri.
3. Diagram relasi antar **34 tabel** beserta **7 kelompok warna (`TableGroup`)** akan otomatis dirender secara interaktif dan dapat diekspor ke gambar PNG/SVG/PDF maupun skrip SQL DDL.
