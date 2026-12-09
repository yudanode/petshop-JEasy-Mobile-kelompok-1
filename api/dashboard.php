<?php
require_once __DIR__ . '/auth/auth-common.php';
auth_require_api_access('dashboard');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    $pdo = require __DIR__ . '/../config/database.php';
    $stats = $pdo->query("SELECT
        (SELECT COUNT(*) FROM products) AS total_produk,
        (SELECT COALESCE(SUM(stock), 0) FROM products) AS total_stok,
        (SELECT COUNT(*) FROM customers) AS total_pelanggan,
        (SELECT COUNT(*) FROM sales WHERE paid_amount > 0
          AND sale_date >= CURDATE()
          AND sale_date < CURDATE() + INTERVAL 1 DAY) AS total_penjualan,
        (SELECT COUNT(*) FROM products WHERE stock > 0 AND stock <= minimum_stock) AS total_stok_menipis,
        (SELECT COUNT(*) FROM products WHERE stock = 0) AS total_stok_habis")->fetch();
    $recent = $pdo->query("SELECT product_name, stock, selling_price
        FROM products ORDER BY created_at DESC, product_id DESC LIMIT 5")->fetchAll();
    $stockAlerts = $pdo->query("SELECT product_id, product_name, stock, minimum_stock
        FROM products
        WHERE stock = 0 OR (stock > 0 AND stock <= minimum_stock)
        ORDER BY stock ASC, minimum_stock DESC, product_name ASC
        LIMIT 5")->fetchAll();
    echo json_encode([
        'success' => true,
        'message' => 'Data dashboard berhasil dimuat.',
        'data' => [
            'total_produk' => (int) $stats['total_produk'],
            'total_stok' => (int) $stats['total_stok'],
            'total_pelanggan' => (int) $stats['total_pelanggan'],
            'total_penjualan' => (int) $stats['total_penjualan'],
            'total_stok_menipis' => (int) $stats['total_stok_menipis'],
            'total_stok_habis' => (int) $stats['total_stok_habis'],
            'produk_terbaru' => $recent,
            'produk_stok_kritis' => $stockAlerts
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('PetShop dashboard: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal mengambil data dashboard.', 'data' => null]);
}
