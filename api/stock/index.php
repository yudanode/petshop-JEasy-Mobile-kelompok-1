<?php
require __DIR__ . '/stock-common.php';

catalog_run('GET', function (PDO $pdo) {
    $keyword = trim((string) ($_GET['q'] ?? ''));
    $type = strtoupper(trim((string) ($_GET['type'] ?? '')));

    $where = [];
    $params = [];

    if ($keyword !== '') {
        $where[] = "(
            p.product_code LIKE ?
            OR p.product_name LIKE ?
            OR COALESCE(sm.reference_code, '') LIKE ?
            OR COALESCE(sm.notes, '') LIKE ?
            OR u.name LIKE ?
        )";
        $like = '%' . $keyword . '%';
        array_push($params, $like, $like, $like, $like, $like);
    }

    if ($type !== '' && in_array($type, ['IN', 'OUT', 'ADJUSTMENT'], true)) {
        $where[] = 'sm.movement_type = ?';
        $params[] = $type;
    }

    $sql = "
        SELECT
            sm.movement_id,
            sm.product_id,
            p.product_code,
            p.product_name,
            p.unit,
            sm.user_id,
            u.name AS user_name,
            sm.movement_type,
            sm.quantity,
            sm.reference_code,
            sm.notes,
            sm.created_at
        FROM stock_movements sm
        INNER JOIN products p ON p.product_id = sm.product_id
        INNER JOIN users u ON u.user_id = sm.user_id
    ";

    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY sm.created_at DESC, sm.movement_id DESC LIMIT 250';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $summary = $pdo->query("
        SELECT
            COUNT(*) AS total_movements,
            SUM(CASE WHEN movement_type = 'IN' THEN 1 ELSE 0 END) AS total_in,
            SUM(CASE WHEN movement_type = 'OUT' THEN 1 ELSE 0 END) AS total_out,
            SUM(CASE WHEN movement_type = 'ADJUSTMENT' THEN 1 ELSE 0 END) AS total_adjustment
        FROM stock_movements
    ")->fetch(PDO::FETCH_ASSOC);

    catalog_response(true, 'Riwayat pergerakan stok berhasil dimuat.', [
        'movements' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'summary' => [
            'total_movements' => (int) ($summary['total_movements'] ?? 0),
            'total_in' => (int) ($summary['total_in'] ?? 0),
            'total_out' => (int) ($summary['total_out'] ?? 0),
            'total_adjustment' => (int) ($summary['total_adjustment'] ?? 0)
        ]
    ]);
});
