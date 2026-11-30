<?php
require __DIR__ . '/../catalog-common.php';

catalog_run('GET', function (PDO $pdo) {
    $customers = $pdo->query("
        SELECT customer_id, customer_name, phone
        FROM customers
        ORDER BY customer_name ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    catalog_response(
        true,
        'Pilihan pelanggan berhasil dimuat.',
        [
            'customers' => $customers,
            'payment_methods' => [
                ['value' => 'cash', 'label' => 'Tunai'],
                ['value' => 'transfer', 'label' => 'Transfer'],
                ['value' => 'qris', 'label' => 'QRIS']
            ]
        ]
    );
});
