<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Change Password';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = md5(trim($_POST['current_password']));
    $new      = trim($_POST['new_password']);
    $confirm  = trim($_POST['confirm_password']);
    $admin_id = $_SESSION['admin_id'];

    $stmt = $conn->prepare("SELECT id FROM admins WHERE id=? AND password=?");
    $stmt->bind_param("is", $admin_id, $current);
    $stmt->execute();

    if (!$stmt->get_result()->fetch_assoc()) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New password and confirm password do not match.';
    } else {
        $hashed = md5($new);

        $upd = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
        $upd->bind_param("si", $hashed, $admin_id);

        if ($upd->execute()) {
            setFlash('success', 'Password changed successfully!');
            header('Location: change_password.php');
            exit;
        } else {
            $error = 'Failed to update password.';
        }
    }
}

require_once '../includes/header.php';
?>

<?php showFlash(); ?>
<?php if ($error): ?>
  <div class="flash flash-error">🚨 <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="password-card">
  <div class="card form-card">
    <div class="card-header">
      <div class="card-title">🔐 Change Password</div>
    </div>
    <form method="POST" class="grid-form">

      <div class="form-group">
        <label class="form-label">Current Password <span class="req">*</span></label>
        <input type="password" name="current_password" class="form-input" placeholder="Enter current password" required/>
      </div>

      <div class="form-group">
        <label class="form-label">New Password <span class="req">*</span></label>
        <input type="password" name="new_password" id="newPassword" class="form-input" placeholder="Minimum 6 characters" required/>
        <div class="password-strength">
          <div class="strength-fill" id="strengthFill" style="width:0%"></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:4px">
          <span class="form-hint">Use letters, numbers & symbols for a strong password</span>
          <span class="text-xs" id="strengthMsg" style="font-weight:600"></span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Confirm New Password <span class="req">*</span></label>
        <input type="password" name="confirm_password" id="confirmPassword" class="form-input" placeholder="Re-enter new password" required/>
      </div>

      <div class="form-actions full-width">
        <button type="submit" class="btn btn-primary">🔐 Update Password</button>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-ghost">Cancel</a>
      </div>

    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>