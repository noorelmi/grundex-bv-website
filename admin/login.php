<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Already logged in
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php'); exit;
}

$error   = '';
$success = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$username || !$password) {
        $error = 'Please enter username and password.';
    } else {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $admin['id'];
                $_SESSION['admin_username']  = $admin['username'];
                header('Location: index.php'); exit;
            } else {
                $error = 'Invalid username or password. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Database connection error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login – <?= htmlspecialchars(SITE_NAME) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
    .login-card{background:#fff;border-radius:20px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 25px 60px rgba(0,0,0,0.3)}
    .login-logo{text-align:center;margin-bottom:32px}
    .login-logo img{height:56px;object-fit:contain}
    .login-logo .brand{font-size:1.6rem;font-weight:800;color:#1a1a2e;margin-top:8px}
    .login-logo .brand span{color:#c8a96e}
    .login-logo .sub{font-size:0.8rem;color:#888;letter-spacing:2px;text-transform:uppercase;margin-top:4px}
    h2{font-size:1.4rem;font-weight:700;color:#1a1a2e;margin-bottom:6px}
    .subtitle{color:#888;font-size:0.9rem;margin-bottom:28px}
    .alert{padding:12px 16px;border-radius:10px;font-size:0.9rem;margin-bottom:20px;display:flex;align-items:center;gap:10px}
    .alert-error{background:#fff0f0;color:#c0392b;border:1px solid #ffd0d0}
    .alert-success{background:#f0fff4;color:#27ae60;border:1px solid #c3e6cb}
    .form-group{margin-bottom:20px}
    label{display:block;font-size:0.85rem;font-weight:600;color:#333;margin-bottom:8px}
    .input-wrap{position:relative}
    .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#aaa;font-size:0.9rem}
    input{width:100%;padding:12px 14px 12px 40px;border:1.5px solid #e0e0e0;border-radius:10px;font-size:0.95rem;font-family:inherit;transition:border-color .2s,box-shadow .2s;outline:none}
    input:focus{border-color:#1a1a2e;box-shadow:0 0 0 3px rgba(26,26,46,0.08)}
    .btn-login{width:100%;padding:14px;background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border:none;border-radius:10px;font-size:1rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;transition:opacity .2s,transform .2s}
    .btn-login:hover{opacity:0.9;transform:translateY(-1px)}
    .back-link{text-align:center;margin-top:20px;font-size:0.85rem}
    .back-link a{color:#888;text-decoration:none}
    .back-link a:hover{color:#1a1a2e}
  </style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <img src="<?= SITE_URL ?>/assets/images/Logo.svg" alt="<?= htmlspecialchars(SITE_NAME) ?>" onerror="this.style.display='none'">
    <div class="brand">GRUNDEX <span>BV</span></div>
    <div class="sub">Admin Panel</div>
  </div>

  <h2>Welcome Back</h2>
  <p class="subtitle">Sign in to manage your website content.</p>

  <?php if ($error): ?>
  <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success === 'password_changed'): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Password changed successfully. Please sign in again.</div>
  <?php elseif ($success === 'username_changed'): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Username changed successfully. Please sign in again.</div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="form-group">
      <label for="username">Username</label>
      <div class="input-wrap">
        <i class="fas fa-user"></i>
        <input type="text" id="username" name="username" placeholder="Enter username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
      </div>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <i class="fas fa-lock"></i>
        <input type="password" id="password" name="password" placeholder="Enter password" required autocomplete="current-password">
      </div>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Sign In</button>
  </form>

  <div class="back-link"><a href="<?= SITE_URL ?>"><i class="fas fa-arrow-left"></i> Back to Website</a></div>
</div>
</body>
</html>
