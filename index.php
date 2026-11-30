<?php
$pages = [
    'dashboard' => 'Dashboard',
    'categories' => 'Kategori',
    'products' => 'Produk',
    'suppliers' => 'Supplier',
    'purchases' => 'Pembelian',
    'purchase-details' => 'Detail Pembelian',
    'customers' => 'Pelanggan',
    'sales' => 'Penjualan',
    'sale-details' => 'Detail Penjualan',
    'stock' => 'Stok',
    'reports' => 'Laporan'
];
$page = $_GET['page'] ?? 'dashboard';
if (!is_string($page) || !isset($pages[$page])) {
    $page = 'dashboard';
}
$pageFile = __DIR__ . '/pages/' . $page . '.php';
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pet Shop | <?= htmlspecialchars($pages[$page]) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/default/easyui.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/mobile.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/icon.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/jeasyui/jquery.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.mobile.js"></script>
</head>

<body>
    <div class="app-shell">
        <div class="app-header">
            <div><small>KASIR TOKO HEWAN</small>
                <h1>Pet Shop</h1>
            </div>
            <span class="local-label">LAN lokal</span>
        </div>
        <main class="app-content">
            <?php if (is_file($pageFile) && filesize($pageFile) > 0): ?>
                <?php require $pageFile; ?>
            <?php else: ?>
                <section class="module-placeholder">
                    <h2><?= htmlspecialchars($pages[$page]) ?></h2>
                    <p>Modul ini masih menunggu pengerjaan anggota terkait.</p>
                    <a class="easyui-linkbutton" href="index.php?page=dashboard">Kembali ke dashboard</a>
                </section>
            <?php endif; ?>
        </main>
        <nav class="bottom-nav" aria-label="Navigasi utama">
            <?php foreach (['dashboard' => 'Home', 'products' => 'Produk', 'sales' => 'Kasir', 'stock' => 'Stok'] as $key => $label): ?>
                <a class="<?= $page === $key ? 'active' : '' ?>" href="index.php?page=<?= $key ?>" <?= $page === $key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
    <script src="assets/js/app.js"></script>
</body>

</html>