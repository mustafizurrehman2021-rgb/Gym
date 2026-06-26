<?php
$current = basename($_SERVER['PHP_SELF'], '.php');

// Determine active nav item from subfolder pages too
$page_file = basename($_SERVER['PHP_SELF'], '.php');
$is_member_page = in_array($page_file, ['members','add_member','edit_member','view_member','id_card']);
$is_pay_page    = in_array($page_file, ['payments','print_receipt']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($pageTitle ?? 'FitZone GMS') ?> — FitZone Gym</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet"/>
</head>
<body>

<!-- Mobile sidebar overlay -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:90;backdrop-filter:blur(2px)"></div>

<div class="layout">

  <!-- ════ SIDEBAR ════════════════════════════ -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon-wrap">💪</div>
      <div>
        <div class="logo-name">FitZone</div>
        <div class="logo-sub">GMS v1.0</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Main</div>

      <a href="<?= BASE_URL ?>index.php"
         class="nav-item <?= $current==='index'?'active':'' ?>">
        <span class="nav-icon">🏠</span> Dashboard
      </a>

      <a href="<?= BASE_URL ?>pages/members.php"
         class="nav-item <?= $is_member_page?'active':'' ?>">
        <span class="nav-icon">👥</span> Members
      </a>

      <a href="<?= BASE_URL ?>pages/attendance.php"
         class="nav-item <?= $current==='attendance'?'active':'' ?>">
        <span class="nav-icon">📅</span> Attendance
      </a>

      <a href="<?= BASE_URL ?>pages/payments.php"
         class="nav-item <?= $is_pay_page?'active':'' ?>">
        <span class="nav-icon">💰</span> Payments
      </a>

      <div class="nav-section-label">Management</div>

      <a href="<?= BASE_URL ?>pages/plans.php"
         class="nav-item <?= $current==='plans'?'active':'' ?>">
        <span class="nav-icon">📋</span> Plans
      </a>

      <a href="<?= BASE_URL ?>pages/trainers.php"
         class="nav-item <?= $current==='trainers'?'active':'' ?>">
        <span class="nav-icon">🏋️</span> Trainers
      </a>

      <a href="<?= BASE_URL ?>pages/reports.php"
         class="nav-item <?= $current==='reports'?'active':'' ?>">
        <span class="nav-icon">📊</span> Reports
      </a>

      <div class="nav-section-label">Account</div>

      <a href="<?= BASE_URL ?>pages/change_password.php"
         class="nav-item <?= $current==='change_password'?'active':'' ?>">
        <span class="nav-icon">🔐</span> Change Password
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="admin-info">
        <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
        <div>
          <div class="admin-name"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
          <div class="admin-role">Administrator</div>
        </div>
      </div>
      <a href="<?= BASE_URL ?>logout.php" class="btn-logout">
        🚪 Logout
      </a>
    </div>
  </aside>

  <!-- ════ MAIN CONTENT ════════════════════════ -->
  <main class="main-content">
    <div class="topbar">
      <div class="topbar-left">
        <!-- Mobile hamburger -->
        <button id="sidebarToggle" class="btn btn-ghost btn-icon" style="display:none" aria-label="Menu">
          ☰
        </button>
        <div class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></div>
      </div>
      <div class="topbar-right">
        <span class="topbar-date"><?= date('D, d M Y') ?></span>
        <span class="topbar-badge">● Online</span>
      </div>
    </div>

    <div class="page-body">
