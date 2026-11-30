<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $purchaseId = (int) ($input['purchase_id'] ?? 0);
    $productId = (int) ($input['product_id'] ?? 0);
    $quantity = (int) ($input['quantity'] ?? 0);
    $purchasePriceRaw = $input['purchase_price'] ?? null;

    if ($purchaseId <= 0 || $productId <= 0 || $quantity <= 0 ||
        !is_numeric($purchasePriceRaw) || (float) $purchasePriceRaw <= 0) {
        catalog_response(false, 'Transaksi, produk, jumlah, dan harga beli harus diisi dengan benar.');
        return;
    }

    $purchasePrice = round((float) $purchasePriceRaw, 2);
    $subtotal = round($quantity * $purchasePrice, 2);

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

        // Setelah penerimaan stok dicatat, detail pembelian dikunci.
        // Buat transaksi pembelian baru jika ada barang tambahan.
        $movementCheck = $pdo->prepare("
            SELECT COUNT(*)
            FROM stock_movements
            WHERE reference_code = ?
              AND movement_type = 'IN'
        ");
        $movementCheck->execute([$purchase['purchase_number']]);

        if ((int) $movementCheck->fetchColumn() > 0) {
            $pdo->rollBack();
            catalog_response(
                false,
                'Detail tidak dapat ditambahkan karena penerimaan stok pembelian ini sudah dicatat. Buat transaksi pembelian baru untuk barang tambahan.'
            );
            return;
        }

        $productStmt = $pdo->prepare("
            SELECT product_id
            FROM products
            WHERE product_id = ?
        ");
        $productStmt->execute([$productId]);

        if (!$productStmt->fetch()) {
            $pdo->rollBack();
            catalog_response(false, 'Produk tidak ditemukan.');
            return;
        }

        $insert = $pdo->prepare("
            INSERT INTO purchase_details
                (purchase_id, product_id, quantity, purchase_price, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ");
        $insert->execute([
            $purchaseId,
            $productId,
            $quantity,
            $purchasePrice,
            $subtotal
        ]);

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

        $detailId = (int) $pdo->lastInsertId();
        $pdo->commit();

        catalog_response(
            true,
            'Detail pembelian berhasil ditambahkan.',
            [
                'purchase_detail_id' => $detailId,
                'subtotal' => $subtotal
            ]
        );

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
});
