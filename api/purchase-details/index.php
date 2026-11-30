<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {

    $purchaseId = (int) ($_GET['purchase_id'] ?? 0);

    $sql = "
        SELECT
            pd.purchase_detail_id,
            pd.purchase_id,
            pd.product_id,
            pd.quantity,
            pd.purchase_price,
            pd.subtotal,
            p.purchase_number,
            s.supplier_name,
            pr.product_code,
            pr.product_name,
            pr.unit
        FROM purchase_details pd
        INNER JOIN purchases p
            ON p.purchase_id = pd.purchase_id
        INNER JOIN suppliers s
            ON s.supplier_id = p.supplier_id
        INNER JOIN products pr
            ON pr.product_id = pd.product_id
    ";

    if ($purchaseId > 0) {
        $sql .= " WHERE pd.purchase_id = ?";
        $sql .= " ORDER BY pd.purchase_detail_id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$purchaseId]);
    } else {
        $sql .= " ORDER BY pd.purchase_detail_id DESC";
        $stmt = $pdo->query($sql);
    }

    catalog_response(
        true,
        'Detail pembelian berhasil diambil.',
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
});
