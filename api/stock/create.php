<?php
require __DIR__ . '/stock-common.php';

$input = stock_read_input();

catalog_run('POST', function (PDO $pdo) use ($input) {
    $productId = (int) ($input['product_id'] ?? 0);
    $type = strtoupper(trim((string) ($input['movement_type'] ?? '')));
    $quantityRaw = $input['quantity'] ?? null;

    if ($productId <= 0 || !in_array($type, ['IN', 'OUT', 'ADJUSTMENT'], true)) {
        catalog_response(false, 'Produk dan jenis pergerakan stok wajib dipilih.');
        return;
    }

    if (filter_var($quantityRaw, FILTER_VALIDATE_INT) === false) {
        catalog_response(false, 'Jumlah harus berupa bilangan bulat.');
        return;
    }

    $quantity = (int) $quantityRaw;

    try {
        $delta = stock_movement_delta($type, $quantity);
        $referenceCode = trim((string) ($input['reference_code'] ?? ''));
        $notes = trim((string) ($input['notes'] ?? ''));

        if (strlen($referenceCode) > 30) {
            throw new InvalidArgumentException('Kode referensi maksimal 30 karakter.');
        }
        if (function_exists('mb_strlen') && mb_strlen($notes, 'UTF-8') > 2000) {
            throw new InvalidArgumentException('Catatan maksimal 2000 karakter.');
        }
        if (!function_exists('mb_strlen') && strlen($notes) > 2000) {
            throw new InvalidArgumentException('Catatan maksimal 2000 karakter.');
        }

        $pdo->beginTransaction();

        $userId = stock_current_user_id($pdo);
        $stockResult = stock_apply_delta($pdo, $productId, $delta);

        $insert = $pdo->prepare("
            INSERT INTO stock_movements
                (product_id, user_id, movement_type, quantity, reference_code, notes)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([
            $productId,
            $userId,
            $type,
            $quantity,
            $referenceCode !== '' ? $referenceCode : null,
            $notes !== '' ? $notes : null
        ]);

        $movementId = (int) $pdo->lastInsertId();
        $pdo->commit();

        catalog_response(true, 'Pergerakan stok berhasil dicatat.', [
            'movement_id' => $movementId,
            'old_stock' => $stockResult['old_stock'],
            'new_stock' => $stockResult['new_stock'],
            'product_name' => $stockResult['product_name']
        ], 201);

    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
});
