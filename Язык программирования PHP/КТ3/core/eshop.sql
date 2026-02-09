CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    pubyear YEAR NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    customer VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ordered_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES catalog(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DELIMITER //
CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255),
    IN p_author VARCHAR(255),
    IN p_price DECIMAL(10,2),
    IN p_pubyear YEAR
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear FROM catalog ORDER BY id;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spGetItemsForBasket(IN p_ids TEXT)
BEGIN
    SET @sql = CONCAT('SELECT id, title, author, price, pubyear FROM catalog WHERE id IN (', p_ids, ')');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(50),
    IN p_customer VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_phone VARCHAR(50),
    IN p_address TEXT
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address);
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(50),
    IN p_item_id INT,
    IN p_quantity INT
)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created 
    FROM orders 
    ORDER BY created DESC;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(50))
BEGIN
    SELECT oi.id, c.title, c.author, c.pubyear, c.price, oi.quantity
    FROM ordered_items oi
    JOIN catalog c ON oi.item_id = c.id
    WHERE oi.order_id = p_order_id;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE spSaveAdmin(
    IN p_login VARCHAR(50),
    IN p_password VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    INSERT INTO admins (login, password, email)
    VALUES (p_login, p_password, p_email);
END //
DELIMITER ;
DELIMITER //
CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(50))
BEGIN
    SELECT id, login, password, email, created 
    FROM admins 
    WHERE login = p_login;
END //
DELIMITER ;

-- логин, пароль: admin
INSERT INTO admins (login, password, email) 
VALUES ('admin', '$210210', 'admin@eshop.ru');

INSERT INTO catalog (title, author, price, pubyear) VALUES
('Обломов', 'Иван Гончаров', 470.00, 2021),
('Казус Кукоцкого', 'Людмила Улицкая', 750.00, 2020),
('Жизнь насекомых', 'Виктор Пелевин', 600.00, 2019),
('Евгений Онегин', 'Александр Пушкин', 480.00, 2015);