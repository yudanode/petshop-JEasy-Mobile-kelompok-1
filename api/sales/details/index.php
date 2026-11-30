<?php
require __DIR__ . '/../../catalog-common.php';
require __DIR__ . '/../sale-details-common.php';

catalog_run('GET', function (PDO $pdo) {
    $saleId = (int) ($_GET['sale_id'] ?? 0);

    if ($saleId <= 0) {
        catalog_response(false, 'ID transaksi tidak valid.');
        return;
    }

    $saleStmt = $pdo->prepare("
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
        LEFT JOIN customers c ON c.customer_id = s.customer_id
        INNER JOIN users u ON u.user_id = s.user_id
        WHERE s.sale_id = ?
        LIMIT 1
    ");
    $saleStmt->execute([$saleId]);
    $sale = $saleStmt->fetch(PDO::FETCH_ASSOC);

    if (!$sale) {
        catalog_response(false, 'Transaksi tidak ditemukan.');
        return;
    }

    $detailStmt = $pdo->prepare("
        SELECT
            sd.sale_detail_id,
            sd.sale_id,
            sd.product_id,
            p.product_code,
            p.product_name,
            p.unit,
            sd.quantity,
            sd.selling_price,
            sd.subtotal
        FROM sale_details sd
        INNER JOIN products p ON p.product_id = sd.product_id
        WHERE sd.sale_id = ?
        ORDER BY sd.sale_detail_id ASC
    ");
    $detailStmt->execute([$saleId]);

    catalog_response(true, 'Detail transaksi berhasil dimuat.', [
        'sale' => $sale,
        'items' => $detailStmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
});
