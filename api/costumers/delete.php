<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {
    $customerId = (int) ($input['customer_id'] ?? 0);

    if ($customerId <= 0) {
        catalog_response(false, 'ID pelanggan tidak valid.');
        return;
    }

    $stmt = $pdo->prepare("
        DELETE FROM customers
        WHERE customer_id = ?
    ");
    $stmt->execute([$customerId]);

    if ($stmt->rowCount() === 0) {
        catalog_response(false, 'Pelanggan tidak ditemukan.');
        return;
    }

    // Foreign key sales.customer_id pada schema menggunakan ON DELETE SET NULL.
    // Riwayat penjualan tetap ada, tetapi customer_id menjadi NULL.
    catalog_response(
        true,
        'Pelanggan berhasil dihapus. Riwayat penjualan tetap tersimpan.'
    );
});
