<link rel="stylesheet" href="assets/css/stock.css">

<section class="stock-module" id="stockModule">
    <div class="section-heading">
        <div>
            <h2>Manajemen Stok</h2>
            <p>Catat stok masuk, stok keluar, dan penyesuaian stok.</p>
        </div>
        <a href="index.php?page=dashboard" class="easyui-linkbutton">Home</a>
    </div>

    <div class="stock-summary" id="stockSummary">
        <div class="stock-summary-card"><span>Total pergerakan</span><strong id="smTotal">0</strong></div>
        <div class="stock-summary-card"><span>Stok masuk</span><strong id="smIn">0</strong></div>
        <div class="stock-summary-card"><span>Stok keluar</span><strong id="smOut">0</strong></div>
        <div class="stock-summary-card"><span>Penyesuaian</span><strong id="smAdjust">0</strong></div>
    </div>

    <div class="stock-panel">
        <h3>Catat pergerakan stok</h3>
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
                    <input type="number" name="quantity" id="smQuantity" step="1" min="1" required>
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
            dan mencatat pergerakan IN satu kali untuk nomor pembelian tersebut.
        </p>
        <div class="stock-receive-row">
            <select id="smPurchase">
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

        <div class="stock-filters">
            <input type="search" id="smSearch" placeholder="Cari produk, referensi, keterangan...">
            <select id="smFilterType">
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
