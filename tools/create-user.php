<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if ($argc !== 4) {
    fwrite(STDERR, "Pemakaian: php tools/create-user.php <Admin|Produk|Pembelian|Kasir> <username> \"Nama\"\n");
    exit(2);
}

$roleName = $argv[1];
$username = trim($argv[2]);
$name = trim($argv[3]);
$allowedRoles = ['Admin', 'Produk', 'Pembelian', 'Kasir'];

if (!in_array($roleName, $allowedRoles, true) || $username === '' || strlen($username) > 50 || $name === '' || strlen($name) > 100) {
    fwrite(STDERR, "Role atau data pengguna tidak valid.\n");
    exit(2);
}

fwrite(STDOUT, "Password baru: ");
$password = rtrim((string) fgets(STDIN), "\r\n");
fwrite(STDOUT, "Ulangi password: ");
$confirmation = rtrim((string) fgets(STDIN), "\r\n");

if (strlen($password) < 10 || $password !== $confirmation) {
    fwrite(STDERR, "Password harus minimal 10 karakter dan kedua input harus sama.\n");
    exit(2);
}

try {
    $pdo = require __DIR__ . '/../config/database.php';
    $roleStmt = $pdo->prepare('SELECT role_id FROM roles WHERE role_name = ? LIMIT 1');
    $roleStmt->execute([$roleName]);
    $roleId = $roleStmt->fetchColumn();

    if (!$roleId) {
        throw new RuntimeException('Role belum tersedia. Jalankan database/auth_roles.sql terlebih dahulu.');
    }

    $existingStmt = $pdo->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
    $existingStmt->execute([$username]);
    $userId = $existingStmt->fetchColumn();
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($userId) {
        $stmt = $pdo->prepare(
            'UPDATE users SET role_id = ?, name = ?, password = ? WHERE user_id = ?'
        );
        $stmt->execute([$roleId, $name, $passwordHash, $userId]);
        fwrite(STDOUT, "Akun {$username} diperbarui.\n");
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO users (role_id, name, username, password) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$roleId, $name, $username, $passwordHash]);
        fwrite(STDOUT, "Akun {$username} dibuat.\n");
    }
} catch (Throwable $error) {
    fwrite(STDERR, "Gagal menyimpan akun: " . $error->getMessage() . "\n");
    exit(1);
}
