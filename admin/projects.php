<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Projects';
$activePage = 'projects';

$pdo = getDB();
$msg = $err = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $location    = trim($_POST['location'] ?? '');
        $year        = trim($_POST['year'] ?? '');
        $image       = trim($_POST['image'] ?? '');
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;

        if (!$title) { $err = 'Title is required.'; }
        else {
            if ($id) {
                $pdo->prepare("UPDATE projects SET title=?,description=?,category=?,location=?,year=?,image=?,is_featured=?,updated_at=NOW() WHERE id=?")
                    ->execute([$title,$description,$category,$location,$year,$image,$is_featured,$id]);
            } else {
                $pdo->prepare("INSERT INTO projects (title,description,category,location,year,image,is_featured,created_at,updated_at) VALUES (?,?,?,?,?,?,?,NOW(),NOW())")
                    ->execute([$title,$description,$category,$location,$year,$image,$is_featured]);
            }
            $msg = $id ? 'Project updated.' : 'Project added.';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) { $pdo->prepare("DELETE FROM projects WHERE id=?")->execute([$id]); $msg = 'Project deleted.'; }
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$editProject = null;
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id=?");
    $stmt->execute([$editId]);
    $editProject = $stmt->fetch();
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();

include 'includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err):  ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- ADD / EDIT FORM -->
<div class="form-card">
  <h2 style="font-size:1rem;font-weight:700;margin-bottom:24px;"><?= $editProject ? 'Edit Project' : 'Add New Project' ?></h2>
  <form method="POST" action="projects.php">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editProject['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group">
        <label>Title *</label>
        <input type="text" name="title" value="<?= htmlspecialchars($editProject['title'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category">
          <option value="">Select category</option>
          <?php foreach (['Development','Facility Management','Consulting','Other'] as $cat): ?>
          <option value="<?= $cat ?>" <?= ($editProject['category'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" value="<?= htmlspecialchars($editProject['location'] ?? '') ?>" placeholder="e.g. Brussels, Belgium">
      </div>
      <div class="form-group">
        <label>Year</label>
        <input type="text" name="year" value="<?= htmlspecialchars($editProject['year'] ?? '') ?>" placeholder="e.g. 2024">
      </div>
    </div>
    <div class="form-group">
      <label>Image URL</label>
      <input type="text" name="image" value="<?= htmlspecialchars($editProject['image'] ?? '') ?>" placeholder="https://... or assets/images/projects/...">
    </div>
    <div class="form-group">
      <label>Description</label>
      <textarea name="description"><?= htmlspecialchars($editProject['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group" style="display:flex;align-items:center;gap:10px;">
      <input type="checkbox" id="is_featured" name="is_featured" value="1" <?= ($editProject['is_featured'] ?? 0) ? 'checked' : '' ?> style="width:auto;accent-color:#1a1a2e;">
      <label for="is_featured" style="margin:0;cursor:pointer;">Show on Homepage (Featured)</label>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editProject ? 'Update Project' : 'Add Project' ?></button>
      <?php if ($editProject): ?>
      <a href="projects.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- LIST -->
<div class="table-card">
  <div class="table-card-header">
    <h2><i class="fas fa-th-large" style="color:#1a73e8;margin-right:8px"></i> All Projects (<?= count($projects) ?>)</h2>
  </div>
  <?php if (!empty($projects)): ?>
  <table>
    <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Location</th><th>Year</th><th>Featured</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($projects as $p): ?>
    <tr>
      <td><img src="<?= htmlspecialchars($p['image'] ?? '') ?>" style="width:60px;height:45px;object-fit:cover;border-radius:6px;" onerror="this.src='https://via.placeholder.com/60x45?text=No+Img'"></td>
      <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
      <td><?= htmlspecialchars($p['category'] ?? '—') ?></td>
      <td><?= htmlspecialchars($p['location'] ?? '—') ?></td>
      <td><?= htmlspecialchars($p['year'] ?? '—') ?></td>
      <td><?= $p['is_featured'] ? '<span class="badge badge-active">Yes</span>' : '<span class="badge badge-inactive">No</span>' ?></td>
      <td style="display:flex;gap:6px;">
        <a href="projects.php?edit=<?= $p['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
        <form method="POST" style="display:inline" onsubmit="return confirm('Delete this project?')">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="color:#888;text-align:center;padding:32px 0;">No projects yet. Add your first project above.</p>
  <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
