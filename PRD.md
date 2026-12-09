# PRD.md --- Product Requirements Document

## Pet Shop: Aplikasi Pengelolaan Toko Hewan Berbasis PHP, MySQL, JEasyUI Mobile, dan PWA Lokal

**Versi:** 1.0\
**Tanggal:** 30 November 2026\
**Status:** Pengembangan dan integrasi antarmuka mobile\
**Dokumen instruksi agent:** `AGENTS.md`

## 1. Ringkasan produk

Pet Shop adalah aplikasi pengelolaan toko hewan berbasis PHP dan MySQL.
Aplikasi dijalankan pada satu laptop menggunakan Laragon (Apache +
MySQL). Laptop dan smartphone anggota kelompok mengakses aplikasi
melalui hotspot/Wi-Fi lokal yang sama.

Tujuan akademik utamanya adalah mendemonstrasikan **praktik CRUD yang
saling terkoneksi melalui satu database bersama**. Perubahan data yang
dilakukan dari satu perangkat diproses oleh backend PHP dan disimpan
pada MySQL di laptop server. Perangkat lain yang mengakses server yang
sama dapat melihat data tersebut.

Antarmuka mobile wajib menggunakan **jQuery EasyUI Mobile** sesuai
ketentuan dosen. Setelah modul utama stabil, aplikasi akan dikembangkan
menjadi **PWA yang dapat diinstal pada smartphone**. PWA menambahkan
kemampuan instalasi dan pengalaman standalone; PWA tidak menggantikan
PHP, MySQL, atau JEasyUI Mobile.

## 2. Latar belakang dan masalah yang ingin diselesaikan

Kelompok membutuhkan aplikasi yang: - berjalan secara lokal tanpa
hosting publik; - dapat diakses beberapa anggota melalui
hotspot/Wi-Fi; - menggunakan satu database agar CRUD antarperangkat
saling terhubung; - memiliki modul toko yang saling terkait; - memenuhi
kewajiban dosen menggunakan JEasyUI Mobile; - nyaman digunakan melalui
smartphone; - dapat dipasang sebagai aplikasi melalui PWA; - tetap
sederhana dan mudah didemonstrasikan.

## 3. Visi dan tujuan produk

### Visi

Membangun aplikasi Pet Shop lokal yang sederhana, stabil, dan mudah
digunakan, dengan modul pengelolaan data master, pembelian, penjualan,
stok, dan laporan yang terhubung melalui satu database bersama.
Antarmuka mobile menggunakan JEasyUI Mobile dan target akhir dapat
diinstal sebagai PWA.

### Tujuan

1.  Menunjukkan CRUD yang benar-benar membaca dan menulis MySQL.
2.  Menunjukkan keterkaitan data antar-modul.
3.  Menggunakan satu laptop sebagai server dan satu database bersama
    untuk semua perangkat.
4.  Menggunakan komponen JEasyUI Mobile secara nyata.
5.  Menyediakan PWA yang dapat diinstal melalui HTTPS lokal.
6.  Menjaga implementasi tetap mudah dipahami dan tidak overengineering.

## 4. Batasan ruang lingkup

### Termasuk

-   Aplikasi PHP dan MySQL pada Laragon Apache.
-   Database bersama `db_petshop`.
-   Akses beberapa perangkat melalui jaringan lokal.
-   Modul Dashboard, Kategori, Produk, Supplier, Pembelian, Detail
    Pembelian, Pelanggan, Penjualan/Kasir, Detail Penjualan, Stok, dan
    Laporan sesuai implementasi aktual.
-   Antarmuka mobile berbasis jQuery EasyUI Mobile.
-   PWA yang dapat diinstal melalui HTTPS lokal.
-   Kolaborasi kode melalui GitHub untuk tujuh anggota.

### Tidak termasuk kecuali diminta kemudian

-   Hosting publik/internet.
-   Docker, Nginx, Linux server, atau cloud.
-   Migrasi ke Laravel, Node.js, React, Vue, Firebase, atau database
    lain.
-   Aplikasi native Android/iOS.
-   Autentikasi kompleks dan pengelolaan permission yang dapat dikonfigurasi.
-   Payment gateway sungguhan.
-   Sinkronisasi transaksi offline.
-   Multi-cabang/multi-gudang.
-   Akuntansi tingkat lanjut.
-   Integrasi marketplace atau layanan eksternal.

## 5. Pengguna dan lingkungan

### Pengguna

-   **Kasir/operator:** memilih produk dan mencatat penjualan.
-   **Pengelola data:** mengelola kategori, produk, supplier, pelanggan,
    dan stok.
-   **Pengelola pembelian:** mencatat pembelian dan detail barang.
-   **Pengelola/peninjau:** melihat dashboard dan laporan.
-   **Anggota kelompok:** mengakses aplikasi dari perangkat
    masing-masing dan mengembangkan kode melalui GitHub.

Aplikasi menggunakan login dengan role `Admin`, `Produk`, `Pembelian`,
dan `Kasir`. Admin dapat membuka seluruh modul. `Produk` mengelola
Kategori dan Produk; `Pembelian` mengelola Supplier, Pembelian, Detail
Pembelian, dan Stok; `Kasir` mengelola Pelanggan, Penjualan, dan Detail
Penjualan. Dashboard dan Laporan hanya untuk Admin. Role Pembelian dan
Kasir dapat membaca data produk yang diperlukan untuk transaksi, tetapi
tidak dapat mengubah master produk. Pemeriksaan akses dilakukan pada
halaman dan API PHP, bukan hanya dengan menyembunyikan menu.

### Lingkungan teknis

  Komponen           Pilihan
  ------------------ -------------------------------
  Server             Laptop Windows
  Web server         Apache Laragon
  Backend            PHP
  Database           MySQL `db_petshop`
  Database access    PDO
  UI                 HTML, CSS, JavaScript, jQuery
  UI mobile wajib    jQuery EasyUI Mobile
  Jaringan           Hotspot/Wi-Fi lokal
  Target instalasi   PWA pada smartphone

Alamat `192.168.137.1` pernah digunakan dan akses HP sudah berhasil. IP
harus diperiksa kembali bila jaringan berubah.

## 6. Arsitektur sistem

``` text
+--------------------------------------+
| Laptop / Smartphone anggota          |
| Browser atau PWA Pet Shop            |
| JEasyUI Mobile + HTML/CSS/JavaScript |
+------------------+-------------------+
                   |
                   | Hotspot / Wi-Fi lokal
                   v
+--------------------------------------+
| Laptop server                        |
| Laragon — Apache — PHP               |
| Halaman aplikasi dan API             |
+------------------+-------------------+
                   |
                   | PDO
                   v
+--------------------------------------+
| MySQL — db_petshop                   |
+--------------------------------------+
```

Semua perangkat menggunakan server dan database yang sama. Database
tidak disalin ke HP.

## 7. Peran JEasyUI Mobile

### Mengapa digunakan?

JEasyUI Mobile merupakan persyaratan dosen. Implementasinya harus nyata
dan dapat ditunjukkan saat demonstrasi.

### Tujuan penggunaan

-   Navigasi panel mobile.
-   Toolbar mobile.
-   Daftar data yang mudah dibaca di layar HP.
-   Dialog dan form tambah/edit.
-   Input dan pilihan yang sesuai untuk sentuhan.
-   Konsistensi antarmodul.
-   Tetap mempertahankan penggunaan aplikasi dari laptop.

### Pembagian tanggung jawab

  Teknologi              Fungsi
  ---------------------- -------------------------------------
  PHP                    Routing halaman dan backend
  PDO                    Operasi database
  MySQL                  Penyimpanan data
  jQuery                 Interaksi JavaScript
  jQuery EasyUI Mobile   Navigasi dan komponen UI mobile
  CSS responsif          Penyesuaian layout layar
  PWA Manifest           Identitas dan konfigurasi instalasi
  Service Worker         Cache aset dan fallback terbatas
  HTTPS lokal            Secure context untuk PWA

Komponen yang direncanakan: NavPanel, Mobile Toolbar, DataList/daftar
mobile, Dialog, Form, TextBox, ComboBox, NumberBox, dan komponen lain
yang memang tersedia pada versi library lokal. Jangan mengarang
plugin/opsi; periksa library aktual.

**Memuat file `jquery.easyui.mobile.js` saja belum cukup.** Komponen
mobile harus digunakan pada halaman aplikasi.

## 8. Kebutuhan fungsional per modul

Status dan endpoint harus diverifikasi dari repository. Daftar berikut
menjelaskan tujuan fungsional, bukan klaim bahwa semua halaman telah
selesai.

### 8.1 Dashboard

-   Menampilkan ringkasan produk, stok, pelanggan, dan transaksi
    berdasarkan data aktual.
-   Menyediakan pintasan ke modul.
-   Menyesuaikan tampilan laptop dan HP.

### 8.2 Kategori

-   Menampilkan kategori.
-   Menambah, mengubah, dan menghapus kategori sesuai aturan relasi.
-   Menampilkan validasi dan hasil operasi.

### 8.3 Produk

Data yang pernah dibagikan: kategori, kode produk, nama produk, brand,
jenis hewan, satuan, harga beli, harga jual, stok, dan stok minimum.

Kebutuhan: - Daftar produk dari database. - Pencarian nama/kode dan
filter kategori. - Ringkasan total produk, stok menipis, dan stok
habis. - Tambah, edit, dan hapus sesuai aturan bisnis. - Produk dengan
stok lebih dari 0 tidak boleh dihapus jika aturan API saat ini
melarangnya. - Gunakan komponen JEasyUI Mobile untuk daftar dan form.

**Status:** CRUD Produk telah dikonfirmasi berhasil.
`pages/products.php` versi terakhir di repository menjadi baseline dan
tidak boleh ditulis ulang tanpa persetujuan.

### 8.4 Supplier

-   Menampilkan daftar supplier.
-   Menambah, mengubah, dan menghapus sesuai aturan relasi.
-   Menyediakan pilihan supplier pada pembelian.

### 8.5 Pembelian

-   Membuat nomor pembelian.
-   Memilih supplier.
-   Memilih produk dan kuantitas.
-   Menghitung subtotal dan total.
-   Menyimpan header dan detail pembelian.
-   Memproses status pembelian sesuai backend.
-   Pembelian diterima mengikuti aturan penambahan stok yang sudah ada.

### 8.6 Detail Pembelian

-   Menampilkan item pembelian, produk, kuantitas, harga beli, dan
    subtotal.
-   Terhubung dengan transaksi pembelian.

### 8.7 Pelanggan

-   Menampilkan, mencari (jika tersedia), menambah, mengubah, dan
    menghapus pelanggan sesuai relasi.
-   Menyediakan pilihan pelanggan pada transaksi penjualan.
-   Menjaga riwayat transaksi sesuai foreign key.

### 8.8 Penjualan/Kasir

-   Memilih produk dan kuantitas.
-   Mengelola keranjang.
-   Menghitung subtotal, diskon, dan grand total.
-   Memilih pelanggan jika diperlukan.
-   Memilih metode pembayaran yang didukung: cash, transfer, atau qris.
-   Menghitung pembayaran dan kembalian.
-   Menyimpan transaksi dan detail.
-   Mengurangi stok setelah transaksi berhasil.
-   Mencegah penjualan melebihi stok.

Jangan mengubah rumus, payload, atau aturan transaksi tanpa membaca
implementasi backend. `sales.user_id` pernah diberikan sebagai NOT NULL;
jangan mengarang nilainya.

### 8.9 Detail Penjualan

-   Menampilkan produk, kuantitas, harga jual, dan subtotal untuk suatu
    transaksi.
-   Konsisten dengan header penjualan.

### 8.10 Stok

-   Menampilkan stok produk dan satuannya.
-   Menandai stok habis dan stok menipis berdasarkan stok minimum.
-   Perubahan stok berasal dari backend, bukan manipulasi frontend.

### 8.11 Laporan

-   Menampilkan data laporan dari query/backend aktual.
-   Filter waktu hanya jika didukung atau disepakati.
-   Nyaman dibaca pada HP.
-   Tidak menggunakan angka dummy sebagai data nyata.

## 9. Kebutuhan nonfungsional

### Kemudahan penggunaan

-   Bahasa Indonesia.
-   Navigasi konsisten.
-   Tombol mudah disentuh.
-   Form memiliki label dan validasi.
-   Ada loading, empty state, error, dan success feedback.

### Responsivitas

-   Dapat digunakan dari laptop dan smartphone.
-   Tidak ada horizontal overflow pada HP.
-   Hindari nested scrollbar yang tidak perlu.
-   Perubahan mobile tidak boleh merusak desktop.

### Konsistensi data

-   Semua perangkat mengakses `db_petshop` yang sama.
-   Perubahan data diproses backend.
-   Relasi dan aturan stok dipertahankan.
-   Transaksi menjaga konsistensi header, detail, dan stok.

### Keamanan dasar

-   Validasi backend.
-   PDO prepared statements.
-   Escape output.
-   Kredensial tidak ditaruh pada JavaScript/repository publik.
-   Server lokal tidak diekspos ke internet tanpa keputusan dan
    pengamanan.

## 10. Kebutuhan PWA

PWA dikerjakan setelah modul utama dan UI mobile stabil.

### Hasil yang diharapkan

-   Memiliki nama dan ikon Pet Shop.
-   Dapat diinstal melalui browser yang mendukung PWA.
-   Terbuka dalam mode `standalone`.
-   Memiliki warna tema.
-   Menampilkan fallback ketika server lokal tidak tersedia.
-   Meng-cache aset statis yang aman.

### File yang direncanakan

``` text
petshop/
├── manifest.json
├── service-worker.js
├── offline.html
└── assets/icons/
    ├── icon-192.png
    └── icon-512.png
```

### HTTPS dan batasan offline

-   Service Worker membutuhkan secure context.
-   HTTP melalui IP LAN biasa bukan secure context.
-   HTTPS lokal melalui mkcert dan akses HP dikonfirmasi pengguna.
-   HP yang akan mengakses aplikasi harus mempercayai sertifikat/CA
    lokal yang dipakai.
-   Service Worker hanya cache aset statis allowlist; halaman PHP dan
    response API tidak disimpan.
-   Request API dan mutasi POST, PUT, PATCH, DELETE diteruskan ke
    jaringan tanpa cache service worker.
-   Jangan menjanjikan CRUD offline. Database tetap berada di laptop
    server dan membutuhkan server serta jaringan lokal aktif.

## 11. Data dan aturan bisnis

Entitas yang diketahui: Kategori, Produk, Supplier, Pelanggan,
Pembelian, Detail Pembelian, Penjualan, Detail Penjualan, dan data
pengguna terkait transaksi.

Schema yang pernah dibagikan: - `products`: `product_id`, `category_id`,
`product_code`, `product_name`, `brand`, `animal_type`, `unit`,
`purchase_price`, `selling_price`, `stock`, `minimum_stock`,
`created_at`. - `sales`: `sale_id`, `user_id`, `customer_id`,
`invoice_number`, `sale_date`, `total_amount`, `discount`,
`grand_total`, `payment_method`, `paid_amount`, `change_amount`. -
`sale_details`: `sale_detail_id`, `sale_id`, `product_id`, `quantity`,
`selling_price`, `subtotal`. - `purchases`: `purchase_id`,
`supplier_id`, `user_id`, `purchase_number`, `purchase_date`,
`total_amount`, `status`. - `purchase_details`: `purchase_detail_id`,
`purchase_id`, `product_id`, `quantity`, `purchase_price`, `subtotal`.

Schema aktual pada database/repository adalah sumber kebenaran. Jangan
mengubah nama/tipe/relasi berdasarkan ringkasan ini. Pada schema yang
dibagikan, `sales.user_id` dan `purchases.user_id` NOT NULL; jangan
mengarang nilainya.

## 12. Status implementasi

  -----------------------------------------------------------------------
  Area                                Status berdasarkan konfirmasi
                                      pengguna
  ----------------------------------- -----------------------------------
  Repository GitHub kelompok          Tersedia

  Laragon Apache + MySQL              Digunakan

  Koneksi PDO ke MySQL                Berhasil

  Database `db_petshop`               Digunakan

  Akses website dari HP melalui LAN   Berhasil

  API/CRUD backend                    Telah dikembangkan

  Routing `index.php`                 Berjalan

  Library JEasyUI Mobile              Terpasang

  Tes NavPanel di laptop dan HP       Berhasil

  Integrasi awal NavPanel aplikasi    Berhasil
  utama                               

  Modul Produk + CRUD                 Berhasil

  Seluruh 11 modul                    Selesai menurut konfirmasi pengguna

  HTTPS lokal                         Berhasil menurut konfirmasi pengguna

  Manifest dan ikon PWA               Dibuat; validitas file diperiksa

  Service Worker                      Terdaftar dan fallback diuji di browser
                                      lokal; Android belum diuji

  Instalasi PWA                       Belum diuji langsung di Android
  -----------------------------------------------------------------------

## 13. Roadmap pengerjaan

### Tahap A --- Integrasi UI mobile modul

1.  Pertahankan Produk sebagai contoh yang berhasil.
2.  Integrasikan Penjualan/Kasir.
3.  Integrasikan Detail Penjualan.
4.  Integrasikan Stok.
5.  Integrasikan Pembelian.
6.  Integrasikan Detail Pembelian.
7.  Integrasikan Kategori.
8.  Integrasikan Supplier.
9.  Integrasikan Pelanggan.
10. Integrasikan Laporan.
11. Rapikan Dashboard dan konsistensi navigasi.

Urutan dapat disesuaikan dengan dependensi dan pembagian tugas. Periksa
status kode aktual sebelum mulai.

### Tahap B --- Pengujian integrasi

-   Uji CRUD setiap modul.
-   Uji pembelian dan dampaknya pada stok.
-   Uji penjualan dan pengurangan stok.
-   Uji relasi pelanggan, supplier, kategori, dan produk.
-   Uji akses dari beberapa perangkat ke database yang sama.
-   Uji laptop dan HP.

### Tahap C --- HTTPS lokal

-   HTTPS lokal melalui mkcert dan kepercayaan CA pada HP dikonfirmasi
    pengguna.

### Tahap D --- PWA

-   Manifest, ikon, Service Worker, dan fallback offline tersedia.
-   Validasi file, registrasi worker, route modul, dan fallback offline
    diuji pada browser lokal.
-   Pengujian instalasi, mode standalone, dan CRUD dari Android masih
    perlu dilakukan langsung pada perangkat.

## 14. Acceptance criteria

### Aplikasi dan jaringan

-   [ ] Aplikasi berjalan dari Laragon Apache.
-   [ ] PHP terhubung ke `db_petshop`.
-   [ ] HP dan laptop mengakses aplikasi melalui LAN.
-   [ ] Perubahan dari satu perangkat dapat dibaca perangkat lain.

### JEasyUI Mobile

-   [x] Library dimuat.
-   [x] NavPanel dan navigasi panel diuji di laptop dan HP.
-   [x] Navigasi awal aplikasi utama berhasil.
-   [x] Modul Produk menggunakan komponen EasyUI dan CRUD berjalan.
-   [x] Seluruh 11 modul selesai (konfirmasi pengguna; tidak diuji ulang
    dalam tahap PWA ini).
-   [ ] Seluruh modul nyaman digunakan di HP.

### CRUD dan alur bisnis

-   [x] CRUD Produk berjalan menurut konfirmasi pengguna.
-   [ ] CRUD modul lain diuji.
-   [ ] Pembelian dan detail tersimpan konsisten.
-   [ ] Penjualan dan detail tersimpan konsisten.
-   [ ] Perubahan stok sesuai transaksi.
-   [ ] Laporan membaca data aktual.

### PWA

-   [x] HTTPS lokal berhasil dari HP (konfirmasi pengguna).
-   [x] Manifest valid secara JSON.
-   [x] Ikon PNG 192x192 dan 512x512 tersedia.
-   [x] Service Worker terdaftar pada browser lokal.
-   [ ] Request API dan transaksi terverifikasi mencapai jaringan.
-   [x] Fallback offline diuji pada browser lokal.
-   [ ] PWA dapat diinstal.
-   [ ] PWA terbuka dalam mode standalone.
-   [ ] CRUD berjalan saat laptop server dan jaringan lokal aktif.
-   [ ] Data terbaru terbaca setelah jaringan tersambung kembali.

## 15. Risiko dan mitigasi

  -----------------------------------------------------------------------
  Risiko                              Mitigasi
  ----------------------------------- -----------------------------------
  Perubahan UI merusak CRUD           Patch kecil, uji setelah setiap
                                      perubahan

  Event EasyUI tidak berfungsi        Periksa inisialisasi, selector,
                                      event delegation, Console

  API/path salah                      Baca endpoint aktual, jangan
                                      menebak

  Dua anggota mengubah file sama      Koordinasi file ownership dan
                                      branch/PR

  IP berubah                          Periksa IPv4 aktual

  Firewall memblokir HP               Periksa izin Apache pada jaringan
                                      privat

  Service Worker gagal                Pastikan HTTPS dan sertifikat
                                      dipercaya

  Cache data lama                     Cache aset statis saja; jangan
                                      cache API dinamis sembarangan

  Laptop server mati                  Tampilkan server tidak tersedia;
                                      CRUD tidak dapat dilakukan
  -----------------------------------------------------------------------

## 16. Keputusan proyek yang harus dipertahankan

1.  Tetap PHP + MySQL.
2.  Tetap Laragon Apache.
3.  Tetap satu database bersama `db_petshop`.
4.  Tetap menggunakan jQuery EasyUI Mobile karena kewajiban dosen.
5.  PWA menjadi lapisan instalasi, bukan pengganti JEasyUI Mobile.
6.  Tidak perlu hosting publik untuk demonstrasi LAN.
7.  Tidak perlu Docker/Nginx untuk ruang lingkup saat ini.
8.  Login dan role aplikasi membatasi akses modul sesuai tanggung jawab.
9.  Tidak merusak modul yang telah berjalan.
10. Modul Produk versi final menjadi acuan implementasi CRUD mobile.

## 17. Instruksi untuk AI agent

Sebelum mengerjakan tugas, baca `AGENTS.md`. Periksa file aktual,
gunakan Produk sebagai baseline, buat patch minimal, jangan mengubah
backend/schema/file bersama tanpa alasan dan persetujuan, lalu berikan
langkah uji yang dapat dilakukan pengguna.

**Prinsip utama: pertahankan yang sudah berjalan, lanjutkan bertahap,
penuhi kewajiban JEasyUI Mobile, dan jangan membuat sistem lebih
kompleks daripada kebutuhan CRUD terhubung dan PWA lokal.**
