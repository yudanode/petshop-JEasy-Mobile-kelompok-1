<section id="dashboard">
    <div class="section-heading">
        <div><h2>Dashboard</h2><p>Ringkasan toko hari ini</p></div>
        <a href="javascript:void(0)" id="refresh-dashboard" class="easyui-linkbutton" data-options="iconCls:'icon-reload'">Refresh</a>
        
    </div>
    <div class="stats-grid">
        <div class="stat"><span>Total produk</span><strong id="total-produk">—</strong></div>
        <div class="stat"><span>Total stok</span><strong id="total-stok">—</strong></div>
        <div class="stat"><span>Pelanggan</span><strong id="total-pelanggan">—</strong></div>
        <div class="stat"><span>Penjualan hari ini</span><strong id="total-penjualan">—</strong></div>
    </div>
    <p id="sync-status" class="sync-status" role="status">Menghubungkan ke server...</p>
    <h3>Menu utama</h3>
    <div class="menu-grid">
        <?php foreach (['categories'=>'Kategori','products'=>'Produk','suppliers'=>'Supplier','purchases'=>'Pembelian','purchase-details'=>'Detail Pembelian','customers'=>'Pelanggan','sales'=>'Penjualan','sale-details'=>'Detail Penjualan','stock'=>'Stok','reports'=>'Laporan'] as $key=>$label): ?>
            <a class="easyui-linkbutton" href="index.php?page=<?= $key ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
    <h3>Produk terbaru</h3>
    <ul id="recent-products" class="product-list"><li>Memuat data...</li></ul>
</section>

