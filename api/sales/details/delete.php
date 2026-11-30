<?php
require __DIR__ . '/../../catalog-common.php';
require __DIR__ . '/../sale-details-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $detailId = (int) ($input['sale_detail_id'] ?? 0);

    if ($detailId <= 0) {
        catalog_response(false, 'ID detail penjualan tidak valid.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $detailStmt = $pdo->prepare("
            SELECT sale_id
            FROM sale_details
            WHERE sale_detail_id = ?
            LIMIT 1
        ");
        $detailStmt->execute([$detailId]);
        $detail = $detailStmt->fetch(PDO::FETCH_ASSOC);

        if (!$detail) {
            $pdo->rollBack();
            catalog_response(false, 'Detail penjualan tidak ditemukan.');
            return;
        }

        $saleId = (int) $detail['sale_id'];

        $saleStmt = $pdo->prepare("
            SELECT sale_id, paid_amount
            FROM sales
            WHERE sale_id = ?
            FOR UPDATE
        ");
        $saleStmt->execute([$saleId]);
        $sale = $saleStmt->fetch(PDO::FETCH_ASSOC);

        if (!$sale || (float) $sale['paid_amount'] > 0) {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi tidak ditemukan atau sudah dibayar.');
            return;
        }

        $delete = $pdo->prepare("
            DELETE FROM sale_details
            WHERE sale_detail_id = ?
        ");
        $delete->execute([$detailId]);

        $summary = petshop_recalculate_sale($pdo, $saleId);
        $pdo->commit();

        catalog_response(true, 'Produk berhasil dihapus dari transaksi.', $summary);
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
