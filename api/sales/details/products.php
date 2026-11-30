<?php
require __DIR__ . '/../../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {
    $keyword = trim($_GET['q'] ?? '');

    $sql = "
        SELECT
            product_id,
            product_code,
            product_name,
            unit,
            selling_price,
            stock
        FROM products
    ";

    if ($keyword !== '') {
        $sql .= " WHERE product_code LIKE ? OR product_name LIKE ?";
        $stmt = $pdo->prepare($sql . " ORDER BY product_name ASC");
        $like = '%' . $keyword . '%';
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY product_name ASC");
    }

    catalog_response(true, 'Daftar produk berhasil dimuat.', $stmt->fetchAll(PDO::FETCH_ASSOC));
});
