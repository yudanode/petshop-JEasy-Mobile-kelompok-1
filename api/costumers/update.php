<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $customerId = (int) ($input['customer_id'] ?? 0);
    $name = trim($input['customer_name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $address = trim($input['address'] ?? '');

    if ($customerId <= 0) {
        catalog_response(false, 'ID pelanggan tidak valid.');
        return;
    }

    if ($name === '' || mb_strlen($name) > 100) {
        catalog_response(false, 'Nama pelanggan wajib diisi (maksimal 100 karakter).');
        return;
    }

    if (mb_strlen($phone) > 20) {
        catalog_response(false, 'Nomor telepon maksimal 20 karakter.');
        return;
    }

    $check = $pdo->prepare("
        SELECT customer_id
        FROM customers
        WHERE customer_id = ?
    ");
    $check->execute([$customerId]);

    if (!$check->fetch()) {
        catalog_response(false, 'Pelanggan tidak ditemukan.');
        return;
    }

    $stmt = $pdo->prepare("
        UPDATE customers
        SET customer_name = ?, phone = ?, address = ?
        WHERE customer_id = ?
    ");
    $stmt->execute([
        $name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null,
        $customerId
    ]);

    catalog_response(true, 'Data pelanggan berhasil diperbarui.');
});
