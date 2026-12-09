<?php

function auth_start_session(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    $https = isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_name('PETSHOPSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/petshop/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

function auth_current_user(): ?array
{
    auth_start_session();
    $user = $_SESSION['auth_user'] ?? null;

    if (!is_array($user) || empty($user['user_id']) || empty($user['role_name'])) {
        return null;
    }

    return $user;
}

function auth_current_user_id(): int
{
    $user = auth_current_user();
    return $user ? (int) $user['user_id'] : 0;
}

function auth_json_response(bool $success, string $message, int $status): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => null
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function auth_api_module_from_request(): string
{
    $parts = explode('/', trim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/'));
    $apiIndex = array_search('api', $parts, true);

    return $apiIndex === false ? '' : (string) ($parts[$apiIndex + 1] ?? '');
}

function auth_can_access_api(string $module, string $method, string $role): bool
{
    if ($role === 'Admin') {
        return true;
    }

    if (in_array($module, ['products', 'categories'], true)) {
        if ($method === 'GET') {
            return in_array($role, ['Produk', 'Pembelian', 'Kasir'], true);
        }
        return $role === 'Produk';
    }

    if ($module === 'suppliers' || in_array($module, ['purchases', 'purchase-details', 'stock'], true)) {
        return $role === 'Pembelian';
    }

    if (in_array($module, ['costumers', 'sales'], true)) {
        return $role === 'Kasir';
    }

    return false;
}

function auth_require_api_access(?string $module = null): void
{
    $user = auth_current_user();
    if (!$user) {
        auth_json_response(false, 'Silakan masuk terlebih dahulu.', 401);
    }

    $module = $module ?? auth_api_module_from_request();
    if (!auth_can_access_api($module, $_SERVER['REQUEST_METHOD'] ?? '', (string) $user['role_name'])) {
        auth_json_response(false, 'Anda tidak memiliki akses ke fitur ini.', 403);
    }
}

function auth_can_access_page(string $page, string $role): bool
{
    if ($role === 'Admin') {
        return true;
    }

    $rolePages = [
        'Produk' => ['categories', 'products'],
        'Pembelian' => ['suppliers', 'purchases', 'purchase-details', 'stock'],
        'Kasir' => ['customers', 'sales', 'sale-details']
    ];

    return in_array($page, $rolePages[$role] ?? [], true);
}

function auth_default_page(string $role): string
{
    $defaults = [
        'Admin' => 'dashboard',
        'Produk' => 'products',
        'Pembelian' => 'purchases',
        'Kasir' => 'sales'
    ];

    return $defaults[$role] ?? 'dashboard';
}

function auth_allowed_pages(array $pages, string $role): array
{
    return array_filter(
        $pages,
        static function ($label, $page) use ($role): bool {
            return auth_can_access_page((string) $page, $role);
        },
        ARRAY_FILTER_USE_BOTH
    );
}
