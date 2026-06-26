<?php
// ── Database Configuration ──────────────────
define('DB_HOST', 'localhost:3307');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'gym_db');

// ── Connect ─────────────────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;background:#0d0f14;color:#f05252;text-align:center">
        <h2>⚠️ Database Connection Failed</h2>
        <p style="color:#9499b0;margin-top:10px">' . $conn->connect_error . '</p>
        <p style="color:#555b72;margin-top:8px;font-size:13px">Check your DB credentials in <code>config/db.php</code></p>
    </div>');
}
$conn->set_charset('utf8mb4');

// ── Session ──────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

// ── Auth helper ──────────────────────────────
function requireLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// ── Base URL ─────────────────────────────────
define('BASE_URL', '/gym/');

// ── Flash messages ───────────────────────────
function setFlash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
function showFlash() {
    $f = getFlash();
    if ($f) {
        $icon = $f['type'] === 'success' ? '✅' : ($f['type'] === 'error' ? '🚨' : 'ℹ️');
        echo "<div class='flash flash-{$f['type']}'>$icon {$f['msg']}</div>";
    }
}
?>
