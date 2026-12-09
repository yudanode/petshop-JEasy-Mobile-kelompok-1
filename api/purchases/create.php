
<?php
require __DIR__ . '/../catalog-common.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    $input = $_POST;
}

catalog_run('POST', function (PDO $pdo) use ($input) {

    $supplierId = (int) ($input['supplier_id'] ?? 0);
    $purchaseNumber = trim($input['purchase_number'] ?? '');
    $purchaseDate = trim($input['purchase_date'] ?? '');
    $userId = auth_current_user_id();

    if ($supplierId <= 0) {
        catalog_response(false, 'Supplier wajib dipilih.');
        return;
    }

    if ($userId <= 0) {
        catalog_response(
            false,
            'Sesi pengguna tidak valid. Silakan masuk kembali.',
            null,
            401
        );
        return;
    }

    // Validasi supplier
    $check = $pdo->prepare("
        SELECT supplier_id
        FROM suppliers
        WHERE supplier_id = ?
    ");

    $check->execute([$supplierId]);

    if (!$check->fetch()) {
        catalog_response(false, 'Supplier tidak ditemukan.');
        return;
    }

    // Buat nomor pembelian otomatis jika kosong
    if ($purchaseNumber === '') {
        $purchaseNumber = 'PB-' .
            date('YmdHis') . '-' .
            random_int(100, 999);
    }

    if (strlen($purchaseNumber) > 30) {
        catalog_response(false, 'Nomor pembelian terlalu panjang.');
        return;
    }

    // Kolom status tidak memiliki enum pending dan nullable; NULL berarti belum diterima.
    if ($purchaseDate !== '') {

        $date = DateTime::createFromFormat('Y-m-d', $purchaseDate);

        if (!$date || $date->format('Y-m-d') !== $purchaseDate) {
            catalog_response(false, 'Tanggal pembelian tidak valid.');
            return;
        }

        $stmt = $pdo->prepare("
            INSERT INTO purchases
            (
                supplier_id,
                user_id,
                purchase_number,
                purchase_date,
                total_amount,
                status
            )
            VALUES (?, ?, ?, ?, 0, NULL)
        ");

        $stmt->execute([
            $supplierId,
            $userId,
            $purchaseNumber,
            $purchaseDate . ' 00:00:00'
        ]);
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO purchases
            (
                supplier_id,
                user_id,
                purchase_number,
                total_amount,
                status
            )
            VALUES (?, ?, ?, 0, NULL)
        ");

        $stmt->execute([
            $supplierId,
            $userId,
            $purchaseNumber
        ]);
    }

    catalog_response(
        true,
        'Pembelian berhasil dicatat.',
        [
            'purchase_id' => (int) $pdo->lastInsertId(),
            'purchase_number' => $purchaseNumber
        ]
    );
});
