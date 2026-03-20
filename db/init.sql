CREATE DATABASE IF NOT EXISTS studentdb;
USE studentdb;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    subject1 VARCHAR(50) NOT NULL,
    marks1 INT NOT NULL,
    subject2 VARCHAR(50) NOT NULL,
    marks2 INT NOT NULL,
    subject3 VARCHAR(50) NOT NULL,
    marks3 INT NOT NULL,
    total INT NOT NULL,
    average DECIMAL(5,2) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (student_name, roll_no, subject1, marks1, subject2, marks2, subject3, marks3, total, average, grade)
VALUES
('Sneha Mane', '101', 'Math', 85, 'Science', 90, 'English', 88, 263, 87.67, 'A'),
('Rohit Sharma', '102', 'Math', 70, 'Science', 75, 'English', 80, 225, 75.00, 'B'),
('Priya Deshmukh', '103', 'Math', 92, 'Science', 95, 'English', 91, 278, 92.67, 'A+');
