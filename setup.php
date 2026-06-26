<?php
// ============================================================
//  FitZone GMS — Auto Database Setup
//  Run this ONCE: http://localhost/gym/setup.php
//  It will create all tables and sample data automatically.
// ============================================================

// ── DB Connection (no database selected yet) ──────────────
$host = 'localhost';
$user = 'root';
$pass = '';       // Change if your MySQL has a password
$db   = 'gym_db';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die(renderPage('Connection Failed',
        '❌ Cannot connect to MySQL.<br>Make sure XAMPP → MySQL is <strong>running</strong>.<br><br>Error: ' . $conn->connect_error, 'error'));
}

// ── Create database ───────────────────────────────────────
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($db);

// ── SQL Statements ────────────────────────────────────────
$statements = [

  // plans
  "CREATE TABLE IF NOT EXISTS `plans` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `duration`    INT NOT NULL COMMENT 'in months',
    `price`       DECIMAL(10,2) NOT NULL,
    `description` TEXT,
    `status`      ENUM('active','inactive') DEFAULT 'active',
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB",

  // trainers
  "CREATE TABLE IF NOT EXISTS `trainers` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `name`           VARCHAR(100) NOT NULL,
    `email`          VARCHAR(100),
    `phone`          VARCHAR(15),
    `specialization` VARCHAR(100),
    `salary`         DECIMAL(10,2),
    `join_date`      DATE,
    `status`         ENUM('active','inactive') DEFAULT 'active',
    `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB",

  // members
  "CREATE TABLE IF NOT EXISTS `members` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `member_id`   VARCHAR(20) UNIQUE NOT NULL,
    `name`        VARCHAR(100) NOT NULL,
    `email`       VARCHAR(100),
    `phone`       VARCHAR(15) NOT NULL,
    `gender`      ENUM('Male','Female','Other'),
    `dob`         DATE,
    `address`     TEXT,
    `photo`       VARCHAR(255) DEFAULT NULL,
    `plan_id`     INT,
    `trainer_id`  INT DEFAULT NULL,
    `join_date`   DATE NOT NULL,
    `expiry_date` DATE NOT NULL,
    `status`      ENUM('active','expired','suspended') DEFAULT 'active',
    `blood_group` VARCHAR(5),
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`plan_id`)    REFERENCES `plans`(`id`)    ON DELETE SET NULL,
    FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL
  ) ENGINE=InnoDB",

  // attendance
  "CREATE TABLE IF NOT EXISTS `attendance` (
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `date`      DATE NOT NULL,
    `check_in`  TIME,
    `check_out` TIME,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_attendance` (`member_id`,`date`)
  ) ENGINE=InnoDB",

  // payments
  "CREATE TABLE IF NOT EXISTS `payments` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `member_id`    INT NOT NULL,
    `plan_id`      INT,
    `amount`       DECIMAL(10,2) NOT NULL,
    `payment_date` DATE NOT NULL,
    `payment_mode` ENUM('Cash','UPI','Card','Bank Transfer') DEFAULT 'Cash',
    `status`       ENUM('paid','pending','failed') DEFAULT 'paid',
    `note`         VARCHAR(255),
    `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`plan_id`)   REFERENCES `plans`(`id`)   ON DELETE SET NULL
  ) ENGINE=InnoDB",

  // admins
  "CREATE TABLE IF NOT EXISTS `admins` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(50) UNIQUE NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `name`       VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB",

];

// ── Run table creation ────────────────────────────────────
$errors = [];
foreach ($statements as $sql) {
    if (!$conn->query($sql)) {
        $errors[] = $conn->error;
    }
}

// ── Insert sample data (only if tables are empty) ─────────
$inserts = [];

// Plans
if ($conn->query("SELECT COUNT(*) FROM plans")->fetch_row()[0] == 0) {
    $inserts[] = "INSERT INTO `plans` (name,duration,price,description) VALUES
      ('Monthly',    1,   999.00, 'Full gym access for 1 month'),
      ('Quarterly',  3,  2499.00, 'Full gym access for 3 months'),
      ('Half-Yearly',6,  4499.00, 'Full gym access for 6 months'),
      ('Yearly',    12,  7999.00, 'Full gym access for 1 year + free trainer')";
}

// Trainers
if ($conn->query("SELECT COUNT(*) FROM trainers")->fetch_row()[0] == 0) {
    $inserts[] = "INSERT INTO `trainers` (name,email,phone,specialization,salary,join_date) VALUES
      ('Rahul Sharma','rahul@fitzone.com','9876543210','Weight Training',35000,'2022-01-15'),
      ('Priya Patel', 'priya@fitzone.com','9876543211','Yoga & Zumba',   30000,'2022-03-10'),
      ('Arjun Verma', 'arjun@fitzone.com','9876543212','CrossFit & HIIT',38000,'2021-11-05')";
}

// Members
if ($conn->query("SELECT COUNT(*) FROM members")->fetch_row()[0] == 0) {
    $today   = date('Y-m-d');
    $expire1 = date('Y-m-d', strtotime('+12 months'));
    $expire2 = date('Y-m-d', strtotime('+3 months'));
    $expire3 = date('Y-m-d', strtotime('-1 month'));
    $expire4 = date('Y-m-d', strtotime('+6 months'));
    $expire5 = date('Y-m-d', strtotime('+8 months'));
    $inserts[] = "INSERT INTO `members`
      (member_id,name,email,phone,gender,dob,plan_id,trainer_id,join_date,expiry_date,status,blood_group)
      VALUES
      ('FZ001','Amit Kumar',  'amit@email.com',  '9811122233','Male',  '1995-04-12',4,1,'$today','$expire1','active', 'O+'),
      ('FZ002','Sneha Rao',   'sneha@email.com',  '9811122234','Female','1998-07-22',2,2,'$today','$expire2','active', 'B+'),
      ('FZ003','Vikram Singh','vikram@email.com','9811122235','Male',  '1990-11-05',1,1,'$today','$expire3','expired','A+'),
      ('FZ004','Meena Das',   'meena@email.com',  '9811122236','Female','2000-02-18',3,3,'$today','$expire4','active', 'AB+'),
      ('FZ005','Rohit Gupta', 'rohit@email.com',  '9811122237','Male',  '1993-09-30',4,NULL,'$today','$expire5','active','B-')";
}

// Attendance (today)
if ($conn->query("SELECT COUNT(*) FROM attendance")->fetch_row()[0] == 0) {
    $t = date('Y-m-d');
    $inserts[] = "INSERT IGNORE INTO `attendance` (member_id,date,check_in,check_out) VALUES
      (1,'$t','07:00:00',NULL),
      (2,'$t','08:30:00',NULL),
      (4,'$t','06:45:00','08:00:00'),
      (5,'$t','09:00:00',NULL)";
}

// Payments
if ($conn->query("SELECT COUNT(*) FROM payments")->fetch_row()[0] == 0) {
    $t = date('Y-m-d');
    $inserts[] = "INSERT INTO `payments` (member_id,plan_id,amount,payment_date,payment_mode,status) VALUES
      (1,4,7999.00,'$t','UPI', 'paid'),
      (2,2,2499.00,'$t','Cash','paid'),
      (3,1, 999.00,'$t','Card','paid'),
      (4,3,4499.00,'$t','UPI', 'paid'),
      (5,4,7999.00,'$t','Cash','paid')";
}

// Admin  (password: admin123)
if ($conn->query("SELECT COUNT(*) FROM admins")->fetch_row()[0] == 0) {
    $pass_hash = md5('admin123');
    $inserts[] = "INSERT INTO `admins` (username,password,name)
      VALUES ('admin','$pass_hash','Gym Administrator')";
}

foreach ($inserts as $sql) {
    if (!$conn->query($sql)) {
        $errors[] = $conn->error;
    }
}

// ── Result ────────────────────────────────────────────────
if (empty($errors)) {
    $body = '
      <div style="font-size:60px;margin-bottom:16px">✅</div>
      <h2 style="color:#22c55e;margin-bottom:12px">Database Setup Complete!</h2>
      <p style="color:#9499b0;margin-bottom:24px">All tables created and sample data inserted successfully.</p>
      <table style="width:100%;border-collapse:collapse;margin-bottom:28px;font-size:13px">
        <tr style="background:#1e2235"><th style="padding:10px 14px;text-align:left;border:1px solid rgba(255,255,255,0.07)">Table</th><th style="padding:10px 14px;border:1px solid rgba(255,255,255,0.07)">Status</th></tr>
        ' . implode('', array_map(fn($t) =>
          "<tr><td style='padding:9px 14px;border:1px solid rgba(255,255,255,0.07);color:#e9eaf2'>$t</td>
               <td style='padding:9px 14px;border:1px solid rgba(255,255,255,0.07);text-align:center;color:#22c55e;font-weight:600'>✓ Ready</td></tr>",
          ['admins','plans','trainers','members','attendance','payments']
        )) . '
      </table>
      <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);border-radius:10px;padding:16px;margin-bottom:24px">
        <div style="font-weight:700;color:#22c55e;margin-bottom:8px">🔑 Login Credentials</div>
        <div style="color:#9499b0;font-size:13px">Username: <strong style="color:#e9eaf2">admin</strong> &nbsp;|&nbsp; Password: <strong style="color:#e9eaf2">admin123</strong></div>
      </div>
      <a href="/gym/login.php" style="display:inline-block;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;padding:12px 28px;border-radius:10px;font-weight:700;text-decoration:none;font-size:14px">
        🚀 Go to Login Page
      </a>
      <p style="margin-top:18px;font-size:12px;color:#525876">
        ⚠️ Delete or rename <code>setup.php</code> after setup for security.
      </p>';
    echo renderPage('Setup Complete', $body, 'success');
} else {
    $errList = implode('<br>', array_map('htmlspecialchars', $errors));
    echo renderPage('Setup Failed',
        '❌ Some errors occurred:<br><br><code style="color:#f59e0b">' . $errList . '</code>', 'error');
}

// ── HTML renderer ─────────────────────────────────────────
function renderPage($title, $body, $type = 'success') {
    $accent = $type === 'success' ? '#22c55e' : '#f05252';
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>FitZone GMS — Setup</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Inter',sans-serif;background:#0c0e14;color:#e9eaf2;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
    .box{background:#1e2235;border:1px solid rgba(255,255,255,0.08);border-radius:18px;padding:40px;max-width:560px;width:100%;text-align:center;box-shadow:0 8px 40px rgba(0,0,0,0.6)}
    .logo{font-size:36px;margin-bottom:6px}
    .brand{font-size:20px;font-weight:800;margin-bottom:4px}
    .sub{font-size:12px;color:#525876;margin-bottom:30px}
    code{background:rgba(255,255,255,0.07);padding:2px 7px;border-radius:5px;font-family:monospace}
  </style>
</head>
<body>
<div class="box">
  <div class="logo">💪</div>
  <div class="brand">FitZone GMS</div>
  <div class="sub">Database Setup Wizard</div>
  $body
</div>
</body>
</html>
HTML;
}
?>
