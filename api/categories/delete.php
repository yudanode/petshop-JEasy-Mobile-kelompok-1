<?php
require __DIR__ . '/../catalog-common.php';
catalog_run('POST', function (PDO $pdo) {
    $stmt = $pdo->prepare('DELETE FROM categories WHERE category_id = ?');
    $stmt->execute([catalog_int('category_id')]);
    if (!$stmt->rowCount()) { catalog_response(false, 'Kategori tidak ditemukan.', null, 404); }
    catalog_response(true, 'Kategori berhasil dihapus.');
});
