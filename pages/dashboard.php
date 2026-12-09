<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="dashboard" class="dashboard-page">
    <style>
        #dashboard,
        #dashboard * {
            box-sizing: border-box;
        }

        #dashboard {
            width: 100%;
            min-width: 0;
            color: #244b3d;
        }

        #dashboard .dashboard-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 52px;
            margin-bottom: 16px;
            padding: 9px 14px;
            border-radius: 10px;
            background: #245c4a;
            color: #fff;
        }

        #dashboard .dashboard-toolbar .m-title {
            color: #fff;
            font-size: 19px;
            font-weight: bold;
        }

        #dashboard .dashboard-toolbar p {
            margin: 2px 0 0;
            color: #d7eee3;
            font-size: 12px;
        }

        #dashboard .dashboard-refresh {
            min-height: 40px;
            white-space: nowrap;
        }

        #dashboard .dashboard-section {
            min-width: 0;
            margin-top: 24px;
        }

        #dashboard .dashboard-section-heading {
            margin-bottom: 10px;
        }

        #dashboard .dashboard-section-heading h3 {
            margin: 0;
            color: #244b3d;
            font-size: 17px;
        }

        #dashboard .dashboard-section-heading p {
            margin: 3px 0 0;
            color: #718078;
            font-size: 12px;
        }

        #dashboard .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        #dashboard .stat {
            display: flex;
            min-width: 0;
            min-height: 112px;
            flex-direction: column;
            justify-content: space-between;
            gap: 8px;
            padding: 14px;
            border: 1px solid #e0e7e2;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(36, 92, 74, .05);
        }

        #dashboard .stat-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #65736b;
            font-size: 12px;
        }

        #dashboard .stat-icon {
            display: inline-flex;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eaf3ed;
            font-size: 17px;
        }

        #dashboard .stat strong {
            color: #245c4a;
            font-size: 27px;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        #dashboard .stat.stat-warning strong {
            color: #a66a15;
        }

        #dashboard .stat.stat-empty strong {
            color: #b13d35;
        }

        #dashboard .sync-status {
            min-height: 20px;
            margin: 11px 2px 0;
            color: #36765c;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        #dashboard .sync-status.offline {
            color: #a33838;
        }

        #dashboard .dashboard-menu {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        #dashboard .dashboard-menu li {
            min-width: 0;
            border: 0;
        }

        #dashboard .dashboard-menu li > a {
            display: flex;
            min-height: 66px;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 10px;
            border: 1px solid #dfe9e2;
            border-radius: 10px;
            background: #fff;
            color: #244b3d;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.25;
            text-decoration: none;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        #dashboard .dashboard-menu li > a::after {
            display: none;
        }

        #dashboard .dashboard-menu li > a:active {
            background: #eaf3ed;
        }

        #dashboard .dashboard-menu-symbol {
            display: inline-flex;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eaf3ed;
            font-size: 18px;
        }

        #dashboard .dashboard-list {
            width: 100%;
            max-width: 100%;
            border: 1px solid #e0e7e2;
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
        }

        #dashboard .dashboard-list-container[hidden] {
            display: none !important;
        }

        #dashboard .dashboard-list-container {
            min-width: 0;
        }

        #dashboard .dashboard-list-empty {
            margin: 0;
            padding: 18px 12px;
            border: 1px solid #e0e7e2;
            border-radius: 10px;
            background: #fff;
            color: #718078;
            font-size: 13px;
            text-align: center;
        }

        #dashboard .dashboard-list-item {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 5px;
            padding: 11px 12px;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        #dashboard .dashboard-list-item strong {
            color: #244b3d;
            font-size: 14px;
        }

        #dashboard .dashboard-list-item span {
            color: #718078;
            font-size: 12px;
        }

        #dashboard .stock-status {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            padding: 3px 8px;
            border-radius: 20px;
            background: #fff1d8;
            color: #8c5b10 !important;
            font-size: 11px !important;
            font-weight: bold;
        }

        #dashboard .stock-status.stock-empty {
            background: #fde9e7;
            color: #a43d35 !important;
        }

        @media (min-width: 700px) {
            #dashboard .dashboard-toolbar {
                min-height: 60px;
                padding: 11px 18px;
            }

            #dashboard .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
            }

            #dashboard .stat {
                min-height: 126px;
                padding: 17px;
            }

            #dashboard .dashboard-menu {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 11px;
            }
        }

        @media (min-width: 1000px) {
            #dashboard .dashboard-menu {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }

        @media (max-width: 360px) {
            #dashboard .dashboard-toolbar {
                gap: 6px;
                padding-right: 9px;
                padding-left: 9px;
            }

            #dashboard .dashboard-toolbar .m-title {
                font-size: 17px;
            }

            #dashboard .dashboard-refresh {
                min-width: 0;
                padding-right: 7px;
                padding-left: 7px;
            }

            #dashboard .stat {
                padding: 11px;
            }

            #dashboard .stat-label {
                align-items: flex-start;
                font-size: 11px;
            }

            #dashboard .stat strong {
                font-size: 24px;
            }
        }
    </style>

    <header class="dashboard-toolbar m-toolbar">
        <div>
            <div class="m-title">Dashboard</div>
            <p>Ringkasan toko hari ini</p>
        </div>
        <a href="javascript:void(0)"
            id="refresh-dashboard"
            class="easyui-linkbutton dashboard-refresh"
            data-options="iconCls:'icon-reload',plain:true">
            Refresh
        </a>
    </header>

    <section aria-label="Ringkasan toko">
        <div class="stats-grid">
            <article class="stat">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">🐾</span>Total produk</span>
                <strong id="total-produk" aria-live="polite">—</strong>
            </article>
            <article class="stat">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">📦</span>Total stok</span>
                <strong id="total-stok" aria-live="polite">—</strong>
            </article>
            <article class="stat">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">👥</span>Pelanggan</span>
                <strong id="total-pelanggan" aria-live="polite">—</strong>
            </article>
            <article class="stat">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">🧾</span>Transaksi hari ini</span>
                <strong id="total-penjualan" aria-live="polite">—</strong>
            </article>
            <article class="stat stat-warning">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">⚠️</span>Stok menipis</span>
                <strong id="total-stok-menipis" aria-live="polite">—</strong>
            </article>
            <article class="stat stat-empty">
                <span class="stat-label"><span class="stat-icon" aria-hidden="true">⛔</span>Stok habis</span>
                <strong id="total-stok-habis" aria-live="polite">—</strong>
            </article>
        </div>
        <p id="sync-status" class="sync-status" role="status" aria-live="polite">Menghubungkan ke server...</p>
    </section>

    <section class="dashboard-section" aria-labelledby="dashboard-menu-title">
        <div class="dashboard-section-heading">
            <h3 id="dashboard-menu-title">Menu utama</h3>
            <p>Pilih modul yang ingin dibuka.</p>
        </div>
        <ul class="m-list dashboard-menu">
            <?php foreach ([
                ['categories', 'Kategori', '🏷️'],
                ['products', 'Produk', '🐾'],
                ['suppliers', 'Supplier', '🚚'],
                ['purchases', 'Pembelian', '🛒'],
                ['purchase-details', 'Detail Pembelian', '📋'],
                ['customers', 'Pelanggan', '👥'],
                ['sales', 'Penjualan / Kasir', '🧾'],
                ['sale-details', 'Detail Penjualan', '🧮'],
                ['stock', 'Stok', '📦'],
                ['reports', 'Laporan', '📊']
            ] as [$key, $label, $icon]): ?>
                <li>
                    <a href="index.php?page=<?= rawurlencode($key) ?>">
                        <span class="dashboard-menu-symbol" aria-hidden="true"><?= $icon ?></span>
                        <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="dashboard-section" aria-labelledby="dashboard-stock-title">
        <div class="dashboard-section-heading">
            <h3 id="dashboard-stock-title">Perlu diperhatikan</h3>
            <p>Produk dengan stok habis atau sudah mencapai batas minimum.</p>
        </div>
        <div id="dashboard-stock-container" class="dashboard-list-container">
            <div id="dashboard-stock-list" class="dashboard-list"></div>
        </div>
        <p id="dashboard-stock-empty" class="dashboard-list-empty" role="status">
            Memuat informasi stok...
        </p>
    </section>

    <section class="dashboard-section" aria-labelledby="dashboard-recent-title">
        <div class="dashboard-section-heading">
            <h3 id="dashboard-recent-title">Produk terbaru</h3>
            <p>Produk yang terakhir ditambahkan ke katalog.</p>
        </div>
        <div id="dashboard-recent-container" class="dashboard-list-container">
            <div id="recent-products" class="dashboard-list"></div>
        </div>
        <p id="dashboard-recent-empty" class="dashboard-list-empty" role="status">
            Memuat produk terbaru...
        </p>
    </section>
</section>
