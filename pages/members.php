<?php
require_once '../config/db.php';
requireLogin();
$pageTitle = 'Members';

// Search & filter
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$where  = "WHERE 1=1";
$params = [];
$types = '';

if ($search) {
    $like = "%$search%";
    $where .= " AND (m.name LIKE ? OR m.phone LIKE ? OR m.member_id LIKE ?)";
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}

if ($status) {
    $where .= " AND m.status=?";
    $types .= 's';
    $params[] = $status;
}

$sql = "SELECT m.*, p.name as plan_name 
        FROM members m 
        LEFT JOIN plans p ON m.plan_id=p.id 
        $where 
        ORDER BY m.created_at DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$members = $stmt->get_result();
$total = $members->num_rows;

require_once '../includes/header.php';
?>

<?php showFlash(); ?>

<div class="page-actions">
  <form class="search-form" method="GET">
    <input type="text" name="search" class="form-input search-input"
           placeholder="Search by name, phone, ID..."
           value="<?= htmlspecialchars($search) ?>"/>

    <select name="status" class="form-input select-sm">
      <option value="">All Status</option>
      <option value="active" <?= $status==='active' ? 'selected' : '' ?>>Active</option>
      <option value="expired" <?= $status==='expired' ? 'selected' : '' ?>>Expired</option>
      <option value="suspended" <?= $status==='suspended' ? 'selected' : '' ?>>Suspended</option>
    </select>

    <button type="submit" class="btn btn-outline">Filter</button>

    <?php if ($search || $status): ?>
      <a href="members.php" class="btn btn-ghost">Clear</a>
    <?php endif; ?>
  </form>

  <a href="add_member.php" class="btn btn-primary">+ Add Member</a>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">All Members</div>
    <span class="badge-pill"><?= $total ?> results</span>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Member ID</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Plan</th>
          <th>Join Date</th>
          <th>Expiry</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php while ($r = $members->fetch_assoc()): ?>
        <tr>
          <td>
            <span class="mono"><?= $r['member_id'] ?></span>
          </td>

          <td>
            <div class="member-name-cell">
              <div class="avatar-sm"><?= strtoupper(substr($r['name'], 0, 1)) ?></div>
              <div>
                <div><?= htmlspecialchars($r['name']) ?></div>
                <div class="text-muted text-xs">
                  <?= htmlspecialchars($r['email'] ?? '') ?>
                </div>
              </div>
            </div>
          </td>

          <td><?= htmlspecialchars($r['phone']) ?></td>

          <td><?= htmlspecialchars($r['plan_name'] ?? '—') ?></td>

          <td>
            <?= (!empty($r['join_date']) && $r['join_date'] !== '0000-00-00')
                ? date('d M Y', strtotime($r['join_date']))
                : 'N/A' ?>
          </td>

          <td class="<?= (!empty($r['expiry_date']) && $r['expiry_date'] !== '0000-00-00' && strtotime($r['expiry_date']) < time()) ? 'text-danger' : '' ?>">
            <?= (!empty($r['expiry_date']) && $r['expiry_date'] !== '0000-00-00')
                ? date('d M Y', strtotime($r['expiry_date']))
                : 'No Expiry' ?>
          </td>

          <td>
            <span class="status-badge <?= $r['status'] ?>">
              <?= ucfirst($r['status']) ?>
            </span>
          </td>

          <td>
            <div class="action-btns">
              <a href="view_member.php?id=<?= $r['id'] ?>" class="btn btn-xs btn-outline" title="View">👁</a>
              <a href="edit_member.php?id=<?= $r['id'] ?>" class="btn btn-xs btn-outline" title="Edit">✏️</a>
              <a href="delete_member.php?id=<?= $r['id'] ?>" class="btn btn-xs btn-danger"
                 title="Delete"
                 onclick="return confirm('Delete this member?')">🗑</a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>

        <?php if ($total === 0): ?>
          <tr>
            <td colspan="8" class="empty-row">No members found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>