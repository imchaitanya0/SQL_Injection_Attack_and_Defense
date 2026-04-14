CREATE DATABASE IF NOT EXISTS lab5_secure;
USE lab5_secure;

CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50),
    password VARCHAR(64) -- Needs to be 64 characters to store SHA-256 hashes
);

-- Clear the table if it already exists to avoid duplicates
TRUNCATE TABLE users;

-- The passwords below use MySQL's built-in SHA2() function to securely hash 'pass1' and 'admin123'
INSERT INTO users VALUES ('user1', SHA2('pass1', 256));
INSERT INTO users VALUES ('admin', SHA2('admin123', 256));
