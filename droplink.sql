CREATE DATABASE IF NOT EXISTS droplink CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE droplink;
DROP TABLE IF EXISTS delivery_updates;
DROP TABLE IF EXISTS deliveries;
DROP TABLE IF EXISTS users;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','rider','admin') NOT NULL DEFAULT 'customer',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE deliveries (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 rider_id INT NULL,
 tracking_code VARCHAR(20) NOT NULL UNIQUE,
 pickup_address VARCHAR(255) NOT NULL,
 destination VARCHAR(255) NOT NULL,
 parcel_description TEXT NOT NULL,
 recipient_phone VARCHAR(30) NOT NULL,
 fee DECIMAL(10,2) NOT NULL DEFAULT 25.00,
 status ENUM('pending','assigned','picked_up','in_transit','delivered','cancelled') NOT NULL DEFAULT 'pending',
 payment_status ENUM('unpaid','pending','paid','failed') NOT NULL DEFAULT 'unpaid',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_delivery_customer FOREIGN KEY(customer_id) REFERENCES users(id),
 CONSTRAINT fk_delivery_rider FOREIGN KEY(rider_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE delivery_updates (
 id INT AUTO_INCREMENT PRIMARY KEY,
 delivery_id INT NOT NULL,
 status VARCHAR(30) NOT NULL,
 note VARCHAR(255) NOT NULL,
 updated_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_update_delivery FOREIGN KEY(delivery_id) REFERENCES deliveries(id) ON DELETE CASCADE,
 CONSTRAINT fk_update_user FOREIGN KEY(updated_by) REFERENCES users(id)
) ENGINE=InnoDB;
-- Demo password for all three accounts: password
INSERT INTO users(name,email,phone,password_hash,role) VALUES
('DropLink Administrator','admin@droplink.test','0200000000','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Demo Rider','rider@droplink.test','0200000001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','rider'),
('Demo Customer','customer@droplink.test','0200000002','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','customer');

CREATE TABLE payments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 delivery_id INT NOT NULL,
 reference VARCHAR(100) NOT NULL UNIQUE,
 amount_pesewas INT NOT NULL,
 status ENUM('initialized','success','failed') NOT NULL DEFAULT 'initialized',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 verified_at TIMESTAMP NULL,
 CONSTRAINT fk_payment_delivery FOREIGN KEY(delivery_id) REFERENCES deliveries(id)
) ENGINE=InnoDB;
