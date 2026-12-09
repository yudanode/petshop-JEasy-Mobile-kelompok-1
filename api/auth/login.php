<?php
require_once __DIR__ . '/auth-common.php';

auth_start_session();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    auth_json_response(false, 'Metode HTTP tidak diizinkan.', 405);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$username = isset($input['username']) && is_string($input['username'])
    ? trim($input['username'])
    : '';
$password = isset($input['password']) && is_string($input['password'])
    ? $input['password']
    : '';

if ($username === '' || strlen($username) > 50 || $password === '') {
    auth_json_response(false, 'Masukkan username dan password.', 422);
}

try {
    $pdo = require __DIR__ . '/../../config/database.php';
    $stmt = $pdo->prepare(
        'SELECT u.user_id, u.name, u.username, u.password, r.role_name
         FROM users u
         INNER JOIN roles r ON r.role_id = u.role_id
         WHERE u.username = ?
         LIMIT 1'
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, (string) $user['password'])) {
        auth_json_response(false, 'Username atau password tidak sesuai.', 401);
    }

    session_regenerate_id(true);
    $_SESSION['auth_user'] = [
        'user_id' => (int) $user['user_id'],
        'name' => (string) $user['name'],
        'username' => (string) $user['username'],
        'role_name' => (string) $user['role_name']
    ];

    auth_json_response(true, 'Berhasil masuk.', 200);
} catch (Throwable $error) {
    error_log('PetShop login: ' . $error->getMessage());
    auth_json_response(false, 'Login gagal karena masalah pada server.', 500);
}
