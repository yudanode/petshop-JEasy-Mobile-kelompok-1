<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {
    $keyword = trim($_GET['q'] ?? '');

    $sql = "
        SELECT customer_id, customer_name, phone, address, created_at
        FROM customers
    ";

    if ($keyword !== '') {
        $sql .= "
            WHERE customer_name LIKE ?
               OR phone LIKE ?
        ";
        $stmt = $pdo->prepare($sql . " ORDER BY customer_id DESC");
        $like = '%' . $keyword . '%';
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY customer_id DESC");
    }

    catalog_response(
        true,
        'Data pelanggan berhasil diambil.',
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
});
