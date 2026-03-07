DROP DATABASE IF EXISTS nexawork;
CREATE DATABASE nexawork;
USE nexawork;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
email VARCHAR(100),
password VARCHAR(100)
);

INSERT INTO users (email,password)
VALUES
('admin@nexawork.com','12345'),
('user@nexawork.com','12345');

CREATE TABLE rooms (
id INT AUTO_INCREMENT PRIMARY KEY,
room_name VARCHAR(100),
capacity INT
);

INSERT INTO rooms (room_name,capacity) VALUES
('Virtual Office',10),
('Co Working L1',15),
('Co Working L2',10),
('Meeting Room L1',15),
('Meeting Room L2',10);

CREATE TABLE bookings (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
room_id INT NOT NULL,
start_time DATETIME NOT NULL,
end_time DATETIME NOT NULL,
total_price INT NOT NULL
);


