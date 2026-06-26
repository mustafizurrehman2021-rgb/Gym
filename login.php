<?php
require_once 'config/db.php';
if (isset($_SESSION['admin_id'])) { header('Location: ' . BASE_URL . 'index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = md5(trim($_POST['password'] ?? ''));
    $stmt = $conn->prepare("SELECT id, name FROM admins WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $_SESSION['admin_id']   = $row['id'];
        $_SESSION['admin_name'] = $row['name'];
        header('Location: ' . BASE_URL . 'index.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — FitZone Gym</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
</head>
<body class="login-body">
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
    <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Logo" class="custom-logo">
    <div class="login-brand">FitZone GMS</div>
    <div class="login-tagline">Gym Management System</div>
</div>
   
    <?php if ($error): ?>
      <div class="flash flash-error">🚨 <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="login-form">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-input" placeholder="Enter username" required autofocus value="admin"/>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="Enter password" required value="admin123"/>
      </div>
      <button type="submit" class="btn btn-primary btn-full">Login to Dashboard →</button>
    </form>
    <p style="text-align:center;font-size:12px;color:var(--text-muted);margin-top:16px">Default: admin / admin123</p>
  </div>
</div>
</body>
</html>
