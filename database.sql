CREATE DATABASE admission_system;

USE admission_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    course VARCHAR(50),
    document VARCHAR(255),
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    role ENUM('student','admin') DEFAULT 'student'
);

-- Default admin account
INSERT INTO users (fullname, email, password, role, status) 
VALUES ('Admin', 'admin@abc.com', MD5('admin123'), 'admin', 'Approved');
