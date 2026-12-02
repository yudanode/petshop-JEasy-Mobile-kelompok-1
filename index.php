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
    <meta name="theme-color" content="#245c4a">

    <title>Pet Shop | <?= htmlspecialchars($pages[$page]) ?></title>

    <link rel="manifest" href="/petshop/manifest.json">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/jeasyui/themes/default/easyui.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/mobile.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/icon.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- JavaScript -->
    <script src="assets/jeasyui/jquery.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.mobile.js"></script>
</head>

<body>

    <!-- PANEL UTAMA -->
    <div id="mainPanel" class="easyui-navpanel">

        <div class="app-shell">

            <!-- HEADER -->
            <div class="app-header">

                <div>
                    <small>KASIR TOKO HEWAN</small>
                    <h1>Pet Shop</h1>
                </div>

                <div class="app-header-actions">

                    <span class="local-label">
                        LAN lokal
                    </span>

                    <a href="javascript:void(0)"
                        class="easyui-linkbutton"
                        data-options="plain:true,outline:true,iconCls:'icon-list'"
                        onclick="$.mobile.go('#menuPanel')">
                        Menu
                    </a>

                </div>

            </div>

            <!-- KONTEN HALAMAN -->
            <main class="app-content">

                <?php if (is_file($pageFile) && filesize($pageFile) > 0): ?>

                    <?php require $pageFile; ?>

                <?php else: ?>

                    <section class="module-placeholder">

                        <h2><?= htmlspecialchars($pages[$page]) ?></h2>

                        <p>Modul belum tersedia.</p>

                        <a href="index.php?page=dashboard"
                            class="easyui-linkbutton">
                            Kembali ke dashboard
                        </a>

                    </section>

                <?php endif; ?>

            </main>

            <!-- NAVIGASI BAWAH -->
            <nav class="bottom-nav" aria-label="Navigasi utama">

                <?php
                $bottomMenu = [
                    'dashboard' => 'Home',
                    'products' => 'Produk',
                    'sales' => 'Kasir',
                    'stock' => 'Stok'
                ];
                ?>

                <?php foreach ($bottomMenu as $key => $label): ?>

                    <a class="<?= $page === $key ? 'active' : '' ?>"
                        href="index.php?page=<?= $key ?>"
                        <?= $page === $key ? 'aria-current="page"' : '' ?>>

                        <?= $label ?>

                    </a>

                <?php endforeach; ?>

            </nav>

        </div>

    </div>


    <!-- PANEL MENU MOBILE -->
    <div id="menuPanel" class="easyui-navpanel">

        <header>

            <div class="m-toolbar">

                <div class="m-left">

                    <a href="javascript:void(0)"
                        class="easyui-linkbutton m-back"
                        data-options="plain:true,outline:true,back:true">

                        Kembali

                    </a>

                </div>

                <div class="m-title">
                    Menu Pet Shop
                </div>

            </div>

        </header>

        <div class="menu-panel-content">

            <h2>Menu Utama</h2>

            <p>
                Pilih modul yang ingin digunakan.
            </p>

            <ul class="m-list">

                <?php foreach ($pages as $key => $label): ?>

                    <li>

                        <a href="index.php?page=<?= rawurlencode($key) ?>">

                            <?= htmlspecialchars($label) ?>

                        </a>

                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

        <footer>

            <div class="m-toolbar">

                <div class="m-title">
                    Pet Shop - LAN Lokal
                </div>

            </div>

        </footer>

    </div>


    <!-- APP JAVASCRIPT -->
    <script src="assets/js/app.js"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/petshop/service-worker.js', {
                    scope: '/petshop/'
                }).catch(function (error) {
                    console.error('Registrasi Service Worker gagal:', error);
                });
            });
        }
    </script>

</body>

</html>