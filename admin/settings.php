<?php
require_once '../config.php';
require_once 'auth_guard.php';
$pageTitle  = 'Settings';
$activePage = 'settings';

$pdo = getDB();
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Change Password
    if ($action === 'change_password') {
        $current  = $_POST['current_password'] ?? '';
        $new      = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (!$current || !$new || !$confirm) {
            $err = 'All password fields are required.';
        } elseif (strlen($new) < 6) {
            $err = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $err = 'New passwords do not match.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id=?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($current, $admin['password'])) {
                $hash = password_hash($new, PASSWORD_BCRYPT);
                $pdo->prepare("UPDATE admin_users SET password=? WHERE id=?")->execute([$hash, $_SESSION['admin_id']]);
                session_destroy();
                header('Location: login.php?msg=password_changed');
                exit;
            } else {
                $err = 'Current password is incorrect.';
            }
        }
    }

    // Change Username
    if ($action === 'change_username') {
        $new_username = trim($_POST['new_username'] ?? '');
        $confirm_pass = $_POST['confirm_password_u'] ?? '';

        if (!$new_username || !$confirm_pass) {
            $err = 'All fields are required.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $new_username)) {
            $err = 'Username must be 3–30 characters (letters, numbers, underscore only).';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id=?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($confirm_pass, $admin['password'])) {
                // Check uniqueness
                $check = $pdo->prepare("SELECT id FROM admin_users WHERE username=? AND id!=?");
                $check->execute([$new_username, $_SESSION['admin_id']]);
                if ($check->fetch()) {
                    $err = 'That username is already taken.';
                } else {
                    $pdo->prepare("UPDATE admin_users SET username=? WHERE id=?")->execute([$new_username, $_SESSION['admin_id']]);
                    session_destroy();
                    header('Location: login.php?msg=username_changed');
                    exit;
                }
            } else {
                $err = 'Password is incorrect.';
            }
        }
    }
}

include 'includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err):  ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

  <!-- Change Password -->
  <div class="form-card">
    <h2 style="font-size:1rem;font-weight:700;margin-bottom:8px;"><i class="fas fa-lock" style="color:#1a73e8;margin-right:8px"></i>Change Password</h2>
    <p style="color:#888;font-size:0.85rem;margin-bottom:24px;">After saving, you will be redirected to login with your new password.</p>
    <form method="POST" action="settings.php">
      <input type="hidden" name="action" value="change_password">
      <div class="form-group">
        <label>Current Password</label>
        <input type="password" name="current_password" required autocomplete="current-password">
      </div>
      <div class="form-group">
        <label>New Password (min. 6 characters)</label>
        <input type="password" name="new_password" required autocomplete="new-password">
      </div>
      <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Update Password</button>
    </form>
  </div>

  <!-- Change Username -->
  <div class="form-card">
    <h2 style="font-size:1rem;font-weight:700;margin-bottom:8px;"><i class="fas fa-user-edit" style="color:#34a853;margin-right:8px"></i>Change Username</h2>
    <p style="color:#888;font-size:0.85rem;margin-bottom:24px;">Current username: <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? '') ?></strong>. After saving, you will be redirected to login.</p>
    <form method="POST" action="settings.php">
      <input type="hidden" name="action" value="change_username">
      <div class="form-group">
        <label>New Username</label>
        <input type="text" name="new_username" required pattern="[a-zA-Z0-9_]{3,30}" placeholder="Letters, numbers, underscore (3–30 chars)">
      </div>
      <div class="form-group">
        <label>Confirm with Current Password</label>
        <input type="password" name="confirm_password_u" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Username</button>
    </form>
  </div>

</div>

<?php include 'includes/admin_footer.php'; ?>
