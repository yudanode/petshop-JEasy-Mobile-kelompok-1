<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $name = trim($input['customer_name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $address = trim($input['address'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        catalog_response(false, 'Nama pelanggan wajib diisi (maksimal 100 karakter).');
        return;
    }

    if (mb_strlen($phone) > 20) {
        catalog_response(false, 'Nomor telepon maksimal 20 karakter.');
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO customers (customer_name, phone, address)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([
        $name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null
    ]);

    catalog_response(
        true,
        'Pelanggan berhasil ditambahkan.',
        ['customer_id' => (int) $pdo->lastInsertId()]
    );
});
