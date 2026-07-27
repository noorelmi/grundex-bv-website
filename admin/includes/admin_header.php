<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?> – GRUNDEX BV</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:#f4f6f9;color:#333;display:flex;min-height:100vh}
    /* SIDEBAR */
    .sidebar{width:260px;background:linear-gradient(180deg,#1a1a2e 0%,#0f3460 100%);color:#fff;display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;transition:transform .3s}
    .sidebar-logo{padding:28px 24px 20px;border-bottom:1px solid rgba(255,255,255,0.1)}
    .sidebar-logo img{height:40px;object-fit:contain}
    .sidebar-logo .brand{font-size:1.2rem;font-weight:800;margin-top:8px}
    .sidebar-logo .brand span{color:#c8a96e}
    .sidebar-logo .sub{font-size:0.7rem;color:rgba(255,255,255,0.5);letter-spacing:2px;text-transform:uppercase}
    .sidebar-nav{flex:1;padding:20px 0;overflow-y:auto}
    .nav-section{padding:8px 24px 4px;font-size:0.65rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:1.5px;font-weight:600}
    .nav-item{display:flex;align-items:center;gap:12px;padding:11px 24px;color:rgba(255,255,255,0.75);text-decoration:none;font-size:0.9rem;font-weight:500;transition:all .2s;border-left:3px solid transparent}
    .nav-item:hover{background:rgba(255,255,255,0.08);color:#fff;border-left-color:rgba(200,169,110,0.5)}
    .nav-item.active{background:rgba(200,169,110,0.15);color:#c8a96e;border-left-color:#c8a96e}
    .nav-item i{width:18px;text-align:center;font-size:0.95rem}
    .sidebar-footer{padding:20px 24px;border-top:1px solid rgba(255,255,255,0.1)}
    .sidebar-footer a{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.85rem;padding:8px 0;transition:color .2s}
    .sidebar-footer a:hover{color:#fff}
    /* MAIN */
    .main-wrap{margin-left:260px;flex:1;display:flex;flex-direction:column;min-height:100vh}
    .topbar{background:#fff;padding:16px 32px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e8ecf0;position:sticky;top:0;z-index:50;box-shadow:0 1px 4px rgba(0,0,0,0.06)}
    .topbar-left{display:flex;align-items:center;gap:12px}
    .topbar h1{font-size:1.1rem;font-weight:700;color:#1a1a2e}
    .topbar-right{display:flex;align-items:center;gap:16px}
    .topbar-user{display:flex;align-items:center;gap:10px;font-size:0.85rem;color:#555}
    .topbar-user .avatar{width:34px;height:34px;background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#c8a96e;font-weight:700;font-size:0.85rem}
    .btn-topbar{padding:8px 16px;border-radius:8px;font-size:0.82rem;font-weight:600;border:none;cursor:pointer;display:flex;align-items:center;gap:6px;text-decoration:none;transition:all .2s}
    .btn-view{background:#f0f4ff;color:#1a1a2e}
    .btn-view:hover{background:#e0e8ff}
    .btn-logout{background:#fff0f0;color:#c0392b}
    .btn-logout:hover{background:#ffe0e0}
    .content{flex:1;padding:32px}
    /* CARDS */
    .stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:32px}
    .stat-card{background:#fff;border-radius:14px;padding:24px;display:flex;align-items:center;gap:16px;box-shadow:0 2px 8px rgba(0,0,0,0.06);border:1px solid #e8ecf0}
    .stat-card-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
    .stat-card-body .num{font-size:1.8rem;font-weight:800;color:#1a1a2e;line-height:1}
    .stat-card-body .lbl{font-size:0.8rem;color:#888;margin-top:4px}
    /* TABLE */
    .table-card{background:#fff;border-radius:14px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);border:1px solid #e8ecf0;margin-bottom:24px}
    .table-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px}
    .table-card-header h2{font-size:1rem;font-weight:700;color:#1a1a2e}
    table{width:100%;border-collapse:collapse;font-size:0.88rem}
    th{background:#f8f9fa;padding:10px 14px;text-align:left;font-weight:600;color:#555;font-size:0.8rem;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e8ecf0}
    td{padding:12px 14px;border-bottom:1px solid #f0f0f0;color:#333;vertical-align:middle}
    tr:last-child td{border-bottom:none}
    tr:hover td{background:#fafbfc}
    .badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:600}
    .badge-new{background:#e8f4fd;color:#2980b9}
    .badge-read{background:#f0f0f0;color:#888}
    .badge-replied{background:#e8f8f0;color:#27ae60}
    .badge-active{background:#e8f8f0;color:#27ae60}
    .badge-inactive{background:#f0f0f0;color:#888}
    /* FORMS */
    .form-card{background:#fff;border-radius:14px;padding:32px;box-shadow:0 2px 8px rgba(0,0,0,0.06);border:1px solid #e8ecf0;margin-bottom:24px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .form-group{margin-bottom:20px}
    .form-group label{display:block;font-size:0.85rem;font-weight:600;color:#333;margin-bottom:8px}
    .form-group input,.form-group select,.form-group textarea{width:100%;padding:10px 14px;border:1.5px solid #e0e0e0;border-radius:10px;font-size:0.9rem;font-family:inherit;outline:none;transition:border-color .2s}
    .form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#1a1a2e}
    .form-group textarea{min-height:120px;resize:vertical}
    .form-actions{display:flex;gap:12px;margin-top:8px}
    .btn{padding:10px 22px;border-radius:10px;font-size:0.88rem;font-weight:600;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:all .2s}
    .btn-primary{background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff}
    .btn-primary:hover{opacity:0.9}
    .btn-danger{background:#fff0f0;color:#c0392b;border:1px solid #ffd0d0}
    .btn-danger:hover{background:#ffe0e0}
    .btn-secondary{background:#f0f4ff;color:#1a1a2e;border:1px solid #d0d8f0}
    .btn-secondary:hover{background:#e0e8ff}
    .btn-sm{padding:6px 14px;font-size:0.8rem}
    .alert{padding:12px 16px;border-radius:10px;font-size:0.9rem;margin-bottom:20px;display:flex;align-items:center;gap:10px}
    .alert-success{background:#f0fff4;color:#27ae60;border:1px solid #c3e6cb}
    .alert-error{background:#fff0f0;color:#c0392b;border:1px solid #ffd0d0}
    .alert-info{background:#e8f4fd;color:#2980b9;border:1px solid #bee3f8}
    /* RESPONSIVE */
    @media(max-width:768px){
      .sidebar{transform:translateX(-100%)}
      .sidebar.open{transform:translateX(0)}
      .main-wrap{margin-left:0}
      .form-grid{grid-template-columns:1fr}
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <img src="<?= SITE_URL ?>/assets/images/Logo.svg" alt="GRUNDEX BV" onerror="this.style.display='none'">
    <div class="brand">GRUNDEX <span>BV</span></div>
    <div class="sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="<?= SITE_URL ?>/admin/index.php" class="nav-item <?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

    <div class="nav-section">Content</div>
    <a href="<?= SITE_URL ?>/admin/projects.php" class="nav-item <?= ($activePage ?? '') === 'projects' ? 'active' : '' ?>"><i class="fas fa-th-large"></i> Projects</a>
    <a href="<?= SITE_URL ?>/admin/team.php" class="nav-item <?= ($activePage ?? '') === 'team' ? 'active' : '' ?>"><i class="fas fa-users"></i> Team Members</a>
    <a href="<?= SITE_URL ?>/admin/statistics.php" class="nav-item <?= ($activePage ?? '') === 'statistics' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Statistics</a>

    <div class="nav-section">Messages</div>
    <a href="<?= SITE_URL ?>/admin/contacts.php" class="nav-item <?= ($activePage ?? '') === 'contacts' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Contact Messages</a>

    <div class="nav-section">Account</div>
    <a href="<?= SITE_URL ?>/admin/settings.php" class="nav-item <?= ($activePage ?? '') === 'settings' ? 'active' : '' ?>"><i class="fas fa-cog"></i> Settings</a>
  </nav>
  <div class="sidebar-footer">
    <a href="<?= SITE_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
    <a href="<?= SITE_URL ?>/admin/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- MAIN WRAP -->
<div class="main-wrap">
  <div class="topbar">
    <div class="topbar-left">
      <h1><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="topbar-right">
      <a href="<?= SITE_URL ?>" target="_blank" class="btn-topbar btn-view"><i class="fas fa-eye"></i> View Site</a>
      <div class="topbar-user">
        <div class="avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
        <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
      </div>
      <a href="<?= SITE_URL ?>/admin/logout.php" class="btn-topbar btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
  <div class="content">
