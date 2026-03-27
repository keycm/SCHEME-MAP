CREATE DATABASE IF NOT EXISTS realty_db;
USE realty_db;

DROP TABLE IF EXISTS lots;

CREATE TABLE lots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    block_no VARCHAR(20) NOT NULL,
    lot_no VARCHAR(20) NOT NULL,
    area_sq_m DECIMAL(10,2) DEFAULT NULL,
    status ENUM('Available','Sold','Reserved','Pending') DEFAULT 'Available',
    buyer_name VARCHAR(100) DEFAULT NULL,
    price DECIMAL(12,2) DEFAULT NULL,
    points TEXT NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO lots (block_no, lot_no, area_sq_m, status, buyer_name, price, points, notes) VALUES
('1', '1', 1000.00, 'Available', NULL, 1500000.00, '262,170 323,201 290,262 228,232', 'Sample polygon for Block 1 Lot 1'),
('1', '2', 1000.00, 'Reserved', 'Juan Dela Cruz', 1550000.00, '323,201 389,235 356,297 290,262', 'Reserved sample'),
('1', '3', 1000.00, 'Sold', 'Maria Santos', 1600000.00, '389,235 456,269 420,332 356,297', 'Sold sample'),
('1', '4', 1000.00, 'Pending', NULL, 1650000.00, '456,269 525,304 488,367 420,332', 'Pending sample');
