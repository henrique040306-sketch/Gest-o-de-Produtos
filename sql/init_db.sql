CREATE DATABASE IF NOT EXISTS mini_gestao_produtos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_gestao_produtos;

DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  salt VARCHAR(64) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE suppliers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  document VARCHAR(50),
  phone VARCHAR(30),
  email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT UNSIGNED,
  name VARCHAR(200) NOT NULL,
  sku VARCHAR(50),
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE carts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cart_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cart_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  UNIQUE KEY unique_cart_product (cart_id, product_id)
) ENGINE=InnoDB;

/* Seeds */
INSERT INTO suppliers (name, document, phone, email) VALUES
('Fornecedor A','12345678000100','(11) 99999-0001','fornA@example.com'),
('Fornecedor B','98765432000100','(11) 99999-0002','fornB@example.com');

INSERT INTO products (supplier_id, name, sku, description, price) VALUES
(1, 'Teclado Mecânico', 'TK-001', 'Teclado mecânico ABNT2', 299.90),
(1, 'Mouse Óptico', 'MS-002', 'Mouse USB', 89.50),
(2, 'Monitor 24 pol', 'MN-003', 'Monitor 24" FullHD', 899.00),
(2, 'Cabo HDMI', 'CB-004', 'Cabo HDMI 2m', 29.90);

/* Seed users (senha com SHA-256 + salt) */
INSERT INTO users (name, email, password, salt) VALUES
('Rodrigo Valim Junior', 'rodrigo@example.com', 'cdb66abca39130068b52ab024f37088fd74feb1dc573c20bcf47cfd70ee0cf36', '8e53b91f981086f5dfc3e154d1d02fb4'),
('Henrique Nunes Peixoto', 'henrique@example.com', 'e20fff6ff6e29bfacd0a9db2546ab89132917a90872f1c829e33b8baf6caee82', '5b895197dbdea1d9689a9f3e2cea2518');
