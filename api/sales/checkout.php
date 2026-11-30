<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $saleId = (int) ($input['sale_id'] ?? 0);
    $discount = (float) ($input['discount'] ?? 0);
    $paidAmount = (float) ($input['paid_amount'] ?? 0);

    if ($saleId <= 0 || $discount < 0 || $paidAmount < 0) {
        catalog_response(false, 'Data pembayaran tidak valid.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $saleStmt = $pdo->prepare("
            SELECT sale_id, user_id, invoice_number, paid_amount
            FROM sales
            WHERE sale_id = ?
            FOR UPDATE
        ");
        $saleStmt->execute([$saleId]);
        $sale = $saleStmt->fetch(PDO::FETCH_ASSOC);

        if (!$sale) {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi tidak ditemukan.');
            return;
        }

        if ((float) $sale['paid_amount'] > 0) {
            $pdo->rollBack();
            catalog_response(false, 'Transaksi ini sudah diselesaikan sebelumnya.');
            return;
        }

        $itemsStmt = $pdo->prepare("
            SELECT product_id, quantity, selling_price, subtotal
            FROM sale_details
            WHERE sale_id = ?
            ORDER BY sale_detail_id ASC
        ");
        $itemsStmt->execute([$saleId]);
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$items) {
            $pdo->rollBack();
            catalog_response(false, 'Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
            return;
        }

        $total = 0;
        foreach ($items as $item) {
            $total += (float) $item['subtotal'];
        }
        $total = round($total, 2);

        if ($discount > $total) {
            $pdo->rollBack();
            catalog_response(false, 'Diskon tidak boleh melebihi total belanja.');
            return;
        }

        $grandTotal = round($total - $discount, 2);

        if ($grandTotal <= 0) {
            $pdo->rollBack();
            catalog_response(false, 'Total pembayaran harus lebih dari Rp0. Diskon harus lebih kecil dari subtotal.');
            return;
        }

        if ($paidAmount < $grandTotal) {
            $pdo->rollBack();
            catalog_response(
                false,
                'Uang pembayaran kurang. Total yang harus dibayar: Rp' .
                number_format($grandTotal, 0, ',', '.') . '.'
            );
            return;
        }

        $productLock = $pdo->prepare("
            SELECT product_id, product_name, stock
            FROM products
            WHERE product_id = ?
            FOR UPDATE
        ");

        $stockUpdate = $pdo->prepare("
            UPDATE products
            SET stock = stock - ?
            WHERE product_id = ? AND stock >= ?
        ");

        $movementInsert = $pdo->prepare("
            INSERT INTO stock_movements
                (product_id, user_id, movement_type, quantity, reference_code, notes)
            VALUES (?, ?, 'OUT', ?, ?, ?)
        ");

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];

            $productLock->execute([$productId]);
            $product = $productLock->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $pdo->rollBack();
                catalog_response(false, 'Salah satu produk pada transaksi sudah tidak ditemukan.');
                return;
            }

            if ($quantity <= 0 || (int) $product['stock'] < $quantity) {
                $pdo->rollBack();
                catalog_response(
                    false,
                    'Stok ' . $product['product_name'] .
                    ' tidak mencukupi. Stok saat ini: ' . (int) $product['stock'] . '.'
                );
                return;
            }

            $stockUpdate->execute([$quantity, $productId, $quantity]);

            if ($stockUpdate->rowCount() !== 1) {
                $pdo->rollBack();
                catalog_response(false, 'Gagal memperbarui stok. Silakan ulangi transaksi.');
                return;
            }

            // Hanya mencatat riwayat OUT. Stok sudah dikurangi satu kali di atas.
            $movementInsert->execute([
                $productId,
                (int) $sale['user_id'],
                $quantity,
                $sale['invoice_number'],
                'Penjualan dengan invoice ' . $sale['invoice_number']
            ]);
        }

        $change = round($paidAmount - $grandTotal, 2);

        $updateSale = $pdo->prepare("
            UPDATE sales
            SET total_amount = ?,
                discount = ?,
                grand_total = ?,
                paid_amount = ?,
                change_amount = ?
            WHERE sale_id = ?
        ");
        $updateSale->execute([
            $total,
            $discount,
            $grandTotal,
            $paidAmount,
            $change,
            $saleId
        ]);

        $pdo->commit();

        catalog_response(true, 'Pembayaran berhasil. Transaksi selesai dan riwayat stok OUT tercatat.', [
            'sale_id' => $saleId,
            'invoice_number' => $sale['invoice_number'],
            'total_amount' => $total,
            'discount' => $discount,
            'grand_total' => $grandTotal,
            'paid_amount' => $paidAmount,
            'change_amount' => $change
        ]);
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
