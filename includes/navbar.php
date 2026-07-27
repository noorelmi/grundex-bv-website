<?php
// navbar.php - main navigation bar
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
// Always read lang from session (already set by getLang() in each page)
$currentLang = $_SESSION['lang'] ?? 'en';
// Build current page URL without lang param for language switcher
$currentPageFile = basename($_SERVER['PHP_SELF']);
$langs = [
    'en' => ['flag' => 'gb', 'label' => 'EN'],
    'fr' => ['flag' => 'fr', 'label' => 'FR'],
    'nl' => ['flag' => 'nl', 'label' => 'NL'],
    'de' => ['flag' => 'de', 'label' => 'DE'],
];
// Make sure $t is available (fallback if not passed from parent)
if (!isset($t)) {
    $t = function_exists('getTranslations') ? getTranslations($currentLang) : [];
}
?>
<nav id="navbar" class="transparent">
  <div class="container">
    <div class="navbar-inner">

    <!-- Logo -->
    <a href="<?= SITE_URL ?>/index.php" class="nav-logo">
      <img src="<?= SITE_URL ?>/<?= LOGO_PATH ?>" alt="GRUNDEX BV" width="40" height="40" style="height:40px;width:auto;display:inline-block;vertical-align:middle;margin-right:8px;" onerror="this.style.display='none'">
      <span class="nav-logo-text"><strong>GRUNDEX</strong> <span>BV</span></span>
    </a>

    <!-- Desktop Nav Links -->
    <ul class="nav-menu" id="navMenu">
      <li><a href="<?= SITE_URL ?>/index.php?lang=<?= $currentLang ?>"    class="nav-link <?= $currentPage==='index'    ? 'active':'' ?>"><?= $t['nav_home']     ?? 'Home' ?></a></li>
      <li><a href="<?= SITE_URL ?>/about.php?lang=<?= $currentLang ?>"    class="nav-link <?= $currentPage==='about'    ? 'active':'' ?>"><?= $t['nav_about']    ?? 'About' ?></a></li>
      <li><a href="<?= SITE_URL ?>/services.php?lang=<?= $currentLang ?>" class="nav-link <?= $currentPage==='services' ? 'active':'' ?>"><?= $t['nav_services'] ?? 'Our Services' ?></a></li>
      <li><a href="<?= SITE_URL ?>/projects.php?lang=<?= $currentLang ?>" class="nav-link <?= $currentPage==='projects' ? 'active':'' ?>"><?= $t['nav_projects'] ?? 'Projects' ?></a></li>
      <li><a href="<?= SITE_URL ?>/contact.php?lang=<?= $currentLang ?>"  class="nav-link <?= $currentPage==='contact'  ? 'active':'' ?>"><?= $t['nav_contact']  ?? 'Contact Us' ?></a></li>
      <!-- Language Switcher inside menu -->
      <li>
        <div class="lang-switcher">
          <?php foreach ($langs as $code => $info): ?>
            <a href="<?= SITE_URL ?>/<?= $currentPageFile ?>?lang=<?= $code ?>" class="lang-btn <?= $currentLang===$code ? 'active':'' ?>" title="<?= strtoupper($code) ?>">
              <img src="https://flagcdn.com/20x15/<?= $info['flag'] ?>.png"
                   srcset="https://flagcdn.com/40x30/<?= $info['flag'] ?>.png 2x"
                   width="20" height="15"
                   class="lang-flag-img"
                   alt="<?= $info['label'] ?>">
              <span><?= $info['label'] ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </li>
    </ul>

    <!-- Mobile Toggle -->
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>

    </div>
  </div>
</nav>
