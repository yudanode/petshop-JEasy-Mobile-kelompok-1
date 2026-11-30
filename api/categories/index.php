<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('GET', function (PDO $pdo) {
    $rows = $pdo->query('SELECT category_id, category_name, description FROM categories ORDER BY category_id DESC')->fetchAll();
    catalog_response(true, 'Kategori berhasil dimuat.', $rows);
});
