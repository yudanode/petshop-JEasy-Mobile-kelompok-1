
<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reportResponse(bool $success, string $message, $data = null, int $status = 200): void
{
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../auth/auth-common.php';
auth_require_api_access('reports');

// Hanya menerima GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    reportResponse(false, 'Metode HTTP tidak diizinkan.', null, 405);
}

try {

    // Default: tanggal 1 bulan ini sampai hari ini
    $startDate = $_GET['start_date'] ?? date('Y-m-01');
    $endDate = $_GET['end_date'] ?? date('Y-m-d');

    // Validasi tanggal
    $validDate = static function ($value): bool {
        if (!is_string($value)) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value;
    };

    if (!$validDate($startDate) || !$validDate($endDate)) {
        reportResponse(false, 'Format tanggal tidak valid.', null, 422);
    }

    if ($startDate > $endDate) {
        reportResponse(false, 'Tanggal awal tidak boleh melebihi tanggal akhir.', null, 422);
    }

    // Koneksi database
    $pdo = require __DIR__ . '/../../config/database.php';

    $start = $startDate . ' 00:00:00';
    $end = (new DateTimeImmutable($endDate))
        ->modify('+1 day')
        ->format('Y-m-d 00:00:00');

    // ==================================
    // 1. RINGKASAN PENJUALAN
    // ==================================

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS transaction_count,
            COALESCE(SUM(grand_total), 0) AS total_sales
        FROM sales
        WHERE sale_date >= ?
          AND sale_date < ?
          AND paid_amount > 0
    ");

    $stmt->execute([$start, $end]);
    $salesSummary = $stmt->fetch();

    // ==================================
    // 2. RINGKASAN PEMBELIAN
    // ==================================

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS transaction_count,
            COALESCE(SUM(p.total_amount), 0) AS total_purchases
        FROM purchases p
        WHERE p.purchase_date >= ?
          AND p.purchase_date < ?
          AND COALESCE(p.status, 'received') <> 'cancelled'
          AND EXISTS (
              SELECT 1
              FROM stock_movements sm
              WHERE sm.reference_code = p.purchase_number
                AND sm.movement_type = 'IN'
          )
    ");

    $stmt->execute([$start, $end]);
    $purchaseSummary = $stmt->fetch();

    // ==================================
    // 3. TOTAL PRODUK TERJUAL
    // ==================================

    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(sd.quantity), 0) AS items_sold
        FROM sale_details sd
        JOIN sales s ON s.sale_id = sd.sale_id
        WHERE s.sale_date >= ?
          AND s.sale_date < ?
          AND s.paid_amount > 0
    ");

    $stmt->execute([$start, $end]);
    $itemsSold = $stmt->fetchColumn();

    // ==================================
    // 4. PRODUK PALING BANYAK TERJUAL
    // ==================================

    $stmt = $pdo->prepare("
        SELECT
            p.product_id,
            p.product_name,
            SUM(sd.quantity) AS total_quantity,
            SUM(sd.subtotal) AS total_revenue
        FROM sale_details sd
        JOIN sales s ON s.sale_id = sd.sale_id
        JOIN products p ON p.product_id = sd.product_id
        WHERE s.sale_date >= ?
          AND s.sale_date < ?
          AND s.paid_amount > 0
        GROUP BY p.product_id, p.product_name
        ORDER BY total_quantity DESC
        LIMIT 10
    ");

    $stmt->execute([$start, $end]);
    $topProducts = $stmt->fetchAll();

    // ==================================
    // 5. RIWAYAT PENJUALAN
    // ==================================

    $stmt = $pdo->prepare("
        SELECT
            s.sale_id,
            s.invoice_number,
            s.sale_date,
            COALESCE(c.customer_name, 'Pelanggan umum') AS customer_name,
            s.grand_total,
            s.payment_method
        FROM sales s
        LEFT JOIN customers c
            ON c.customer_id = s.customer_id
        WHERE s.sale_date >= ?
          AND s.sale_date < ?
          AND s.paid_amount > 0
        ORDER BY s.sale_date DESC
        LIMIT 50
    ");

    $stmt->execute([$start, $end]);
    $sales = $stmt->fetchAll();

    // ==================================
    // 6. RIWAYAT PEMBELIAN
    // ==================================

    $stmt = $pdo->prepare("
        SELECT
            p.purchase_id,
            p.purchase_number,
            p.purchase_date,
            p.supplier_id,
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
            END AS status
        FROM purchases p
        WHERE p.purchase_date >= ?
          AND p.purchase_date < ?
        ORDER BY p.purchase_date DESC
        LIMIT 50
    ");

    $stmt->execute([$start, $end]);
    $purchases = $stmt->fetchAll();

    // ==================================
    // RESPONSE
    // ==================================

    reportResponse(true, 'Laporan berhasil dimuat.', [

        'period' => [
            'start_date' => $startDate,
            'end_date' => $endDate
        ],

        'summary' => [
            'sales_count' => (int) $salesSummary['transaction_count'],
            'sales_total' => (float) $salesSummary['total_sales'],

            'purchase_count' => (int) $purchaseSummary['transaction_count'],
            'purchase_total' => (float) $purchaseSummary['total_purchases'],

            'items_sold' => (int) $itemsSold
        ],

        'top_products' => $topProducts,
        'sales' => $sales,
        'purchases' => $purchases

    ]);
} catch (Throwable $e) {

    error_log('PetShop reports: ' . $e->getMessage());

    reportResponse(
        false,
        'Gagal mengambil data laporan. Periksa koneksi database.',
        null,
        500
    );
}
