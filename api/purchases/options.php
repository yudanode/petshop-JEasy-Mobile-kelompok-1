
<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {

    $suppliers = $pdo->query("
        SELECT supplier_id, supplier_name
        FROM suppliers
        ORDER BY supplier_name ASC
    ")->fetchAll();

    $operator = $pdo->query("
        SELECT user_id, name
        FROM users
        ORDER BY user_id ASC
        LIMIT 1
    ")->fetch();

    catalog_response(
        true,
        'Data pilihan pembelian berhasil diambil.',
        [
            'suppliers' => $suppliers,
            'operator' => $operator ?: null
        ]
    );
});
