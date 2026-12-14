CREATE DATABASE IF NOT EXISTS mulia_billing CHARACTER SET utf8mb4;
USE mulia_billing;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
  role ENUM('admin','vendor') NOT NULL, vendor_code VARCHAR(20) UNIQUE, vendor_name VARCHAR(150), address VARCHAR(255), joined_date DATE) ENGINE=InnoDB;
CREATE TABLE invoices (id INT AUTO_INCREMENT PRIMARY KEY, vendor_id INT NOT NULL, number VARCHAR(50) NOT NULL, invoice_date DATE NOT NULL,
  total DECIMAL(18,2) NOT NULL, status ENUM('draft','confirmed') NOT NULL DEFAULT 'draft', confirmed_at DATETIME NULL,
  file_stored VARCHAR(100) NOT NULL, file_name VARCHAR(255) NOT NULL, UNIQUE(vendor_id, number), FOREIGN KEY (vendor_id) REFERENCES users(id)) ENGINE=InnoDB;
CREATE TABLE invoice_items (id INT AUTO_INCREMENT PRIMARY KEY, invoice_id INT NOT NULL, description VARCHAR(200) NOT NULL, amount DECIMAL(18,2) NOT NULL,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE) ENGINE=InnoDB;
INSERT INTO users (username,password,role,vendor_code,vendor_name,address,joined_date) VALUES
('admin','$2y$10$ON6sUU8UOhfICexWlvt8POaYJFV3/4iA6mW2a39.PwstU.3IuDI5.','admin',NULL,NULL,NULL,NULL),
('vendor1','$2y$10$ON6sUU8UOhfICexWlvt8POaYJFV3/4iA6mW2a39.PwstU.3IuDI5.','vendor','V001','PT Sumber Makmur','Jl. Sudirman No. 1, Jakarta','2024-01-15'),
('vendor2','$2y$10$ON6sUU8UOhfICexWlvt8POaYJFV3/4iA6mW2a39.PwstU.3IuDI5.','vendor','V002','CV Karya Abadi','Jl. Asia Afrika No. 8, Bandung','2025-03-01');
