CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hoten VARCHAR(100) NOT NULL,
  tendangnhap VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  price INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(500),
  description TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_products_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  hoten VARCHAR(100) NULL,
  phone VARCHAR(20) NULL,
  address VARCHAR(255) NULL,
  total_price INT NOT NULL DEFAULT 0,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('new','paid','cancel') NOT NULL DEFAULT 'new',
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_orders_user_date ON orders(user_id, order_date);

CREATE TABLE order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(200) NOT NULL,
  price INT NOT NULL,
  quantity INT NOT NULL,
  CONSTRAINT fk_od_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_od_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_od_order ON order_details(order_id);
CREATE INDEX idx_od_product ON order_details(product_id);

INSERT INTO users (hoten, tendangnhap, password, role) VALUES
('Quản trị', 'admin', '123', 'admin'),
('Người dùng', 'kiem', '123', 'user');

INSERT INTO products (name, price, stock, image, description) VALUES
('Camera Wifi 2 mắt', 1489000, 10, 'https://i.imgur.com/Dn8rj1G.png', 'Camera WiFi 2 mắt quan sát'),
('Dây Cáp Baseus PD 20W', 80000, 50, 'https://i.imgur.com/0y3eE6k.png', 'Cáp sạc nhanh PD 20W'),
('Mũ Lưỡi Trai Trơn', 30000, 100, 'https://i.imgur.com/jx7k2bM.png', 'Mũ vải trơn'),
('iPhone 15 Pro Max 1TB', 17250000, 3, 'https://i.imgur.com/5o8xk2F.png', 'Hàng demo minh hoạ');
