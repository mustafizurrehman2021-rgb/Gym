<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Membership Plans';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    if ($action === 'add') {
        $n=$_POST['name']; $d=(int)$_POST['duration']; $pr=(float)$_POST['price']; $desc=trim($_POST['description']);
        $conn->prepare("INSERT INTO plans (name,duration,price,description) VALUES (?,?,?,?)")->execute() ||
        $conn->query("INSERT INTO plans (name,duration,price,description) VALUES ('".addslashes($n)."',$d,$pr,'".addslashes($desc)."')");
        $stmt = $conn->prepare("INSERT INTO plans (name,duration,price,description) VALUES (?,?,?,?)");
        $stmt->bind_param("sids",$n,$d,$pr,$desc); $stmt->execute();
        setFlash('success','Plan added!');
    } elseif ($action === 'toggle') {
        $id=(int)$_POST['id'];
        $conn->query("UPDATE plans SET status=IF(status='active','inactive','active') WHERE id=$id");
        setFlash('success','Plan status updated!');
    } elseif ($action === 'delete') {
        $conn->query("DELETE FROM plans WHERE id=".(int)$_POST['id']);
        setFlash('success','Plan deleted!');
    }
    header('Location: plans.php'); exit;
}

$plans = $conn->query("SELECT p.*, COUNT(m.id) as member_count FROM plans p LEFT JOIN members m ON m.plan_id=p.id GROUP BY p.id ORDER BY p.duration");
require_once '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="two-col">
  <!-- Add Plan -->
  <div class="card form-card">
    <div class="card-header"><div class="card-title">Add New Plan</div></div>
    <form method="POST" class="grid-form">
      <input type="hidden" name="action" value="add"/>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Plan Name *</label>
          <input type="text" name="name" class="form-input" placeholder="e.g. Monthly" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Duration (months) *</label>
          <input type="number" name="duration" class="form-input" min="1" max="36" placeholder="1" required/>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Price (₹) *</label>
          <input type="number" name="price" class="form-input" step="0.01" min="0" placeholder="999" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <input type="text" name="description" class="form-input" placeholder="Short description"/>
        </div>
      </div>
      <div class="form-actions full-width">
        <button type="submit" class="btn btn-primary">+ Add Plan</button>
      </div>
    </form>
  </div>

  <!-- Plans List -->
  <div style="display:flex;flex-direction:column;gap:12px">
    <?php while ($p=$plans->fetch_assoc()): ?>
    <div class="plan-card <?= $p['status']==='inactive'?'plan-inactive':'' ?>">
      <div class="plan-header">
        <div>
          <div class="plan-name"><?=htmlspecialchars($p['name'])?></div>
          <div class="plan-duration"><?=$p['duration']?> month<?=$p['duration']>1?'s':''?></div>
        </div>
        <div class="plan-price">₹<?=number_format($p['price'])?></div>
      </div>
      <div class="plan-footer">
        <span class="text-muted text-xs"><?=$p['member_count']?> members · <?=htmlspecialchars($p['description']??'')?></span>
        <div style="display:flex;gap:6px">
          <form method="POST" style="display:inline"><input type="hidden" name="action" value="toggle"/><input type="hidden" name="id" value="<?=$p['id']?>"/>
            <button class="btn btn-xs btn-outline"><?=$p['status']==='active'?'Disable':'Enable'?></button></form>
          <form method="POST" style="display:inline" onsubmit="return confirm('Delete plan?')"><input type="hidden" name="action" value="delete"/><input type="hidden" name="id" value="<?=$p['id']?>"/>
            <button class="btn btn-xs btn-danger">🗑</button></form>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
