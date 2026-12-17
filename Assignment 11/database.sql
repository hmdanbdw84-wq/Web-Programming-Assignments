CREATE DATABASE IF NOT EXISTS student_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    major VARCHAR(120) NOT NULL,
    gpa DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (full_name, email, major, gpa) VALUES
('Abdelrahman Ismail Hamdan', 'hmdanbdw192004@gmail.com', 'Smart Systems & Computer Engineering', 3.75),
('Tariq Mahmoud Salem', 'tariq.salem@example.com', 'Computer Science', 3.40),
('Noor Hani Mansour', 'noor.mansour@example.com', 'Information Technology', 3.60),
('Yousef Khaled Nassar', 'yousef.nassar@example.com', 'Smart Systems & Computer Engineering', 3.20),
('Lina Rami Odeh', 'lina.odeh@example.com', 'Software Engineering', 3.85),
('Omar Samir Khalil', 'omar.khalil@example.com', 'Computer Networks', 3.10),
('Dina Adel Hijazi', 'dina.hijazi@example.com', 'Computer Science', 3.55),
('Hassan Majed Abu Al-Rob', 'hassan.rob@example.com', 'Smart Systems & Computer Engineering', 3.30),
('Rana Walid Shaban', 'rana.shaban@example.com', 'Information Technology', 3.70),
('Karim Ziad Al-Agha', 'karim.agha@example.com', 'Software Engineering', 3.05),
('Salma Fadi Barakat', 'salma.barakat@example.com', 'Computer Science', 3.90),
('Bilal Tamer Qassem', 'bilal.qassem@example.com', 'Computer Networks', 3.25);