<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $stmt = $pdo->prepare('INSERT INTO products (category_id, product_code, product_name, brand, animal_type, unit, purchase_price, selling_price, minimum_stock, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)');
    $stmt->execute(catalog_product_data());
    catalog_response(true, 'Produk berhasil ditambahkan.', ['product_id' => (int) $pdo->lastInsertId()], 201);
});
