CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workshop_id INT,
    fullname VARCHAR(255),
    phone VARCHAR(20),
    id_number VARCHAR(50),
    district VARCHAR(100),
    sector VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
