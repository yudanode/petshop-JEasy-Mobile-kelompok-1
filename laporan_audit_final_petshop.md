# Laporan Audit Final Pet Shop

**Tanggal audit:** 1 Desember 2026  
**Mode:** Read-only; tidak ada file aplikasi, konfigurasi, database, atau transaksi yang diubah selama audit.

## 1. Ringkasan kondisi

Aplikasi dapat dibuka dan menampilkan data. Validasi sintaks pada 60 file PHP lulus, dan 17 endpoint GET yang diperiksa mengembalikan HTTP 200 dengan respons sukses. Semua 11 route berhasil dibuka pada browser dengan lebar 360 px tanpa horizontal overflow; pemeriksaan sebelumnya juga tidak menemukan overflow pada 390 px dan desktop 1440 px.

Aplikasi belum siap dianggap stabil untuk transaksi dan laporan maupun untuk HTTPS/PWA. Temuan utama adalah laporan memasukkan penjualan belum dibayar dan pembelian yang masih menunggu penerimaan stok, rute Detail Penjualan gagal tanpa ID transaksi, tabel laporan tidak melakukan escaping teks, serta HTTPS/PWA belum siap.

CRUD tulis dan transaksi tidak diuji karena audit melarang perubahan data. Hasil transaksi di bawah merupakan pemeriksaan kode, bukan uji tulis end-to-end.

## 2. Status 11 modul

| Modul | Hasil |
|---|---|
| Dashboard | Route dan data API terbuka. Query jumlah penjualan hari ini belum mengecualikan transaksi yang belum dibayar. |
| Kategori | Route dan pembacaan data berfungsi; operasi tulis tidak diuji. |
| Produk | Route dan pembacaan data berfungsi; operasi tulis tidak diuji. |
| Supplier | Route dan pembacaan data berfungsi; operasi tulis tidak diuji. |
| Pelanggan | Route dan pembacaan data berfungsi; operasi tulis tidak diuji. |
| Pembelian | Route terbuka; status dapat menjadi `received` sebelum stok diterima. |
| Detail Pembelian | Route/API tersedia; alur penerimaan stok menggunakan transaksi database. Operasi tulis tidak diuji. |
| Penjualan/Kasir | Route terbuka; checkout memeriksa stok dan menggunakan transaksi database. Checkout tidak dijalankan. |
| Detail Penjualan | Memerlukan `sale_id`, tetapi menu membukanya tanpa ID. Terbukti menghasilkan error JavaScript; tidak ditemukan tautan dari Kasir yang menyertakan ID. |
| Stok | Route dan pembacaan data berfungsi. Saat API produk gagal, ringkasan direset menjadi nol meski status error ditampilkan. |
| Laporan | Filter dan data laporan terbuka. Menggunakan EasyUI klasik `datagrid`, bukan komponen daftar mobile; empty state per tabel belum tersedia. |

## 3. Backend

- Sintaks 60 file PHP lulus.
- 17 endpoint GET yang diuji merespons HTTP 200 dan `success=true`.
- Kode yang ditinjau menggunakan PDO; query dinamis yang diperiksa memakai prepared statements.
- Belum ada operasi create/update/delete yang dijalankan selama audit.
- Aplikasi belum memakai login. Endpoint dapat diakses oleh klien yang dapat mencapai server; pembatasan firewall dan jaringan lokal penting.

## 4. Transaksi dan stok

### Temuan

1. **Laporan penjualan memasukkan transaksi belum dibayar.** Query laporan tidak memfilter pembayaran. Pada data saat audit terdapat dua transaksi belum dibayar, dan laporan rentang seluruh tanggal menghitung keduanya. Query detail produk terjual juga tidak mengecualikannya. Query Dashboard menghitung semua penjualan pada hari itu.
2. **Status pembelian mendahului penerimaan stok.** [api/purchases/create.php](./api/purchases/create.php) menetapkan status `received` ketika header dibuat. Pembelian yang sama masih muncul sebagai menunggu penerimaan stok, tetapi dihitung sebagai pembelian diterima dalam laporan.
3. **Perlindungan transaksi yang ditinjau:** checkout dan penerimaan pembelian memakai transaksi database, penguncian baris, pemeriksaan stok/duplikasi, serta pencatatan `stock_movements`. Tidak ditemukan jalur yang jelas menyebabkan update stok parsial pada pemeriksaan statis. Ini belum dibuktikan melalui uji tulis.

Referensi utama: [api/reports/index.php](./api/reports/index.php), [api/dashboard.php](./api/dashboard.php), [api/purchases/create.php](./api/purchases/create.php).

## 5. JEasyUI Mobile dan tampilan

- NavPanel dan komponen mobile benar-benar digunakan pada sebagian besar modul.
- [pages/reports.php](./pages/reports.php) menggunakan tiga EasyUI klasik DataGrid; ini belum konsisten dengan target antarmuka mobile.
- Semua route tidak menunjukkan horizontal overflow pada 360 px; pengujian sebelumnya juga tidak menemukannya pada 390 px dan 1440 px.
- Sejumlah kontrol lebih kecil dari target sentuh umum 44 px. Contoh yang terukur: Menu 29 px, navigasi bawah 41 px, tombol filter laporan 43 px.
- Pengujian dilakukan melalui browser, bukan perangkat Android fisik.

## 6. Keamanan dasar

- Tidak tampak indikasi injeksi SQL langsung pada query dinamis yang diperiksa; input query tersebut diparameterisasi.
- Kolom teks pada DataGrid laporan tidak menggunakan formatter escaping. Renderer DataGrid lokal menyisipkan nilai sel ke HTML tanpa escaping default. Ini menimbulkan risiko HTML injection tersimpan pada nilai seperti nama produk, pelanggan, invoice, atau nomor pembelian. Referensi: [pages/reports.php](./pages/reports.php) dan [assets/jeasyui/plugins/jquery.datagrid.js](./assets/jeasyui/plugins/jquery.datagrid.js).
- Karena tidak ada login, akses endpoint tulis bergantung pada perlindungan jaringan. Server sebaiknya hanya dapat dijangkau dari jaringan lokal yang dipercaya dan tidak diekspos melalui port forwarding.

## 7. HTTPS lokal dan kesiapan PWA

- Manifest, service worker, halaman offline, dan ikon PWA yang diperiksa belum tersedia.
- `localhost` merespons melalui HTTP. Port 443 juga merespons HTTP biasa, bukan TLS; permintaan HTTPS gagal pada negosiasi TLS.
- IP `192.168.137.1` tidak muncul pada antarmuka jaringan lingkungan audit dan tidak dapat dijangkau. Akses LAN dari laptop/hotspot pengguna belum dapat dipastikan.
- URL berbasis `index.php?page=...` dapat menjadi dasar PWA di bawah `/petshop/`. Instalasi Chrome Android belum siap sebelum HTTPS yang dipercaya perangkat tersedia, kemudian manifest dan service worker dibuat. Cache perlu dibatasi pada aset statis; jangan cache API atau transaksi.

## 8. Daftar masalah dan prioritas

### Prioritas tinggi

1. Selaraskan laporan dan Dashboard dengan transaksi penjualan yang benar-benar selesai/dibayar.
2. Selaraskan status pembelian dengan penerimaan stok aktual.
3. Escape teks yang dirender DataGrid laporan.
4. Konfigurasikan HTTPS aktif dan tepercaya sebelum memulai uji instalasi PWA.

### Prioritas menengah

5. Perbaiki navigasi Detail Penjualan agar membawa `sale_id` valid.
6. Jangan menampilkan angka stok nol sebagai ringkasan ketika pemuatan API gagal; tandai data sebagai tidak tersedia atau pertahankan nilai terakhir.
7. Adaptasikan tabel laporan untuk penggunaan mobile dan tambahkan empty state.
8. Tingkatkan ukuran kontrol sentuh yang terlalu kecil.
9. Batasi akses server dan endpoint pada jaringan lokal yang dipercaya.

## 9. Perubahan dan batas pengujian

Tidak ada perubahan aplikasi atau data selama audit. Worktree telah memiliki perubahan lokal pada enam file berikut; perubahan tersebut dipertahankan:

- [api/dashboard.php](./api/dashboard.php)
- [assets/css/stock.css](./assets/css/stock.css)
- [assets/js/app.js](./assets/js/app.js)
- [assets/js/stock.js](./assets/js/stock.js)
- [pages/dashboard.php](./pages/dashboard.php)
- [pages/stock.php](./pages/stock.php)

Belum dilakukan uji CRUD tulis, transaksi pada database pengujian terisolasi, pengujian perangkat Android fisik, maupun akses dari hotspot pengguna.
