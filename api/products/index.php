<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('GET', function (PDO $pdo) {
    $rows = $pdo->query('SELECT p.product_id, p.category_id, c.category_name, p.product_code, p.product_name, p.brand, p.animal_type, p.unit, p.purchase_price, p.selling_price, p.stock, p.minimum_stock FROM products p JOIN categories c ON c.category_id = p.category_id ORDER BY p.product_id DESC')->fetchAll();
    catalog_response(true, 'Produk berhasil dimuat.', $rows);
});
