
<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $id = (int) ($input['supplier_id'] ?? 0);

    if ($id <= 0) {
        catalog_response(false, 'ID supplier tidak valid.');
        return;
    }

    // Cek apakah supplier sudah digunakan dalam pembelian
    $check = $pdo->prepare("
        SELECT COUNT(*)
        FROM purchases
        WHERE supplier_id = ?
    ");

    $check->execute([$id]);

    if ((int) $check->fetchColumn() > 0) {
        catalog_response(
            false,
            'Supplier sudah digunakan dalam transaksi pembelian.'
        );
        return;
    }

    $stmt = $pdo->prepare("
        DELETE FROM suppliers
        WHERE supplier_id = ?
    ");

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        catalog_response(false, 'Supplier tidak ditemukan.');
        return;
    }

    catalog_response(true, 'Supplier berhasil dihapus.');
});
