CREATE DATABASE timetable_db;

USE timetable_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('student', 'teacher')
);

CREATE TABLE timetables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    subject VARCHAR(100),
    day VARCHAR(20),
    start_time TIME,
    end_time TIME,
    class VARCHAR(50),
    type ENUM('class', 'exam'),
    FOREIGN KEY (teacher_id) REFERENCES users(id)
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    message TEXT,
    posted_by INT,
    FOREIGN KEY (posted_by) REFERENCES users(id)
);