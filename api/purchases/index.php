
<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {

    $stmt = $pdo->query("
        SELECT
            p.purchase_id,
            p.purchase_number,
            p.purchase_date,
            p.total_amount,
            CASE
                WHEN p.status = 'cancelled' THEN 'cancelled'
                WHEN EXISTS (
                    SELECT 1
                    FROM stock_movements sm
                    WHERE sm.reference_code = p.purchase_number
                      AND sm.movement_type = 'IN'
                ) THEN 'received'
                ELSE 'pending'
            END AS status,
            s.supplier_name,
            u.name AS operator_name
        FROM purchases p
        INNER JOIN suppliers s
            ON p.supplier_id = s.supplier_id
        INNER JOIN users u
            ON p.user_id = u.user_id
        ORDER BY p.purchase_id DESC
    ");

    catalog_response(
        true,
        'Riwayat pembelian berhasil diambil.',
        $stmt->fetchAll()
    );
});
