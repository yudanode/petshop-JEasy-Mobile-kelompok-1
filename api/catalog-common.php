<?php
// Helper khusus modul kategori dan produk.
require_once __DIR__ . '/auth/auth-common.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function catalog_response(bool $success, string $message, $data = null, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function catalog_run(string $method, callable $action): void
{
    auth_require_api_access();

    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        catalog_response(false, 'Metode HTTP tidak diizinkan.', null, 405);
    }
    try {
        $pdo = require __DIR__ . '/../config/database.php';
        $action($pdo);
    } catch (InvalidArgumentException $e) {
        catalog_response(false, $e->getMessage(), null, 422);
    } catch (PDOException $e) {
        $code = (int) ($e->errorInfo[1] ?? 0);
        if ($code === 1062) {
            catalog_response(false, 'Nama kategori atau kode produk sudah digunakan.', null, 409);
        }
        if ($code === 1451) {
            catalog_response(false, 'Data masih digunakan oleh tabel lain dan tidak dapat dihapus.', null, 409);
        }
        if ($code === 1452) {
            catalog_response(false, 'Kategori atau data referensi tidak ditemukan.', null, 422);
        }
        error_log('PetShop catalog: ' . $e->getMessage());
        catalog_response(false, 'Operasi database gagal.', null, 500);
    } catch (Throwable $e) {
        error_log('PetShop catalog: ' . $e->getMessage());
        catalog_response(false, 'Terjadi kesalahan pada server.', null, 500);
    }
}

function catalog_text(string $key, int $max, bool $required = false): string
{
    $raw = $_POST[$key] ?? '';
    if (!is_string($raw)) { throw new InvalidArgumentException('Input tidak valid: ' . $key); }
    $value = trim($raw);
    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    if (($required && $value === '') || $length > $max) {
        throw new InvalidArgumentException('Periksa kolom ' . $key . ' (maksimal ' . $max . ' karakter).');
    }
    return $value;
}

function catalog_int(string $key, int $min = 1): int
{
    $raw = $_POST[$key] ?? null;
    if (!is_string($raw)) { throw new InvalidArgumentException('Input tidak valid: ' . $key); }
    $value = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => 2147483647]]);
    if ($value === false) { throw new InvalidArgumentException('Masukkan angka bulat yang valid pada ' . $key . '.'); }
    return $value;
}

function catalog_price(string $key): string
{
    $value = catalog_text($key, 13, true);
    if (!preg_match('/\A\d{1,10}(?:\.\d{1,2})?\z/', $value)) {
        throw new InvalidArgumentException('Harga harus tidak negatif, maksimal 10 digit dan 2 desimal.');
    }
    return $value;
}

function catalog_category_data(): array
{
    return [catalog_text('category_name', 100, true), catalog_text('description', 2000)];
}

function catalog_product_data(): array
{
    $unit = catalog_text('unit', 20);
    return [
        catalog_int('category_id'),
        catalog_text('product_code', 30, true),
        catalog_text('product_name', 150, true),
        catalog_text('brand', 100),
        catalog_text('animal_type', 50),
        $unit !== '' ? $unit : 'pcs',
        catalog_price('purchase_price'),
        catalog_price('selling_price'),
        catalog_int('minimum_stock', 0)
    ];
}
