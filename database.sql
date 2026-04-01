CREATE DATABASE garbage_db;
USE garbage_db;

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(20),
    location TEXT,
    vehicles INT,
    notes TEXT,
    status VARCHAR(50) DEFAULT 'Ordered'
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    username VARCHAR(50),
    password VARCHAR(255),
    status VARCHAR(20) DEFAULT 'Free'
);

ALTER TABLE requests ADD vehicle_id INT DEFAULT NULL;
ALTER TABLE requests ADD user_completed TINYINT DEFAULT 0;
ALTER TABLE requests ADD vehicle_completed TINYINT DEFAULT 0;

INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));
INSERT INTO vehicles (name, username, password) VALUES
('Vehicle 1', 'v1', MD5('123')),
('Vehicle 2', 'v2', MD5('123')),
('Vehicle 3', 'v3', MD5('123')),
('Vehicle 4', 'v4', MD5('123')),
('Vehicle 5', 'v5', MD5('123'));