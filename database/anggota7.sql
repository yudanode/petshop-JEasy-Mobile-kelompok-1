USE db_petshop;

CREATE TABLE IF NOT EXISTS stock_movements (
    movement_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    movement_type ENUM('IN', 'OUT', 'ADJUSTMENT') NOT NULL,
    quantity INT NOT NULL,
    reference_code VARCHAR(30),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_stock_movements_products
        FOREIGN KEY (product_id) REFERENCES products(product_id),

    CONSTRAINT fk_stock_movements_users
        FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
