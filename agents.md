# AGENTS.md --- Instruksi AI Agent Proyek Pet Shop

**Wajib dibaca sebelum mengubah kode.** Dokumen ini menjelaskan konteks,
tujuan, arsitektur, status, dan batasan kerja AI coding agent pada
proyek Pet Shop.

## 1. Konteks proyek

Pet Shop adalah aplikasi pengelolaan toko hewan berbasis **PHP +
MySQL**. Aplikasi berjalan secara lokal melalui **Laragon (Apache +
MySQL)** pada satu laptop server. Laptop dan smartphone anggota kelompok
mengakses aplikasi melalui hotspot/Wi-Fi lokal yang sama.

Proyek dikerjakan oleh kelompok beranggotakan tujuh orang dan kolaborasi
kode dilakukan melalui GitHub.

### Tujuan utama

1.  Mendemonstrasikan praktik CRUD yang benar-benar terhubung dan saling
    berbagi data melalui satu database MySQL.
2.  Menghubungkan modul produk, kategori, supplier, pelanggan,
    pembelian, penjualan/kasir, stok, detail transaksi, dan laporan
    sesuai implementasi yang tersedia.
3.  Memungkinkan beberapa perangkat melihat data dari server/database
    yang sama.
4.  Memenuhi ketentuan dosen dengan menggunakan **jQuery EasyUI Mobile
    secara nyata pada antarmuka**, bukan hanya memuat file library.
5.  Mengembangkan aplikasi menjadi **PWA yang dapat diinstal di
    smartphone** setelah modul utama stabil.
6.  Menjaga aplikasi tetap sederhana, mudah dijalankan, dan tidak
    overengineering.

## 2. Aturan tertinggi: jangan merusak yang sudah berjalan

**Pertahankan kode, fungsi, endpoint, dan struktur yang sudah dinyatakan
berhasil oleh pengguna.** Lakukan perubahan sekecil mungkin.

### Dilarang tanpa persetujuan eksplisit

-   Menulis ulang seluruh aplikasi atau melakukan refactor besar hanya
    karena preferensi agent.
-   Mengganti PHP dengan Laravel, Node.js, React, Vue, atau framework
    lain.
-   Mengganti Laragon Apache dengan Docker, Nginx, Linux server, atau
    cloud.
-   Mengganti MySQL dengan Firebase atau database lain.
-   Mengubah nama database `db_petshop`.
-   Mengubah nama tabel/kolom, tipe data, enum, foreign key, atau
    relasi.
-   Mengubah endpoint API, nama folder, format request/response, atau
    kontrak JSON yang telah digunakan.
-   Mengubah secara luas `index.php`, `config/database.php`,
    `api/catalog-common.php`, `assets/js/app.js`, atau
    `assets/css/style.css`.
-   Menghapus `mobile-test.php` sebelum pengguna menyetujuinya.
-   Menambahkan login, role, permission, atau autentikasi. Aplikasi saat
    ini dirancang menggunakan dashboard bersama tanpa login.
-   Menambahkan framework, bundler, package manager, atau dependensi
    baru jika tidak diperlukan.
-   Menghapus atau mengganti kode yang telah dikonfirmasi berhasil.
-   Melakukan commit, push, merge, reset, rebase, atau force-push ke
    GitHub tanpa izin pengguna.

### Prosedur sebelum mengedit

1.  Baca `AGENTS.md` dan `PRD.md`.
2.  Periksa struktur repository dan file aktual.
3.  Baca file target secara utuh beserta JavaScript, API, CSS, dan
    dependensi yang terkait.
4.  Identifikasi fungsi yang sudah berjalan sebagai baseline.
5.  Sebutkan file yang akan diubah dan alasan perubahan.
6.  Pilih patch terkecil; jangan menimpa seluruh file jika cukup
    mengubah satu bagian.
7.  Jika endpoint/schema/kode final belum terlihat, minta file terkait.
    Jangan menebak.
8.  Setelah perubahan, berikan langkah uji dan tunggu hasil aktual
    pengguna sebelum menyatakan berhasil.

Jika instruksi agent bertentangan dengan perilaku aplikasi yang telah
terbukti berjalan, **utamakan mempertahankan perilaku aplikasi** dan
minta klarifikasi.

## 3. Stack dan arsitektur yang ditetapkan

  -----------------------------------------------------------------------
  Lapisan                             Teknologi
  ----------------------------------- -----------------------------------
  Backend                             PHP

  Database                            MySQL, `db_petshop`

  Server lokal                        Apache melalui Laragon

  Koneksi database                    PDO

  UI                                  HTML, CSS, JavaScript, jQuery

  UI mobile wajib                     jQuery EasyUI Mobile

  Versi library                       jQuery EasyUI 1.10 atau lebih baru;
                                      versi tepat periksa file lokal

  Target instalasi                    PWA

  Kolaborasi                          GitHub

  Jaringan                            Satu laptop server, beberapa
                                      perangkat di hotspot/Wi-Fi lokal
  -----------------------------------------------------------------------

Arsitektur:

``` text
HP/Laptop anggota
       |
       | Hotspot / Wi-Fi lokal
       v
Laptop server — Laragon / Apache
       |
       +---- Halaman PHP dan API
       |
       v
MySQL — db_petshop
```

Database berada di laptop server, bukan disalin ke setiap HP. Semua
klien mengakses server dan database yang sama. IP `192.168.137.1` pernah
digunakan dan akses HP sudah berhasil, tetapi periksa IPv4 aktual jika
jaringan berubah.

## 4. Struktur proyek yang diketahui

Periksa repository sebelum membuat atau mengubah file. Gambaran
struktur:

``` text
petshop/
├── index.php
├── mobile-test.php
├── config/database.php
├── api/
│   ├── catalog-common.php
│   ├── products/
│   ├── categories/
│   └── ... endpoint modul lainnya
├── pages/
│   ├── dashboard.php
│   ├── categories.php
│   ├── products.php
│   ├── suppliers.php
│   ├── purchases.php
│   ├── purchase-details.php
│   ├── customers.php
│   ├── sales.php
│   ├── sale-details.php
│   ├── stock.php
│   └── reports.php
└── assets/
    ├── css/style.css
    ├── js/app.js
    └── jeasyui/
```

Jangan menganggap semua modul atau endpoint di atas sudah selesai.
Verifikasi file aktual dan ejaan nama folder API sebelum menggunakannya.

## 5. Status proyek --- baseline yang harus dipertahankan

### Backend dan database

-   Koneksi PHP ke MySQL menggunakan PDO telah berhasil.
-   Database `db_petshop` digunakan.
-   API dan logika CRUD telah dikembangkan.
-   Helper API katalog menggunakan response JSON dengan struktur
    `success`, `message`, dan `data`.
-   Baca `api/catalog-common.php` dan endpoint aktual sebelum membuat
    integrasi baru.
-   Jangan mengubah backend atau schema jika kebutuhan dapat
    diselesaikan pada frontend.

### Routing dan akses LAN

-   `index.php` menjadi entry point dan menggunakan parameter `page`
    dengan daftar halaman yang diizinkan.
-   Navigasi bawah menyediakan Home, Produk, Kasir, dan Stok.
-   Akses website dari HP melalui hotspot/Wi-Fi lokal telah berhasil.
-   Integrasi awal NavPanel dan panel menu JEasyUI Mobile pada aplikasi
    utama telah diuji; pengguna menyatakan seluruh tujuh pemeriksaan
    awal berhasil.
-   `mobile-test.php` berhasil menguji NavPanel dan navigasi panel pada
    laptop serta HP. Jangan hapus dahulu.

### JEasyUI Mobile

-   Library lokal tersedia di `assets/jeasyui/`, termasuk
    `jquery.min.js`, `jquery.easyui.min.js`, dan
    `jquery.easyui.mobile.js`.
-   Pengujian NavPanel, toolbar, dan perpindahan panel berhasil.
-   Penggunaan JEasyUI Mobile merupakan kewajiban dosen.
-   Memuat CSS/JS saja tidak cukup: komponen mobile harus benar-benar
    digunakan dalam halaman.
-   Periksa plugin/opsi yang tersedia pada versi library lokal sebelum
    menggunakannya.

### Produk --- baseline frontend yang berhasil

**Modul Produk telah dikonfirmasi berhasil menjalankan CRUD. Jadikan
versi `pages/products.php` terakhir di repository sebagai acuan. Jangan
menggantinya dengan kode lama dari percakapan atau membuat ulang dari
nol.**

Perbaikan penting pada versi yang berhasil: - Selector elemen dialog
menggunakan `document.getElementById()` atau selector dokumen yang
sesuai, karena inisialisasi EasyUI dapat memindahkan elemen dialog
keluar dari root modul. - Validasi form mengikuti pola yang berhasil,
termasuk `jq(this).form('validate')`. - Nilai widget EasyUI (ComboBox,
TextBox, NumberBox) dikumpulkan secara eksplisit ke `FormData`. - Event
Tambah/Edit/Hapus ditangani melalui satu event delegation yang sudah
diuji; hindari event ganda. - Pencarian, filter kategori, ringkasan
stok, dan aturan penghapusan produk dengan stok 0 tetap dipertahankan. -
Endpoint produk yang diketahui mengikuti pola `api/products/index.php`,
`create.php`, `update.php`, dan `delete.php`; tetap periksa file aktual.

**Untuk modul lain, baca file Produk final di repository dan tiru pola
yang terbukti bekerja. Jangan menggunakan potongan kode Produk yang
lebih lama.**

### PWA dan HTTPS

-   HTTPS lokal melalui mkcert dan akses dari HP dikonfirmasi pengguna.
    Kondisi sertifikat perangkat tidak diuji ulang pada setiap tugas.
-   Manifest, Service Worker, ikon, dan halaman offline tersedia di
    repository sebagai lapisan tambahan website.
-   Worker terdaftar pada browser lokal dengan scope `/petshop/`.
    Registrasi pada URL HTTPS dan perangkat Android tetap perlu diuji
    langsung dari perangkat.
-   Service Worker memerlukan secure context. HTTP melalui IP LAN biasa
    tidak memenuhi syarat.
-   Jika menggunakan mkcert, CA lokal perlu dipercaya oleh HP. Jangan
    pernah membagikan `rootCA-key.pem`.
-   PWA tetap membutuhkan laptop server dan jaringan lokal untuk operasi
    CRUD. Jangan menjanjikan transaksi database offline.

## 6. Tujuan dan aturan penggunaan jQuery EasyUI Mobile

JEasyUI Mobile diwajibkan dosen dan harus digunakan secara nyata
untuk: - navigasi mobile berbasis panel; - toolbar mobile; - daftar data
yang nyaman di smartphone; - form dan dialog tambah/edit; - kontrol
input/pilihan; - tombol dan interaksi yang mudah disentuh; - konsistensi
antarmodul.

Aturan: 1. Gunakan NavPanel/toolbar/navigasi sesuai pola yang sudah
berhasil. 2. Gunakan DataList atau komponen daftar mobile yang tersedia
untuk daftar data yang sesuai. 3. Gunakan Dialog, Form, TextBox,
ComboBox, NumberBox, atau komponen lain sesuai kebutuhan dan dukungan
versi lokal. 4. Periksa library lokal; jangan mengarang nama plugin atau
opsi. 5. Pertahankan koneksi ke API PHP yang sudah ada. 6. CSS responsif
boleh mendukung, tetapi tidak menggantikan penggunaan komponen JEasyUI
Mobile. 7. Pertahankan tampilan laptop agar aplikasi tetap bisa
didemonstrasikan dari browser desktop. 8. Jangan memaksa aplikasi
menjadi SPA baru jika routing PHP yang ada sudah bekerja.

## 7. Aturan backend dan API

-   Baca endpoint aktual sebelum menulis `fetch()`.
-   Jangan menebak nama folder API atau payload.
-   Pertahankan format request/response yang digunakan frontend.
-   Gunakan PDO prepared statements.
-   Validasi input di backend; validasi frontend hanya pelengkap.
-   Escape teks pengguna sebelum ditampilkan sebagai HTML.
-   Tangani response JSON dan HTTP error secara benar.
-   Jangan mengubah aturan stok, transaksi, relasi, atau perhitungan
    uang tanpa memeriksa implementasi.
-   Operasi transaksi multi-tabel harus menjaga konsistensi; gunakan
    transaksi database bila memang diperlukan dan perubahan disetujui.
-   Jangan menyembunyikan error yang berguna untuk debugging, tetapi
    jangan membocorkan kredensial.

### Skema yang pernah dibagikan pengguna

-   `products`: `product_id`, `category_id`, `product_code`,
    `product_name`, `brand`, `animal_type`, `unit`, `purchase_price`,
    `selling_price`, `stock`, `minimum_stock`, `created_at`.
-   `sales`: `sale_id`, `user_id`, `customer_id`, `invoice_number`,
    `sale_date`, `total_amount`, `discount`, `grand_total`,
    `payment_method`, `paid_amount`, `change_amount`.
-   `sale_details`: `sale_detail_id`, `sale_id`, `product_id`,
    `quantity`, `selling_price`, `subtotal`.
-   `purchases`: `purchase_id`, `supplier_id`, `user_id`,
    `purchase_number`, `purchase_date`, `total_amount`, `status`.
-   `purchase_details`: `purchase_detail_id`, `purchase_id`,
    `product_id`, `quantity`, `purchase_price`, `subtotal`.

Pada schema yang dibagikan, `sales.user_id` dan `purchases.user_id` NOT
NULL; `payment_method` pada sales menggunakan enum `cash`, `transfer`,
`qris`. Jangan mengarang nilai user_id atau mengubah constraint. Schema
aktual pada database/repository adalah sumber kebenaran.

## 8. Aturan modul transaksi dan stok

-   Penjualan harus memeriksa ketersediaan stok.
-   Stok berkurang hanya melalui proses backend yang sah dan transaksi
    berhasil.
-   Pembelian berstatus diterima mengikuti logika penambahan stok yang
    sudah ada.
-   Pembatalan transaksi tidak boleh mengubah stok secara keliru.
-   Jangan mengubah stok langsung dari frontend.
-   Jangan mengubah perhitungan subtotal, diskon, grand total,
    pembayaran, dan kembalian tanpa memeriksa kode.
-   Jangan menghapus data historis yang masih direferensikan transaksi.

## 9. Aturan PWA

File PWA:

``` text
petshop/
├── manifest.json
├── service-worker.js
├── offline.html
└── assets/icons/
    ├── icon-192.png
    └── icon-512.png
```

Manifest menggunakan `start_url` dan `scope` `/petshop/`, tampilan
`standalone`, warna tema hijau Pet Shop, dan ikon PNG 192x192 serta
512x512. Service Worker hanya menyimpan daftar aset statis yang
diizinkan; halaman PHP dan API tidak disimpan, dan request API maupun
mutasi diteruskan ke jaringan. Cache memiliki versi dan cache lama
dihapus saat worker aktif. Halaman offline hanya memberi informasi
koneksi dan tombol coba lagi.

Jangan membuat antrean atau CRUD offline. Operasi database tetap
membutuhkan laptop server dan jaringan lokal. Instalasi dan tampilan
standalone wajib diuji dari Chrome Android; jangan menyatakan
pengujiannya berhasil sebelum dilakukan.

## 10. Kolaborasi GitHub --- tujuh anggota

-   GitHub adalah tempat kolaborasi kode kelompok.
-   Hormati pembagian modul/file yang sudah ditentukan kelompok.
-   Sinkronkan perubahan terbaru sebelum mulai.
-   Hindari dua anggota mengedit file yang sama bersamaan.
-   Gunakan feature branch dan Pull Request jika workflow repository
    sudah menggunakannya.
-   File bersama seperti `index.php`, `style.css`, `app.js`,
    `config/database.php`, dan `api/catalog-common.php` tidak boleh
    diubah tanpa koordinasi.
-   Jangan commit kredensial, password, sertifikat privat,
    `rootCA-key.pem`, atau dump database sensitif.
-   Jangan force-push atau menimpa pekerjaan anggota lain.
-   Jangan mengasumsikan nama atau pembagian tugas anggota yang belum
    diberikan.

## 11. Standar UI/UX

-   Gunakan Bahasa Indonesia pada label, tombol, status, dan pesan
    validasi.
-   Istilah konsisten: Kategori, Produk, Supplier, Pelanggan, Pembelian,
    Penjualan/Kasir, Detail, Stok, Laporan.
-   Pertahankan palet hijau yang telah digunakan kecuali diminta
    berubah.
-   Target sentuh nyaman untuk HP.
-   Sediakan loading, empty state, error state, dan success feedback.
-   Hindari horizontal overflow dan nested scrollbar yang tidak perlu.
-   Jangan merusak tampilan desktop saat memperbaiki mobile.
-   Tombol hapus harus mengikuti aturan bisnis; produk dengan stok lebih
    dari 0 tidak boleh dihapus jika aturan API saat ini melarangnya.

## 12. Workflow wajib setiap kali agent menerima tugas

### Pahami

Baca dokumen ini, PRD, file target, dependensi, endpoint, dan schema
terkait.

### Rencanakan

Sebutkan file yang akan diubah, alasan, dan risiko. Pilih perubahan
paling kecil. Minta persetujuan jika menyentuh database, API bersama,
routing, atau file global.

### Implementasikan

Pertahankan fungsi yang ada. Hindari event handler ganda, inisialisasi
widget ganda, dan penulisan ulang file tanpa kebutuhan.

### Uji

Untuk setiap modul CRUD, uji: 1. Read dari database. 2. Create dan
pastikan data tersimpan. 3. Update dan pastikan perubahan tersimpan. 4.
Delete sesuai aturan relasi/bisnis. 5. Validasi input dan error. 6.
Tampilan laptop dan HP. 7. Console browser, request HTTP, dan error PHP
yang relevan.

### Laporkan

Sebutkan file yang diubah, ringkasan, tes yang benar-benar dilakukan,
hasil, dan hal yang belum diuji. Jangan menyatakan berhasil hanya karena
kode sudah ditulis.

## 13. Prinsip keputusan

Jika tidak tahu endpoint, schema, payload, versi komponen, atau file
final: - periksa repository/file aktual; atau - minta pengguna mengirim
file terkait.

Jangan menebak dan jangan membuat implementasi berdasarkan asumsi.

**Prinsip utama: pertahankan yang sudah berjalan, lanjutkan bertahap,
penuhi kewajiban JEasyUI Mobile, dan jangan membuat sistem lebih
kompleks daripada kebutuhan CRUD terhubung serta PWA lokal.**
