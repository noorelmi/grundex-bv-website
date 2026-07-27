<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Team Members';
$activePage = 'team';

$pdo = getDB();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id         = (int)($_POST['id'] ?? 0);
        $name       = trim($_POST['name'] ?? '');
        $role       = trim($_POST['role'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $linkedin   = trim($_POST['linkedin'] ?? '');
        $image      = trim($_POST['image'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_active  = isset($_POST['is_active']) ? 1 : 0;

        if (!$name || !$role) { $err = 'Name and Role are required.'; }
        else {
            if ($id) {
                $pdo->prepare("UPDATE team_members SET name=?,role=?,email=?,linkedin=?,image=?,sort_order=?,is_active=? WHERE id=?")
                    ->execute([$name,$role,$email,$linkedin,$image,$sort_order,$is_active,$id]);
            } else {
                $pdo->prepare("INSERT INTO team_members (name,role,email,linkedin,image,sort_order,is_active) VALUES (?,?,?,?,?,?,?)")
                    ->execute([$name,$role,$email,$linkedin,$image,$sort_order,$is_active]);
            }
            $msg = $id ? 'Team member updated.' : 'Team member added.';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) { $pdo->prepare("DELETE FROM team_members WHERE id=?")->execute([$id]); $msg = 'Team member deleted.'; }
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editMember = null;
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM team_members WHERE id=?");
    $stmt->execute([$editId]);
    $editMember = $stmt->fetch();
}

$members = $pdo->query("SELECT * FROM team_members ORDER BY sort_order ASC, id ASC")->fetchAll();

include 'includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err):  ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="form-card">
  <h2 style="font-size:1rem;font-weight:700;margin-bottom:24px;"><?= $editMember ? 'Edit Team Member' : 'Add Team Member' ?></h2>
  <form method="POST" action="team.php">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editMember['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group">
        <label>Full Name *</label>
        <input type="text" name="name" value="<?= htmlspecialchars($editMember['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Role / Position *</label>
        <input type="text" name="role" value="<?= htmlspecialchars($editMember['role'] ?? '') ?>" placeholder="e.g. Project Manager" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($editMember['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>LinkedIn URL</label>
        <input type="url" name="linkedin" value="<?= htmlspecialchars($editMember['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
      </div>
      <div class="form-group">
        <label>Photo URL</label>
        <input type="text" name="image" value="<?= htmlspecialchars($editMember['image'] ?? '') ?>" placeholder="https://... or assets/images/team/...">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="<?= (int)($editMember['sort_order'] ?? 0) ?>" min="0">
      </div>
    </div>
    <div class="form-group" style="display:flex;align-items:center;gap:10px;">
      <input type="checkbox" id="is_active" name="is_active" value="1" <?= ($editMember['is_active'] ?? 1) ? 'checked' : '' ?> style="width:auto;accent-color:#1a1a2e;">
      <label for="is_active" style="margin:0;cursor:pointer;">Active (visible on website)</label>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editMember ? 'Update Member' : 'Add Member' ?></button>
      <?php if ($editMember): ?>
      <a href="team.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="table-card">
  <div class="table-card-header">
    <h2><i class="fas fa-users" style="color:#34a853;margin-right:8px"></i> Team Members (<?= count($members) ?>)</h2>
  </div>
  <?php if (!empty($members)): ?>
  <table>
    <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Email</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($members as $m): ?>
    <tr>
      <td><img src="<?= htmlspecialchars($m['image'] ?? '') ?>" style="width:44px;height:44px;object-fit:cover;border-radius:50%;" onerror="this.src='https://via.placeholder.com/44?text=?'"></td>
      <td><strong><?= htmlspecialchars($m['name']) ?></strong></td>
      <td><?= htmlspecialchars($m['role']) ?></td>
      <td><?= htmlspecialchars($m['email'] ?? '—') ?></td>
      <td><?= (int)$m['sort_order'] ?></td>
      <td><?= $m['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></td>
      <td style="display:flex;gap:6px;">
        <a href="team.php?edit=<?= $m['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
        <form method="POST" style="display:inline" onsubmit="return confirm('Delete this member?')">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $m['id'] ?>">
          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="color:#888;text-align:center;padding:32px 0;">No team members yet. Add your first member above.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
