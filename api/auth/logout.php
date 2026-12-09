<?php
require_once __DIR__ . '/auth-common.php';

auth_start_session();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    auth_json_response(false, 'Metode HTTP tidak diizinkan.', 405);
}

$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'] ?? 'Lax'
]);
session_destroy();

auth_json_response(true, 'Berhasil keluar.', 200);
