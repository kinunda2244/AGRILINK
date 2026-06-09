CREATE DATABASE agrilink;
USE agrilink;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(100),
phone VARCHAR(20),
role VARCHAR(20),
password VARCHAR(255)
);

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
name VARCHAR(100),
quantity INT,
price DECIMAL(10,2),
location VARCHAR(100)
);

INSERT INTO products(user_id,name,quantity,price,location)
VALUES
(1,'Mahindi',500,900,'Morogoro'),
(1,'Maharage',300,2500,'Mbeya'),
(1,'Korosho',200,4500,'Mtwara'),
(1,'Karanga',150,2200,'Dodoma');
