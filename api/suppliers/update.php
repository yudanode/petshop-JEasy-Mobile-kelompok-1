
<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $id = (int) ($input['supplier_id'] ?? 0);
    $name = trim($input['supplier_name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $address = trim($input['address'] ?? '');

    if ($id <= 0 || $name === '') {
        catalog_response(false, 'Data supplier tidak lengkap.');
        return;
    }

    $check = $pdo->prepare("
        SELECT supplier_id
        FROM suppliers
        WHERE supplier_id = ?
    ");

    $check->execute([$id]);

    if (!$check->fetch()) {
        catalog_response(false, 'Supplier tidak ditemukan.');
        return;
    }

    $stmt = $pdo->prepare("
        UPDATE suppliers
        SET supplier_name = ?,
            phone = ?,
            address = ?
        WHERE supplier_id = ?
    ");

    $stmt->execute([
        $name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null,
        $id
    ]);

    catalog_response(true, 'Supplier berhasil diperbarui.');
});
