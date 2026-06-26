<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Add Member';

$plans    = $conn->query("SELECT * FROM plans WHERE status='active'");
$trainers = $conn->query("SELECT * FROM trainers WHERE status='active'");

// Generate next member ID
$last = $conn->query("SELECT member_id FROM members ORDER BY id DESC LIMIT 1")->fetch_row();
$next_num = $last ? ((int)substr($last[0],2) + 1) : 1;
$new_id   = 'FZ' . str_pad($next_num, 3, '0', STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $gender     = $_POST['gender'];
    $dob        = $_POST['dob'];
    $address    = trim($_POST['address']);
    $plan_id    = $_POST['plan_id'] ?: null;
    $trainer_id = $_POST['trainer_id'] ?: null;
    $join_date  = $_POST['join_date'];
    $blood      = $_POST['blood_group'];

    // Calculate expiry
    $duration   = $plan_id ? $conn->query("SELECT duration FROM plans WHERE id=$plan_id")->fetch_row()[0] : 1;
    $expiry     = date('Y-m-d', strtotime("+$duration months", strtotime($join_date)));

    $stmt = $conn->prepare("INSERT INTO members (member_id,name,email,phone,gender,dob,address,plan_id,trainer_id,join_date,expiry_date,blood_group) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssiisss", $new_id,$name,$email,$phone,$gender,$dob,$address,$plan_id,$trainer_id,$join_date,$expiry,$blood);

    if ($stmt->execute()) {
        $mid = $conn->insert_id;
        // Auto-record payment
        if ($plan_id) {
            $price = $conn->query("SELECT price FROM plans WHERE id=$plan_id")->fetch_row()[0];
            $mode  = $_POST['payment_mode'] ?? 'Cash';
            $conn->query("INSERT INTO payments (member_id,plan_id,amount,payment_date,payment_mode,status) VALUES ($mid,$plan_id,$price,'$join_date','$mode','paid')");
        }
        setFlash('success', "Member $new_id added successfully!");
        header('Location: members.php'); exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

require_once '../includes/header.php';
?>
<?php showFlash(); ?>
<?php if (isset($error)) echo "<div class='flash flash-error'>🚨 $error</div>"; ?>

<div class="back-link"><a href="members.php">← Back to Members</a></div>

<div class="card form-card">
  <div class="card-header"><div class="card-title">Add New Member</div><span class="badge-pill">Auto ID: <?= $new_id ?></span></div>

  <form method="POST" class="grid-form">
    <div class="form-section-title">Personal Information</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-input" placeholder="e.g. Rahul Sharma" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Phone *</label>
        <input type="text" name="phone" class="form-input" placeholder="10-digit mobile" required maxlength="15"/>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" placeholder="email@example.com"/>
      </div>
      <div class="form-group">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-input">
          <option value="">Select gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="dob" class="form-input"/>
      </div>
      <div class="form-group">
        <label class="form-label">Blood Group</label>
        <select name="blood_group" class="form-input">
          <option value="">Select</option>
          <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
            <option value="<?=$bg?>"><?=$bg?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group full-width">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-input" rows="2" placeholder="Full address"></textarea>
    </div>

    <div class="form-section-title" style="margin-top:8px">Membership Details</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Plan *</label>
        <select name="plan_id" class="form-input" required>
          <option value="">Select plan</option>
          <?php $plans->data_seek(0); while ($p = $plans->fetch_assoc()): ?>
            <option value="<?=$p['id']?>"><?= htmlspecialchars($p['name']) ?> — ₹<?= number_format($p['price']) ?> / <?=$p['duration']?> mo</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Trainer (optional)</label>
        <select name="trainer_id" class="form-input">
          <option value="">No trainer</option>
          <?php while ($t = $trainers->fetch_assoc()): ?>
            <option value="<?=$t['id']?>"><?= htmlspecialchars($t['name']) ?> — <?= $t['specialization'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Join Date *</label>
        <input type="date" name="join_date" class="form-input" value="<?= date('Y-m-d') ?>" required/>
      </div>
      <div class="form-group">
        <label class="form-label">Payment Mode</label>
        <select name="payment_mode" class="form-input">
          <option value="Cash">Cash</option>
          <option value="UPI">UPI</option>
          <option value="Card">Card</option>
          <option value="Bank Transfer">Bank Transfer</option>
        </select>
      </div>
    </div>

    <div class="form-actions full-width">
      <button type="submit" class="btn btn-primary">✅ Add Member</button>
      <a href="members.php" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>
