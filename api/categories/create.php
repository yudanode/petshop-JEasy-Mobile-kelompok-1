<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $stmt = $pdo->prepare('INSERT INTO categories (category_name, description) VALUES (?, ?)');
    $stmt->execute(catalog_category_data());
    catalog_response(true, 'Kategori berhasil ditambahkan.', ['category_id' => (int) $pdo->lastInsertId()], 201);
});
