CREATE DATABASE IF NOT EXISTS quan_ly_chi_tieu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quan_ly_chi_tieu;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('user','admin') NOT NULL DEFAULT 'user',
 status ENUM('active','locked') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, last_login DATETIME NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO users(full_name,username,email,password,role,status)
VALUES('Quản trị viên','admin','admin@quanlychitieu.local','$2y$12$k20FuTsA3X4RqC6RkRZbf.uEqUe7TXvEddz7emq7mtlDJCOPjMnXq','admin','active');
CREATE TABLE wallets (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, name VARCHAR(100) NOT NULL,
 type ENUM('cash','bank','ewallet','saving') NOT NULL DEFAULT 'cash', balance DECIMAL(15,2) NOT NULL DEFAULT 0,
 color VARCHAR(20) NOT NULL DEFAULT '#4c9b7a', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, name VARCHAR(100) NOT NULL,
 type ENUM('income','expense') NOT NULL, color VARCHAR(20) DEFAULT '#4c9b7a', icon VARCHAR(40) DEFAULT 'circle',
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE transactions (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, wallet_id INT NOT NULL, category_id INT NOT NULL,
 type ENUM('income','expense') NOT NULL, amount DECIMAL(15,2) NOT NULL, transaction_date DATE NOT NULL,
 description VARCHAR(255) DEFAULT '', note TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_user_date(user_id,transaction_date), FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(wallet_id) REFERENCES wallets(id) ON DELETE CASCADE, FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE budgets (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, category_id INT NOT NULL, month CHAR(7) NOT NULL,
 limit_amount DECIMAL(15,2) NOT NULL, UNIQUE KEY uq_budget(user_id,category_id,month),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE goals (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, name VARCHAR(150) NOT NULL,
 target_amount DECIMAL(15,2) NOT NULL, saved_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
 due_date DATE NULL, color VARCHAR(20) DEFAULT '#6e9fb5', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
