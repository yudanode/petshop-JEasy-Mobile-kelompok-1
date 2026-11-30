<?php
require __DIR__ . '/stock-common.php';

catalog_run('GET', function (PDO $pdo) {
    $products = $pdo->query("
        SELECT product_id, product_code, product_name, unit, stock
        FROM products
        ORDER BY product_name ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    catalog_response(true, 'Daftar produk berhasil dimuat.', [
        'products' => $products
    ]);
});
