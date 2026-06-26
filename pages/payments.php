<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Payments';

// Add payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid    = (int)$_POST['member_id'];
    $pid    = $_POST['plan_id'] ?: null;
    $amt    = (float)$_POST['amount'];
    $date   = $_POST['payment_date'];
    $mode   = $_POST['payment_mode'];
    $status = $_POST['status'];
    $note   = trim($_POST['note'] ?? '');
    $stmt   = $conn->prepare("INSERT INTO payments (member_id,plan_id,amount,payment_date,payment_mode,status,note) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("iidssss",$mid,$pid,$amt,$date,$mode,$status,$note);
    if ($stmt->execute()) { setFlash('success','Payment recorded!'); header('Location: payments.php'); exit; }
}

$members = $conn->query("SELECT id,name,member_id FROM members WHERE status='active' ORDER BY name");
$plans   = $conn->query("SELECT * FROM plans WHERE status='active'");

$filter_month = $_GET['month'] ?? date('Y-m');
$payments = $conn->query("SELECT pa.*, m.name as member_name, m.member_id as mid, p.name as plan_name FROM payments pa JOIN members m ON pa.member_id=m.id LEFT JOIN plans p ON pa.plan_id=p.id WHERE DATE_FORMAT(pa.payment_date,'%Y-%m')='$filter_month' ORDER BY pa.payment_date DESC");
$total_month = $conn->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE_FORMAT(payment_date,'%Y-%m')='$filter_month' AND status='paid'")->fetch_row()[0];

require_once '../includes/header.php';
?>
<?php showFlash(); ?>

<div class="two-col">
  <!-- Add Payment -->
  <div class="card form-card">
    <div class="card-header"><div class="card-title">Add Payment</div></div>
    <form method="POST" class="grid-form">
      <div class="form-group full-width">
        <label class="form-label">Member *</label>
        <select name="member_id" class="form-input" required>
          <option value="">Select member</option>
          <?php while ($m=$members->fetch_assoc()): ?>
            <option value="<?=$m['id']?>"><?=htmlspecialchars($m['name'])?> (<?=$m['member_id']?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Plan</label>
          <select name="plan_id" class="form-input" id="planSelect" onchange="fillAmount(this)">
            <option value="">No plan</option>
            <?php while ($p=$plans->fetch_assoc()): ?>
              <option value="<?=$p['id']?>" data-price="<?=$p['price']?>"><?=htmlspecialchars($p['name'])?> — ₹<?=number_format($p['price'])?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Amount (₹) *</label>
          <input type="number" name="amount" id="amountInput" class="form-input" step="0.01" min="0" required placeholder="0.00"/>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Date *</label>
          <input type="date" name="payment_date" class="form-input" value="<?=date('Y-m-d')?>" required/>
        </div>
        <div class="form-group">
          <label class="form-label">Mode</label>
          <select name="payment_mode" class="form-input">
            <option>Cash</option><option>UPI</option><option>Card</option><option>Bank Transfer</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-input">
            <option value="paid">Paid</option><option value="pending">Pending</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Note (optional)</label>
          <input type="text" name="note" class="form-input" placeholder="e.g. Renewal"/>
        </div>
      </div>
      <div class="form-actions full-width">
        <button type="submit" class="btn btn-primary">💰 Record Payment</button>
      </div>
    </form>
  </div>

  <!-- Summary -->
  <div class="card">
    <div class="card-header"><div class="card-title">Month Filter</div></div>
    <form method="GET" style="display:flex;gap:10px;margin-bottom:16px">
      <input type="month" name="month" class="form-input" value="<?=$filter_month?>"/>
      <button type="submit" class="btn btn-outline">Filter</button>
    </form>
    <div class="mini-stats">
      <div class="mini-stat">
        <div class="mini-num" style="color:#22c55e">₹<?=number_format($total_month)?></div>
        <div class="mini-lbl">Total Collected</div>
      </div>
      <div class="mini-stat">
        <div class="mini-num"><?=$payments->num_rows?></div>
        <div class="mini-lbl">Transactions</div>
      </div>
    </div>
  </div>
</div>

<!-- Payment Table -->
<div class="card">
  <div class="card-header">
    <div class="card-title">Payment History — <?=date('F Y',strtotime($filter_month.'-01'))?></div>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Date</th><th>Member</th><th>Plan</th><th>Amount</th><th>Mode</th><th>Status</th><th>Note</th><th>Receipt</th></tr></thead>
      <tbody>
        <?php $payments->data_seek(0); while ($r=$payments->fetch_assoc()): ?>
        <tr>
          <td><?=date('d M Y',strtotime($r['payment_date']))?></td>
          <td>
            <div><?=htmlspecialchars($r['member_name'])?></div>
            <div class="text-muted text-xs mono"><?=$r['mid']?></div>
          </td>
          <td><?=htmlspecialchars($r['plan_name']??'—')?></td>
          <td><strong>₹<?=number_format($r['amount'])?></strong></td>
          <td><?=$r['payment_mode']?></td>
          <td><span class="status-badge <?=$r['status']?>"><?=ucfirst($r['status'])?></span></td>
          <td class="text-muted text-xs"><?=htmlspecialchars($r["note"]??"")?></td><td><a href="print_receipt.php?id=<?=$r["id"]?>" class="btn btn-xs btn-outline" target="_blank">🖨 Receipt</a></td>
        </tr>
        <?php endwhile; ?>
        <?php if($payments->num_rows===0): ?><tr><td colspan="7" class="empty-row">No payments for this month</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function fillAmount(sel) {
  const opt = sel.options[sel.selectedIndex];
  const price = opt.getAttribute('data-price');
  if (price) document.getElementById('amountInput').value = price;
}
</script>

<?php require_once '../includes/footer.php'; ?>
