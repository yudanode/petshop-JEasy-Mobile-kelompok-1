<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $id = catalog_int('product_id');
    $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ? AND stock = 0');
    $stmt->execute([$id]);
    if (!$stmt->rowCount()) {
        $check = $pdo->prepare('SELECT 1 FROM products WHERE product_id = ?');
        $check->execute([$id]);
        if (!$check->fetchColumn()) { catalog_response(false, 'Produk tidak ditemukan.', null, 404); }
        catalog_response(false, 'Produk masih memiliki stok. Sesuaikan stok terlebih dahulu.', null, 409);
    }
    catalog_response(true, 'Produk berhasil dihapus.');
});
