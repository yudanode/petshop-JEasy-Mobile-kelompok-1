<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $userId = auth_current_user_id();
    if ($userId <= 0) {
        catalog_response(
            false,
            'Sesi pengguna tidak valid. Silakan masuk kembali.',
            null,
            401
        );
        return;
    }

    $customerRaw = $input['customer_id'] ?? '';
    $customerId = ($customerRaw === '' || $customerRaw === null)
        ? null
        : (int) $customerRaw;

    $paymentMethod = strtolower(trim($input['payment_method'] ?? ''));

    if (!in_array($paymentMethod, ['cash', 'transfer', 'qris'], true)) {
        catalog_response(false, 'Metode pembayaran harus cash, transfer, atau qris.');
        return;
    }

    if ($customerId !== null) {
        if ($customerId <= 0) {
            catalog_response(false, 'Pelanggan tidak valid.');
            return;
        }

        $customerCheck = $pdo->prepare("
            SELECT customer_id
            FROM customers
            WHERE customer_id = ?
        ");
        $customerCheck->execute([$customerId]);

        if (!$customerCheck->fetch()) {
            catalog_response(false, 'Pelanggan yang dipilih tidak ditemukan.');
            return;
        }
    }

    $invoiceNumber = null;
    $exists = $pdo->prepare("
        SELECT sale_id
        FROM sales
        WHERE invoice_number = ?
    ");

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $candidate = 'INV-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $exists->execute([$candidate]);

        if (!$exists->fetch()) {
            $invoiceNumber = $candidate;
            break;
        }
    }

    if ($invoiceNumber === null) {
        catalog_response(false, 'Nomor invoice gagal dibuat. Silakan coba kembali.');
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO sales (
            user_id,
            customer_id,
            invoice_number,
            total_amount,
            discount,
            grand_total,
            payment_method,
            paid_amount,
            change_amount
        ) VALUES (?, ?, ?, 0, 0, 0, ?, 0, 0)
    ");

    $stmt->execute([
        $userId,
        $customerId,
        $invoiceNumber,
        $paymentMethod
    ]);

    catalog_response(
        true,
        'Transaksi berhasil dibuat. Selanjutnya tambahkan barang pada detail penjualan.',
        [
            'sale_id' => (int) $pdo->lastInsertId(),
            'invoice_number' => $invoiceNumber
        ]
    );
});
