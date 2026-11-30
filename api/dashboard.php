<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    $pdo = require __DIR__ . '/../config/database.php';
    $stats = $pdo->query("SELECT
        (SELECT COUNT(*) FROM products) AS total_produk,
        (SELECT COALESCE(SUM(stock), 0) FROM products) AS total_stok,
        (SELECT COUNT(*) FROM customers) AS total_pelanggan,
        (SELECT COUNT(*) FROM sales WHERE sale_date >= CURDATE()
          AND sale_date < CURDATE() + INTERVAL 1 DAY) AS total_penjualan")->fetch();
    $recent = $pdo->query("SELECT product_name, stock, selling_price
        FROM products ORDER BY product_id DESC LIMIT 5")->fetchAll();
    echo json_encode([
        'success' => true,
        'message' => 'Data dashboard berhasil dimuat.',
        'data' => [
            'total_produk' => (int) $stats['total_produk'],
            'total_stok' => (int) $stats['total_stok'],
            'total_pelanggan' => (int) $stats['total_pelanggan'],
            'total_penjualan' => (int) $stats['total_penjualan'],
            'produk_terbaru' => $recent
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('PetShop dashboard: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal mengambil data dashboard.', 'data' => null]);
}
