<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $id = catalog_int('category_id');
    $stmt = $pdo->prepare('UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?');
    $stmt->execute([...catalog_category_data(), $id]);
    if (!$stmt->rowCount()) {
        $check = $pdo->prepare('SELECT 1 FROM categories WHERE category_id = ?');
        $check->execute([$id]);
        if (!$check->fetchColumn()) { catalog_response(false, 'Kategori tidak ditemukan.', null, 404); }
    }
    catalog_response(true, 'Kategori berhasil diperbarui.');
});
