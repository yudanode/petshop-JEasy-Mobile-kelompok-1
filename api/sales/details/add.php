<?php
require __DIR__ . '/../../catalog-common.php';
require __DIR__ . '/../sale-details-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $saleId = (int) ($input['sale_id'] ?? 0);
    $productId = (int) ($input['product_id'] ?? 0);
    $quantity = (int) ($input['quantity'] ?? 0);

    if ($saleId <= 0 || $productId <= 0 || $quantity <= 0) {
        catalog_response(false, 'Transaksi, produk, dan jumlah barang harus diisi dengan benar.');
        return;
    }

    try {
        $pdo->beginTransaction();

        $saleStmt = $pdo->prepare("
            SELECT sale_id, paid_amount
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
            catalog_response(false, 'Transaksi sudah dibayar dan tidak dapat diubah.');
            return;
        }

        $productStmt = $pdo->prepare("
            SELECT product_id, product_name, selling_price, stock
            FROM products
            WHERE product_id = ?
            FOR UPDATE
        ");
        $productStmt->execute([$productId]);
        $product = $productStmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $pdo->rollBack();
            catalog_response(false, 'Produk tidak ditemukan.');
            return;
        }

        $existingStmt = $pdo->prepare("
            SELECT sale_detail_id, quantity
            FROM sale_details
            WHERE sale_id = ? AND product_id = ?
            LIMIT 1
            FOR UPDATE
        ");
        $existingStmt->execute([$saleId, $productId]);
        $existing = $existingStmt->fetch(PDO::FETCH_ASSOC);

        $newQuantity = $quantity + ($existing ? (int) $existing['quantity'] : 0);
        $availableStock = (int) $product['stock'];

        if ($availableStock < $newQuantity) {
            $pdo->rollBack();
            catalog_response(
                false,
                'Stok ' . $product['product_name'] . ' tidak mencukupi. Stok tersedia: ' . $availableStock . '.'
            );
            return;
        }

        $sellingPrice = (float) $product['selling_price'];
        $subtotal = round($sellingPrice * $newQuantity, 2);

        if ($existing) {
            $update = $pdo->prepare("
                UPDATE sale_details
                SET quantity = ?, selling_price = ?, subtotal = ?
                WHERE sale_detail_id = ?
            ");
            $update->execute([
                $newQuantity,
                $sellingPrice,
                $subtotal,
                (int) $existing['sale_detail_id']
            ]);
        } else {
            $insert = $pdo->prepare("
                INSERT INTO sale_details (
                    sale_id, product_id, quantity, selling_price, subtotal
                ) VALUES (?, ?, ?, ?, ?)
            ");
            $insert->execute([
                $saleId,
                $productId,
                $newQuantity,
                $sellingPrice,
                $subtotal
            ]);
        }

        $summary = petshop_recalculate_sale($pdo, $saleId);
        $pdo->commit();

        catalog_response(true, 'Produk berhasil ditambahkan ke transaksi.', $summary);
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
