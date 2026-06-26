<?php
require_once '../config/db.php';
requireLogin();

$id  = (int)($_GET['id'] ?? 0);
$m   = $conn->query("
    SELECT m.*, p.name AS plan_name, t.name AS trainer_name
    FROM members m
    LEFT JOIN plans p ON m.plan_id = p.id
    LEFT JOIN trainers t ON m.trainer_id = t.id
    WHERE m.id = $id
")->fetch_assoc();

if (!$m) { setFlash('error','Member not found.'); header('Location: members.php'); exit; }

$pageTitle = 'ID Card — ' . $m['name'];
require_once '../includes/header.php';
?>

<div class="page-actions no-print">
  <div class="back-link" style="margin:0"><a href="view_member.php?id=<?= $id ?>">← Back to Profile</a></div>
  <button class="btn btn-primary" onclick="window.print()">🖨️ Print ID Card</button>
</div>

<!-- ID Card -->
<div style="display:flex;justify-content:center;padding:30px 0">
  <div style="width:360px">

    <!-- Front -->
    <div style="margin-bottom:14px;text-align:center;color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:1px">Front</div>
    <div style="
      background:linear-gradient(135deg,#1a1d26 60%,#2d2060);
      border-radius:16px; overflow:hidden;
      border:1px solid rgba(99,102,241,0.4);
      box-shadow:0 8px 32px rgba(0,0,0,0.6);
      margin-bottom:28px;
    ">
      <!-- Card Header -->
      <div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:16px 20px;display:flex;align-items:center;gap:10px">
        <span style="font-size:26px">💪</span>
        <div>
          <div style="color:#fff;font-weight:800;font-size:15px;letter-spacing:-0.3px">FitZone Gym</div>
          <div style="color:rgba(255,255,255,0.7);font-size:11px">Membership Card</div>
        </div>
      </div>

      <!-- Card Body -->
      <div style="padding:20px">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
          <!-- Avatar -->
          <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#fff;flex-shrink:0;border:3px solid rgba(255,255,255,0.2)">
            <?= strtoupper(substr($m['name'],0,1)) ?>
          </div>
          <div>
            <div style="font-size:17px;font-weight:800;color:#e9eaf2;letter-spacing:-0.3px"><?= htmlspecialchars($m['name']) ?></div>
            <div style="font-size:12px;color:#8f95b2;margin-top:3px">📞 <?= $m['phone'] ?></div>
            <?php if ($m['blood_group']): ?>
            <div style="font-size:11px;color:#f05252;margin-top:2px;font-weight:600">🩸 <?= $m['blood_group'] ?></div>
            <?php endif; ?>
          </div>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.07);padding-top:14px;display:grid;grid-template-columns:1fr 1fr;gap:10px">
          <div>
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:0.7px;color:#525876;font-weight:600">Member ID</div>
            <div style="font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:#818cf8;margin-top:3px"><?= $m['member_id'] ?></div>
          </div>
          <div>
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:0.7px;color:#525876;font-weight:600">Plan</div>
            <div style="font-size:13px;font-weight:600;color:#e9eaf2;margin-top:3px"><?= htmlspecialchars($m['plan_name'] ?? '—') ?></div>
          </div>
          <div>
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:0.7px;color:#525876;font-weight:600">Valid From</div>
            <div style="font-size:12px;color:#e9eaf2;margin-top:3px"><?= date('d M Y', strtotime($m['join_date'])) ?></div>
          </div>
          <div>
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:0.7px;color:#525876;font-weight:600">Valid Until</div>
            <div style="font-size:12px;color:<?= strtotime($m['expiry_date']) < time() ? '#f05252' : '#22c55e' ?>;font-weight:600;margin-top:3px"><?= date('d M Y', strtotime($m['expiry_date'])) ?></div>
          </div>
        </div>
      </div>

      <!-- Status bar -->
      <div style="background:<?= $m['status']==='active' ? 'rgba(34,197,94,0.15)' : 'rgba(240,82,82,0.15)' ?>;padding:8px 20px;text-align:center">
        <span style="font-size:11px;font-weight:700;color:<?= $m['status']==='active' ? '#22c55e' : '#f05252' ?>;text-transform:uppercase;letter-spacing:0.5px">
          <?= $m['status']==='active' ? '✅ Active Member' : '❌ ' . ucfirst($m['status']) ?>
        </span>
      </div>
    </div>

    <!-- Back -->
    <div style="text-align:center;color:var(--text-muted);font-size:11px;text-transform:uppercase;letter-spacing:1px;margin-bottom:14px">Back</div>
    <div style="
      background:linear-gradient(135deg,#181c28 60%,#1a1d26);
      border-radius:16px; overflow:hidden;
      border:1px solid rgba(99,102,241,0.2);
      box-shadow:0 8px 32px rgba(0,0,0,0.6);
    ">
      <div style="background:rgba(99,102,241,0.1);padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
        <div style="font-size:12px;color:#8f95b2;text-align:center">Member Information</div>
      </div>
      <div style="padding:18px 20px">
        <?php $rows = [
          ['Gender',  $m['gender'] ?? '—'],
          ['Date of Birth', $m['dob'] ? date('d M Y', strtotime($m['dob'])) : '—'],
          ['Blood Group', $m['blood_group'] ?? '—'],
          ['Trainer',  $m['trainer_name'] ?? 'Not assigned'],
          ['Address',  $m['address'] ?? '—'],
        ]; foreach ($rows as [$lbl,$val]): ?>
        <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid rgba(255,255,255,0.05)">
          <span style="font-size:11px;color:#525876;text-transform:uppercase;letter-spacing:0.5px;font-weight:600"><?= $lbl ?></span>
          <span style="font-size:12px;color:#e9eaf2;text-align:right;max-width:55%"><?= htmlspecialchars($val) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="padding:12px 20px;text-align:center;border-top:1px solid rgba(255,255,255,0.06)">
        <div style="font-size:10px;color:#525876">FitZone Gym Management System | BCA Final Year Project</div>
        <div style="font-size:10px;color:#525876;margin-top:2px">If found, please return to the gym reception.</div>
      </div>
    </div>

  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
