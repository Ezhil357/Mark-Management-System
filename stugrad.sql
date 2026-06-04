-- Create database
CREATE DATABASE student_grading;

-- Use database
USE student_grading;

-- Table for users (teachers/admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert sample admin user (password: admin123)
INSERT INTO users(username, password) VALUES('admin', MD5('admin123'));

-- Table for students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL
);

-- Table for marks
CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(50) NOT NULL,
    assignment_marks INT,
    internal_marks INT,
    final_exam_marks INT,
    total_marks INT,
    grade VARCHAR(5),
    FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
);
