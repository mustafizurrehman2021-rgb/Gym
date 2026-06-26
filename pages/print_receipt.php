<?php
require_once '../config/db.php';
requireLogin();

$id  = (int)($_GET['id'] ?? 0);
$pay = $conn->query("
    SELECT pa.*, m.name AS member_name, m.member_id AS mid, m.phone,
           m.email, p.name AS plan_name, p.duration
    FROM payments pa
    JOIN members m ON pa.member_id = m.id
    LEFT JOIN plans p ON pa.plan_id = p.id
    WHERE pa.id = $id
")->fetch_assoc();

if (!$pay) { setFlash('error','Receipt not found.'); header('Location: payments.php'); exit; }

$pageTitle = 'Receipt #' . str_pad($id, 5, '0', STR_PAD_LEFT);
require_once '../includes/header.php';
?>

<div class="page-actions no-print">
  <div class="back-link" style="margin:0"><a href="payments.php">← Back to Payments</a></div>
  <button class="btn btn-primary" onclick="window.print()">🖨️ Print Receipt</button>
</div>

<div class="receipt-card">
  <!-- Header -->
  <div class="receipt-header">
    <div class="r-icon">💪</div>
    <div class="r-title">FitZone Gym</div>
    <div class="r-sub">Official Payment Receipt</div>
  </div>

  <!-- Receipt Number & Date -->
  <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 24px;border-bottom:1px solid var(--border);background:var(--elevated)">
    <div>
      <div class="text-muted text-xs">Receipt No.</div>
      <div class="mono" style="font-size:15px;font-weight:700">#<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?></div>
    </div>
    <div style="text-align:right">
      <div class="text-muted text-xs">Date</div>
      <div style="font-weight:600"><?= date('d M Y', strtotime($pay['payment_date'])) ?></div>
    </div>
  </div>

  <!-- Body -->
  <div class="receipt-body">
    <div class="receipt-row">
      <span class="r-lbl">Member Name</span>
      <span class="r-val"><?= htmlspecialchars($pay['member_name']) ?></span>
    </div>
    <div class="receipt-row">
      <span class="r-lbl">Member ID</span>
      <span class="r-val mono"><?= $pay['mid'] ?></span>
    </div>
    <div class="receipt-row">
      <span class="r-lbl">Phone</span>
      <span class="r-val"><?= $pay['phone'] ?></span>
    </div>
    <?php if ($pay['email']): ?>
    <div class="receipt-row">
      <span class="r-lbl">Email</span>
      <span class="r-val"><?= htmlspecialchars($pay['email']) ?></span>
    </div>
    <?php endif; ?>
    <div class="receipt-row">
      <span class="r-lbl">Plan</span>
      <span class="r-val"><?= htmlspecialchars($pay['plan_name'] ?? '—') ?>
        <?php if ($pay['duration']): ?>
          <span class="text-muted text-xs">(<?= $pay['duration'] ?> month<?= $pay['duration'] > 1 ? 's' : '' ?>)</span>
        <?php endif; ?>
      </span>
    </div>
    <div class="receipt-row">
      <span class="r-lbl">Payment Mode</span>
      <span class="r-val"><?= $pay['payment_mode'] ?></span>
    </div>
    <div class="receipt-row">
      <span class="r-lbl">Status</span>
      <span class="r-val"><span class="status-badge <?= $pay['status'] ?>"><?= ucfirst($pay['status']) ?></span></span>
    </div>
    <?php if ($pay['note']): ?>
    <div class="receipt-row">
      <span class="r-lbl">Note</span>
      <span class="r-val text-2"><?= htmlspecialchars($pay['note']) ?></span>
    </div>
    <?php endif; ?>

    <!-- Total -->
    <div class="receipt-total">
      <div class="t-lbl">Amount Paid</div>
      <div class="t-amt">₹<?= number_format($pay['amount'], 2) ?></div>
    </div>
  </div>

  <div class="receipt-footer">
    <div class="text-muted text-xs">Thank you for choosing FitZone Gym! 💪</div>
    <div class="text-muted text-xs" style="margin-top:4px">This is a computer-generated receipt. No signature required.</div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
