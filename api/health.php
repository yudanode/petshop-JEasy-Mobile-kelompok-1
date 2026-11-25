
<?php

header('Content-Type: application/json');

try {
    $pdo = require __DIR__ . '/../config/database.php';

    $pdo->query("SELECT 1");

    echo json_encode([
        'success' => true,
        'message' => 'Backend dan database berhasil terhubung.'
    ]);
} catch (Throwable $e) {

    error_log('PetShop Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan koneksi database.'
    ]);
}
