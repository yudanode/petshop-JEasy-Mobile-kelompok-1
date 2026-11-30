<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $id = catalog_int('product_id');
    $stmt = $pdo->prepare('UPDATE products SET category_id = ?, product_code = ?, product_name = ?, brand = ?, animal_type = ?, unit = ?, purchase_price = ?, selling_price = ?, minimum_stock = ? WHERE product_id = ?');
    $stmt->execute([...catalog_product_data(), $id]);
    if (!$stmt->rowCount()) {
        $check = $pdo->prepare('SELECT 1 FROM products WHERE product_id = ?');
        $check->execute([$id]);
        if (!$check->fetchColumn()) { catalog_response(false, 'Produk tidak ditemukan.', null, 404); }
    }
    catalog_response(true, 'Produk berhasil diperbarui.');
});
