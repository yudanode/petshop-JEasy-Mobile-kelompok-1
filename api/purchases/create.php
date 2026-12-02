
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

    if ($supplierId <= 0) {
        catalog_response(false, 'Supplier wajib dipilih.');
        return;
    }

    // Ambil operator pertama karena aplikasi belum menggunakan login
    $user = $pdo->query("
        SELECT user_id
        FROM users
        ORDER BY user_id ASC
        LIMIT 1
    ")->fetch();

    if (!$user) {
        catalog_response(
            false,
            'Belum ada pengguna di tabel users. Tambahkan satu operator terlebih dahulu.'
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
            $user['user_id'],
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
            $user['user_id'],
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
