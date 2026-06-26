-- ============================================================
--  GYM MANAGEMENT SYSTEM — Database Schema
--  Compatible with MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `fitzone_pro`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `fitzone_pro`;

-- ── Users (admin login) ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`   VARCHAR(80)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `full_name`  VARCHAR(120) NOT NULL,
  `role`       ENUM('admin','staff') DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- default password: Admin@123
INSERT INTO `users` (`username`,`password`,`full_name`,`role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin');

-- ── Plans ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `plans` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(80)    NOT NULL,
  `duration`    INT UNSIGNED   NOT NULL COMMENT 'months',
  `price`       DECIMAL(10,2)  NOT NULL,
  `description` TEXT,
  `is_active`   TINYINT(1)     DEFAULT 1,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `plans` (`name`,`duration`,`price`,`description`) VALUES
('Monthly Basic',  1,  1200.00, 'Access to gym floor + cardio'),
('Quarterly',      3,  3200.00, 'Best value — 3-month membership'),
('Half Yearly',    6,  5500.00, 'Includes one body-composition check'),
('Annual Elite',  12,  9999.00, 'Full access + 2 PT sessions/month'),
('Student Plan',   1,   799.00, 'Valid student ID required');

-- ── Trainers ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `trainers` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `trainer_code` VARCHAR(20)  NOT NULL UNIQUE,
  `full_name`    VARCHAR(120) NOT NULL,
  `phone`        VARCHAR(20),
  `email`        VARCHAR(120),
  `speciality`   VARCHAR(100),
  `joining_date` DATE,
  `salary`       DECIMAL(10,2),
  `is_active`    TINYINT(1) DEFAULT 1,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `trainers` (`trainer_code`,`full_name`,`phone`,`email`,`speciality`,`joining_date`,`salary`) VALUES
('TR001','Arjun Mehta',   '9876543210','arjun@gymfit.in', 'Weight Training & Powerlifting', '2022-01-15', 35000.00),
('TR002','Priya Sharma',  '9812345678','priya@gymfit.in', 'Zumba & Aerobics',              '2022-03-10', 28000.00),
('TR003','Ravi Kumar',    '9898989898','ravi@gymfit.in',  'Yoga & Flexibility',            '2023-06-01', 30000.00),
('TR004','Sneha Patel',   '9711223344','sneha@gymfit.in', 'CrossFit & HIIT',               '2023-08-20', 32000.00);

-- ── Members ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `members` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `member_id`     VARCHAR(20)  NOT NULL UNIQUE,
  `full_name`     VARCHAR(120) NOT NULL,
  `phone`         VARCHAR(20)  NOT NULL,
  `email`         VARCHAR(120),
  `gender`        ENUM('Male','Female','Other') DEFAULT 'Male',
  `dob`           DATE,
  `address`       TEXT,
  `photo`         VARCHAR(255) DEFAULT NULL,
  `plan_id`       INT UNSIGNED,
  `trainer_id`    INT UNSIGNED,
  `join_date`     DATE         NOT NULL,
  `expiry_date`   DATE         NOT NULL,
  `status`        ENUM('active','expired','suspended') DEFAULT 'active',
  `blood_group`   VARCHAR(5),
  `emergency_contact` VARCHAR(20),
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`plan_id`)    REFERENCES `plans`(`id`)    ON DELETE SET NULL,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO `members`
  (`member_id`,`full_name`,`phone`,`email`,`gender`,`dob`,`plan_id`,`trainer_id`,`join_date`,`expiry_date`,`status`,`blood_group`,`emergency_contact`)
VALUES
('GYM-2024-001','Rahul Verma',    '9000111222','rahul@example.com', 'Male',  '1995-04-12', 4, 1, CURDATE(), DATE_ADD(CURDATE(),INTERVAL 12 MONTH),'active','B+','9000111200'),
('GYM-2024-002','Ananya Singh',   '9000222333','ananya@example.com','Female','1998-07-23', 1, 2, CURDATE(), DATE_ADD(CURDATE(),INTERVAL  1 MONTH),'active','O+','9000222300'),
('GYM-2024-003','Kiran Joshi',    '9000333444','kiran@example.com', 'Male',  '1990-11-05', 2, 1, CURDATE(), DATE_ADD(CURDATE(),INTERVAL  3 MONTH),'active','A-','9000333400'),
('GYM-2024-004','Megha Reddy',    '9000444555','megha@example.com', 'Female','2000-02-14', 3, 4, CURDATE(), DATE_ADD(CURDATE(),INTERVAL  6 MONTH),'active','AB+','9000444500'),
('GYM-2024-005','Deepak Nair',    '9000555666','deepak@example.com','Male',  '1988-09-30', 1, 3, DATE_SUB(CURDATE(),INTERVAL 2 MONTH), DATE_SUB(CURDATE(),INTERVAL 1 MONTH),'expired','O-','9000555600');

-- ── Attendance ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `attendance` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `member_id`  INT UNSIGNED NOT NULL,
  `check_in`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `check_out`  DATETIME DEFAULT NULL,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Payments ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `payments` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `receipt_no`     VARCHAR(30)   NOT NULL UNIQUE,
  `member_id`      INT UNSIGNED  NOT NULL,
  `plan_id`        INT UNSIGNED,
  `amount`         DECIMAL(10,2) NOT NULL,
  `payment_date`   DATE          NOT NULL DEFAULT (CURDATE()),
  `payment_method` ENUM('Cash','UPI','Card','Net Banking') DEFAULT 'Cash',
  `notes`          TEXT,
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plan_id`)   REFERENCES `plans`(`id`)   ON DELETE SET NULL
) ENGINE=InnoDB;
