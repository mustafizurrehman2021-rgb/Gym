<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Edit Member';

$id = (int)($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM members WHERE id=$id")->fetch_assoc();

if (!$row) {
    setFlash('error', 'Member not found');
    header('Location: members.php');
    exit;
}

$plans = $conn->query("SELECT * FROM plans WHERE status='active'");
$trainers = $conn->query("SELECT * FROM trainers WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $address = trim($_POST['address']);
  $plan_id = !empty($_POST['plan_id']) ? $_POST['plan_id'] : null;
$trainer = !empty($_POST['trainer_id']) ? $_POST['trainer_id'] : null;

$expiry = null;

if ($plan_id) {
    $planStmt = $conn->prepare("SELECT duration_months FROM plans WHERE id=?");
    $planStmt->bind_param("i", $plan_id);
    $planStmt->execute();
    $plan = $planStmt->get_result()->fetch_assoc();

    if ($plan) {
        $expiry = date('Y-m-d', strtotime("+" . $plan['duration_months'] . " months"));
    }
}
    $status = $_POST['status'];
    $blood = $_POST['blood_group'];

    $stmt = $conn->prepare("
        UPDATE members 
        SET 
            name=?,
            email=?,
            phone=?,
            gender=?,
            dob=?,
            address=?,
            plan_id=?,
            trainer_id=?,
            expiry_date=?,
            status=?,
            blood_group=?
        WHERE id=?
    ");

   $stmt->bind_param(
    "sssssssiissi",
    $name,
    $email,
    $phone,
    $gender,
    $dob,
    $address,
    $plan_id,
    $trainer,
    $expiry,
    $status,
    $blood,
    $id
);

    if ($stmt->execute()) {
        setFlash('success', 'Member updated successfully!');
        header('Location: members.php');
        exit;
    } else {
        $error = $conn->error;
    }
}

require_once '../includes/header.php';
?>

<?php showFlash(); ?>

<?php if (isset($error)): ?>
    <div class="flash flash-error">🚨 <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="back-link">
    <a href="members.php">← Back to Members</a>
</div>

<div class="card form-card">
    <div class="card-header">
        <div class="card-title">Edit Member</div>
        <span class="badge-pill mono"><?= htmlspecialchars($row['member_id']) ?></span>
    </div>

    <form method="POST" class="grid-form">

        <div class="form-section-title">Personal Information</div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-input"
                       value="<?= htmlspecialchars($row['name']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone *</label>
                <input type="text" name="phone" class="form-input"
                       value="<?= htmlspecialchars($row['phone']) ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input"
                       value="<?= htmlspecialchars($row['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-input">
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                        <option value="<?= $g ?>" <?= ($row['gender'] === $g) ? 'selected' : '' ?>>
                            <?= $g ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-input"
                       value="<?= htmlspecialchars($row['dob']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-input">
                    <?php foreach (['','A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                        <option value="<?= $bg ?>" <?= ($row['blood_group'] === $bg) ? 'selected' : '' ?>>
                            <?= $bg ?: '-Select-' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group full-width">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-input" rows="2"><?= htmlspecialchars($row['address'] ?? '') ?></textarea>
        </div>

        <div class="form-section-title" style="margin-top:8px">Membership</div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Plan</label>
                <select name="plan_id" class="form-input">
                    <option value="">No plan</option>
                    <?php while ($p = $plans->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>" <?= ($row['plan_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['name']) ?> — ₹<?= number_format($p['price']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Trainer</label>
                <select name="trainer_id" class="form-input">
                    <option value="">None</option>
                    <?php while ($t = $trainers->fetch_assoc()): ?>
                        <option value="<?= $t['id'] ?>" <?= ($row['trainer_id'] == $t['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="expiry_date" class="form-input"
                       value="<?= htmlspecialchars($row['expiry_date']) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <?php foreach (['active','expired','suspended'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($row['status'] === $s) ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
            <a href="members.php" class="btn btn-ghost">Cancel</a>
        </div>

    </form>
</div>

<?php require_once '../includes/footer.php'; ?>