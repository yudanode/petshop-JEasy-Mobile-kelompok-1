
<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $name = trim($input['supplier_name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $address = trim($input['address'] ?? '');

    if ($name === '') {
        catalog_response(false, 'Nama supplier wajib diisi.');
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO suppliers
        (supplier_name, phone, address)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null
    ]);

    catalog_response(
        true,
        'Supplier berhasil ditambahkan.',
        [
            'supplier_id' => (int) $pdo->lastInsertId()
        ]
    );
});
