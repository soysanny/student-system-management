CREATE DATABASE IF NOT EXISTS studentdb;
USE studentdb;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender VARCHAR(10),
    major VARCHAR(100)
);

INSERT INTO students (name, gender, major) VALUES
    ('Sanny Lee', 'Female', 'Computer Science'),
    ('John Doe', 'Male', 'Business Administration');
