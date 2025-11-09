CREATE DATABASE simple_quiz;
USE simple_quiz;
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 password VARCHAR(50)
);