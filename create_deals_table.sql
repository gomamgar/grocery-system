CREATE TABLE deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    discount_percentage INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    deal_type ENUM('flash', 'bulk', 'special') DEFAULT 'special',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);