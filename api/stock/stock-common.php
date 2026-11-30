<?php
require_once __DIR__ . '/../catalog-common.php';

/**
 * Membaca input JSON atau form biasa.
 */
function stock_read_input(): array
{
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);

    if (is_array($json)) {
        return $json;
    }

    return $_POST;
}

/**
 * Mengambil user dari session bila tersedia.
 * Untuk versi demo tanpa login, gunakan user pertama pada tabel users.
 */
function stock_current_user_id(PDO $pdo): int
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userId = (int) (
        $_SESSION['user_id']
        ?? $_SESSION['user']['user_id']
        ?? $_SESSION['user_data']['user_id']
        ?? 0
    );

    if ($userId > 0) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE user_id = ?');
        $check->execute([$userId]);

        if ($check->fetchColumn()) {
            return $userId;
        }
    }

    $firstUser = (int) $pdo->query(
        'SELECT user_id FROM users ORDER BY user_id ASC LIMIT 1'
    )->fetchColumn();

    if ($firstUser <= 0) {
        throw new InvalidArgumentException(
            'Belum ada pengguna pada tabel users. Tambahkan minimal satu pengguna terlebih dahulu.'
        );
    }

    return $firstUser;
}

/**
 * Mengubah stok produk sebesar delta.
 * Delta positif = stok bertambah; delta negatif = stok berkurang.
 * Produk dikunci dengan FOR UPDATE agar tidak terjadi perubahan bersamaan.
 */
function stock_apply_delta(PDO $pdo, int $productId, int $delta): array
{
    if ($productId <= 0 || $delta === 0) {
        throw new InvalidArgumentException('Produk atau jumlah perubahan stok tidak valid.');
    }

    $lock = $pdo->prepare(
        'SELECT product_id, product_name, stock FROM products WHERE product_id = ? FOR UPDATE'
    );
    $lock->execute([$productId]);
    $product = $lock->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new InvalidArgumentException('Produk tidak ditemukan.');
    }

    $oldStock = (int) $product['stock'];
    $newStock = $oldStock + $delta;

    if ($newStock < 0) {
        throw new InvalidArgumentException(
            'Stok ' . $product['product_name'] .
            ' tidak mencukupi. Stok saat ini: ' . $oldStock . '.'
        );
    }

    $update = $pdo->prepare('UPDATE products SET stock = ? WHERE product_id = ?');
    $update->execute([$newStock, $productId]);

    return [
        'product_name' => $product['product_name'],
        'old_stock' => $oldStock,
        'new_stock' => $newStock
    ];
}

/**
 * Mengubah jenis pergerakan menjadi dampak stok.
 * IN dan OUT memakai quantity positif.
 * ADJUSTMENT memakai quantity bertanda: positif menambah, negatif mengurangi.
 */
function stock_movement_delta(string $type, int $quantity): int
{
    if ($type === 'IN') {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah stok masuk harus lebih dari 0.');
        }
        return $quantity;
    }

    if ($type === 'OUT') {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah stok keluar harus lebih dari 0.');
        }
        return -$quantity;
    }

    if ($type === 'ADJUSTMENT') {
        if ($quantity === 0) {
            throw new InvalidArgumentException('Penyesuaian stok tidak boleh 0.');
        }
        return $quantity;
    }

    throw new InvalidArgumentException('Jenis pergerakan stok tidak valid.');
}
