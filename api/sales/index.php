<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {
    $keyword = trim($_GET['q'] ?? '');

    $sql = "
        SELECT
            s.sale_id,
            s.invoice_number,
            s.sale_date,
            s.total_amount,
            s.discount,
            s.grand_total,
            s.payment_method,
            s.paid_amount,
            s.change_amount,
            s.customer_id,
            c.customer_name,
            u.name AS cashier_name
        FROM sales s
        LEFT JOIN customers c
            ON c.customer_id = s.customer_id
        INNER JOIN users u
            ON u.user_id = s.user_id
    ";

    if ($keyword !== '') {
        $sql .= "
            WHERE s.invoice_number LIKE ?
               OR c.customer_name LIKE ?
        ";
        $stmt = $pdo->prepare($sql . " ORDER BY s.sale_id DESC");
        $like = '%' . $keyword . '%';
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY s.sale_id DESC");
    }

    catalog_response(
        true,
        'Riwayat penjualan berhasil diambil.',
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
});
