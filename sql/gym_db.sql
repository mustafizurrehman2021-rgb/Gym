-- ============================================
--  FitZone Gym Management System
--  Database: gym_db
--  BCA Final Year Project
-- ============================================

CREATE DATABASE IF NOT EXISTS gym_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gym_db;

-- ── Plans ──────────────────────────────────
CREATE TABLE plans (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  duration    INT NOT NULL COMMENT 'in months',
  price       DECIMAL(10,2) NOT NULL,
  description TEXT,
  status      ENUM('active','inactive') DEFAULT 'active',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO plans (name, duration, price, description) VALUES
('Monthly',   1,  999.00, 'Full gym access for 1 month'),
('Quarterly', 3, 2499.00, 'Full gym access for 3 months'),
('Half-Yearly',6, 4499.00, 'Full gym access for 6 months'),
('Yearly',   12, 7999.00, 'Full gym access for 1 year + free trainer');

-- ── Trainers ───────────────────────────────
CREATE TABLE trainers (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) UNIQUE,
  phone        VARCHAR(15),
  specialization VARCHAR(100),
  salary       DECIMAL(10,2),
  join_date    DATE,
  status       ENUM('active','inactive') DEFAULT 'active',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO trainers (name, email, phone, specialization, salary, join_date) VALUES
('Rahul Sharma',  'rahul@fitzone.com', '9876543210', 'Weight Training',  35000, '2022-01-15'),
('Priya Patel',   'priya@fitzone.com', '9876543211', 'Yoga & Zumba',     30000, '2022-03-10'),
('Arjun Verma',   'arjun@fitzone.com', '9876543212', 'CrossFit & HIIT',  38000, '2021-11-05');

-- ── Members ────────────────────────────────
CREATE TABLE members (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  member_id    VARCHAR(20) UNIQUE NOT NULL,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100),
  phone        VARCHAR(15) NOT NULL,
  gender       ENUM('Male','Female','Other'),
  dob          DATE,
  address      TEXT,
  photo        VARCHAR(255) DEFAULT NULL,
  plan_id      INT,
  trainer_id   INT DEFAULT NULL,
  join_date    DATE NOT NULL,
  expiry_date  DATE NOT NULL,
  status       ENUM('active','expired','suspended') DEFAULT 'active',
  blood_group  VARCHAR(5),
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (plan_id)    REFERENCES plans(id)    ON DELETE SET NULL,
  FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE SET NULL
);

INSERT INTO members (member_id, name, email, phone, gender, dob, plan_id, trainer_id, join_date, expiry_date, status, blood_group) VALUES
('FZ001', 'Amit Kumar',    'amit@email.com',    '9811122233', 'Male',   '1995-04-12', 4, 1, '2024-01-01', '2025-01-01', 'active',  'O+'),
('FZ002', 'Sneha Rao',     'sneha@email.com',   '9811122234', 'Female', '1998-07-22', 2, 2, '2024-02-15', '2024-05-15', 'active',  'B+'),
('FZ003', 'Vikram Singh',  'vikram@email.com',  '9811122235', 'Male',   '1990-11-05', 1, 1, '2024-03-01', '2024-04-01', 'expired', 'A+'),
('FZ004', 'Meena Das',     'meena@email.com',   '9811122236', 'Female', '2000-02-18', 3, 3, '2024-01-20', '2024-07-20', 'active',  'AB+'),
('FZ005', 'Rohit Gupta',   'rohit@email.com',   '9811122237', 'Male',   '1993-09-30', 4, NULL,'2023-12-01','2024-12-01','active', 'B-');

-- ── Attendance ─────────────────────────────
CREATE TABLE attendance (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  member_id   INT NOT NULL,
  date        DATE NOT NULL,
  check_in    TIME,
  check_out   TIME,
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
  UNIQUE KEY unique_attendance (member_id, date)
);

INSERT INTO attendance (member_id, date, check_in, check_out) VALUES
(1, CURDATE(), '07:00:00', NULL),
(2, CURDATE(), '08:30:00', NULL),
(4, CURDATE(), '06:45:00', '08:00:00'),
(5, CURDATE(), '09:00:00', NULL),
(1, DATE_SUB(CURDATE(),INTERVAL 1 DAY), '07:10:00', '08:30:00'),
(2, DATE_SUB(CURDATE(),INTERVAL 1 DAY), '08:00:00', '09:30:00'),
(3, DATE_SUB(CURDATE(),INTERVAL 1 DAY), '10:00:00', '11:00:00');

-- ── Payments ───────────────────────────────
CREATE TABLE payments (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  member_id    INT NOT NULL,
  plan_id      INT,
  amount       DECIMAL(10,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_mode ENUM('Cash','UPI','Card','Bank Transfer') DEFAULT 'Cash',
  status       ENUM('paid','pending','failed') DEFAULT 'paid',
  note         VARCHAR(255),
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
  FOREIGN KEY (plan_id)   REFERENCES plans(id)   ON DELETE SET NULL
);

INSERT INTO payments (member_id, plan_id, amount, payment_date, payment_mode, status) VALUES
(1, 4, 7999.00, '2024-01-01', 'UPI',  'paid'),
(2, 2, 2499.00, '2024-02-15', 'Cash', 'paid'),
(3, 1,  999.00, '2024-03-01', 'Card', 'paid'),
(4, 3, 4499.00, '2024-01-20', 'UPI',  'paid'),
(5, 4, 7999.00, '2023-12-01', 'Cash', 'paid');

-- ── Admin ──────────────────────────────────
CREATE TABLE admins (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50) UNIQUE NOT NULL,
  password   VARCHAR(255) NOT NULL,
  name       VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- password: admin123 (MD5 hashed — use password_hash() in production)
INSERT INTO admins (username, password, name) VALUES
('admin', MD5('admin123'), 'Gym Administrator');
