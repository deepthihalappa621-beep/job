-- Database: `student_registration_db`
CREATE DATABASE IF NOT EXISTS `student_registration_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `student_registration_db`;

-- Table structure for table `students`
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `usn` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `dob` DATE NOT NULL,
  `gender` VARCHAR(30) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `semester` VARCHAR(20) NOT NULL,
  `cgpa` DECIMAL(4,2) NOT NULL,
  `graduation_year` YEAR NOT NULL,
  `job_type` VARCHAR(50) NOT NULL,
  `skills` VARCHAR(255) NOT NULL,
  `portfolio_url` VARCHAR(255) NULL DEFAULT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_usn` (`usn`),
  KEY `idx_full_name` (`full_name`),
  KEY `idx_department` (`department`),
  KEY `idx_semester` (`semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for Contact Us inquiries
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `sender_name` VARCHAR(100) NOT NULL,
  `sender_email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `submitted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;