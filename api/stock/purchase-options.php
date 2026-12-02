<?php
require __DIR__ . '/stock-common.php';

catalog_run('GET', function (PDO $pdo) {
    $stmt = $pdo->query("
        SELECT
            p.purchase_id,
            p.purchase_number,
            p.purchase_date,
            s.supplier_name,
            COUNT(pd.purchase_detail_id) AS item_count
        FROM purchases p
        INNER JOIN suppliers s ON s.supplier_id = p.supplier_id
        INNER JOIN purchase_details pd ON pd.purchase_id = p.purchase_id
        WHERE COALESCE(p.status, 'received') <> 'cancelled'
          AND NOT EXISTS (
              SELECT 1
              FROM stock_movements sm
              WHERE sm.reference_code = p.purchase_number
                AND sm.movement_type = 'IN'
          )
        GROUP BY
            p.purchase_id,
            p.purchase_number,
            p.purchase_date,
            s.supplier_name
        ORDER BY p.purchase_id DESC
    ");

    catalog_response(
        true,
        'Daftar pembelian yang belum dicatat ke stok berhasil dimuat.',
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
});
