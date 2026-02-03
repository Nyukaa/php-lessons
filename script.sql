CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL
);
INSERT INTO users (username, password, email)
VALUES ('john', 'pass123', 'john@test.com');

-- // Create connection in part 7
-- $connection = new mysqli('db', 'lionUser', 'lionPass', 'lionDB');