# Dokumentasi Diagram UML: TokoKita

Direktori ini berisi seluruh pemodelan UML dalam format **PlantUML (`.puml`)** untuk aplikasi web e-commerce UMKM **TokoKita** (Laravel 10 & MySQL), yang diturunkan dari [`docs/01-deskripsi-sistem.md`](../01-deskripsi-sistem.md) dan [`docs/02-scope-aplikasi.md`](../02-scope-aplikasi.md).

---

## 1. Use Case Diagram Utama

| File Diagram | Deskripsi | Aktor Terlibat |
| :--- | :--- | :--- |
| [`use-case.puml`](./use-case.puml) | Pemetaan menyeluruh **57 Use Case (`UC-01` s.d. `UC-57`)** dalam 7 paket modul beserta relasi `<<include>>` dan `<<extend>>`. | `Guest`, `Buyer`, `Seller`, `Admin`, `Midtrans Sandbox`, `Laravel Scheduler` |

---

## 2. Daftar Activity Diagram (`UC-01` s.d. `UC-57`)

Setiap Activity Diagram dirancang menggunakan **swimlane** (pemisahan tanggung jawab antara Aktor, Sistem Laravel/MySQL, dan layanan eksternal/otomatis), **decision node** untuk percabangan logika & validasi, serta **titik awal (`start`) dan akhir (`stop`)**.

### Modul 1: Autentikasi & Manajemen Akun (`UC-01` s.d. `UC-05`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-01` | [`activity-uc01-registrasi-akun.puml`](./activity-uc01-registrasi-akun.puml) | Guest, Sistem | Pendaftaran akun Pembeli atau Pemilik UMKM dengan validasi email unik, rate limiting, hashing password, dan pengalihan awal sesuai peran. |
| `UC-02` | [`activity-uc02-login-logout-reset-password.puml`](./activity-uc02-login-logout-reset-password.puml) | Pengguna, Sistem | Proses autentikasi multi-role (Buyer/Seller/Admin) dengan throttle brute-force, fitur Remember Me, token reset password, dan logout. |
| `UC-03` | [`activity-uc03-kelola-profil-ubah-password.puml`](./activity-uc03-kelola-profil-ubah-password.puml) | Pengguna, Sistem | Pembaruan data profil, penggantian foto avatar tervalidasi MIME/ukuran, serta perubahan kata sandi dengan verifikasi password lama. |
| `UC-04` | [`activity-uc04-kelola-multi-alamat-pengiriman.puml`](./activity-uc04-kelola-multi-alamat-pengiriman.puml) | Buyer, Sistem | Pengelolaan daftar alamat pengiriman (tambah, ubah, hapus) dan penetapan satu alamat utama secara transaksional. |
| `UC-05` | [`activity-uc05-lihat-notifikasi-in-app.puml`](./activity-uc05-lihat-notifikasi-in-app.puml) | Pengguna, Sistem | Penampilan notifikasi dalam aplikasi (*database notifications*), penandaan sudah dibaca (*single/all*), dan navigasi ke detail terkait. |

### Modul 2: Etalase Publik, Pencarian & Keranjang (`UC-06` s.d. `UC-10`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-06` | [`activity-uc06-jelajahi-beranda-kategori.puml`](./activity-uc06-jelajahi-beranda-kategori.puml) | Pengunjung, Sistem | Pemuatan banner aktif, kategori 2 level, produk terlaris/terbaru, dan rekomendasi toko UMKM menggunakan *eager loading*. |
| `UC-07` | [`activity-uc07-cari-filter-urutkan-produk.puml`](./activity-uc07-cari-filter-urutkan-produk.puml) | Pengunjung, Sistem | Pencarian kata kunci serta penyaringan dinamis berdasarkan kategori, rentang harga, kota toko, rating minimal, dan pengurutan paginasi. |
| `UC-08` | [`activity-uc08-lihat-detail-produk-ulasan-toko.puml`](./activity-uc08-lihat-detail-produk-ulasan-toko.puml) | Pengunjung, Sistem | Penampilan detail produk, pemilihan varian 1 tingkat, daftar ulasan terverifikasi, serta penjelajahan halaman profil publik toko UMKM. |
| `UC-09` | [`activity-uc09-kelola-keranjang-multi-toko.puml`](./activity-uc09-kelola-keranjang-multi-toko.puml) | Buyer, Sistem | Penambahan item ke keranjang dengan pencegahan beli produk toko sendiri, pengelompokan item per toko, ubah kuantitas, dan validasi stok. |
| `UC-10` | [`activity-uc10-kelola-wishlist-produk.puml`](./activity-uc10-kelola-wishlist-produk.puml) | Buyer, Sistem | Penyimpanan dan penghapusan produk favorit (*toggle wishlist*) serta pengelolaan halaman daftar wishlist pembeli. |

### Modul 3: Checkout, Pembayaran & Siklus Pesanan (`UC-11` s.d. `UC-23`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-11` | [`activity-uc11-checkout-pesanan-multi-toko.puml`](./activity-uc11-checkout-pesanan-multi-toko.puml) | Buyer, Sistem | Orkestrasi checkout dari keranjang multi-toko: validasi item, pemilihan alamat & kurir per toko, penerapan voucher, dan pemanggilan *split-order*. |
| `UC-12` | [`activity-uc12-hitung-ongkir-internal.puml`](./activity-uc12-hitung-ongkir-internal.puml) | Buyer, Sistem | Kalkulasi ongkos kirim per toko berdasarkan kota/zona asal-tujuan dan pembulatan berat paket (gram → kg) dari master tarif internal. |
| `UC-13` | [`activity-uc13-split-order-kunci-stok-atomik.puml`](./activity-uc13-split-order-kunci-stok-atomik.puml) | Sistem | Proses atomik `DB::transaction` + `lockForUpdate()` untuk membuat 1 *Parent Payment*, memecah `orders` per toko, menyimpan *snapshot* item, dan memotong stok. |
| `UC-14` | [`activity-uc14-gunakan-kode-voucher-toko.puml`](./activity-uc14-gunakan-kode-voucher-toko.puml) | Buyer, Sistem | Validasi kode voucher milik toko (masa aktif, kuota, min. belanja) dan kalkulasi potongan nominal atau persentase bermaksimal diskon. |
| `UC-15` | [`activity-uc15-lakukan-pembayaran-pesanan.puml`](./activity-uc15-lakukan-pembayaran-pesanan.puml) | Buyer, Sistem | Penampilan ringkasan tagihan dan *countdown* batas waktu bayar serta percabangan menuju Transfer Bank Manual atau Midtrans Snap. |
| `UC-16` | [`activity-uc16-upload-bukti-transfer-manual.puml`](./activity-uc16-upload-bukti-transfer-manual.puml) | Buyer, Sistem | Pengisian info rekening pengirim dan unggah file bukti transfer tervalidasi yang mengubah status pesanan menjadi `waiting_verification`. |
| `UC-17` | [`activity-uc17-bayar-midtrans-snap-webhook.puml`](./activity-uc17-bayar-midtrans-snap-webhook.puml) | Buyer, Sistem, Midtrans | Pembuatan Snap Token, pembayaran di popup Midtrans Sandbox, verifikasi `signature_key` SHA-512 pada webhook, serta pelunasan/pembatalan otomatis. |
| `UC-18` | [`activity-uc18-lacak-status-pesanan.puml`](./activity-uc18-lacak-status-pesanan.puml) | Buyer, Sistem | Pemantauan daftar pesanan per tab status serta timeline kronologis riwayat status dan nomor resi pengiriman. |
| `UC-19` | [`activity-uc19-konfirmasi-pesanan-diterima.puml`](./activity-uc19-konfirmasi-pesanan-diterima.puml) | Buyer, Sistem | Konfirmasi penerimaan barang oleh pembeli yang menyelesaikan pesanan, memotong komisi platform, dan mengkreditkan dana bersih ke *Store Wallet*. |
| `UC-20` | [`activity-uc20-batalkan-pesanan.puml`](./activity-uc20-batalkan-pesanan.puml) | Buyer, Sistem | Pembatalan pesanan sebelum dikirim disertai pengembalian stok otomatis (*auto-restock*) dan penandaan *pending refund* jika sudah dibayar. |
| `UC-21` | [`activity-uc21-ajukan-komplain-retur-barang.puml`](./activity-uc21-ajukan-komplain-retur-barang.puml) | Buyer, Sistem | Pengajuan komplain/retur barang beserta foto bukti yang menahan dana escrow (`disputed`) hingga tanggapan penjual/mediasi admin. |
| `UC-22` | [`activity-uc22-beri-rating-ulasan-terverifikasi.puml`](./activity-uc22-beri-rating-ulasan-terverifikasi.puml) | Buyer, Sistem | Pemberian rating 1–5 bintang, komentar, dan foto khusus untuk item pada pesanan berstatus `completed` serta pembaruan rata-rata rating produk & toko. |
| `UC-23` | [`activity-uc23-auto-cancel-pesanan-auto-restock.puml`](./activity-uc23-auto-cancel-pesanan-auto-restock.puml) | Scheduler, Sistem | Tugas terjadwal berkala Laravel untuk membatalkan pembayaran yang melewati `payment_deadline`, mengembalikan stok, dan memulihkan kuota voucher. |

### Modul 4: Manajemen Toko UMKM, Katalog & Inventaris (`UC-24` s.d. `UC-28`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-24` | [`activity-uc24-ajukan-buka-toko-umkm.puml`](./activity-uc24-ajukan-buka-toko-umkm.puml) | Seller, Sistem | Pengajuan pembukaan toko baru dengan data usaha, kota asal pengiriman, rekening pencairan, dan dokumen verifikasi untuk ditinjau Admin. |
| `UC-25` | [`activity-uc25-kelola-profil-rekening-status-toko.puml`](./activity-uc25-kelola-profil-rekening-status-toko.puml) | Seller, Sistem | Pengelolaan profil toko, saklar Buka/Tutup sementara (mode libur), dan pembaruan rekening bank dengan konfirmasi password. |
| `UC-26` | [`activity-uc26-kelola-produk-foto-varian.puml`](./activity-uc26-kelola-produk-foto-varian.puml) | Seller, Sistem | CRUD produk (harga jual, HPP, berat), multi-foto maks. 5 gambar, varian 1 tingkat, status tayang/draft, serta *soft delete* aman histori. |
| `UC-27` | [`activity-uc27-catat-mutasi-stok.puml`](./activity-uc27-catat-mutasi-stok.puml) | Seller/Sistem, Sistem | Pencatatan terpusat mutasi stok (*Restock*, *Stock Opname*, *Penjualan*, *Batal*) menggunakan `lockForUpdate()` dan pencegahan stok negatif. |
| `UC-28` | [`activity-uc28-pantau-peringatan-stok-menipis.puml`](./activity-uc28-pantau-peringatan-stok-menipis.puml) | Sistem, Seller | Deteksi dan tampilan *Low Stock Alert* untuk produk/varian di bawah batas minimum beserta alur tindak lanjut *restock* cepat. |

### Modul 5: Operasional Toko, Promosi & Wallet (`UC-29` s.d. `UC-35`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-29` | [`activity-uc29-proses-pesanan-input-resi.puml`](./activity-uc29-proses-pesanan-input-resi.puml) | Seller, Sistem | Pemrosesan pesanan masuk (Terima/Tolak dengan auto-restock & refund) dan perubahan status ke Dikirim disertai input kurir & nomor resi. |
| `UC-30` | [`activity-uc30-cetak-invoice-packing-slip-pdf.puml`](./activity-uc30-cetak-invoice-packing-slip-pdf.puml) | Seller, Sistem | Verifikasi kepemilikan pesanan dan pembuatan dokumen cetak Invoice serta Label Pengiriman / *Packing Slip* PDF via DomPDF. |
| `UC-31` | [`activity-uc31-tanggapi-komplain-retur-pembeli.puml`](./activity-uc31-tanggapi-komplain-retur-pembeli.puml) | Seller, Sistem | Peninjauan bukti komplain oleh pemilik toko dengan opsi menyetujui solusi pembeli atau mengeskalasi untuk mediasi Admin. |
| `UC-32` | [`activity-uc32-kelola-voucher-diskon-toko.puml`](./activity-uc32-kelola-voucher-diskon-toko.puml) | Seller, Sistem | Pembuatan, pengubahan, aktivasi/penonaktifan, dan penghapusan aman voucher diskon mandiri milik toko. |
| `UC-33` | [`activity-uc33-balas-ulasan-produk.puml`](./activity-uc33-balas-ulasan-produk.puml) | Seller, Sistem | Peninjauan ulasan pelanggan dan pengiriman balasan resmi pemilik toko beserta notifikasi ke pembeli. |
| `UC-34` | [`activity-uc34-catat-pengeluaran-operasional-toko.puml`](./activity-uc34-catat-pengeluaran-operasional-toko.puml) | Seller, Sistem | Pencatatan biaya operasional toko (kemasan, bahan baku, iklan, listrik, dll.) sebagai komponen pengurang pada laporan laba bersih. |
| `UC-35` | [`activity-uc35-pantau-wallet-ajukan-payout.puml`](./activity-uc35-pantau-wallet-ajukan-payout.puml) | Seller, Sistem | Pemantauan saldo tertahan (*escrow*) vs saldo tersedia (*wallet ledger*) serta pengajuan pencairan dana (*payout*) dengan penguncian saldo. |

### Modul 6: Pelaporan Bisnis Toko UMKM — `RPT-01` s.d. `RPT-09` (`UC-36` s.d. `UC-45`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-36` | [`activity-uc36-lihat-rpt01-ringkasan-eksekutif-kpi.puml`](./activity-uc36-lihat-rpt01-ringkasan-eksekutif-kpi.puml) | Seller, Sistem | Penyajian `RPT-01`: KPI Cards (Omzet, Net Sales, AOV, Pertumbuhan) dan grafik Line/Area Chart tren pendapatan pada Dashboard Toko. |
| `UC-37` | [`activity-uc37-lihat-rpt02-laporan-penjualan-detail.puml`](./activity-uc37-lihat-rpt02-laporan-penjualan-detail.puml) | Seller, Sistem | Penyajian `RPT-02`: Filter transaksi penjualan per invoice, agregat subtotal/diskon/ongkir, Bar Chart harian, dan tabel terpaginasi. |
| `UC-38` | [`activity-uc38-lihat-rpt03-laporan-laba-rugi-sederhana.puml`](./activity-uc38-lihat-rpt03-laporan-laba-rugi-sederhana.puml) | Seller, Sistem | Penyajian `RPT-03`: Kalkulasi Laba Kotor (Omzet − HPP) dan Laba Bersih (dikurangi komisi platform & pengeluaran operasional) + Combo Chart. |
| `UC-39` | [`activity-uc39-lihat-rpt04-laporan-performa-produk.puml`](./activity-uc39-lihat-rpt04-laporan-performa-produk.puml) | Seller, Sistem | Penyajian `RPT-04`: Peringkat *Best-Selling* & daftar produk *Slow-Moving* dilengkapi Horizontal Bar Chart & Pie Chart kontribusi kategori. |
| `UC-40` | [`activity-uc40-lihat-rpt05-laporan-posisi-valuasi-stok.puml`](./activity-uc40-lihat-rpt05-laporan-posisi-valuasi-stok.puml) | Seller, Sistem | Penyajian `RPT-05`: Posisi stok terkini, status ketersediaan (*Aman/Menipis/Habis*), nilai aset modal/jual stok, dan Doughnut Chart. |
| `UC-41` | [`activity-uc41-lihat-rpt06-laporan-riwayat-mutasi-stok.puml`](./activity-uc41-lihat-rpt06-laporan-riwayat-mutasi-stok.puml) | Seller, Sistem | Penyajian `RPT-06`: Log audit kronologis pergerakan barang masuk, keluar, retur/batal, dan *stock opname* berdasarkan filter periode & produk. |
| `UC-42` | [`activity-uc42-lihat-rpt07-laporan-status-pesanan-pembatalan.puml`](./activity-uc42-lihat-rpt07-laporan-status-pesanan-pembatalan.puml) | Seller, Sistem | Penyajian `RPT-07`: Evaluasi *Fulfillment Rate*, *Cancellation Rate*, rata-rata waktu proses, Pie Chart status, dan Bar Chart alasan batal. |
| `UC-43` | [`activity-uc43-lihat-rpt08-laporan-pelanggan-retensi.puml`](./activity-uc43-lihat-rpt08-laporan-pelanggan-retensi.puml) | Seller, Sistem | Penyajian `RPT-08`: Peringkat pelanggan loyal (*Total Spend*, frekuensi order) dan Doughnut Chart rasio *New vs Repeat Buyer*. |
| `UC-44` | [`activity-uc44-lihat-rpt09-laporan-mutasi-saldo-payout.puml`](./activity-uc44-lihat-rpt09-laporan-mutasi-saldo-payout.puml) | Seller, Sistem | Penyajian `RPT-09`: Rekening koran arus dana masuk dari pesanan selesai, potongan komisi, dan riwayat pencairan dana (*payout*). |
| `UC-45` | [`activity-uc45-ekspor-laporan-toko-pdf-excel.puml`](./activity-uc45-ekspor-laporan-toko-pdf-excel.puml) | Seller, Sistem | Generasi unduhan laporan `RPT-01` s.d. `RPT-09` ke format **PDF (DomPDF)** ber-kop toko dan **Excel (`.xlsx` via Laravel Excel)**. |

### Modul 7: Administrasi Platform & Pelaporan Admin — `RPT-10` s.d. `RPT-12` (`UC-46` s.d. `UC-57`)

| Kode | File Diagram | Swimlane | Penjelasan Alur |
| :--- | :--- | :--- | :--- |
| `UC-46` | [`activity-uc46-verifikasi-moderasi-toko-umkm.puml`](./activity-uc46-verifikasi-moderasi-toko-umkm.puml) | Admin, Sistem | Tinjauan pengajuan toko baru (`Approve` / `Reject`) serta penangguhan/pengaktifan kembali toko bermasalah disertai pencatatan *audit log*. |
| `UC-47` | [`activity-uc47-kelola-kategori-kurir-komisi-platform.puml`](./activity-uc47-kelola-kategori-kurir-komisi-platform.puml) | Admin, Sistem | Pengelolaan kategori global 2 level, master kurir & tarif ongkir per zona, serta persentase biaya layanan/komisi platform. |
| `UC-48` | [`activity-uc48-kelola-banner-promosi-pengguna.puml`](./activity-uc48-kelola-banner-promosi-pengguna.puml) | Admin, Sistem | Pengelolaan banner promosi beranda serta pemantauan dan pengaktifan/penonaktifan akun pengguna platform. |
| `UC-49` | [`activity-uc49-moderasi-produk-ulasan-bermasalah.puml`](./activity-uc49-moderasi-produk-ulasan-bermasalah.puml) | Admin, Sistem | Moderasi konten dengan menonaktifkan (*take down*) produk atau menyembunyikan ulasan yang melanggar ketentuan disertai hitung ulang rating. |
| `UC-50` | [`activity-uc50-verifikasi-bukti-transfer-manual.puml`](./activity-uc50-verifikasi-bukti-transfer-manual.puml) | Admin, Sistem | Pemeriksaan bukti transfer manual oleh Admin (`Setujui` → status order menjadi `paid` & notifikasi ke toko, atau `Tolak` dengan alasan). |
| `UC-51` | [`activity-uc51-proses-setujui-payout-toko.puml`](./activity-uc51-proses-setujui-payout-toko.puml) | Admin, Sistem | Pemrosesan pencairan dana UMKM: persetujuan disertai upload bukti transfer bank atau penolakan dengan pengembalian saldo ke *wallet* toko. |
| `UC-52` | [`activity-uc52-mediasi-sengketa-komplain-refund.puml`](./activity-uc52-mediasi-sengketa-komplain-refund.puml) | Admin, Sistem | Penyelesaian sengketa komplain antara Pembeli dan Seller (keputusan *Refund ke Pembeli* atau *Lanjutkan Selesai* untuk kredit saldo toko). |
| `UC-53` | [`activity-uc53-lihat-audit-log-aktivitas.puml`](./activity-uc53-lihat-audit-log-aktivitas.puml) | Admin, Sistem | Penelusuran riwayat aktivitas krusial sistem beserta inspeksi *snapshot* `old_values` vs `new_values`. |
| `UC-54` | [`activity-uc54-lihat-rpt10-laporan-pertumbuhan-gmv.puml`](./activity-uc54-lihat-rpt10-laporan-pertumbuhan-gmv.puml) | Admin, Sistem | Penyajian `RPT-10`: Agregasi pertumbuhan pengguna, toko UMKM aktif, GMV, dan pendapatan komisi platform per bulan beserta Multi-Line Chart. |
| `UC-55` | [`activity-uc55-lihat-rpt11-laporan-performa-toko-umkm.puml`](./activity-uc55-lihat-rpt11-laporan-performa-toko-umkm.puml) | Admin, Sistem | Penyajian `RPT-11`: Peringkat toko UMKM terbaik berdasarkan omzet, komisi, rating, dan rasio komplain + Horizontal Bar Chart Top 10. |
| `UC-56` | [`activity-uc56-lihat-rpt12-laporan-rekonsiliasi-pembayaran-payout.puml`](./activity-uc56-lihat-rpt12-laporan-rekonsiliasi-pembayaran-payout.puml) | Admin, Sistem | Penyajian `RPT-12`: Rekonsiliasi dana masuk (Manual vs Midtrans), dana tertahan escrow, komisi, dan payout toko + Stacked Bar Chart. |
| `UC-57` | [`activity-uc57-ekspor-laporan-admin-pdf-excel.puml`](./activity-uc57-ekspor-laporan-admin-pdf-excel.puml) | Admin, Sistem | Generasi unduhan laporan agregat platform (`RPT-10` s.d. `RPT-12`) ke format **PDF (DomPDF)** dan **Excel (`.xlsx`)**. |

---

## 3. Daftar Sequence Diagram (`UC-01` s.d. `UC-57`)

Setiap Sequence Diagram diturunkan langsung 1-ke-1 dari Activity Diagram terkait dengan pemetaan teknis arsitektur **Laravel 10 (MVC + Service Layer + MySQL)**:
- **Swimlane Aktor** (`Guest`, `Buyer`, `Seller`, `Admin`, `Midtrans`, `Laravel Scheduler`) dipetakan ke lifeline **`actor`**.
- **Antarmuka / Tampilan & Generator Dokumen** dipetakan ke lifeline **`boundary`** (Blade View, Snap JS, DomPDF, Laravel Excel).
- **Logika Aplikasi, Validasi & Layanan** dipetakan ke lifeline **`control`** (`Controller`, `FormRequest`/`Policy`, `Service`, `Artisan Command`, `Storage`).
- **Model Domain & Persistensi** dipetakan ke lifeline **`entity`** (Eloquent Models) dan **`database`** (`MySQL`, termasuk `DB::transaction` dan `lockForUpdate()`).
- **Setiap Decision Node** pada Activity Diagram dipetakan secara eksplisit menjadi blok **`alt ... else ... end`** (serta `opt` untuk cabang opsional dan `loop` untuk perulangan).

### Modul 1: Autentikasi & Manajemen Akun (`UC-01` s.d. `UC-05`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-01` | [`sequence-uc01-registrasi-akun.puml`](./sequence-uc01-registrasi-akun.puml) | `RegisterView`, `RegisteredUserController`, `RegisterRequest`, `User`, `MySQL` | Validasi email & rate limit, hashing password, pembuatan session & token verifikasi, serta redirect sesuai peran. |
| `UC-02` | [`sequence-uc02-login-logout-reset-password.puml`](./sequence-uc02-login-logout-reset-password.puml) | `AuthView`, `AuthenticatedSessionController`, `RateLimiter`, `User`, `MySQL` | Blok `alt` untuk Login (dengan throttle & redirect per role), Reset Password (token email), dan Logout. |
| `UC-03` | [`sequence-uc03-kelola-profil-ubah-password.puml`](./sequence-uc03-kelola-profil-ubah-password.puml) | `ProfileView`, `Profile/PasswordController`, `User`, `Storage`, `MySQL` | Pembaruan profil & upload avatar teracak serta verifikasi password lama sebelum mengubah password. |
| `UC-04` | [`sequence-uc04-kelola-multi-alamat-pengiriman.puml`](./sequence-uc04-kelola-multi-alamat-pengiriman.puml) | `AddressView`, `UserAddressController`, `UserAddressPolicy`, `UserAddress`, `MySQL` | CRUD alamat pengiriman dan transaksi atomik penggantian status `is_default` alamat utama. |
| `UC-05` | [`sequence-uc05-lihat-notifikasi-in-app.puml`](./sequence-uc05-lihat-notifikasi-in-app.puml) | `NotificationView`, `NotificationController`, `DatabaseNotification`, `MySQL` | Pengambilan daftar notifikasi terpaginasi dan pembaruan `read_at` satuan maupun massal. |

### Modul 2: Etalase Publik, Pencarian & Keranjang (`UC-06` s.d. `UC-10`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-06` | [`sequence-uc06-jelajahi-beranda-kategori.puml`](./sequence-uc06-jelajahi-beranda-kategori.puml) | `HomeView`, `HomeController`, `Banner/Category`, `Product/Store`, `MySQL` | Pemuatan beranda menggunakan *eager loading* serta navigasi ke banner promo atau filter kategori 2 level. |
| `UC-07` | [`sequence-uc07-cari-filter-urutkan-produk.puml`](./sequence-uc07-cari-filter-urutkan-produk.puml) | `CatalogView`, `CatalogController`, `Product`, `MySQL` | Pembangunan query dinamis filter kata kunci, kategori, harga, kota, rating, dan paginasi katalog. |
| `UC-08` | [`sequence-uc08-lihat-detail-produk-ulasan-toko.puml`](./sequence-uc08-lihat-detail-produk-ulasan-toko.puml) | `ProductDetailView`, `Product/StorePublicController`, `Product`, `Store`, `MySQL` | Pemuatan galeri, varian, ulasan terverifikasi, serta transisi menuju etalase profil publik toko UMKM. |
| `UC-09` | [`sequence-uc09-kelola-keranjang-multi-toko.puml`](./sequence-uc09-kelola-keranjang-multi-toko.puml) | `CartView`, `CartController`, `Product/Variant`, `CartItem`, `MySQL` | Validasi larangan beli produk toko sendiri, cek stok & status buka toko, serta pengelompokan item per toko. |
| `UC-10` | [`sequence-uc10-kelola-wishlist-produk.puml`](./sequence-uc10-kelola-wishlist-produk.puml) | `WishlistView`, `WishlistController`, `Wishlist`, `MySQL` | Toggle simpan/hapus favorit secara dinamis dan pemuatan daftar produk wishlist pembeli. |

### Modul 3: Checkout, Pembayaran & Siklus Pesanan (`UC-11` s.d. `UC-23`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-11` | [`sequence-uc11-checkout-pesanan-multi-toko.puml`](./sequence-uc11-checkout-pesanan-multi-toko.puml) | `CheckoutView`, `CheckoutController`, `Shipping/CheckoutService`, `CartItem`, `MySQL` | Validasi item keranjang, kalkulasi ongkir per toko, eksekusi *split-order*, dan penghapusan item keranjang. |
| `UC-12` | [`sequence-uc12-hitung-ongkir-internal.puml`](./sequence-uc12-hitung-ongkir-internal.puml) | `CheckoutView`, `ShippingController`, `ShippingService`, `ShippingRate`, `MySQL` | Pembulatan berat gram ke kg serta lookup tarif rute spesifik dengan fallback zona/nasional kurir. |
| `UC-13` | [`sequence-uc13-split-order-kunci-stok-atomik.puml`](./sequence-uc13-split-order-kunci-stok-atomik.puml) | `CheckoutController`, `CheckoutService`, `Stock/VoucherService`, `Payment/Order`, `MySQL` | Transaksi atomik `lockForUpdate()`, pembuatan 1 Parent Payment, loop pemecahan order per toko, & *snapshot* item. |
| `UC-14` | [`sequence-uc14-gunakan-kode-voucher-toko.puml`](./sequence-uc14-gunakan-kode-voucher-toko.puml) | `CheckoutView`, `CheckoutVoucherController`, `VoucherService`, `Voucher`, `MySQL` | Validasi kode, periode, kuota, batas per user, minimal belanja, serta kalkulasi potongan persen/nominal. |
| `UC-15` | [`sequence-uc15-lakukan-pembayaran-pesanan.puml`](./sequence-uc15-lakukan-pembayaran-pesanan.puml) | `PaymentView`, `PaymentController`, `PaymentPolicy`, `Payment`, `MySQL` | Pengecekan batas waktu bayar & status `unpaid` sebelum mengarahkan ke Transfer Manual atau Midtrans Snap. |
| `UC-16` | [`sequence-uc16-upload-bukti-transfer-manual.puml`](./sequence-uc16-upload-bukti-transfer-manual.puml) | `PaymentView`, `PaymentProofController`, `Storage`, `Payment/Order`, `MySQL` | Validasi MIME/ukuran bukti bayar, penyimpanan file teracak, pembaruan `waiting_verification`, & notifikasi Admin. |
| `UC-17` | [`sequence-uc17-bayar-midtrans-snap-webhook.puml`](./sequence-uc17-bayar-midtrans-snap-webhook.puml) | `SnapJS`, `MidtransController`, `MidtransService`, `Midtrans`, `Payment/Order`, `MySQL` | Request Snap Token, callback webhook terverifikasi SHA-512, pelunasan otomatis atau auto-restock jika kadaluarsa. |
| `UC-18` | [`sequence-uc18-lacak-status-pesanan.puml`](./sequence-uc18-lacak-status-pesanan.puml) | `BuyerOrderView`, `BuyerOrderController`, `OrderPolicy`, `Order`, `MySQL` | Pemantauan pesanan per tab status dan penampilan kronologi `order_status_histories` beserta nomor resi. |
| `UC-19` | [`sequence-uc19-konfirmasi-pesanan-diterima.puml`](./sequence-uc19-konfirmasi-pesanan-diterima.puml) | `BuyerOrderView`, `BuyerOrderController`, `WalletService`, `Order/Store`, `MySQL` | Penyelesaian pesanan `shipped`, pemotongan komisi platform, dan pengkreditan saldo bersih ke *Store Wallet*. |
| `UC-20` | [`sequence-uc20-batalkan-pesanan.puml`](./sequence-uc20-batalkan-pesanan.puml) | `BuyerOrderView`, `BuyerOrderController`, `StockService`, `Order`, `MySQL` | Pembatalan `pending_payment` atau `paid/processing` (dengan penandaan `pending_refund`) + *auto-restock*. |
| `UC-21` | [`sequence-uc21-ajukan-komplain-retur-barang.puml`](./sequence-uc21-ajukan-komplain-retur-barang.puml) | `ComplaintView`, `BuyerComplaintController`, `Storage`, `Complaint/Order`, `MySQL` | Unggah foto bukti komplain dan perubahan status order menjadi `disputed` untuk menahan dana escrow. |
| `UC-22` | [`sequence-uc22-beri-rating-ulasan-terverifikasi.puml`](./sequence-uc22-beri-rating-ulasan-terverifikasi.puml) | `ReviewModal`, `ProductReviewController`, `Storage`, `ProductReview`, `MySQL` | Verifikasi order `completed` & belum diulas, simpan ulasan/foto, dan hitung ulang rata-rata rating produk & toko. |
| `UC-23` | [`sequence-uc23-auto-cancel-pesanan-auto-restock.puml`](./sequence-uc23-auto-cancel-pesanan-auto-restock.puml) | `LaravelScheduler`, `ExpireUnpaidOrders`, `StockService`, `Payment/Order`, `MySQL` | Eksekusi cron command per 15 menit untuk membatalkan payment kadaluarsa, mengembalikan stok, & memulihkan kuota voucher. |

### Modul 4: Manajemen Toko UMKM, Katalog & Inventaris (`UC-24` s.d. `UC-28`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-24` | [`sequence-uc24-ajukan-buka-toko-umkm.puml`](./sequence-uc24-ajukan-buka-toko-umkm.puml) | `StoreOnboardingView`, `SellerStoreController`, `Storage`, `Store`, `MySQL` | Pengecekan kepemilikan toko, validasi slug & berkas, pembuatan record toko `pending`, dan notifikasi Admin. |
| `UC-25` | [`sequence-uc25-kelola-profil-rekening-status-toko.puml`](./sequence-uc25-kelola-profil-rekening-status-toko.puml) | `StoreSettingsView`, `SellerSettingController`, `StorePolicy`, `Store`, `MySQL` | Pengubahan profil/jam operasional, toggle `is_open` toko, dan pembaruan rekening dengan konfirmasi password & audit log. |
| `UC-26` | [`sequence-uc26-kelola-produk-foto-varian.puml`](./sequence-uc26-kelola-produk-foto-varian.puml) | `SellerProductView`, `SellerProductController`, `StockService`, `Product/Variant`, `MySQL` | Transaksi CRUD produk, multi-foto, varian 1 tingkat, toggle status tayang, dan *soft delete* aman histori. |
| `UC-27` | [`sequence-uc27-catat-mutasi-stok.puml`](./sequence-uc27-catat-mutasi-stok.puml) | `StockView`, `SellerStockController`, `StockService`, `StockMovement`, `MySQL` | Penguncian baris `lockForUpdate()`, pencegahan stok negatif, pencatatan mutasi, & pemicu *low stock alert*. |
| `UC-28` | [`sequence-uc28-pantau-peringatan-stok-menipis.puml`](./sequence-uc28-pantau-peringatan-stok-menipis.puml) | `SellerDashboardView`, `SellerDashboardController`, `StockService`, `Product`, `MySQL` | Query item di bawah `min_stock_threshold` dan alur *quick restock* langsung dari dashboard. |

### Modul 5: Operasional Toko, Promosi & Wallet (`UC-29` s.d. `UC-35`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-29` | [`sequence-uc29-proses-pesanan-input-resi.puml`](./sequence-uc29-proses-pesanan-input-resi.puml) | `SellerOrderView`, `SellerOrderController`, `OrderPolicy`, `StockService`, `Order`, `MySQL` | Penerimaan/penolakan pesanan baru (plus auto-restock) dan pengiriman pesanan dengan validasi nomor resi. |
| `UC-30` | [`sequence-uc30-cetak-invoice-packing-slip-pdf.puml`](./sequence-uc30-cetak-invoice-packing-slip-pdf.puml) | `SellerOrderView`, `SellerPrintController`, `StorePolicy`, `DomPDF`, `MySQL` | Validasi kepemilikan batch order dan render template Blade Invoice / *Packing Slip* melalui DomPDF. |
| `UC-31` | [`sequence-uc31-tanggapi-komplain-retur-pembeli.puml`](./sequence-uc31-tanggapi-komplain-retur-pembeli.puml) | `SellerComplaintView`, `SellerComplaintController`, `ComplaintPolicy`, `Complaint`, `MySQL` | Tanggapan penjual dengan opsi menyetujui solusi pembeli atau mengeskalasi sengketa ke Admin Platform. |
| `UC-32` | [`sequence-uc32-kelola-voucher-diskon-toko.puml`](./sequence-uc32-kelola-voucher-diskon-toko.puml) | `SellerVoucherView`, `SellerVoucherController`, `VoucherPolicy`, `Voucher`, `MySQL` | CRUD voucher toko, toggle keaktifan, dan penghapusan aman (*soft delete* bila sudah pernah digunakan). |
| `UC-33` | [`sequence-uc33-balas-ulasan-produk.puml`](./sequence-uc33-balas-ulasan-produk.puml) | `SellerReviewView`, `SellerReviewController`, `ProductReviewPolicy`, `ProductReview`, `MySQL` | Validasi otorisasi ulasan produk toko, penyimpanan balasan penjual, dan pengiriman notifikasi ke pembeli. |
| `UC-34` | [`sequence-uc34-catat-pengeluaran-operasional-toko.puml`](./sequence-uc34-catat-pengeluaran-operasional-toko.puml) | `SellerExpenseView`, `SellerExpenseController`, `StoreExpensePolicy`, `StoreExpense`, `MySQL` | Pencatatan & penghapusan biaya operasional toko beserta unggah nota untuk laporan laba rugi (`RPT-03`). |
| `UC-35` | [`sequence-uc35-pantau-wallet-ajukan-payout.puml`](./sequence-uc35-pantau-wallet-ajukan-payout.puml) | `SellerWalletView`, `SellerWalletController`, `WalletService`, `PayoutRequest`, `MySQL` | Kalkulasi saldo escrow vs tersedia serta pengajuan payout atomik dengan `lockForUpdate()` agar bebas *double-withdraw*. |

### Modul 6: Pelaporan Bisnis Toko UMKM — `RPT-01` s.d. `RPT-09` (`UC-36` s.d. `UC-45`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-36` | [`sequence-uc36-lihat-rpt01-ringkasan-eksekutif-kpi.puml`](./sequence-uc36-lihat-rpt01-ringkasan-eksekutif-kpi.puml) | `SellerReportView`, `SellerReportController`, `ReportService`, `Order`, `MySQL` | Agregasi KPI periode vs periode pembanding beserta penyusunan dataset Line/Area Chart Chart.js. |
| `UC-37` | [`sequence-uc37-lihat-rpt02-laporan-penjualan-detail.puml`](./sequence-uc37-lihat-rpt02-laporan-penjualan-detail.puml) | `SalesReportView`, `SellerReportController`, `ReportService`, `Order/Payment`, `MySQL` | Validasi rentang tanggal, query paginasi penjualan, agregat total, dan dataset Bar Chart. |
| `UC-38` | [`sequence-uc38-lihat-rpt03-laporan-laba-rugi-sederhana.puml`](./sequence-uc38-lihat-rpt03-laporan-laba-rugi-sederhana.puml) | `ProfitLossView`, `SellerReportController`, `ReportService`, `Order/StoreExpense`, `MySQL` | Perhitungan Omzet, HPP, Laba Kotor, Komisi Platform, Pengeluaran Operasional, Laba Bersih, & Combo Chart. |
| `UC-39` | [`sequence-uc39-lihat-rpt04-laporan-performa-produk.puml`](./sequence-uc39-lihat-rpt04-laporan-performa-produk.puml) | `ProductPerfView`, `SellerReportController`, `ReportService`, `Product/OrderItem`, `MySQL` | Agregasi *Top Selling*, deteksi *Slow-Moving*, kontribusi kategori, dan dataset Horizontal Bar + Pie Chart. |
| `UC-40` | [`sequence-uc40-lihat-rpt05-laporan-posisi-valuasi-stok.puml`](./sequence-uc40-lihat-rpt05-laporan-posisi-valuasi-stok.puml) | `InventoryReportView`, `SellerReportController`, `ReportService`, `Product/Variant`, `MySQL` | Klasifikasi status stok (*Aman/Menipis/Habis*), perhitungan valuasi modal & jual, serta Doughnut Chart. |
| `UC-41` | [`sequence-uc41-lihat-rpt06-laporan-riwayat-mutasi-stok.puml`](./sequence-uc41-lihat-rpt06-laporan-riwayat-mutasi-stok.puml) | `StockMovementView`, `SellerReportController`, `ReportService`, `StockMovement`, `MySQL` | Query log kronologis mutasi stok berdasarkan filter tanggal/produk/jenis beserta rekap masuk-keluar. |
| `UC-42` | [`sequence-uc42-lihat-rpt07-laporan-status-pesanan-pembatalan.puml`](./sequence-uc42-lihat-rpt07-laporan-status-pesanan-pembatalan.puml) | `OrderStatusReportView`, `SellerReportController`, `ReportService`, `Order`, `MySQL` | Kalkulasi *Fulfillment Rate*, *Cancellation Rate*, waktu proses rata-rata, serta Pie & Bar Chart. |
| `UC-43` | [`sequence-uc43-lihat-rpt08-laporan-pelanggan-retensi.puml`](./sequence-uc43-lihat-rpt08-laporan-pelanggan-retensi.puml) | `CustomerReportView`, `SellerReportController`, `ReportService`, `Order/User`, `MySQL` | Segmentasi *New vs Repeat Buyer*, peringkat pelanggan loyal berdasarkan *Total Spend*, dan Doughnut Chart. |
| `UC-44` | [`sequence-uc44-lihat-rpt09-laporan-mutasi-saldo-payout.puml`](./sequence-uc44-lihat-rpt09-laporan-mutasi-saldo-payout.puml) | `WalletReportView`, `SellerReportController`, `ReportService`, `Wallet/Payout`, `MySQL` | Penyusunan rekening koran arus saldo toko, potongan komisi, dan riwayat status pencairan dana. |
| `UC-45` | [`sequence-uc45-ekspor-laporan-toko-pdf-excel.puml`](./sequence-uc45-ekspor-laporan-toko-pdf-excel.puml) | `SellerReportView`, `SellerReportExportController`, `ReportService`, `DomPDF/Excel`, `MySQL` | Pemakaian ulang `ReportService` untuk menjamin konsistensi angka saat mengekspor ke PDF atau `.xlsx`. |

### Modul 7: Administrasi Platform & Pelaporan Admin — `RPT-10` s.d. `RPT-12` (`UC-46` s.d. `UC-57`)

| Kode | File Diagram | Lifeline MVC Utama | Penjelasan Interaksi |
| :--- | :--- | :--- | :--- |
| `UC-46` | [`sequence-uc46-verifikasi-moderasi-toko-umkm.puml`](./sequence-uc46-verifikasi-moderasi-toko-umkm.puml) | `AdminStoreView`, `AdminStoreController`, `AuditLogService`, `Store/User`, `MySQL` | Alur `Approve`/`Reject` toko baru serta `Suspend`/`Activate` toko disertai audit log & notifikasi. |
| `UC-47` | [`sequence-uc47-kelola-kategori-kurir-komisi-platform.puml`](./sequence-uc47-kelola-kategori-kurir-komisi-platform.puml) | `AdminMasterView`, `AdminMasterControllers`, `Cache/AuditLogService`, `Category/Setting`, `MySQL` | Pengelolaan kategori 2 level (plus invalidasi cache), master tarif kurir, dan persentase komisi platform. |
| `UC-48` | [`sequence-uc48-kelola-banner-promosi-pengguna.puml`](./sequence-uc48-kelola-banner-promosi-pengguna.puml) | `AdminBanner/UserView`, `AdminBanner/UserController`, `Storage/AuditLog`, `Banner/User`, `MySQL` | Manajemen banner beranda dan aktivasi/nonaktivasi akun pengguna dengan proteksi diri Admin. |
| `UC-49` | [`sequence-uc49-moderasi-produk-ulasan-bermasalah.puml`](./sequence-uc49-moderasi-produk-ulasan-bermasalah.puml) | `AdminModerationView`, `AdminModerationController`, `AuditLogService`, `Product/Review`, `MySQL` | *Take down* produk bermasalah serta penyembunyian ulasan disertai hitung ulang rata-rata rating. |
| `UC-50` | [`sequence-uc50-verifikasi-bukti-transfer-manual.puml`](./sequence-uc50-verifikasi-bukti-transfer-manual.puml) | `AdminPaymentView`, `AdminPaymentVerificationController`, `AuditLogService`, `Payment/Order`, `MySQL` | Persetujuan/penolakan bukti transfer manual, pembaruan status pesanan, audit log, dan notifikasi ke toko/pembeli. |
| `UC-51` | [`sequence-uc51-proses-setujui-payout-toko.puml`](./sequence-uc51-proses-setujui-payout-toko.puml) | `AdminPayoutView`, `AdminPayoutController`, `WalletService`, `Storage/AuditLog`, `PayoutRequest/Store`, `MySQL` | Upload bukti transfer payout disetujui atau penolakan dengan pengembalian saldo `lockForUpdate()` melalui `WalletService` ke *wallet* toko. |
| `UC-52` | [`sequence-uc52-mediasi-sengketa-komplain-refund.puml`](./sequence-uc52-mediasi-sengketa-komplain-refund.puml) | `AdminDisputeView`, `AdminComplaintController`, `WalletService/AuditLog`, `Complaint/Order`, `MySQL` | Keputusan final sengketa: *Refund ke Pembeli* atau *Menangkan Penjual* (otomatis kredit saldo ke *wallet* toko). |
| `UC-53` | [`sequence-uc53-lihat-audit-log-aktivitas.puml`](./sequence-uc53-lihat-audit-log-aktivitas.puml) | `AuditLogView`, `AdminAuditLogController`, `AuditLog`, `MySQL` | Penelusuran log aktivitas krusial terpaginasi dan inspeksi *snapshot* perubahan `old_values` vs `new_values`. |
| `UC-54` | [`sequence-uc54-lihat-rpt10-laporan-pertumbuhan-gmv.puml`](./sequence-uc54-lihat-rpt10-laporan-pertumbuhan-gmv.puml) | `AdminGrowthReportView`, `AdminReportController`, `AdminReportService`, `User/Store/Order`, `MySQL` | Agregasi GMV, komisi platform, dan pertumbuhan UMKM/pembeli bulanan ke dalam KPI & Multi-Line Chart. |
| `UC-55` | [`sequence-uc55-lihat-rpt11-laporan-performa-toko-umkm.puml`](./sequence-uc55-lihat-rpt11-laporan-performa-toko-umkm.puml) | `AdminMerchantReportView`, `AdminReportController`, `AdminReportService`, `Store/Order`, `MySQL` | Pemeringkatan seluruh toko UMKM berdasarkan omzet, komisi, rating, dan komplain + Horizontal Bar Chart Top 10. |
| `UC-56` | [`sequence-uc56-lihat-rpt12-laporan-rekonsiliasi-pembayaran-payout.puml`](./sequence-uc56-lihat-rpt12-laporan-rekonsiliasi-pembayaran-payout.puml) | `AdminFinanceReportView`, `AdminReportController`, `AdminReportService`, `Payment/Payout`, `MySQL` | Rekonsiliasi dana masuk (Manual vs Midtrans), dana escrow, komisi, payout, dan Stacked Bar Chart bulanan. |
| `UC-57` | [`sequence-uc57-ekspor-laporan-admin-pdf-excel.puml`](./sequence-uc57-ekspor-laporan-admin-pdf-excel.puml) | `AdminReportView`, `AdminReportExportController`, `AdminReportService`, `DomPDF/Excel`, `MySQL` | Generasi unduhan laporan platform (`RPT-10` s.d. `RPT-12`) ke format PDF berlogo platform dan Excel (`.xlsx`). |

---

## 4. Class Diagram Lengkap

| File Diagram | Cakupan Paket & Kelas | Deskripsi |
| :--- | :--- | :--- |
| [`class-diagram.puml`](./class-diagram.puml) | **30 Model Domain** (`App\Models`), **9 Service Layer** (`App\Services`), **10 Policy** (`App\Policies`), **49 Controller** (`Auth & Account`, `Public & Buyer`, `Seller`, `Admin`), serta **4 Console/Exports/Notifications** (`ExpireUnpaidOrders`, `StoreReportExport`, `AdminReportExport`, `TokoKitaNotification`) — total **102 kelas**. | Sintesis arsitektur berorientasi objek Laravel 10 (MVC + Service Layer + MySQL) yang diturunkan dari seluruh Use Case, 57 Activity Diagram, dan 57 Sequence Diagram, lengkap dengan atribut, tipe data, method, visibilitas, serta relasi komposisi, agregasi, asosiasi, multiplisitas, dan dependensi antar-lapisan. |

---

## 5. Cara Pratinjau & Render Diagram

Seluruh berkas `.puml` menggunakan sintaks **PlantUML standar** (Use Case Diagram, Activity Diagram Beta, Sequence Diagram, dan Class Diagram). Untuk merender menjadi gambar PNG/SVG:
- **VS Code:** Pasang ekstensi *PlantUML* (`jebbs.plantuml`), buka file `.puml`, lalu tekan `Alt + D` untuk pratinjau langsung atau ekspor ke PNG/SVG.
- **PlantUML CLI (jika Java & PlantUML terpasang):**
  ```bash
  java -jar plantuml.jar -tpng docs/uml/*.puml
  ```
- **Online:** Salin isi berkas `.puml` ke [PlantUML Web Server](https://www.plantuml.com/plantuml).
