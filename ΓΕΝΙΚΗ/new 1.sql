CREATE DATABASE IF NOT EXISTS homepage;

USE homepage;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gender VARCHAR(10),
    firstName VARCHAR(50),
    lastName VARCHAR(50),
    dob DATE,
    category VARCHAR(50),
    size VARCHAR(5),
    color VARCHAR(20),
    quantity INT,
    address VARCHAR(255),
    city VARCHAR(100),
    zipCode VARCHAR(10),
    phone VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    terms BOOLEAN
);
