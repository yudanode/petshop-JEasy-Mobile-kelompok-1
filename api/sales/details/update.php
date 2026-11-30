<?php
require __DIR__ . '/../../catalog-common.php';
require __DIR__ . '/../sale-details-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $detailId = (int) ($input['sale_detail_id'] ?? 0);
    $quantity = (int) ($input['quantity'] ?? 0);

    if ($detailId <= 0 || $quantity <= 0) {
        catalog_response(false, 'ID detail dan jumlah barang harus valid.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $detailStmt = $pdo->prepare("
            SELECT sale_id, product_id, selling_price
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

        $productStmt = $pdo->prepare("
            SELECT product_name, selling_price, stock
            FROM products
            WHERE product_id = ?
            FOR UPDATE
        ");
        $productStmt->execute([(int) $detail['product_id']]);
        $product = $productStmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $pdo->rollBack();
            catalog_response(false, 'Produk tidak ditemukan.');
            return;
        }

        if ($quantity > (int) $product['stock']) {
            $pdo->rollBack();
            catalog_response(
                false,
                'Jumlah melebihi stok tersedia (' . (int) $product['stock'] . ').'
            );
            return;
        }

        $price = (float) $detail['selling_price'];
        $subtotal = round($price * $quantity, 2);

        $update = $pdo->prepare("
            UPDATE sale_details
            SET quantity = ?, selling_price = ?, subtotal = ?
            WHERE sale_detail_id = ?
        ");
        $update->execute([$quantity, $price, $subtotal, $detailId]);

        $summary = petshop_recalculate_sale($pdo, $saleId);
        $pdo->commit();

        catalog_response(true, 'Jumlah produk berhasil diperbarui.', $summary);
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
