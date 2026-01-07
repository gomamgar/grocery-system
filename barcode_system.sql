-- Enhanced database structure for barcode system
ALTER TABLE products ADD COLUMN brand VARCHAR(100) DEFAULT NULL;
ALTER TABLE products ADD COLUMN expiry_date DATE DEFAULT NULL;

-- Create inventory table for stock management
CREATE TABLE inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    expiry_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);