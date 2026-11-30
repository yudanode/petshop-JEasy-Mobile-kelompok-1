<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $detailId = (int) ($input['purchase_detail_id'] ?? 0);
    $quantity = (int) ($input['quantity'] ?? 0);
    $purchasePriceRaw = $input['purchase_price'] ?? null;

    if ($detailId <= 0 || $quantity <= 0 ||
        !is_numeric($purchasePriceRaw) || (float) $purchasePriceRaw <= 0) {
        catalog_response(false, 'ID detail, jumlah, dan harga beli tidak valid.');
        return;
    }

    $purchasePrice = round((float) $purchasePriceRaw, 2);
    $subtotal = round($quantity * $purchasePrice, 2);

    try {
        $pdo->beginTransaction();

        $detailStmt = $pdo->prepare("
            SELECT
                pd.purchase_detail_id,
                pd.purchase_id,
                p.purchase_number,
                p.status
            FROM purchase_details pd
            INNER JOIN purchases p
                ON p.purchase_id = pd.purchase_id
            WHERE pd.purchase_detail_id = ?
            FOR UPDATE
        ");
        $detailStmt->execute([$detailId]);
        $detail = $detailStmt->fetch(PDO::FETCH_ASSOC);

        if (!$detail) {
            $pdo->rollBack();
            catalog_response(false, 'Detail pembelian tidak ditemukan.');
            return;
        }

        if ($detail['status'] === 'cancelled') {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi pembelian sudah dibatalkan.');
            return;
        }

        // Jangan ubah detail jika stok dari pembelian tersebut sudah dicatat.
        $movementCheck = $pdo->prepare("
            SELECT COUNT(*)
            FROM stock_movements
            WHERE reference_code = ?
              AND movement_type = 'IN'
        ");
        $movementCheck->execute([$detail['purchase_number']]);

        if ((int) $movementCheck->fetchColumn() > 0) {
            $pdo->rollBack();
            catalog_response(
                false,
                'Detail tidak dapat diubah karena stok pembelian sudah dicatat.'
            );
            return;
        }

        $update = $pdo->prepare("
            UPDATE purchase_details
            SET quantity = ?, purchase_price = ?, subtotal = ?
            WHERE purchase_detail_id = ?
        ");
        $update->execute([
            $quantity,
            $purchasePrice,
            $subtotal,
            $detailId
        ]);

        $purchaseId = (int) $detail['purchase_id'];

        $updateTotal = $pdo->prepare("
            UPDATE purchases
            SET total_amount = (
                SELECT COALESCE(SUM(subtotal), 0)
                FROM purchase_details
                WHERE purchase_id = ?
            )
            WHERE purchase_id = ?
        ");
        $updateTotal->execute([$purchaseId, $purchaseId]);

        $pdo->commit();

        catalog_response(
            true,
            'Detail pembelian berhasil diperbarui.',
            ['subtotal' => $subtotal]
        );

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
});
