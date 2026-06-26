<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Reports';

$year = (int)($_GET['year'] ?? date('Y'));

// Monthly revenue for the year
$monthly = [];
for ($m=1; $m<=12; $m++) {
    $r = $conn->query("SELECT COALESCE(SUM(amount),0) as total FROM payments WHERE MONTH(payment_date)=$m AND YEAR(payment_date)=$year AND status='paid'")->fetch_assoc();
    $monthly[] = ['month'=>date('M',mktime(0,0,0,$m,1)), 'total'=>(float)$r['total']];
}
$yearly_total = array_sum(array_column($monthly,'total'));

// Plan distribution
$plan_dist = $conn->query("SELECT p.name, COUNT(m.id) as cnt FROM plans p LEFT JOIN members m ON m.plan_id=p.id AND m.status='active' GROUP BY p.id");

// Expiring memberships
$expiring = $conn->query("SELECT m.*, p.name as plan_name FROM members m LEFT JOIN plans p ON m.plan_id=p.id WHERE m.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND m.status='active' ORDER BY m.expiry_date");

// Top attended members
$top_attend = $conn->query("SELECT m.name, m.member_id, COUNT(a.id) as visits FROM attendance a JOIN members m ON a.member_id=m.id WHERE MONTH(a.date)=MONTH(NOW()) GROUP BY m.id ORDER BY visits DESC LIMIT 5");

require_once '../includes/header.php';
?>

<!-- Year filter -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
  <form method="GET" style="display:flex;gap:8px">
    <select name="year" class="form-input select-sm">
      <?php for($y=date('Y');$y>=2022;$y--): ?>
        <option value="<?=$y?>" <?=$year==$y?'selected':''?>><?=$y?></option>
      <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-outline">View Year</button>
  </form>
  <span style="color:var(--text-muted);font-size:13px">Total <?=$year?> Revenue: <strong style="color:#22c55e">₹<?=number_format($yearly_total)?></strong></span>
</div>

<!-- Revenue Chart -->
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title">Monthly Revenue — <?=$year?></div>
  </div>
  <div class="chart-wrap"><canvas id="annualChart" height="120"></canvas></div>
</div>

<div class="two-col">
  <!-- Plan Distribution -->
  <div class="card">
    <div class="card-header"><div class="card-title">Active Members by Plan</div></div>
    <div class="chart-wrap" style="height:200px"><canvas id="planChart"></canvas></div>
    <div class="table-wrap" style="margin-top:10px">
      <table class="table">
        <thead><tr><th>Plan</th><th>Members</th></tr></thead>
        <tbody>
          <?php $plan_dist->data_seek(0); while($p=$plan_dist->fetch_assoc()): ?>
          <tr><td><?=htmlspecialchars($p['name'])?></td><td><?=$p['cnt']?></td></tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Top Attendance -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Top Members This Month</div>
      <span class="badge-pill">By Visits</span>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>#</th><th>Member</th><th>Visits</th></tr></thead>
        <tbody>
          <?php $rank=1; while($r=$top_attend->fetch_assoc()): ?>
          <tr>
            <td><span class="rank-badge"><?=$rank++?></span></td>
            <td>
              <div><?=htmlspecialchars($r['name'])?></div>
              <div class="mono text-xs text-muted"><?=$r['member_id']?></div>
            </td>
            <td><strong><?=$r['visits']?></strong></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Expiring Memberships -->
<div class="card">
  <div class="card-header">
    <div class="card-title">⏰ Expiring in Next 30 Days</div>
    <span class="badge-pill danger"><?=$expiring->num_rows?> members</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Member</th><th>Phone</th><th>Plan</th><th>Expiry Date</th><th>Days Left</th><th>Action</th></tr></thead>
      <tbody>
        <?php while($r=$expiring->fetch_assoc()):
          $days = (int)floor((strtotime($r['expiry_date'])-time())/86400);
        ?>
        <tr>
          <td><?=htmlspecialchars($r['name'])?></td>
          <td><?=$r['phone']?></td>
          <td><?=htmlspecialchars($r['plan_name']??'—')?></td>
          <td><?=date('d M Y',strtotime($r['expiry_date']))?></td>
          <td><span class="badge-pill <?=$days<=7?'danger':''?>"><?=$days?> days</span></td>
          <td><a href="edit_member.php?id=<?=$r['id']?>" class="btn btn-xs btn-primary">Renew</a></td>
        </tr>
        <?php endwhile; ?>
        <?php if($expiring->num_rows===0): ?><tr><td colspan="6" class="empty-row">No memberships expiring in 30 days 🎉</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = <?= json_encode(array_column($monthly,'month')) ?>;
const values = <?= json_encode(array_column($monthly,'total')) ?>;

new Chart(document.getElementById('annualChart').getContext('2d'),{
  type:'line', data:{labels:months,datasets:[{label:'Revenue ₹',data:values,
    borderColor:'#6366f1',backgroundColor:'rgba(99,102,241,0.1)',fill:true,tension:0.4,pointRadius:4,pointBackgroundColor:'#6366f1'}]},
  options:{responsive:true,plugins:{legend:{display:false}},scales:{
    x:{grid:{color:'rgba(255,255,255,0.05)'},ticks:{color:'#9499b0'}},
    y:{grid:{color:'rgba(255,255,255,0.05)'},ticks:{color:'#9499b0',callback:v=>'₹'+v.toLocaleString()}}}}
});

<?php $plan_dist->data_seek(0); $pnames=[]; $pcounts=[];
while($p=$plan_dist->fetch_assoc()){$pnames[]=$p['name'];$pcounts[]=(int)$p['cnt'];}?>
new Chart(document.getElementById('planChart').getContext('2d'),{
  type:'doughnut',
  data:{labels:<?=json_encode($pnames)?>,datasets:[{data:<?=json_encode($pcounts)?>,
    backgroundColor:['rgba(99,102,241,0.8)','rgba(34,197,94,0.8)','rgba(245,158,11,0.8)','rgba(240,82,82,0.8)']}]},
  options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{color:'#9499b0',font:{size:11}}}}}
});
</script>

<?php require_once '../includes/footer.php'; ?>
