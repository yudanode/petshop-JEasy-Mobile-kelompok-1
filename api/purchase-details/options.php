<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {

    $purchases = $pdo->query("
        SELECT
            p.purchase_id,
            p.purchase_number,
            p.purchase_date,
            p.status,
            s.supplier_name
        FROM purchases p
        INNER JOIN suppliers s
            ON s.supplier_id = p.supplier_id
        WHERE COALESCE(p.status, 'received') <> 'cancelled'
        ORDER BY p.purchase_id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $products = $pdo->query("
        SELECT
            product_id,
            product_code,
            product_name,
            unit,
            purchase_price
        FROM products
        ORDER BY product_name ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    catalog_response(
        true,
        'Pilihan pembelian dan produk berhasil dimuat.',
        [
            'purchases' => $purchases,
            'products' => $products
        ]
    );
});
