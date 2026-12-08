CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fname VARCHAR(100) NOT NULL,
  lname VARCHAR(100) NOT NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(100) NOT NULL,
  pin VARCHAR(20) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  type ENUM('user', 'admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_code VARCHAR(60) NOT NULL UNIQUE,
  product_name VARCHAR(100) NOT NULL,
  product_desc TEXT NOT NULL,
  qty INT NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Le produit est recopié dans la commande : le prix payé ne change pas si le catalogue change.
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_code VARCHAR(60) NOT NULL,
  product_name VARCHAR(100) NOT NULL,
  product_desc TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  units INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  email VARCHAR(190) NOT NULL,
  INDEX (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Produits de démonstration, fictifs.
INSERT INTO products (product_code, product_name, product_desc, qty, price) VALUES
  ('DEMO-1', 'Men''s running shoes', 'Demo product', 10, 2500.00),
  ('DEMO-2', 'Training T-shirt', 'Demo product', 20, 600.00),
  ('DEMO-3', 'Football', 'Demo product', 2, 900.00);
