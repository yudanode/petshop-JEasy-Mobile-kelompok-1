<?php
require __DIR__ . '/stock-common.php';

$input = stock_read_input();

catalog_run('POST', function (PDO $pdo) use ($input) {
    $purchaseId = (int) ($input['purchase_id'] ?? 0);

    if ($purchaseId <= 0) {
        catalog_response(false, 'Pilih transaksi pembelian terlebih dahulu.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $purchaseStmt = $pdo->prepare("
            SELECT purchase_id, purchase_number, status
            FROM purchases
            WHERE purchase_id = ?
            FOR UPDATE
        ");
        $purchaseStmt->execute([$purchaseId]);
        $purchase = $purchaseStmt->fetch(PDO::FETCH_ASSOC);

        if (!$purchase) {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi pembelian tidak ditemukan.');
            return;
        }

        if ($purchase['status'] === 'cancelled') {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi pembelian sudah dibatalkan.');
            return;
        }

        $duplicate = $pdo->prepare("
            SELECT COUNT(*)
            FROM stock_movements
            WHERE reference_code = ?
              AND movement_type = 'IN'
        ");
        $duplicate->execute([$purchase['purchase_number']]);

        if ((int) $duplicate->fetchColumn() > 0) {
            $pdo->rollBack();
            catalog_response(false, 'Stok dari pembelian ini sudah pernah dicatat.');
            return;
        }

        $detailsStmt = $pdo->prepare("
            SELECT
                pd.product_id,
                pd.quantity,
                p.product_name
            FROM purchase_details pd
            INNER JOIN products p ON p.product_id = pd.product_id
            WHERE pd.purchase_id = ?
            ORDER BY pd.purchase_detail_id ASC
        ");
        $detailsStmt->execute([$purchaseId]);
        $details = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$details) {
            $pdo->rollBack();
            catalog_response(false, 'Detail pembelian masih kosong.');
            return;
        }

        $userId = stock_current_user_id($pdo);
        $insertMovement = $pdo->prepare("
            INSERT INTO stock_movements
                (product_id, user_id, movement_type, quantity, reference_code, notes)
            VALUES (?, ?, 'IN', ?, ?, ?)
        ");

        $totalUnits = 0;

        foreach ($details as $detail) {
            $productId = (int) $detail['product_id'];
            $quantity = (int) $detail['quantity'];

            if ($quantity <= 0) {
                throw new InvalidArgumentException('Jumlah detail pembelian harus lebih dari 0.');
            }

            stock_apply_delta($pdo, $productId, $quantity);

            $insertMovement->execute([
                $productId,
                $userId,
                $quantity,
                $purchase['purchase_number'],
                'Penerimaan barang dari pembelian ' . $purchase['purchase_number']
            ]);

            $totalUnits += $quantity;
        }

        $updatePurchase = $pdo->prepare("
            UPDATE purchases
            SET status = 'received'
            WHERE purchase_id = ?
        ");
        $updatePurchase->execute([$purchaseId]);

        $pdo->commit();

        catalog_response(true, 'Penerimaan pembelian berhasil dicatat dan stok sudah ditambahkan.', [
            'purchase_id' => $purchaseId,
            'purchase_number' => $purchase['purchase_number'],
            'movement_count' => count($details),
            'total_units' => $totalUnits
        ]);

    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
