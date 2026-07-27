<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

// Stats
$counts = ['projects' => 0, 'team' => 0, 'contacts' => 0, 'new_contacts' => 0];
$recentContacts = [];
try {
    $pdo = getDB();
    $counts['projects']     = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $counts['team']         = $pdo->query("SELECT COUNT(*) FROM team_members WHERE is_active = 1")->fetchColumn();
    $counts['contacts']     = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $counts['new_contacts'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
    $recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 8")->fetchAll();
} catch (Exception $e) {}

include 'includes/admin_header.php';
?>

<div class="stat-cards">
  <div class="stat-card">
    <div class="stat-card-icon" style="background:#e8f0fe;color:#1a73e8"><i class="fas fa-th-large"></i></div>
    <div class="stat-card-body"><div class="num"><?= $counts['projects'] ?></div><div class="lbl">Total Projects</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon" style="background:#e6f4ea;color:#34a853"><i class="fas fa-users"></i></div>
    <div class="stat-card-body"><div class="num"><?= $counts['team'] ?></div><div class="lbl">Team Members</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon" style="background:#fce8e6;color:#ea4335"><i class="fas fa-envelope"></i></div>
    <div class="stat-card-body"><div class="num"><?= $counts['contacts'] ?></div><div class="lbl">Total Messages</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon" style="background:#fef7e0;color:#fbbc04"><i class="fas fa-bell"></i></div>
    <div class="stat-card-body"><div class="num"><?= $counts['new_contacts'] ?></div><div class="lbl">New Messages</div></div>
  </div>
</div>

<div class="table-card">
  <div class="table-card-header">
    <h2><i class="fas fa-envelope" style="color:#1a73e8;margin-right:8px"></i> Recent Contact Messages</h2>
    <a href="contacts.php" class="btn btn-secondary btn-sm">View All</a>
  </div>
  <?php if (!empty($recentContacts)): ?>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($recentContacts as $c): ?>
    <tr>
      <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
      <td><?= htmlspecialchars($c['email']) ?></td>
      <td><?= htmlspecialchars($c['subject'] ?? '—') ?></td>
      <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
      <td><span class="badge badge-<?= htmlspecialchars($c['status'] ?? 'new') ?>"><?= ucfirst($c['status'] ?? 'new') ?></span></td>
      <td><a href="contacts.php?view=<?= $c['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="color:#888;text-align:center;padding:32px 0;"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i> No messages yet.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
