<?php
require_once __DIR__ . '/api/auth/auth-common.php';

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

$currentUser = auth_current_user();
$requestedPage = $_GET['page'] ?? null;

if ($requestedPage === 'login') {
    if ($currentUser) {
        header('Location: index.php?page=' . rawurlencode(auth_default_page($currentUser['role_name'])));
        exit;
    }

    define('PETSHOP_PAGE_ROUTER', true);
    require __DIR__ . '/pages/login.php';
    exit;
}

if (!$currentUser) {
    header('Location: index.php?page=login');
    exit;
}

$defaultPage = auth_default_page($currentUser['role_name']);
$page = is_string($requestedPage) && isset($pages[$requestedPage])
    ? $requestedPage
    : $defaultPage;

if (!auth_can_access_page($page, $currentUser['role_name'])) {
    http_response_code(403);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Akses ditolak</title>'
        . '<body><h1>Akses ditolak</h1><p>Akun Anda tidak memiliki izin membuka halaman ini.</p>'
        . '<a href="index.php?page=' . htmlspecialchars($defaultPage, ENT_QUOTES, 'UTF-8') . '">Kembali ke modul Anda</a></body></html>';
    exit;
}

define('PETSHOP_PAGE_ROUTER', true);
$visiblePages = auth_allowed_pages($pages, $currentUser['role_name']);
$bottomMenu = array_intersect_key([
    'dashboard' => 'Home',
    'products' => 'Produk',
    'sales' => 'Kasir',
    'stock' => 'Stok'
], $visiblePages);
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

                    <span class="local-label"
                        title="<?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($currentUser['role_name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <button type="button"
                        id="logoutButton"
                        class="easyui-linkbutton"
                        data-options="plain:true,outline:true">
                        Keluar
                    </button>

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
            <nav class="bottom-nav" aria-label="Navigasi utama"
                style="grid-template-columns: repeat(<?= max(1, count($bottomMenu)) ?>, minmax(0, 1fr))">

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

                <?php foreach ($visiblePages as $key => $label): ?>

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
        document.getElementById('logoutButton').addEventListener('click', async function () {
            try {
                const response = await fetch('api/auth/logout.php', { method: 'POST' });
                const result = await response.json();
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal keluar.');
                }
                window.location.replace('index.php?page=login');
            } catch (error) {
                window.alert(error.message || 'Tidak dapat menghubungi server.');
            }
        });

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