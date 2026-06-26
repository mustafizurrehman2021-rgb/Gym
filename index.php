<?php
require_once 'config/db.php';
requireLogin();
$pageTitle = 'Dashboard';

// Stats
$total_members  = $conn->query("SELECT COUNT(*) FROM members")->fetch_row()[0];
$active_members = $conn->query("SELECT COUNT(*) FROM members WHERE status='active'")->fetch_row()[0];
$expired        = $conn->query("SELECT COUNT(*) FROM members WHERE status='expired'")->fetch_row()[0];
$today_attend   = $conn->query("SELECT COUNT(*) FROM attendance WHERE date=CURDATE()")->fetch_row()[0];
$total_trainers = $conn->query("SELECT COUNT(*) FROM trainers WHERE status='active'")->fetch_row()[0];
$month_revenue  = $conn->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE MONTH(payment_date)=MONTH(NOW()) AND YEAR(payment_date)=YEAR(NOW()) AND status='paid'")->fetch_row()[0];
$total_revenue  = $conn->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetch_row()[0];
$expiring_soon  = $conn->query("SELECT COUNT(*) FROM members WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status='active'")->fetch_row()[0];

// Recent members
$recent = $conn->query("SELECT m.*, p.name as plan_name FROM members m LEFT JOIN plans p ON m.plan_id=p.id ORDER BY m.created_at DESC LIMIT 5");

// Today's attendance
$attend_today = $conn->query("SELECT a.*, m.name, m.member_id FROM attendance a JOIN members m ON a.member_id=m.id WHERE a.date=CURDATE() ORDER BY a.check_in DESC");

// Monthly revenue chart data (last 6 months)
$chart_data = [];
for ($i = 5; $i >= 0; $i--) {
    $row = $conn->query("SELECT DATE_FORMAT(DATE_SUB(NOW(), INTERVAL $i MONTH),'%b') as month, COALESCE(SUM(amount),0) as total FROM payments WHERE MONTH(payment_date)=MONTH(DATE_SUB(NOW(), INTERVAL $i MONTH)) AND YEAR(payment_date)=YEAR(DATE_SUB(NOW(), INTERVAL $i MONTH)) AND status='paid'")->fetch_assoc();
    $chart_data[] = $row;
}

require_once 'includes/header.php';
?>

<?php showFlash(); ?>

<!-- Stats Cards -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(99,102,241,0.15);color:#6366f1">👥</div>
    <div class="stat-body">
      <div class="stat-num"><?= $total_members ?></div>
      <div class="stat-lbl">Total Members</div>
    </div>
    <div class="stat-badge active"><?= $active_members ?> Active</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(34,197,94,0.15);color:#22c55e">📅</div>
    <div class="stat-body">
      <div class="stat-num"><?= $today_attend ?></div>
      <div class="stat-lbl">Today's Attendance</div>
    </div>
    <div class="stat-badge active">Present today</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:#f59e0b">💰</div>
    <div class="stat-body">
      <div class="stat-num">₹<?= number_format($month_revenue) ?></div>
      <div class="stat-lbl">This Month Revenue</div>
    </div>
    <div class="stat-badge warn">₹<?= number_format($total_revenue) ?> total</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(240,82,82,0.15);color:#f05252">⏰</div>
    <div class="stat-body">
      <div class="stat-num"><?= $expiring_soon ?></div>
      <div class="stat-lbl">Expiring This Week</div>
    </div>
    <div class="stat-badge danger"><?= $expired ?> expired</div>
  </div>
</div>

<!-- Charts Row -->
<div class="two-col">
  <!-- Revenue Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Monthly Revenue</div>
      <span class="badge-pill">Last 6 Months</span>
    </div>
    <div class="chart-wrap">
      <canvas id="revenueChart" height="200"></canvas>
    </div>
  </div>

  <!-- Today's Attendance -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Today's Check-Ins</div>
      <span class="badge-pill"><?= $today_attend ?> members</span>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Member</th><th>ID</th><th>Check In</th><th>Check Out</th></tr></thead>
        <tbody>
          <?php while ($r = $attend_today->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><span class="mono"><?= $r['member_id'] ?></span></td>
            <td><?= $r['check_in'] ? date('h:i A', strtotime($r['check_in'])) : '—' ?></td>
            <td><?= $r['check_out'] ? date('h:i A', strtotime($r['check_out'])) : '<span class="badge-active">In Gym</span>' ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if ($today_attend == 0): ?>
            <tr><td colspan="4" class="empty-row">No check-ins today</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Recent Members -->
<div class="card">
  <div class="card-header">
    <div class="card-title">Recent Members</div>
    <a href="<?= BASE_URL ?>pages/members.php" class="btn btn-sm btn-outline">View All</a>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Plan</th><th>Join Date</th><th>Expiry</th><th>Status</th></tr></thead>
      <tbody>
        <?php while ($r = $recent->fetch_assoc()): ?>
        <tr>
          <td><span class="mono"><?= $r['member_id'] ?></span></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= $r['phone'] ?></td>
          <td><?= htmlspecialchars($r['plan_name'] ?? '—') ?></td>
          <td><?= date('d M Y', strtotime($r['join_date'])) ?></td>
          <td><?= date('d M Y', strtotime($r['expiry_date'])) ?></td>
          <td><span class="status-badge <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?= json_encode(array_column($chart_data, 'month')) ?>;
const values = <?= json_encode(array_map(fn($r) => (float)$r['total'], $chart_data)) ?>;

const canvas = document.getElementById('revenueChart');

if (canvas) {
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue (₹)',
                data: values,
                backgroundColor: 'rgba(99,102,241,0.7)',
                borderColor: '#6366f1',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
