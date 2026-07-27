<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Contact Messages';
$activePage = 'contacts';

$pdo = getDB();
$msg = '';

// Mark as read / replied / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id) {
        if ($action === 'read')    $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([$id]);
        if ($action === 'replied') $pdo->prepare("UPDATE contacts SET status='replied' WHERE id=?")->execute([$id]);
        if ($action === 'delete')  $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
        $msg = 'Updated successfully.';
    }
}

$viewId = (int)($_GET['view'] ?? 0);
$viewContact = null;
if ($viewId) {
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id=?");
    $stmt->execute([$viewId]);
    $viewContact = $stmt->fetch();
    // Auto-mark as read
    if ($viewContact && $viewContact['status'] === 'new') {
        $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([$viewId]);
        $viewContact['status'] = 'read';
    }
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();

include 'includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<?php if ($viewContact): ?>
<div class="form-card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <h2 style="font-size:1.1rem;font-weight:700;">Message from <?= htmlspecialchars($viewContact['name']) ?></h2>
    <a href="contacts.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to List</a>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
    <div><strong>Name:</strong><br><?= htmlspecialchars($viewContact['name']) ?></div>
    <div><strong>Email:</strong><br><a href="mailto:<?= htmlspecialchars($viewContact['email']) ?>"><?= htmlspecialchars($viewContact['email']) ?></a></div>
    <div><strong>Phone:</strong><br><?= htmlspecialchars($viewContact['phone'] ?? '—') ?></div>
    <div><strong>Subject:</strong><br><?= htmlspecialchars($viewContact['subject'] ?? '—') ?></div>
    <div><strong>Date:</strong><br><?= date('d M Y H:i', strtotime($viewContact['created_at'])) ?></div>
    <div><strong>Status:</strong><br><span class="badge badge-<?= $viewContact['status'] ?>"><?= ucfirst($viewContact['status']) ?></span></div>
  </div>
  <div style="background:#f8f9fa;border-radius:10px;padding:20px;margin-bottom:24px;">
    <strong>Message:</strong>
    <p style="margin-top:8px;line-height:1.7;"><?= nl2br(htmlspecialchars($viewContact['message'])) ?></p>
  </div>
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <a href="mailto:<?= htmlspecialchars($viewContact['email']) ?>" class="btn btn-primary"><i class="fas fa-reply"></i> Reply by Email</a>
    <form method="POST" style="display:inline">
      <input type="hidden" name="id" value="<?= $viewContact['id'] ?>">
      <input type="hidden" name="action" value="replied">
      <button type="submit" class="btn btn-secondary"><i class="fas fa-check"></i> Mark as Replied</button>
    </form>
    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this message?')">
      <input type="hidden" name="id" value="<?= $viewContact['id'] ?>">
      <input type="hidden" name="action" value="delete">
      <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="table-card">
  <div class="table-card-header">
    <h2><i class="fas fa-envelope" style="color:#1a73e8;margin-right:8px"></i> All Messages (<?= count($contacts) ?>)</h2>
  </div>
  <?php if (!empty($contacts)): ?>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($contacts as $c): ?>
    <tr style="<?= $c['status'] === 'new' ? 'font-weight:600;' : '' ?>">
      <td><?= htmlspecialchars($c['name']) ?></td>
      <td><?= htmlspecialchars($c['email']) ?></td>
      <td><?= htmlspecialchars($c['subject'] ?? '—') ?></td>
      <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
      <td><span class="badge badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span></td>
      <td style="display:flex;gap:6px;flex-wrap:wrap;">
        <a href="contacts.php?view=<?= $c['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
        <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
          <input type="hidden" name="id" value="<?= $c['id'] ?>">
          <input type="hidden" name="action" value="delete">
          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="color:#888;text-align:center;padding:32px 0;"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i> No messages yet.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
