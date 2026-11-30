
<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {

    $stmt = $pdo->query("
        SELECT
            supplier_id,
            supplier_name,
            phone,
            address,
            created_at
        FROM suppliers
        ORDER BY supplier_id DESC
    ");

    catalog_response(
        true,
        'Data supplier berhasil diambil.',
        $stmt->fetchAll()
    );
});
