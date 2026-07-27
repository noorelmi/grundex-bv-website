<?php
// includes/header.php - GRUNDEX BV
if (!isset($pageTitle))       $pageTitle       = 'GRUNDEX BV - Real Estate Development & Facility Management';
if (!isset($pageDescription)) $pageDescription = 'GRUNDEX BV offers Development & Renovation, Facility Management, and Real Estate Consulting across Belgium and Germany.';
$currentLang = $_SESSION['lang'] ?? 'en';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <meta name="theme-color" content="#253f88">
  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($pageTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
  <meta property="og:type"        content="website">
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Google Fonts: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Tailwind CSS (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary:   '#253f88',
            secondary: '#9f3288',
          },
          fontFamily: {
            sans: ['Poppins', 'sans-serif'],
          },
        }
      }
    }
  </script>

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/assets/images/Logo.svg">
</head>
<body class="">
<!-- Mobile nav overlay -->
<div class="nav-overlay" id="navOverlay"></div>
<!-- Lightbox -->
<div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:9999;align-items:center;justify-content:center;">
  <button id="lightboxClose" style="position:absolute;top:1rem;right:1.5rem;color:#fff;font-size:2rem;background:none;border:none;cursor:pointer;">&times;</button>
  <img id="lightboxImg" src="" alt="" style="max-width:90vw;max-height:90vh;border-radius:8px;object-fit:contain;">
</div>
<?php include __DIR__ . '/navbar.php'; ?>
