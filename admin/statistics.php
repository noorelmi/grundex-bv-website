<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Statistics';
$activePage = 'statistics';

$pdo = getDB();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id         = (int)($_POST['id'] ?? 0);
        $label      = trim($_POST['label'] ?? '');
        $value      = (int)($_POST['value'] ?? 0);
        $suffix     = trim($_POST['suffix'] ?? '+');
        $sort_order = (int)($_POST['sort_order'] ?? 0);

        if (!$label) { $err = 'Label is required.'; }
        else {
            if ($id) {
                $pdo->prepare("UPDATE statistics SET label=?,value=?,suffix=?,sort_order=? WHERE id=?")
                    ->execute([$label,$value,$suffix,$sort_order,$id]);
            } else {
                $pdo->prepare("INSERT INTO statistics (label,value,suffix,sort_order) VALUES (?,?,?,?)")
                    ->execute([$label,$value,$suffix,$sort_order]);
            }
            $msg = $id ? 'Statistic updated.' : 'Statistic added.';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) { $pdo->prepare("DELETE FROM statistics WHERE id=?")->execute([$id]); $msg = 'Statistic deleted.'; }
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editStat = null;
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM statistics WHERE id=?");
    $stmt->execute([$editId]);
    $editStat = $stmt->fetch();
}

$stats = $pdo->query("SELECT * FROM statistics ORDER BY sort_order ASC")->fetchAll();

include 'includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err):  ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="form-card">
  <h2 style="font-size:1rem;font-weight:700;margin-bottom:24px;"><?= $editStat ? 'Edit Statistic' : 'Add Statistic' ?></h2>
  <form method="POST" action="statistics.php">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editStat['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group">
        <label>Label *</label>
        <input type="text" name="label" value="<?= htmlspecialchars($editStat['label'] ?? '') ?>" placeholder="e.g. Projects Completed" required>
      </div>
      <div class="form-group">
        <label>Value *</label>
        <input type="number" name="value" value="<?= (int)($editStat['value'] ?? 0) ?>" min="0" required>
      </div>
      <div class="form-group">
        <label>Suffix</label>
        <input type="text" name="suffix" value="<?= htmlspecialchars($editStat['suffix'] ?? '+') ?>" placeholder="+ or % or empty">
      </div>
      <div class="form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="<?= (int)($editStat['sort_order'] ?? 0) ?>" min="0">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editStat ? 'Update' : 'Add Statistic' ?></button>
      <?php if ($editStat): ?>
      <a href="statistics.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="table-card">
  <div class="table-card-header">
    <h2><i class="fas fa-chart-bar" style="color:#fbbc04;margin-right:8px"></i> Statistics (<?= count($stats) ?>)</h2>
  </div>
  <?php if (!empty($stats)): ?>
  <table>
    <thead><tr><th>Label</th><th>Value</th><th>Suffix</th><th>Sort Order</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($stats as $s): ?>
    <tr>
      <td><strong><?= htmlspecialchars($s['label']) ?></strong></td>
      <td><?= (int)$s['value'] ?></td>
      <td><?= htmlspecialchars($s['suffix'] ?? '') ?></td>
      <td><?= (int)$s['sort_order'] ?></td>
      <td style="display:flex;gap:6px;">
        <a href="statistics.php?edit=<?= $s['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
        <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $s['id'] ?>">
          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="color:#888;text-align:center;padding:32px 0;">No statistics yet. Add your first one above.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
