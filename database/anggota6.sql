USE db_petshop;

CREATE TABLE IF NOT EXISTS sale_details (
    sale_detail_id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    selling_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CONSTRAINT fk_sale_details_sales
        FOREIGN KEY (sale_id)
        REFERENCES sales(sale_id),

    CONSTRAINT fk_sale_details_products
        FOREIGN KEY (product_id)
        REFERENCES products(product_id)
) ENGINE=InnoDB;
