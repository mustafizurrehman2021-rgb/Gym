<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Attendance';

$date = $_GET['date'] ?? date('Y-m-d');

// Mark attendance via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'];
    $member_id = (int)$_POST['member_id'];
    $now       = date('H:i:s');
    $today     = date('Y-m-d');
    if ($action === 'checkin') {
        $conn->query("INSERT IGNORE INTO attendance (member_id,date,check_in) VALUES ($member_id,'$today','$now')");
        setFlash('success','Check-in recorded!');
    } elseif ($action === 'checkout') {
        $conn->query("UPDATE attendance SET check_out='$now' WHERE member_id=$member_id AND date='$today'");
        setFlash('success','Check-out recorded!');
    }
    header('Location: attendance.php'); exit;
}

// Active members for quick mark
$active_members = $conn->query("SELECT m.id, m.name, m.member_id, a.check_in, a.check_out FROM members m LEFT JOIN attendance a ON a.member_id=m.id AND a.date=CURDATE() WHERE m.status='active' ORDER BY m.name");

// Attendance for selected date
$attend_list = $conn->query("SELECT a.*, m.name, m.member_id FROM attendance a JOIN members m ON a.member_id=m.id WHERE a.date='$date' ORDER BY a.check_in");

require_once '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="two-col">
  <!-- Quick Mark Attendance -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Mark Today's Attendance</div>
      <span class="badge-pill"><?= date('d M Y') ?></span>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Member</th><th>ID</th><th>Check In</th><th>Check Out</th><th>Action</th></tr></thead>
        <tbody>
          <?php while ($r = $active_members->fetch_assoc()): ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div class="avatar-sm"><?= strtoupper(substr($r['name'],0,1)) ?></div>
                <?= htmlspecialchars($r['name']) ?>
              </div>
            </td>
            <td><span class="mono"><?= $r['member_id'] ?></span></td>
            <td><?= $r['check_in'] ? '<span class="badge-active">'.date('h:i A',strtotime($r['check_in'])).'</span>' : '—' ?></td>
            <td><?= $r['check_out'] ? date('h:i A',strtotime($r['check_out'])) : '—' ?></td>
            <td>
              <?php if (!$r['check_in']): ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="action" value="checkin"/>
                  <input type="hidden" name="member_id" value="<?= $r['id'] ?>"/>
                  <button type="submit" class="btn btn-xs btn-primary">Check In</button>
                </form>
              <?php elseif (!$r['check_out']): ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="action" value="checkout"/>
                  <input type="hidden" name="member_id" value="<?= $r['id'] ?>"/>
                  <button type="submit" class="btn btn-xs btn-outline">Check Out</button>
                </form>
              <?php else: ?>
                <span class="text-muted text-xs">Done</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- View by Date -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Attendance by Date</div>
    </div>
    <form method="GET" style="display:flex;gap:10px;padding:0 0 16px">
      <input type="date" name="date" class="form-input" value="<?= $date ?>"/>
      <button type="submit" class="btn btn-outline">View</button>
    </form>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Member</th><th>Check In</th><th>Check Out</th><th>Duration</th></tr></thead>
        <tbody>
          <?php while ($r = $attend_list->fetch_assoc()):
            $dur = '';
            if ($r['check_in'] && $r['check_out']) {
              $mins = (strtotime($r['check_out']) - strtotime($r['check_in'])) / 60;
              $dur = floor($mins/60).'h '.($mins%60).'m';
            }
          ?>
          <tr>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= $r['check_in'] ? date('h:i A', strtotime($r['check_in'])) : '—' ?></td>
            <td><?= $r['check_out'] ? date('h:i A', strtotime($r['check_out'])) : '<span class="badge-active">In Gym</span>' ?></td>
            <td><?= $dur ?: '—' ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if ($attend_list->num_rows === 0): ?>
            <tr><td colspan="4" class="empty-row">No attendance records for this date</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
