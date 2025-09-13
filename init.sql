CREATE DATABASE IF NOT EXISTS ctf;
USE ctf;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password) VALUES
('hank', 'm1n3r41s'),
('admin', '9f3IC3uj9^zZ'),
('jesse', 'M4GN375'),
('walter', 'b4byb3');
