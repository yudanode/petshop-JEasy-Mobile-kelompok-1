INSERT INTO roles (role_name, description)
SELECT 'Produk', 'Mengelola kategori dan produk'
WHERE NOT EXISTS (
    SELECT 1 FROM roles WHERE role_name = 'Produk'
);

INSERT INTO roles (role_name, description)
SELECT 'Pembelian', 'Mengelola supplier, pembelian, detail pembelian, dan stok'
WHERE NOT EXISTS (
    SELECT 1 FROM roles WHERE role_name = 'Pembelian'
);

INSERT INTO roles (role_name, description)
SELECT 'Kasir', 'Mengelola pelanggan dan transaksi penjualan'
WHERE NOT EXISTS (
    SELECT 1 FROM roles WHERE role_name = 'Kasir'
);
