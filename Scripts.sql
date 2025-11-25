-- Ensure consistent SQL mode
SET sql_mode = '';

--Category
CREATE TABLE category (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Supplier
CREATE TABLE supplier (
  supplier_ID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  address VARCHAR(255),
  phone VARCHAR(50),
  email VARCHAR(200),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_supplier_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User
CREATE TABLE user (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(120) NOT NULL UNIQUE,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_staff TINYINT(1) DEFAULT 0,
  is_superuser TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Book
CREATE TABLE book (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  author VARCHAR(200),
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  title VARCHAR(255) NOT NULL,
  category_ID INT,
  supplier_ID INT,
  cover_image VARCHAR(255),
  stock INT NOT NULL DEFAULT 0,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_ID) REFERENCES category(ID) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (supplier_ID) REFERENCES supplier(supplier_ID) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_book_title (title),
  INDEX idx_book_category (category_ID),
  INDEX idx_book_supplier (supplier_ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Review
CREATE TABLE review (
  review_ID INT AUTO_INCREMENT PRIMARY KEY,
  user_ID INT NOT NULL,
  book_ID INT NOT NULL,
  comment TEXT,
  rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_ID) REFERENCES user(ID) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (book_ID) REFERENCES book(ID) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_review_book (book_ID),
  INDEX idx_review_user (user_ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order
CREATE TABLE `order` (
  order_ID INT AUTO_INCREMENT PRIMARY KEY,
  user_ID INT NULL,
  total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status VARCHAR(50) NOT NULL DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_ID) REFERENCES user(ID) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_order_user (user_ID),
  INDEX idx_order_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- OrderItem
CREATE TABLE orderitem (
  orderitem_ID INT AUTO_INCREMENT PRIMARY KEY,
  order_ID INT NOT NULL,
  book_ID INT NULL,
  quantity INT NOT NULL DEFAULT 1,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (order_ID) REFERENCES `order`(order_ID) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (book_ID) REFERENCES book(ID) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_orderitem_order (order_ID),
  INDEX idx_orderitem_book (book_ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CartItem
CREATE TABLE cartitem (
  cartitem_ID INT AUTO_INCREMENT PRIMARY KEY,
  user_ID INT NOT NULL,
  book_ID INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_ID) REFERENCES user(ID) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (book_ID) REFERENCES book(ID) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY uniq_cart_user_book (user_ID, book_ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Basic seed data
INSERT INTO category (name, description) VALUES
('Fiction', 'Narrative literary works'),
('Technology', 'Programming and IT'),
('Business', 'Entrepreneurship and management');

INSERT INTO supplier (name, address, phone, email) VALUES
('Prime Books Ltd', 'Nairobi CBD', '+254700000001', 'prime@example.com'),
('Global Distributors', 'Westlands', '+254700000002', 'global@example.com');

-- Create a test user (password: Danish@123)
-- Generate a hash in PHP with password_hash('Danish@123', PASSWORD_DEFAULT) and paste it below.
-- For now, placeholder:
-- UPDATE user SET password = '<PASTE_HASH_HERE>' WHERE ID = 1;

INSERT INTO user (username, email, password, is_staff, is_superuser)
VALUES ('danish', 'omondidanish77@gmail.com', '$2y$10$abcdefghijklmnopqrstuv1234567890fakehash', 1, 0);

INSERT INTO book (author, price, title, category_ID, supplier_ID, cover_image, stock, description)
VALUES
('George Orwell', 1200.00, '1984', 1, 1, NULL, 10, 'Dystopian classic'),
('Robert C. Martin', 3800.00, 'Clean Code', 2, 2, NULL, 7, 'Best practices in coding'),
('Eric Ries', 2500.00, 'The Lean Startup', 3, 1, NULL, 5, 'Build-measure-learn methodology');




-- Query Scripts


--List all registered users with their roles
SELECT 
    ID, 
    username, 
    email, 
    CASE 
        WHEN is_superuser = 1 THEN 'Superuser'
        WHEN is_staff = 1 THEN 'Staff'
        ELSE 'User'
    END AS role
FROM user
ORDER BY role, username;

--Book catalog with category and supplier
SELECT 
    b.ID, 
    b.title, 
    b.author, 
    b.price, 
    c.name AS category, 
    s.name AS supplier
FROM book b
LEFT JOIN category c ON b.category_ID = c.ID
LEFT JOIN supplier s ON b.supplier_ID = s.supplier_id
ORDER BY c.name, b.title;

--order summery per user
SELECT 
    u.username, 
    COUNT(o.ID) AS total_orders, 
    SUM(o.total) AS total_spent
FROM orders o
JOIN user u ON o.user_id = u.ID
GROUP BY u.username
ORDER BY total_spent DESC;


--Top 5 expensive books
SELECT 
    title, 
    author, 
    price
FROM book
ORDER BY price DESC
LIMIT 5;

--Fetch all result
$users = fetch_all("SELECT ID, username, email,
    CASE WHEN is_superuser=1 THEN 'Superuser'
         WHEN is_staff=1 THEN 'Staff'
         ELSE 'User' END AS role
    FROM user ORDER BY role, username");

foreach ($users as $u) {
    echo "<tr><td>{$u['ID']}</td><td>{$u['username']}</td><td>{$u['email']}</td><td>{$u['role']}</td></tr>";
}
