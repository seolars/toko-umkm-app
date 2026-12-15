# Analisis Kebutuhan Sistem: TokoKita

**Dokumen:** `docs/01-deskripsi-sistem.md`  
**Nama Aplikasi:** TokoKita  
**Platform / Stack:** Web Application — Laravel 10 (PHP 8.1+) & MySQL  
**Jenis Sistem:** Platform E-Commerce Multi-Toko (Multi-Vendor) untuk UMKM  

---

## 1. Ringkasan Eksekutif & Tujuan Sistem

**TokoKita** adalah aplikasi web e-commerce berbasis multi-toko (*multi-vendor marketplace*) yang dirancang khusus untuk memberdayakan pelaku Usaha Mikro, Kecil, dan Menengah (UMKM). Melalui satu platform terpusat, pemilik usaha kecil dapat membuka toko online secara mandiri, mengelola katalog produk dan inventaris, memproses pesanan pelanggan, mengelola operasional harian toko, menerima pembayaran dari pembeli umum, serta memperoleh berbagai laporan analitik untuk memantau kinerja dan kesehatan bisnisnya.

### Tujuan Utama Sistem
1. **Mempermudah Digitalisasi UMKM:** Memberikan sarana toko online siap pakai bagi pelaku UMKM tanpa perlu membangun website sendiri dari nol.
2. **Sentralisasi Operasional Toko:** Mengintegrasikan manajemen produk, pengendalian stok, pemrosesan pesanan, pencatatan pengeluaran operasional, dan transaksi pembayaran dalam satu dashboard.
3. **Pengalaman Belanja Terpadu bagi Pembeli:** Memungkinkan pembeli umum mencari produk dari berbagai UMKM, bertransaksi dengan aman, melacak status pengiriman, dan memberikan ulasan produk.
4. **Dukungan Pengambilan Keputusan Berbasis Data:** Menyediakan laporan penjualan, keuangan (laba/rugi sederhana), inventaris, dan performa produk yang dapat diekspor (PDF/Excel) oleh pemilik toko maupun pengelola platform.

---

## 2. Latar Belakang & Permasalahan yang Diselesaikan

Pelaku UMKM sering menghadapi kendala berikut dalam menjalankan penjualan secara konvensional maupun melalui media sosial:
- **Pencatatan Manual & Rawan Kesalahan:** Pencatatan stok, pesanan, dan pembayaran masih dilakukan secara terpisah (buku catatan/spreadsheet/chat), sehingga sering terjadi selisih stok atau pesanan terlewat.
- **Kesulitan Memantau Kinerja Bisnis:** Pemilik toko tidak memiliki ringkasan otomatis mengenai omzet harian/bulanan, produk paling laris, margin keuntungan, maupun produk dengan stok menipis.
- **Proses Transaksi & Pengiriman Tidak Terstruktur:** Pembeli harus bertanya harga, ongkos kirim, dan mengonfirmasi transfer secara manual lewat pesan teks tanpa pelacakan status pesanan yang jelas.
- **Kurangnya Kepercayaan Pembeli:** Belum adanya sistem verifikasi toko, riwayat transaksi yang terdokumentasi, dan sistem ulasan terverifikasi.

TokoKita hadir untuk menyelesaikan permasalahan tersebut melalui otomatisasi alur e-commerce *end-to-end* yang ringan, terstruktur, dan disesuaikan dengan kebutuhan operasional UMKM di Indonesia.

---

## 3. Pemangku Kepentingan & Peran Pengguna (*User Roles*)

Sistem menggunakan mekanisme kontrol akses berbasis peran (*Role-Based Access Control* / RBAC) dengan empat aktor utama:

| Peran | Deskripsi Singkat | Hak Akses Utama |
| :--- | :--- | :--- |
| **Pengunjung Tamu (*Guest*)** | Pengguna yang belum login. | Menjelajahi beranda, mencari dan memfilter produk, melihat halaman profil toko, melihat detail produk dan ulasan. |
| **Pembeli Umum (*Buyer*)** | Pengguna terdaftar yang melakukan transaksi pembelian. | Mengelola profil & multi-alamat pengiriman, keranjang belanja, *wishlist*, checkout pesanan, pembayaran, pelacakan status, konfirmasi penerimaan barang, pengajuan komplain/retur, dan penulisan ulasan. |
| **Pemilik Toko (*Seller* / UMKM)** | Pelaku usaha kecil yang membuka dan mengelola toko di TokoKita. | Mendaftarkan & mengatur profil toko, mengelola kategori etalase/produk/varian/stok, mengelola voucher toko, memproses pesanan & input resi, mencatat mutasi stok & biaya operasional toko, memantau saldo/pencairan dana, serta mengakses & mengekspor laporan bisnis toko. |
| **Admin Platform (*Super Admin*)** | Pengelola dan moderator utama platform TokoKita. | Memverifikasi pendaftaran toko UMKM, mengelola kategori global & master data (kurir/metode bayar/wilayah), memoderasi produk/ulasan/komplain sengketa, memverifikasi pembayaran (jika terpusat) & mencairkan dana ke toko, serta melihat laporan agregat seluruh platform. |

> **Catatan Desain Peran:** Satu akun pengguna dapat memiliki peran sebagai `Buyer` dan sekaligus dapat mengajukan pembukaan toko untuk mendapatkan kapabilitas `Seller` (atau dipisahkan secara eksplisit saat registrasi agar pemisahan hak akses pada aplikasi skripsi lebih jelas dan mudah diuji).

---

## 4. Analisis Kebutuhan Fungsional (*Functional Requirements*)

Kebutuhan fungsional dikelompokkan ke dalam **10 modul utama** beserta kode identifikasi dan tingkat prioritas (*MoSCoW*: **M**ust Have, **S**hould Have, **C**ould Have).

### Modul 1: Autentikasi, Otorisasi & Manajemen Akun
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-01` | Sistem menyediakan registrasi akun untuk Pembeli Umum dan Pemilik Toko UMKM (dengan validasi email unik, nomor telepon, dan kata sandi). | Must |
| `FR-02` | Sistem menyediakan fitur login, logout, fitur *"Ingat Saya"* (*Remember Me*), dan pemulihan kata sandi (*Forgot/Reset Password*). | Must |
| `FR-03` | Sistem menerapkan otorisasi berbasis peran (Middleware/Policy Laravel) agar setiap peran hanya dapat mengakses fitur dan data miliknya (termasuk isolasi data antar-toko). | Must |
| `FR-04` | Pembeli dan Pemilik Toko dapat memperbarui profil akun (nama, foto profil, nomor HP, ubah password). | Must |
| `FR-05` | Pembeli dapat mengelola daftar alamat pengiriman (tambah, ubah, hapus, dan menandai satu alamat sebagai alamat utama). | Must |

### Modul 2: Manajemen Toko UMKM & Verifikasi
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-06` | Pengguna dapat mengajukan pembukaan toko dengan mengisi nama toko (slug URL unik), deskripsi usaha, kategori utama usaha, alamat asal pengiriman (kota/kecamatan), logo/banner, serta data verifikasi UMKM (NIK/NIB opsional atau identitas pemilik) dan informasi rekening bank. | Must |
| `FR-07` | Admin Platform dapat meninjau pengajuan toko baru dan mengubah statusnya menjadi **Aktif (Disetujui)**, **Ditolak** (dengan alasan penolakan), atau **Ditangguhkan (Suspended)**. | Must |
| `FR-08` | Pemilik Toko dapat mengatur status operasional toko (**Buka** atau **Tutup Sementara** / mode libur) dan jam operasional toko. | Should |
| `FR-09` | Sistem menampilkan halaman profil publik toko UMKM yang memuat informasi toko, rating rata-rata toko, jumlah produk terjual, dan daftar etalase produknya. | Must |

### Modul 3: Manajemen Katalog Produk & Inventaris
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-10` | Admin Platform dapat mengelola kategori produk global secara hierarkis (Kategori Induk & Subkategori). | Must |
| `FR-11` | Pemilik Toko dapat melakukan operasi CRUD produk: nama, SKU, kategori, deskripsi, berat (gram, untuk kalkulasi ongkir), harga jual, harga modal/HPP (opsional untuk laporan laba), stok awal, minimal pembelian, dan kondisi (baru/bekas). | Must |
| `FR-12` | Pemilik Toko dapat mengunggah lebih dari satu gambar produk (maksimal misal 5 gambar) serta menetapkan gambar utama (*thumbnail*). | Must |
| `FR-13` | Pemilik Toko dapat mengelola **varian produk** (misal: Ukuran S/M/L atau Rasa Original/Pedas) dengan harga, SKU, dan stok masing-masing varian. | Should |
| `FR-14` | Pemilik Toko dapat mengelola **status produk** (*Aktif/Tayang*, *Draft/Arsip*, atau *Habis*) serta kategori/etalase khusus di dalam tokonya. | Must |
| `FR-15` | Sistem mencatat riwayat **mutasi stok** (*Stock Movement Log*) secara otomatis untuk setiap penambahan stok manual (*restock*), pengurangan saat checkout, pengembalian stok akibat pembatalan pesanan, dan penyesuaian stok (*stock opname*). | Must |
| `FR-16` | Sistem menampilkan indikator dan notifikasi **peringatan stok menipis** (*Low Stock Alert*) kepada Pemilik Toko jika stok berada di bawah ambang batas minimum yang ditentukan. | Must |

### Modul 4: Etalase Publik, Pencarian & Keranjang Belanja
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-17` | Halaman beranda menampilkan banner promosi platform, daftar kategori populer, produk unggulan/terlaris, produk terbaru, dan rekomendasi toko UMKM. | Must |
| `FR-18` | Pengunjung/Pembeli dapat mencari produk berdasarkan kata kunci (nama produk/deskripsi/toko) serta melakukan filter berdasarkan kategori, rentang harga, lokasi kota toko, dan rating minimal, serta mengurutkan hasil (terbaru, termurah, termahal, terlaris). | Must |
| `FR-19` | Pembeli dapat menambahkan produk (beserta varian dan jumlah) ke dalam **Keranjang Belanja**, dengan validasi ketersediaan stok secara *real-time*. | Must |
| `FR-20` | Keranjang belanja mengelompokkan item secara otomatis berdasarkan **Toko**, memungkinkan pembeli mencentang item/toko tertentu untuk di-checkout dan mengubah kuantitas atau menghapus item. | Must |
| `FR-21` | Pembeli dapat menyimpan produk ke daftar favorit (**Wishlist**). | Could |

### Modul 5: Proses Checkout & Manajemen Pesanan (*Order Management*)
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-22` | Pada halaman checkout, sistem menampilkan ringkasan produk per toko, alamat pengiriman terpilih, pilihan layanan pengiriman/kurir (tarif flat per zona/kurir atau integrasi API ongkos kirim berdasarkan berat & kota asal-tujuan), serta opsi input kode voucher. | Must |
| `FR-23` | Sistem mendukung pembuatan pesanan terpisah per toko apabila pembeli melakukan checkout dari beberapa toko sekaligus (satu *Payment/Parent Transaction* dapat menghasilkan satu atau beberapa *Store Order* dengan nomor invoice masing-masing toko). | Must |
| `FR-24` | Saat pesanan dibuat, sistem langsung mengamankan/mengurangi stok produk secara atomik (`DB::transaction` + `lockForUpdate`) dan menetapkan batas waktu pembayaran (*payment deadline*, misal 24 jam). | Must |
| `FR-25` | Sistem mengelola siklus status pesanan secara terstruktur: `Menunggu Pembayaran` → `Menunggu Verifikasi` (jika manual) → `Dibayar / Pesanan Baru` → `Diproses / Dikemas` → `Dikirim` → `Selesai` (atau `Dibatalkan` / `Bermasalah (Komplain)`). | Must |
| `FR-26` | Pemilik Toko dapat menerima/memproses pesanan baru, mencetak label pengiriman (*shipping label*) dan invoice PDF, serta mengubah status menjadi **Dikirim** dengan menginput nama kurir dan **Nomor Resi Pengiriman**. | Must |
| `FR-27` | Pembeli dapat melacak riwayat perubahan status pesanan (*order timeline*) dan menekan tombol **Pesanan Diterima / Selesai** setelah barang sampai. | Must |
| `FR-28` | Sistem menyediakan mekanisme pembatalan pesanan otomatis (*auto-cancel*) apabila melewati batas waktu pembayaran atau toko tidak memproses melewati batas waktu tertentu, disertai pengembalian stok otomatis (*auto-restock*). | Must |
| `FR-29` | Pembeli dapat mengajukan pembatalan sebelum pesanan dikirim atau mengajukan komplain/pengembalian dana (*retur/refund*) jika barang rusak/tidak sesuai, yang dapat ditanggapi oleh Pemilik Toko dan dimediasi oleh Admin Platform. | Should |

### Modul 6: Manajemen Pembayaran & Pencairan Dana (*Payment & Settlement*)
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-30` | Sistem menyediakan metode pembayaran **Otomatis via Payment Gateway** (misal Midtrans Snap Sandbox: Virtual Account, QRIS, E-Wallet) dan/atau **Transfer Bank Manual** dengan unggah bukti transfer oleh pembeli. | Must |
| `FR-31` | Untuk pembayaran transfer manual, Admin Platform (atau Pemilik Toko sesuai skema) dapat memverifikasi bukti pembayaran (Setujui / Tolak dengan catatan). Untuk Payment Gateway, status pembayaran diperbarui otomatis melalui *webhook/callback*. | Must |
| `FR-32` | Sistem mencatat buku besar saldo toko (*Store Wallet / Ledger*): setiap pesanan berstatus **Selesai** akan menambahkan pendapatan bersih (Total Penjualan dikurangi biaya layanan platform jika diterapkan) ke saldo toko yang dapat ditarik. | Must |
| `FR-33` | Pemilik Toko dapat mengajukan **Permintaan Pencairan Dana (*Withdrawal / Payout*)** ke rekening bank terdaftar, dan Admin Platform dapat memproses serta mengunggah bukti transfer pencairan dana tersebut. | Must |

### Modul 7: Promosi, Voucher & Interaksi Pelanggan
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-34` | Pemilik Toko dapat membuat **Voucher Diskon Toko** (potongan nominal tetap atau persentase dengan batas maksimal diskon, minimal belanja, kuota penggunaan, dan periode berlaku). | Should |
| `FR-35` | Admin Platform dapat membuat **Voucher Promo Platform** yang berlaku lintas toko (opsional sesuai kebijakan platform). | Could |
| `FR-36` | Pembeli yang telah menyelesaikan pesanan (`Selesai`) dapat memberikan **Rating (1–5 bintang)** dan **Ulasan Teks/Foto** untuk produk yang dibeli. | Must |
| `FR-37` | Pemilik Toko dapat membalas ulasan pembeli pada halaman produk tokonya. | Should |
| `FR-38` | Sistem mengirimkan notifikasi dalam aplikasi (*in-app notification*) dan/atau email kepada pengguna terkait peristiwa penting (pesanan baru masuk, pembayaran terkonfirmasi, resi diinput, stok menipis, status verifikasi toko). | Must |

### Modul 8: Pengelolaan Operasional Toko UMKM
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-39` | Dashboard Pemilik Toko menampilkan ringkasan operasional harian (*Action Center*): jumlah pesanan perlu diproses, pesanan perlu dikirim, pesan/komplain masuk, pengajuan retur, dan daftar produk dengan stok kritis. | Must |
| `FR-40` | Pemilik Toko dapat mencatat **Pengeluaran Operasional Toko** (misal: biaya kemasan/packing, biaya iklan/promosi, biaya bahan baku/operasional lain) berdasarkan tanggal, kategori biaya, nominal, dan keterangan untuk melengkapi perhitungan laba bersih toko. | Should |
| `FR-41` | Pemilik Toko dapat mencetak **Invoice Pesanan** dan **Slip Pengemasan (*Packing Slip*)** secara satuan maupun massal dalam format PDF. | Must |

### Modul 9: Pelaporan & Analitik Kinerja Bisnis (*Business Reporting*)
Modul ini menjadi salah satu fokus utama untuk membantu pemilik toko dan admin memantau performa bisnis secara menyeluruh:

| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-42` | **Laporan Penjualan Toko:** Menampilkan total pesanan, jumlah item terjual, omzet kotor (*gross sales*), total potongan diskon/voucher, dan penjualan bersih (*net sales*) dengan filter rentang tanggal (Harian, Mingguan, Bulanan, Tahunan, Kustom) serta grafik tren penjualan. | Must |
| `FR-43` | **Laporan Keuangan & Laba Rugi Sederhana:** Menampilkan perbandingan pemasukan penjualan terealisasi terhadap Harga Pokok Penjualan (HPP/modal jika diisi), biaya administrasi platform, serta pengeluaran operasional toko untuk menghasilkan estimasi **Laba Kotor** dan **Laba Bersih**. | Must |
| `FR-44` | **Laporan Performa Produk:** Menampilkan peringkat produk terlaris (*Top Selling*), produk beromzet tertinggi, produk dengan rating tertinggi/terendah, dan produk yang belum terjual (*Slow Moving*) dalam periode tertentu. | Must |
| `FR-45` | **Laporan Inventaris & Mutasi Stok:** Menampilkan posisi stok terkini seluruh produk/varian, nilai valuasi stok (berdasarkan harga jual/HPP), daftar produk stok menipis/habis, serta rekap barang masuk dan barang keluar per periode. | Must |
| `FR-46` | **Laporan Status Pesanan & Tingkat Pembatalan:** Menampilkan distribusi pesanan per status (`Selesai`, `Dikirim`, `Diproses`, `Dibatalkan`, `Retur`) beserta alasan pembatalan terbanyak untuk evaluasi layanan toko. | Should |
| `FR-47` | **Laporan Pelanggan Toko:** Menampilkan daftar pelanggan dengan frekuensi pembelian terbanyak (*Repeat Customers*) dan total nilai belanja tertinggi. | Should |
| `FR-48` | **Ekspor Laporan:** Seluruh laporan utama pada sisi Pemilik Toko dan Admin Platform dapat diekspor menjadi berkas **PDF** (siap cetak dengan kop/header toko) dan **Excel/CSV**. | Must |
| `FR-49` | **Laporan Agregat Admin Platform:** Menampilkan pertumbuhan jumlah toko UMKM aktif, pertumbuhan pengguna baru, total GMV (*Gross Merchandise Value*) platform, total pendapatan komisi/biaya platform, dan peringkat toko UMKM dengan performa terbaik. | Must |

### Modul 10: Administrasi & Pengawasan Platform (Admin Panel)
| ID | Kebutuhan Fungsional | Prioritas |
| :--- | :--- | :--- |
| `FR-50` | Admin Platform dapat mengelola seluruh pengguna (lihat detail, aktifkan/nonaktifkan akun yang melanggar aturan). | Must |
| `FR-51` | Admin Platform dapat mengelola konten halaman depan seperti banner promosi, halaman informasi statis (FAQ, Syarat & Ketentuan), dan pengaturan persentase biaya layanan/komisi platform. | Should |
| `FR-52` | Admin Platform dapat memantau serta memoderasi produk atau ulasan yang dilaporkan melanggar ketentuan (*take down* produk). | Must |
| `FR-53` | Sistem mencatat **Audit Log** untuk aktivitas krusial (verifikasi toko, perubahan status pembayaran manual, pencairan dana, penangguhan toko/produk). | Should |

---

## 5. Analisis Kebutuhan Non-Fungsional (*Non-Functional Requirements*)

| Kategori | Kode | Spesifikasi Kebutuhan |
| :--- | :--- | :--- |
| **Keamanan (*Security*)** | `NFR-01` | Kata sandi pengguna wajib di-hash menggunakan **Bcrypt** atau **Argon2id** bawaan Laravel. |
| | `NFR-02` | Seluruh form wajib terlindungi dari serangan **CSRF** (*Cross-Site Request Forgery*), input teks disanitasi/di-escape oleh Blade untuk mencegah **XSS**, dan kueri basis data wajib menggunakan **Eloquent ORM / Query Builder parameter binding** untuk mencegah **SQL Injection**. |
| | `NFR-03` | File unggahan (foto produk, avatar, bukti bayar, dokumen verifikasi) wajib divalidasi tipe MIME (`jpg`, `jpeg`, `png`, `webp`, `pdf`), ukuran maksimal (misal 2 MB), dan disimpan dengan nama file teracak (*hashed filename*) di luar direktori eksekusi skrip. |
| | `NFR-04` | Pembatasan laju permintaan (*Rate Limiting*) diterapkan pada endpoint sensitif seperti login, registrasi, dan reset password untuk mencegah serangan *brute force*. |
| **Keandalan & Integritas Data (*Reliability*)** | `NFR-05` | Proses transaksi checkout, pengurangan stok, dan pencatatan saldo/ledger wajib dibungkus dalam **Database Transaction (`DB::transaction`)** dengan mekanisme penguncian baris (*Pessimistic Locking* / `lockForUpdate()`) untuk mencegah *race condition* (stok minus/overselling). |
| | `NFR-06` | Data master yang pernah terlibat dalam transaksi (seperti data produk, kategori, dan toko) menggunakan **Soft Deletes** (`deleted_at`) dan *snapshot* data pada tabel `order_items` (nama produk, harga saat beli) agar riwayat invoice dan laporan historis tidak berubah meski harga/produk diedit atau dihapus di kemudian hari. |
| **Kinerja (*Performance*)** | `NFR-07` | Halaman katalog produk dan daftar tabel dashboard wajib menerapkan **Pagination** serta **Eager Loading** (`with()`) untuk menghindari masalah *N+1 Query*. |
| | `NFR-08` | Kolom yang sering digunakan untuk pencarian, pengurutan, dan relasi (`slug`, `status`, `store_id`, `user_id`, `created_at`, `invoice_number`) wajib diberi **Database Index** pada MySQL. |
| | `NFR-09` | Waktu respons halaman standar diharapkan ≤ 2 detik pada lingkungan pengujian lokal/staging dengan data uji hingga ribuan produk. |
| **Usabilitas (*Usability*)** | `NFR-10` | Antarmuka pengguna (pembeli, toko, dan admin) bersifat **responsif** (*mobile-friendly*) sehingga dapat diakses dengan nyaman melalui desktop maupun perangkat seluler. |
| | `NFR-11` | Seluruh label antarmuka, pesan validasi, format mata uang (`Rp`), dan format tanggal menggunakan standar lokal Indonesia yang konsisten. |
| **Pemeliharaan & Kompatibilitas** | `NFR-12` | Kode aplikasi mengikuti konvensi Laravel 10 dan standar penulisan PHP **PSR-12**, dengan pemisahan logika bisnis yang kompleks ke dalam lapisan *Service Class* / *Action Class* agar mudah diuji dan dikembangkan. |
| | `NFR-13` | Mendukung browser modern terbaru (Google Chrome, Mozilla Firefox, Microsoft Edge, Safari). |

---

## 6. Alur Proses Bisnis Utama (*Core Business Flows*)

### 6.1. Alur Pendaftaran & Aktivasi Toko UMKM
1. Pengguna mendaftar akun atau login sebagai pengguna terverifikasi.
2. Pengguna mengisi formulir **Buka Toko** (profil toko, alamat pengiriman asal, data pemilik UMKM, rekening bank). Status toko awal: `Pending (Menunggu Verifikasi)`.
3. Admin Platform meninjau kelengkapan data toko:
   - Jika disetujui → Status menjadi `Aktif`, pengguna memperoleh akses ke **Dashboard Seller**, dan halaman toko tampil di publik.
   - Jika ditolak → Status menjadi `Ditolak` dengan alasan penolakan; pemilik usaha dapat memperbaiki data dan mengajukan ulang.

### 6.2. Alur Transaksi Pembelian & Siklus Hidup Pesanan
```text
[Keranjang Belanja] 
       │ (Checkout per/multi toko + pilih kurir + voucher)
       ▼
[Menunggu Pembayaran] ──(Melewati batas waktu / dibatalkan pembeli)──► [Dibatalkan] (+ Auto-Restock)
       │
       ├──► (Jika Transfer Manual: Upload Bukti) ──► [Menunggu Verifikasi] ──(Ditolak)──► [Menunggu Pembayaran / Dibatalkan]
       │                                                   │ (Disetujui Admin)
       ├──► (Jika Payment Gateway: Webhook Paid) ──────────┤
       ▼                                                   ▼
[Dibayar / Pesanan Baru] ──(Ditolak Toko / Timeout)──► [Dibatalkan] (+ Refund ke Pembeli & Auto-Restock)
       │
       │ (Pemilik Toko memproses)
       ▼
[Diproses / Dikemas]
       │
       │ (Pemilik Toko input kurir & nomor resi)
       ▼
[Dikirim]
       │
       ├──(Pembeli konfirmasi terima / Auto-complete H+N hari)──► [Selesai] (+ Saldo masuk ke Wallet Toko)
       │
       └──(Pembeli ajukan komplain sebelum selesai)──► [Komplain / Retur] ──► [Selesai / Refund]
```

### 6.3. Alur Penyelesaian Keuangan (*Payment Settlement*) & Pelaporan
1. Pembeli membayar total tagihan (`Subtotal Produk - Diskon Toko + Ongkos Kirim`) ke rekening platform (Escrow) atau Payment Gateway.
2. Dana ditahan sementara oleh sistem selama pesanan berada dalam status `Dibayar`, `Diproses`, dan `Dikirim` untuk melindungi pembeli dan penjual.
3. Ketika status pesanan menjadi `Selesai`:
   - Pendapatan pesanan dicatat ke dalam laporan penjualan terealisasi toko.
   - Saldo bersih toko bertambah sebesar `(Subtotal Produk - Diskon Toko + Ongkos Kirim - Biaya Layanan Platform jika ada)`.
4. Pemilik Toko mengajukan pencairan dana (*Withdrawal*) sesuai nominal saldo tersedia, lalu Admin Platform mentransfer ke rekening UMKM dan menandai status pencairan sebagai `Berhasil`.

---

## 7. Aturan Bisnis (*Business Rules*)

1. **Pemisahan Pesanan Multi-Toko:** Jika pembeli melakukan checkout barang dari 2 toko berbeda dalam satu keranjang, sistem membuat 1 transaksi pembayaran gabungan (*Parent Payment*) agar pembeli cukup membayar satu kali, namun memecahnya menjadi 2 pesanan toko terpisah (`orders`) agar masing-masing toko dapat mengemas, mengirim, dan menginput resi secara independen.
2. **Larangan Membeli Produk Toko Sendiri:** Pemilik toko tidak diperbolehkan membeli produk dari toko miliknya sendiri (validasi saat add-to-cart dan checkout) untuk mencegah manipulasi rating, ulasan, dan transaksi fiktif.
3. **Validasi Ulasan Terverifikasi:** Pembeli hanya dapat menulis ulasan dan rating untuk produk yang benar-benar telah dibeli dan memiliki status pesanan `Selesai`, maksimal 1 ulasan per item pesanan.
4. **Ketentuan Data Historis & Snapshot:** Perubahan harga produk, nama produk, ongkos kirim, atau penghapusan produk oleh pemilik toko **tidak boleh** mengubah rincian transaksi dan nilai laporan pada pesanan yang sudah terjadi sebelumnya.
5. **Dasar Perhitungan Laporan Penjualan:** Pesanan yang berstatus `Dibatalkan` atau belum dibayar (`Menunggu Pembayaran`) tidak dihitung sebagai omzet penjualan terealisasi dalam laporan keuangan; status tersebut dicatat secara terpisah pada Laporan Pembatalan Pesanan.
6. **Konsistensi Stok Negatif:** Sistem tidak mengizinkan stok bernilai negatif. Apabila stok saat checkout ternyata tidak mencukupi (karena dibeli pembeli lain lebih dahulu), transaksi harus digagalkan dengan pesan informatif.

---

## 8. Kebutuhan Teknologi, Lingkungan & Integrasi Eksternal

| Komponen | Spesifikasi yang Direkomendasikan |
| :--- | :--- |
| **Backend Framework** | Laravel 10.x (PHP 8.1 atau 8.2) |
| **Basis Data** | MySQL 8.0 / MariaDB 10.4+ (XAMPP / Laragon) |
| **Frontend & Styling** | Laravel Blade + Tailwind CSS / Bootstrap 5 + Alpine.js / Chart.js (untuk grafik dashboard & laporan) |
| **Asset Bundler** | Vite (bawaan Laravel 10) |
| **Autentikasi Starter** | Laravel Breeze (disesuaikan untuk multi-role) atau Custom Auth |
| **Generasi Laporan PDF** | `barryvdh/laravel-dompdf` |
| **Generasi Laporan Excel/CSV** | `maatwebsite/excel` |
| **Payment Gateway (Opsional/Sandbox)** | Midtrans Snap API (Sandbox) — dilengkapi opsi fallback Transfer Bank Manual agar aplikasi tetap dapat diuji secara offline/lokal saat sidang skripsi |
| **Cek Ongkos Kirim (Opsional)** | RajaOngkir API (Starter/Pro) — dengan fallback tabel tarif kurir internal di database apabila API eksternal tidak tersedia |
| **Background Task & Scheduler** | Laravel Queue (Database driver) & Laravel Task Scheduler (untuk auto-cancel pesanan kadaluarsa dan pengingat stok) |

---

## 9. Batasan Ruang Lingkup (*Scope*) & Rekomendasi Pengembangan Bertahap

Agar proyek skripsi selesai tepat waktu dengan kualitas pengujian yang tinggi, disarankan membatasi ruang lingkup dan membaginya ke dalam tahapan implementasi berikut:

### Batasan Ruang Lingkup Skripsi
- Aplikasi berbentuk aplikasi web responsif (bukan aplikasi mobile native Android/iOS).
- Pengiriman menggunakan model pemilihan kurir dan input nomor resi manual oleh pemilik toko (pelacakan paket mendalam via kurir pihak ketiga bersifat simulasi/tautan eksternal).
- Pembayaran menggunakan Payment Gateway mode **Sandbox** dan/atau mekanisme **Transfer Bank Manual dengan unggah bukti bayar**.
- Perhitungan pajak (PPN/PPh UMKM) belum menjadi modul akuntansi pajak penuh, melainkan fokus pada omzet, HPP, biaya platform, pengeluaran operasional toko, dan laba bersih sederhana.

### Peta Jalan Fase Implementasi
1. **Fase 1 — Fondasi & Master Data:** Setup Laravel 10 + MySQL, autentikasi multi-role, manajemen pengguna, kategori global, dan registrasi/verifikasi toko UMKM.
2. **Fase 2 — Katalog & Etalase:** CRUD produk, gambar, varian, riwayat mutasi stok, pencarian & filter etalase publik, halaman profil toko.
3. **Fase 3 — Transaksi Inti (*E-Commerce Core*):** Keranjang belanja multi-toko, checkout atomik dengan penguncian stok, pembayaran (Manual + Midtrans Sandbox), manajemen siklus pesanan & resi, auto-cancel/restock.
4. **Fase 4 — Operasional, Interaksi & Keuangan:** Saldo/wallet toko, pencairan dana (*payout*), voucher diskon, ulasan & rating, pencatatan pengeluaran operasional toko, cetak invoice/label PDF.
5. **Fase 5 — Pelaporan & Pengujian Akhir:** Dashboard analitik Chart.js, seluruh modul laporan (Penjualan, Keuangan/Laba Rugi, Produk, Stok, Pesanan, Pelanggan), ekspor PDF & Excel, serta pengujian fungsional (Feature Test / UAT).

---

*Dokumen ini menjadi acuan dasar untuk tahap analisis dan perancangan berikutnya, meliputi perancangan Basis Data (ERD & Skema Tabel MySQL), Use Case Diagram, Activity Diagram, dan Desain Antarmuka (UI/UX).*
