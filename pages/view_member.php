<?php
require_once '../config/db.php';
requireLogin();
$id  = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT m.*, p.name as plan_name, t.name as trainer_name FROM members m LEFT JOIN plans p ON m.plan_id=p.id LEFT JOIN trainers t ON m.trainer_id=t.id WHERE m.id=$id")->fetch_assoc();
if (!$row) { header('Location: members.php'); exit; }

$pageTitle = 'Member — ' . $row['name'];
$payments  = $conn->query("SELECT pa.*, p.name as plan_name FROM payments pa LEFT JOIN plans p ON pa.plan_id=p.id WHERE pa.member_id=$id ORDER BY pa.payment_date DESC");
$attend    = $conn->query("SELECT * FROM attendance WHERE member_id=$id ORDER BY date DESC LIMIT 10");
$att_count = $conn->query("SELECT COUNT(*) FROM attendance WHERE member_id=$id")->fetch_row()[0];

require_once '../includes/header.php';
?>
<div class="back-link"><a href="members.php">← Back to Members</a></div>

<div class="two-col">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Member Profile</div>
      <a href="edit_member.php?id=<?=$id?>" class="btn btn-sm btn-outline">✏️ Edit</a>
      <a href="id_card.php?id=<?=$id?>" class="btn btn-sm btn-outline">🪪 ID Card</a>
    </div>
    <div class="profile-wrap">
      <div class="profile-avatar"><?= strtoupper(substr($row['name'],0,1)) ?></div>
      <div class="profile-name"><?= htmlspecialchars($row['name']) ?></div>
      <div><span class="status-badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></div>
    </div>
    <div class="detail-grid">
      <div class="detail-item"><span class="detail-lbl">Member ID</span><span class="mono"><?=$row['member_id']?></span></div>
      <div class="detail-item"><span class="detail-lbl">Phone</span><?=$row['phone']?></div>
      <div class="detail-item"><span class="detail-lbl">Email</span><?=htmlspecialchars($row['email']??'—')?></div>
      <div class="detail-item"><span class="detail-lbl">Gender</span><?=$row['gender']??'—'?></div>
      <div class="detail-item"><span class="detail-lbl">Blood Group</span><?=$row['blood_group']??'—'?></div>
      <div class="detail-item"><span class="detail-lbl">Date of Birth</span><?=$row['dob']?date('d M Y',strtotime($row['dob'])):'—'?></div>
      <div class="detail-item"><span class="detail-lbl">Plan</span><?=htmlspecialchars($row['plan_name']??'—')?></div>
      <div class="detail-item"><span class="detail-lbl">Trainer</span><?=htmlspecialchars($row['trainer_name']??'None')?></div>
      <div class="detail-item"><span class="detail-lbl">Join Date</span><?=date('d M Y',strtotime($row['join_date']))?></div>
      <div class="detail-item"><span class="detail-lbl">Expiry</span><span class="<?=strtotime($row['expiry_date'])<time()?'text-danger':''?>"><?=date('d M Y',strtotime($row['expiry_date']))?></span></div>
      <div class="detail-item full-span"><span class="detail-lbl">Address</span><?=htmlspecialchars($row['address']??'—')?></div>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:20px">
    <!-- Stats -->
    <div class="card">
      <div class="card-header"><div class="card-title">Quick Stats</div></div>
      <div class="mini-stats">
        <div class="mini-stat"><div class="mini-num"><?=$att_count?></div><div class="mini-lbl">Total Visits</div></div>
        <div class="mini-stat"><div class="mini-num"><?=$payments->num_rows?></div><div class="mini-lbl">Payments</div></div>
      </div>
    </div>
    <!-- Recent Attendance -->
    <div class="card">
      <div class="card-header"><div class="card-title">Recent Attendance</div></div>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Date</th><th>In</th><th>Out</th></tr></thead>
          <tbody>
            <?php while($a=$attend->fetch_assoc()): ?>
            <tr>
              <td><?=date('d M',strtotime($a['date']))?></td>
              <td><?=$a['check_in']?date('h:i A',strtotime($a['check_in'])):'—'?></td>
              <td><?=$a['check_out']?date('h:i A',strtotime($a['check_out'])):'<span class="badge-active">In Gym</span>'?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Payment History -->
<div class="card">
  <div class="card-header"><div class="card-title">Payment History</div></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Date</th><th>Plan</th><th>Amount</th><th>Mode</th><th>Status</th></tr></thead>
      <tbody>
        <?php $payments->data_seek(0); while($p=$payments->fetch_assoc()): ?>
        <tr>
          <td><?=date('d M Y',strtotime($p['payment_date']))?></td>
          <td><?=htmlspecialchars($p['plan_name']??'—')?></td>
          <td><strong>₹<?=number_format($p['amount'])?></strong></td>
          <td><?=$p['payment_mode']?></td>
          <td><span class="status-badge <?=$p['status']?>"><?=ucfirst($p['status'])?></span></td>
        </tr>
        <?php endwhile; ?>
        <?php if($payments->num_rows===0): ?><tr><td colspan="5" class="empty-row">No payments found</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
