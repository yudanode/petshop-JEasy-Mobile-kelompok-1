<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<link rel="stylesheet" href="assets/css/stock.css">

<section class="stock-module" id="stockModule">
    <div class="section-heading">
        <div>
            <h2>Manajemen Stok</h2>
            <p>Pantau ketersediaan produk dan riwayat pergerakan stok.</p>
        </div>
        <a href="index.php?page=dashboard" class="easyui-linkbutton">Home</a>
    </div>

    <div class="stock-summary" id="stockSummary">
        <div class="stock-summary-card"><span>Total produk</span><strong id="smTotalProducts">—</strong></div>
        <div class="stock-summary-card"><span>Total unit stok</span><strong id="smStockUnits">—</strong></div>
        <div class="stock-summary-card"><span>Stok menipis</span><strong id="smLowStock">—</strong></div>
        <div class="stock-summary-card"><span>Stok habis</span><strong id="smOutOfStock">—</strong></div>
    </div>

    <div class="stock-panel">
        <h3>Daftar Stok Produk</h3>
        <div class="stock-filters stock-inventory-filters">
            <input type="search" id="smInventorySearch" style="width:100%">
            <select id="smInventoryCategory" style="width:100%">
                <option value="">Semua kategori</option>
            </select>
            <select id="smInventoryFilter" style="width:100%">
                <option value="">Semua status stok</option>
                <option value="available">Tersedia</option>
                <option value="low">Menipis</option>
                <option value="out">Habis</option>
            </select>
        </div>
        <p class="stock-status" id="smInventoryStatus" role="status">Memuat daftar stok...</p>
        <div id="smInventoryList" class="stock-inventory-list" style="width:100%"></div>
    </div>

    <div class="stock-panel">
        <h3>Catat pergerakan manual</h3>
        <p class="stock-hint">
            Gunakan untuk pergerakan manual yang bukan berasal dari pembelian atau checkout penjualan.
            Pembelian dicatat melalui penerimaan pembelian; penjualan memperbarui stok melalui kasir.
        </p>
        <form id="stockForm">
            <label>
                Produk
                <select name="product_id" id="smProduct" required>
                    <option value="">Memuat produk...</option>
                </select>
            </label>

            <div class="stock-form-grid">
                <label>
                    Jenis pergerakan
                    <select name="movement_type" id="smType" required>
                        <option value="IN">IN — Stok masuk</option>
                        <option value="OUT">OUT — Stok keluar</option>
                        <option value="ADJUSTMENT">ADJUSTMENT — Koreksi stok</option>
                    </select>
                </label>
                <label>
                    Jumlah
                    <input type="text" name="quantity" id="smQuantity" required>
                </label>
            </div>

            <p class="stock-hint" id="smQuantityHint">
                Masukkan jumlah barang yang bertambah. Gunakan angka positif.
            </p>

            <label>
                Kode referensi (opsional)
                <input type="text" name="reference_code" id="smReference" maxlength="30"
                       placeholder="Contoh: MAN-001">
            </label>

            <label>
                Keterangan (opsional)
                <textarea name="notes" id="smNotes" rows="2" maxlength="2000"
                          placeholder="Contoh: Stok awal atau koreksi hasil pemeriksaan fisik."></textarea>
            </label>

            <div class="stock-form-actions">
                <button type="submit" class="stock-primary" id="smSave">Simpan pergerakan</button>
                <button type="reset" class="stock-secondary" id="smReset">Bersihkan</button>
            </div>
            <p class="stock-message" id="smFormMessage" role="status"></p>
        </form>
    </div>

    <div class="stock-panel">
        <h3>Catat penerimaan dari pembelian</h3>
        <p class="stock-hint">
            Pilih pembelian yang barangnya sudah diterima. Sistem akan menambahkan stok dari seluruh detail pembelian
            dan mencatat pergerakan IN satu kali untuk nomor pembelian tersebut. Jangan mencatat pembelian yang sama
            lagi melalui pergerakan manual.
        </p>
        <div class="stock-receive-row">
            <select id="smPurchase" style="width:100%" aria-label="Pilih pembelian yang diterima">
                <option value="">Memuat pembelian...</option>
            </select>
            <button type="button" class="stock-primary" id="smReceive">Catat penerimaan</button>
        </div>
        <p class="stock-message" id="smPurchaseMessage" role="status"></p>
    </div>

    <div class="stock-panel">
        <div class="stock-history-heading">
            <div>
                <h3>Riwayat pergerakan stok</h3>
                <p class="stock-hint">Maksimal 250 catatan terbaru ditampilkan.</p>
            </div>
            <button type="button" class="stock-secondary" id="smRefresh">Refresh</button>
        </div>
        <div class="stock-movement-summary" aria-label="Ringkasan jumlah catatan pergerakan">
            <span>Catatan: <strong id="smTotal">0</strong></span>
            <span>IN: <strong id="smIn">0</strong></span>
            <span>OUT: <strong id="smOut">0</strong></span>
            <span>Penyesuaian: <strong id="smAdjust">0</strong></span>
        </div>

        <div class="stock-filters">
            <input type="search" id="smSearch" style="width:100%">
            <select id="smFilterType" style="width:100%">
                <option value="">Semua jenis</option>
                <option value="IN">Stok masuk</option>
                <option value="OUT">Stok keluar</option>
                <option value="ADJUSTMENT">Penyesuaian</option>
            </select>
        </div>

        <p class="stock-status" id="smStatus" role="status">Memuat riwayat stok...</p>
        <div class="stock-table-wrap">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Referensi / Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody id="smRows">
                    <tr><td colspan="6">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="stock-mobile-list" id="smMobileRows"></div>
        <p class="stock-hint">
            Riwayat stok bersifat catatan transaksi. Jika ada kesalahan, buat pergerakan ADJUSTMENT sebagai koreksi,
            bukan menghapus riwayat lama.
        </p>
    </div>
</section>

<script src="assets/js/stock.js"></script>
