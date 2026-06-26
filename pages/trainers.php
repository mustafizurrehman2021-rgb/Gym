<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Trainers';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    if ($action === 'add') {
        $n=$_POST['name']; $e=$_POST['email']; $ph=$_POST['phone'];
        $sp=$_POST['specialization']; $sal=(float)$_POST['salary']; $jd=$_POST['join_date'];
        $stmt=$conn->prepare("INSERT INTO trainers (name,email,phone,specialization,salary,join_date) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssds",$n,$e,$ph,$sp,$sal,$jd); $stmt->execute();
        setFlash('success','Trainer added!');
    } elseif ($action === 'delete') {
        $conn->query("DELETE FROM trainers WHERE id=".(int)$_POST['id']);
        setFlash('success','Trainer removed!');
    } elseif ($action === 'toggle') {
        $conn->query("UPDATE trainers SET status=IF(status='active','inactive','active') WHERE id=".(int)$_POST['id']);
        setFlash('success','Status updated!');
    }
    header('Location: trainers.php'); exit;
}

$trainers = $conn->query("SELECT t.*, COUNT(m.id) as member_count FROM trainers t LEFT JOIN members m ON m.trainer_id=t.id GROUP BY t.id ORDER BY t.name");
require_once '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="two-col">
  <!-- Add Trainer Form -->
  <div class="card form-card">
    <div class="card-header"><div class="card-title">Add New Trainer</div></div>
    <form method="POST" class="grid-form">
      <input type="hidden" name="action" value="add"/>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Name *</label>
          <input type="text" name="name" class="form-input" placeholder="Full name" required/></div>
        <div class="form-group"><label class="form-label">Phone *</label>
          <input type="text" name="phone" class="form-input" placeholder="Mobile number" required/></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Email</label>
          <input type="email" name="email" class="form-input" placeholder="email@gym.com"/></div>
        <div class="form-group"><label class="form-label">Specialization</label>
          <input type="text" name="specialization" class="form-input" placeholder="e.g. Yoga, CrossFit"/></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Salary (₹)</label>
          <input type="number" name="salary" class="form-input" step="100" placeholder="30000"/></div>
        <div class="form-group"><label class="form-label">Join Date</label>
          <input type="date" name="join_date" class="form-input" value="<?=date('Y-m-d')?>"/></div>
      </div>
      <div class="form-actions full-width">
        <button type="submit" class="btn btn-primary">+ Add Trainer</button>
      </div>
    </form>
  </div>

  <!-- Trainers Grid -->
  <div style="display:flex;flex-direction:column;gap:12px">
    <?php while ($t=$trainers->fetch_assoc()): ?>
    <div class="trainer-card <?=$t['status']==='inactive'?'plan-inactive':''?>">
      <div class="trainer-avatar"><?=strtoupper(substr($t['name'],0,1))?></div>
      <div class="trainer-info">
        <div class="trainer-name"><?=htmlspecialchars($t['name'])?></div>
        <div class="trainer-spec"><?=htmlspecialchars($t['specialization']??'')?></div>
        <div class="trainer-meta">📞 <?=$t['phone']?> &nbsp;·&nbsp; 👥 <?=$t['member_count']?> members &nbsp;·&nbsp; ₹<?=number_format($t['salary'])?>/mo</div>
      </div>
      <div class="trainer-actions">
        <span class="status-badge <?=$t['status']?>"><?=ucfirst($t['status'])?></span>
        <form method="POST" style="display:inline"><input type="hidden" name="action" value="toggle"/><input type="hidden" name="id" value="<?=$t['id']?>"/>
          <button class="btn btn-xs btn-outline"><?=$t['status']==='active'?'Deactivate':'Activate'?></button></form>
        <form method="POST" style="display:inline" onsubmit="return confirm('Remove trainer?')">
          <input type="hidden" name="action" value="delete"/><input type="hidden" name="id" value="<?=$t['id']?>"/>
          <button class="btn btn-xs btn-danger">🗑</button></form>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
