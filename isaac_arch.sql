-- isaac_arch.sql
CREATE DATABASE IF NOT EXISTS isaac_arch_school;
USE isaac_arch_school;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(100) NOT NULL
);

INSERT INTO admin(username,password) VALUES('admin','admin123');

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  reg_no VARCHAR(100),
  class VARCHAR(100),
  age INT
);

CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  content TEXT,
  date VARCHAR(50)
);