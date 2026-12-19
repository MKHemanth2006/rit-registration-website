-- XAMPP: import this file as it is.
-- InfinityFree: create the database in the control panel, select it, and run only CREATE TABLE.
-- If you already imported the older version, run:  DROP TABLE students;  first, then import again.
CREATE DATABASE IF NOT EXISTS rit_registration;
USE rit_registration;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(10) NOT NULL,
  dob DATE NOT NULL,
  gender VARCHAR(10) NOT NULL,
  department VARCHAR(80) NOT NULL,
  course VARCHAR(20) NOT NULL,
  academic_year VARCHAR(10) NOT NULL,
  qualification VARCHAR(30) NOT NULL,
  address VARCHAR(300) NOT NULL,
  photo VARCHAR(40) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
