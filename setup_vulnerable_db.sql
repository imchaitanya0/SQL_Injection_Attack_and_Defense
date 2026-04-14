CREATE DATABASE IF NOT EXISTS lab5;
USE lab5;

CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50),
    password VARCHAR(50)
);

-- Clear the table if it already exists to avoid duplicates
TRUNCATE TABLE users;

INSERT INTO users VALUES ('user1', 'pass1');
INSERT INTO users VALUES ('admin', 'admin123');
