# Penentuan Scope Aplikasi Skripsi: TokoKita

**Dokumen:** `docs/02-scope-aplikasi.md`  
**Referensi:** [`docs/01-deskripsi-sistem.md`](./01-deskripsi-sistem.md)  
**Target Durasi Pengerjaan:** 1 Semester Skripsi (± 16 Minggu Efektif, 1 Pengembang)  
**Stack Utama:** Laravel 10 (PHP 8.1+), MySQL 8.0, Blade + Tailwind CSS / Bootstrap 5, Chart.js, DomPDF, Laravel Excel  

---

## 1. Tujuan & Prinsip Penentuan Scope

Dokumen ini menetapkan batasan ruang lingkup (**In-Scope** dan **Out-of-Scope**) dari analisis kebutuhan pada [`01-deskripsi-sistem.md`](./01-deskripsi-sistem.md) agar aplikasi **TokoKita**:
1. **Realistis diselesaikan dalam 1 semester skripsi** secara paralel dengan penyusunan naskah skripsi (Bab 1–5) dan pengujian.
2. **Memiliki kompleksitas rekayasa perangkat lunak yang memadai** untuk standar tugas akhir/skripsi S1 (multi-role RBAC, transaksi atomik *split-order* multi-toko, manajemen varian & mutasi stok, alur *escrow wallet* & pencairan dana, penanganan komplain/retur, serta analitik keuangan).
3. **Menghasilkan minimal 10 jenis laporan komprehensif** (dirancang **12 jenis laporan**) dalam kombinasi format **Dashboard Interaktif**, **Grafik Visual (Chart.js)**, **Cetak/PDF**, dan **Excel (`.xlsx`)**.

---

## 2. Pemetaan Ruang Lingkup (In-Scope vs Out-of-Scope)

### 2.1. Fitur Masuk Lingkup (*In-Scope* — Wajib Diimplementasikan)

| No | Modul | Fitur yang Masuk Scope Skripsi | Alasan & Nilai Kompleksitas |
| :--- | :--- | :--- | :--- |
| 1 | **Autentikasi & RBAC** (`FR-01` s.d. `FR-05`) | Registrasi/Login (Laravel Breeze), 3 peran utama (`Buyer`, `Seller`, `Admin`) + `Guest`, middleware/policy isolasi data antar-toko, manajemen profil, dan multi-alamat pengiriman pembeli. | Dasar keamanan dan pemisahan hak akses multi-tenant. |
| 2 | **Manajemen Toko UMKM** (`FR-06` s.d. `FR-09`) | Pengajuan buka toko (data usaha, lokasi asal, rekening bank, unggah identitas), verifikasi Admin (`Pending` / `Aktif` / `Ditolak` / `Suspended`), mode Buka/Tutup toko, halaman profil publik toko. | Merepresentasikan alur *onboarding* dan moderasi UMKM oleh platform. |
| 3 | **Katalog, Varian & Inventaris Stok** (`FR-10` s.d. `FR-16`) | Kategori global 2 level (Induk & Subkategori), CRUD produk + multi-gambar (maks. 5), harga jual & **HPP/harga modal**, **varian produk 1 tingkat** (misal: Ukuran/Rasa dengan SKU, harga, HPP, dan stok per varian), **Stock Movement Log** (otomatis & *stock opname* manual), dan **Low Stock Alert**. | Menjamin perhitungan laba rugi akurat dan pelacakan stok yang auditabel. |
| 4 | **Etalase, Pencarian & Keranjang Multi-Toko** (`FR-17` s.d. `FR-21`) | Beranda, pencarian kata kunci, filter (kategori, rentang harga, kota toko, rating), pengurutan, keranjang belanja terkelompok per toko dengan validasi stok *real-time*, serta **Wishlist**. | Pengalaman inti e-commerce multi-vendor bagi pembeli umum. |
| 5 | **Checkout Atomik, Split-Order & Siklus Pesanan** (`FR-22` s.d. `FR-29`) | **Split-order otomatis per toko** dalam 1 checkout, kalkulasi ongkir per toko berbasis **tabel tarif zona/kota & berat internal**, pengamanan stok atomik (`DB::transaction` + `lockForUpdate`), siklus status lengkap (`Menunggu Pembayaran` → `Menunggu Verifikasi` → `Dibayar` → `Diproses` → `Dikirim` + input resi → `Selesai` / `Dibatalkan`), **auto-cancel & auto-restock** via Laravel Scheduler, serta **pengajuan komplain/retur sederhana** dengan mediasi Admin. | Bagian paling kompleks secara teknis (*concurrency*, *state machine*, dan *exception handling*). |
| 6 | **Pembayaran, Escrow Wallet & Pencairan Dana** (`FR-30` s.d. `FR-33`) | Dual metode bayar: **Transfer Bank Manual (upload bukti + verifikasi Admin)** dan **Midtrans Snap Sandbox (VA/QRIS + Webhook)**. Pencatatan **Store Wallet Ledger** (dana tertahan hingga pesanan `Selesai`, pemotongan komisi platform misal 2%–5%), pengajuan **Withdrawal/Payout** oleh UMKM, dan persetujuan transfer oleh Admin. | Memastikan alur uang aman untuk diuji baik secara online (Sandbox) maupun offline saat sidang. |
| 7 | **Voucher Toko, Ulasan & Notifikasi** (`FR-34`, `FR-36` s.d. `FR-38`) | **Voucher diskon per toko** (nominal/persen, minimal belanja, kuota, masa berlaku), **Rating & Ulasan terverifikasi** (khusus order `Selesai`) + balasan penjual, serta **In-App Notification** (database notification Laravel). | Melengkapi fitur pemasaran UMKM dan membangun kepercayaan pembeli. |
| 8 | **Operasional Toko & Biaya Operasional** (`FR-39` s.d. `FR-41`) | Dashboard *Action Center* harian toko, **modul pencatatan Pengeluaran Operasional Toko** (kategori biaya, tanggal, nominal, catatan), serta **Cetak Invoice PDF** dan **Label Pengiriman / Packing Slip PDF**. | Menghubungkan operasional fisik toko langsung dengan laporan laba bersih. |
| 9 | **Pelaporan & Analitik Bisnis** (`FR-42` s.d. `FR-49`) | **12 Jenis Laporan terstruktur** (9 untuk Pemilik Toko UMKM + 3 untuk Admin Platform) dalam format Dashboard, Grafik Chart.js, Cetak/PDF, dan Excel. | Menjawab kebutuhan utama pemantauan kinerja bisnis UMKM dan platform. |
| 10 | **Administrasi Platform & Audit Log** (`FR-50` s.d. `FR-53`) | Manajemen pengguna, manajemen banner beranda, pengaturan persentase komisi platform, moderasi/takedown produk, serta **Audit Log** aktivitas krusial. | Tata kelola platform yang terkendali dan mudah diaudit. |

### 2.2. Fitur di Luar Lingkup (*Out-of-Scope* — Tidak Dikerjakan di Skripsi Ini)

| Fitur yang Dikeluarkan | Alasan Dikeluarkan | Alternatif / Pengganti di Scope |
| :--- | :--- | :--- |
| **Aplikasi Mobile Native (Android/iOS)** | Fokus skripsi adalah aplikasi web Laravel 10; pengembangan mobile menggandakan waktu kerja. | Antarmuka web dibuat **responsif** (*mobile-friendly*) via Tailwind CSS / Bootstrap 5. |
| **Real-time Chat (WebSocket/Pusher)** | Menambah kompleksitas infrastruktur socket server dan moderasi chat yang tidak menjadi fokus utama. | Komunikasi terkait kendala pesanan ditangani melalui **fitur Komplain/Retur terstruktur** dan tombol tautan WhatsApp toko (opsional). |
| **Integrasi API Cek Resi / Live Tracking Kurir** | Membutuhkan langganan API berbayar untuk pelacakan detail di banyak ekspedisi. | Input **nama kurir & nomor resi manual** oleh penjual + timeline status internal sistem. |
| **Integrasi API RajaOngkir Wajib** | Risiko limitasi kuota/server API eksternal saat demo sidang. | Menggunakan **Master Tarif Ongkos Kirim Internal** berbasis Kota/Zona & Berat (gram). |
| **Voucher Subsidi Lintas Toko (`FR-35`) & Flash Sale** | Logika pembagian beban subsidi promo antara platform dan banyak toko terlalu kompleks untuk 1 semester. | Fokus pada **Voucher Diskon Mandiri per Toko**. |
| **Akuntansi Pajak Penuh (PPN/PPh) & Double-Entry Accounting** | Berada di luar ranah e-commerce UMKM umum dan membutuhkan aturan perpajakan khusus. | Menggunakan **Laporan Laba Rugi Sederhana** (Omzet − HPP − Komisi Platform − Biaya Operasional). |
| **Sistem Rekomendasi AI / Machine Learning** | Membutuhkan pipeline data science terpisah. | Rekomendasi berdasarkan query SQL (*produk terlaris*, *produk terbaru*, *rating tertinggi*). |
| **Multi-Bahasa & Multi-Mata Uang** | Target pengguna adalah UMKM dan pembeli di Indonesia. | Satu bahasa (Indonesia) dan satu mata uang (`IDR / Rp`). |

---

## 3. Spesifikasi 12 Jenis Laporan & Format Output

Untuk memenuhi kebutuhan pemantauan bisnis UMKM dan pengawasan platform secara mendalam, sistem wajib menyediakan **12 jenis laporan** (melebihi syarat minimal 10 laporan) yang tersebar pada modul **Pemilik Toko UMKM** dan **Admin Platform**, dengan dukungan 4 jenis penyajian: **Dashboard**, **Grafik**, **Cetak/PDF**, dan **Excel (`.xlsx`)**.

### 3.1. Matriks Rangkuman 12 Laporan

| Kode | Nama Laporan | Aktor | Dashboard | Grafik | Cetak / PDF | Excel (`.xlsx`) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| `RPT-01` | Laporan Ringkasan Eksekutif & KPI Bisnis Toko | Seller | ✅ | ✅ | ✅ | — |
| `RPT-02` | Laporan Penjualan Detail (*Sales Report*) | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-03` | Laporan Laba Rugi Sederhana & Keuangan Toko | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-04` | Laporan Performa Produk (*Best-Selling & Slow-Moving*) | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-05` | Laporan Posisi & Valuasi Inventaris Stok | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-06` | Laporan Riwayat Mutasi Stok (*Stock Movement*) | Seller | ✅ | — | ✅ | ✅ |
| `RPT-07` | Laporan Status Pesanan & Tingkat Pembatalan | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-08` | Laporan Pelanggan & Retensi Pembeli | Seller | ✅ | ✅ | ✅ | ✅ |
| `RPT-09` | Laporan Mutasi Saldo & Pencairan Dana Toko | Seller | ✅ | — | ✅ | ✅ |
| `RPT-10` | Laporan Pertumbuhan Platform & GMV | Admin | ✅ | ✅ | ✅ | ✅ |
| `RPT-11` | Laporan Performa & Peringkat Toko UMKM | Admin | ✅ | ✅ | ✅ | ✅ |
| `RPT-12` | Laporan Rekonsiliasi Pembayaran & Payout Platform | Admin | ✅ | ✅ | ✅ | ✅ |

> **Catatan Tambahan (Cetak Operasional):** Di luar 12 laporan analitik di atas, sistem juga menyediakan cetakan operasional harian berupa **Cetak Invoice Pesanan (PDF)** dan **Cetak Label Pengiriman / Packing Slip (PDF)**.

---

### 3.2. Rincian Isi & Visualisasi Setiap Laporan

#### A. Laporan untuk Pemilik Toko UMKM (`Seller`)

1. **`RPT-01` — Laporan Ringkasan Eksekutif & KPI Bisnis Toko**
   - **Metrik Utama:** Omzet Kotor (*Gross Sales*), Penjualan Bersih (*Net Sales*), Total Pesanan Selesai, Rata-rata Nilai Pesanan (*Average Order Value* / AOV), Total Produk Terjual, Saldo Wallet Tersedia, dan Persentase Pertumbuhan (*MoM/WoW*).
   - **Filter:** Periode cepat (Hari Ini, 7 Hari, 30 Hari, Bulan Ini, Tahun Ini, Rentang Kustom).
   - **Format:** KPI Cards di Dashboard + **Line/Area Chart** tren pendapatan harian/bulanan + Ekspor **PDF** ringkasan eksekutif.

2. **`RPT-02` — Laporan Penjualan Detail (*Sales Report*)**
   - **Metrik Utama:** Nomor Invoice, Tanggal Transaksi, Nama Pembeli, Jumlah Item, Subtotal Produk, Potongan Voucher Toko, Ongkos Kirim, Total Bayar, Metode Pembayaran, dan Status Pesanan.
   - **Filter:** Rentang tanggal, status pesanan, metode pembayaran.
   - **Format:** Tabel interaktif di Dashboard + **Bar Chart** perbandingan penjualan harian/mingguan + Ekspor **PDF** & **Excel**.

3. **`RPT-03` — Laporan Laba Rugi Sederhana & Keuangan Toko (*Profit & Loss*)**
   - **Metrik Utama:** Pendapatan Penjualan Terealisasi (`Selesai`), Total HPP (Harga Modal Produk Terjual), **Laba Kotor**, Total Potongan Biaya Layanan Platform (komisi), Rincian **Pengeluaran Operasional Toko** per kategori (kemasan, bahan baku, promosi, dll.), dan **Laba Bersih** beserta Margin Laba (%).
   - **Filter:** Bulan/Tahun atau Rentang Tanggal Kustom.
   - **Format:** Kartu & Tabel Laba Rugi di Dashboard + **Grouped Bar / Combo Chart** (Pemasukan vs Pengeluaran vs Laba Bersih per bulan) + Ekspor **PDF** (format laporan keuangan formal) & **Excel**.

4. **`RPT-04` — Laporan Performa Produk (*Best-Selling & Slow-Moving*)**
   - **Metrik Utama:** Peringkat produk/varian terlaris berdasarkan unit terjual dan omzet tertinggi, estimasi profit per produk, rata-rata rating ulasan, serta daftar produk *slow-moving* (produk aktif dengan penjualan terendah/nol pada periode terpilih).
   - **Filter:** Rentang tanggal, kategori produk, urutkan berdasarkan (Unit Terjual / Omzet / Rating).
   - **Format:** Tab *Top Selling* & *Slow Moving* di Dashboard + **Horizontal Bar Chart** (Top 10 Produk Terlaris) & **Pie Chart** (Kontribusi Omzet per Kategori) + Ekspor **PDF** & **Excel**.

5. **`RPT-05` — Laporan Posisi & Valuasi Inventaris Stok**
   - **Metrik Utama:** Kode SKU, Nama Produk & Varian, Kategori, Stok Tersedia Saat Ini, Batas Minimum Stok, Status Stok (*Aman*, *Menipis*, *Habis*), Harga Modal (HPP), Harga Jual, serta Total Nilai Valuasi Stok (`Stok × HPP` dan `Stok × Harga Jual`).
   - **Filter:** Kategori, status stok (*Semua / Menipis / Habis*).
   - **Format:** Tabel Inventaris dengan badge peringatan di Dashboard + **Doughnut Chart** proporsi status ketersediaan stok + Ekspor **PDF** & **Excel**.

6. **`RPT-06` — Laporan Riwayat Mutasi Stok (*Stock Movement Report*)**
   - **Metrik Utama:** Tanggal & Waktu, Produk/Varian, Jenis Mutasi (`Masuk / Restock`, `Keluar / Penjualan`, `Pengembalian / Batal`, `Penyesuaian / Opname`), Jumlah Perubahan (`+/-`), Stok Awal, Stok Akhir, Nomor Referensi/Invoice, dan Keterangan.
   - **Filter:** Rentang tanggal, produk tertentu, jenis mutasi.
   - **Format:** Tabel Log Audit Stok di Dashboard + Ekspor **PDF** & **Excel**.

7. **`RPT-07` — Laporan Status Pesanan & Tingkat Pembatalan**
   - **Metrik Utama:** Total pesanan masuk, distribusi per status (`Selesai`, `Dikirim`, `Diproses`, `Dibatalkan`, `Komplain/Retur`), persentase keberhasilan penyelesaian pesanan (*Fulfillment Rate*), persentase pembatalan (*Cancellation Rate*), serta rekap alasan pembatalan/komplain terbanyak.
   - **Filter:** Rentang tanggal, status pesanan.
   - **Format:** Summary Cards & Tabel di Dashboard + **Pie Chart** (Distribusi Status Pesanan) & **Bar Chart** (Alasan Pembatalan) + Ekspor **PDF** & **Excel**.

8. **`RPT-08` — Laporan Pelanggan & Retensi Pembeli**
   - **Metrik Utama:** Nama Pembeli, Kota Asal, Frekuensi Pesanan Selesai, Total Unit Dibeli, Total Nilai Belanja (*Total Spend*), Rata-rata Belanja, Tanggal Pembelian Terakhir, dan Kategori Pembeli (*Pembeli Baru* vs *Repeat Buyer*).
   - **Filter:** Rentang tanggal, tipe pelanggan (*Semua / Repeat Buyer*).
   - **Format:** Tabel Peringkat Pelanggan di Dashboard + **Doughnut Chart** rasio *New vs Repeat Buyer* + Ekspor **PDF** & **Excel**.

9. **`RPT-09` — Laporan Mutasi Saldo & Pencairan Dana Toko (*Wallet & Payout*)**
   - **Metrik Utama:** Saldo Tertahan (*Pending Escrow*), Saldo Tersedia (*Available Balance*), riwayat kredit saldo dari pesanan selesai, pemotongan komisi platform, serta daftar pengajuan pencairan dana (Tanggal Pengajuan, Nominal, Rekening Tujuan, Status, Tanggal Transfer, Bukti Transfer).
   - **Filter:** Rentang tanggal, jenis transaksi saldo (`Masuk / Pencairan`), status pencairan.
   - **Format:** Wallet Ledger & Tabel Riwayat di Dashboard + Ekspor **PDF** (Rekening Koran Toko / Bukti Pencairan) & **Excel**.

#### B. Laporan untuk Admin Platform (`Super Admin`)

10. **`RPT-10` — Laporan Pertumbuhan Platform & GMV**
    - **Metrik Utama:** Jumlah Pengguna Terdaftar Baru, Jumlah Toko UMKM Terdaftar & Aktif, Total Transaksi Sukses, Total **GMV (*Gross Merchandise Value*)**, dan Total Pendapatan Komisi Platform per bulan.
    - **Filter:** Rentang bulan/tahun.
    - **Format:** Dashboard Overview Admin + **Multi-Line Chart** (Tren GMV & Pertumbuhan Toko/Pembeli per Bulan) + Ekspor **PDF** & **Excel**.

11. **`RPT-11` — Laporan Performa & Peringkat Toko UMKM**
    - **Metrik Utama:** Nama Toko, Pemilik, Kota, Tanggal Bergabung, Jumlah Produk Aktif, Jumlah Pesanan Selesai, Total Omzet Toko, Total Komisi Platform yang Dihasilkan, Rata-rata Rating Toko, dan Jumlah Komplain/Batal.
    - **Filter:** Rentang tanggal, kategori utama usaha, status toko.
    - **Format:** Tabel Peringkat Toko di Dashboard Admin + **Horizontal Bar Chart** Top 10 Toko UMKM berdasarkan Omzet + Ekspor **PDF** & **Excel**.

12. **`RPT-12` — Laporan Rekonsiliasi Pembayaran & Payout Platform**
    - **Metrik Utama:** Total Dana Masuk dari Pembeli (dipisah antara *Transfer Manual* vs *Midtrans Gateway*), Total Dana Tertahan (*Escrow*), Total Komisi Platform, Total Dana Dicairkan ke Toko UMKM (*Payouts*), dan Daftar Transaksi Bermasalah/Refund.
    - **Filter:** Rentang tanggal, metode pembayaran, status verifikasi/payout.
    - **Format:** Tabel Rekonsiliasi di Dashboard Admin + **Stacked Bar Chart** (Dana Masuk vs Dana Dicairkan vs Komisi Platform per Bulan) + Ekspor **PDF** & **Excel**.

---

## 4. Rencana Kerja 1 Semester Skripsi (16 Minggu)

Pembagian jadwal berikut dirancang agar pengembangan aplikasi dan penyusunan laporan skripsi berjalan seimbang:

| Periode | Tahap / Sprint | Target Deliverable Utama |
| :--- | :--- | :--- |
| **Minggu 1–2** | **Analisis & Desain Sistem** | Finalisasi deskripsi & scope, perancangan ERD & skema MySQL (± 20–24 tabel), Use Case, Activity Diagram, dan wireframe UI utama. |
| **Minggu 3–4** | **Fondasi Laravel & Modul Toko** | Setup Laravel 10 + Breeze + Tailwind/Bootstrap, RBAC (`Buyer`, `Seller`, `Admin`), manajemen alamat, registrasi & verifikasi toko UMKM, master kategori & tarif ongkir internal. |
| **Minggu 5–6** | **Katalog, Varian & Inventaris** | CRUD produk, multi-upload gambar, varian produk, riwayat mutasi stok (*Stock Movement Log*), *stock opname*, *low stock alert*, etalase publik, pencarian & filter, serta halaman profil toko. |
| **Minggu 7–9** | **Transaksi Inti, Pembayaran & Operasional** | Keranjang multi-toko, checkout atomik (`DB::transaction` + `lockForUpdate`), *split-order*, Transfer Manual + Midtrans Sandbox + Webhook, siklus pesanan & input resi, auto-cancel scheduler, komplain/retur, cetak invoice/label PDF. |
| **Minggu 10–11** | **Wallet, Promosi & Biaya Operasional** | Escrow *Store Wallet Ledger*, komisi platform, pengajuan & proses *Payout*, voucher toko, rating & ulasan terverifikasi, notifikasi in-app, serta modul pengeluaran operasional toko. |
| **Minggu 12–13** | **Modul Pelaporan & Visualisasi (12 Laporan)** | Implementasi seluruh 12 laporan (`RPT-01` s.d. `RPT-12`), integrasi **Chart.js** pada dashboard Seller & Admin, serta generator ekspor **PDF (DomPDF)** dan **Excel (Maatwebsite)**. |
| **Minggu 14** | **Pengujian & Perbaikan Bug** | Pengujian fungsional (Laravel Feature Test untuk alur kritis: checkout atomik, stok, wallet, laporan), *seed data* realistis (dummy UMKM & transaksi multi-bulan), dan perbaikan bug UI/logika. |
| **Minggu 15–16** | **UAT, Dokumentasi & Persiapan Sidang** | *User Acceptance Testing* (UAT), penyempurnaan Bab 4 & Bab 5 skripsi (hasil implementasi & pengujian), serta latihan demo skenario *end-to-end* untuk sidang skripsi. |

---

## 5. Kriteria Kesiapan Sidang (*Definition of Done*)

Aplikasi dinyatakan siap untuk tahap evaluasi dan sidang skripsi apabila memenuhi kriteria berikut:
1. Seluruh fitur **In-Scope** berjalan lancar tanpa error *500* pada skenario normal maupun skenario batas (stok habis, voucher kadaluarsa, akses lintas-role ilegal).
2. Alur transaksi *end-to-end* dapat didemonstrasikan secara utuh (Pembeli checkout multi-toko → Pembayaran terverifikasi → Penjual proses & input resi → Pembeli konfirmasi selesai → Saldo masuk wallet toko → Pengajuan & persetujuan payout → Nilai otomatis tercermin pada laporan).
3. Seluruh **12 laporan** dapat diakses dengan filter rentang tanggal, menampilkan angka yang konsisten antar-tabel/grafik/ekspor, serta file hasil unduhan **PDF** dan **Excel** terbuka rapi tanpa cacat layout.
4. Tersedia **Database Seeder** berisi data simulasi yang representatif (minimal beberapa toko UMKM, puluhan produk bervarian, histori transaksi beberapa bulan, pengeluaran toko, dan ulasan) agar grafik dan seluruh laporan langsung terlihat hidup saat demonstrasi.
