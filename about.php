<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_images.php';
$lang = getLang();
$t    = getTranslations($lang);
$activePage  = 'about';
$pageTitle   = 'About Us - GRUNDEX BV';
$pageDescription = 'GRUNDEX BV - Real Estate Development, Facility Management & Consulting in Belgium.';
include __DIR__ . '/includes/header.php';
?>

<!-- ── PAGE HERO ──────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="page-hero-bg" style="background-image:url('<?= IMG_ABOUT_HERO_BG ?>')"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb">
      <a href="<?= SITE_URL ?>/index.php?lang=<?= $lang ?>"><?= $t['home'] ?? 'Home' ?></a>
      <span class="sep"><i class="fas fa-chevron-right" style="font-size:0.7rem;"></i></span>
      <span><?= $t['about_breadcrumb'] ?? 'About' ?></span>
    </div>
    <h1 class="page-hero-title animate-fade-up"><?= $t['about_hero_title'] ?? 'About GRUNDEX BV' ?></h1>
    <p class="page-hero-subtitle animate-fade-up delay-1"><?= $t['about_hero_subtitle'] ?? 'A dynamic real estate firm dedicated to excellence across Belgium and Germany.' ?></p>
  </div>
</section>

<!-- ── WHO WE ARE ─────────────────────────────────────────────── -->
<section class="section-padding">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">

      <!-- Text -->
      <div class="reveal">
        <span class="section-badge"><?= $t['about_who_badge'] ?? 'Who We Are' ?></span>
        <h2 class="section-title"><?= $t['about_who_title'] ?? 'Building the Future, Honoring the Past' ?></h2>
        <div class="gradient-divider"></div>
        <p><?= $t['about_who_p1'] ?? 'GRUNDEX BV is a dynamic real estate firm dedicated to creating and maintaining high-quality living spaces that stand the test of time.' ?></p>
        <p><?= $t['about_who_p2'] ?? 'Our Managing Partner, Abdul Khabir Shirzad, previously founded and successfully led EU Mobility in Belgium and EU Mobi in Germany.' ?></p>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:1.5rem;">
          <a href="<?= SITE_URL ?>/projects.php?lang=<?= $lang ?>" class="btn btn-primary">
            <i class="fas fa-th-large"></i> <?= $t['our_projects'] ?? 'Our Projects' ?>
          </a>
          <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-outline-primary">
            <i class="fas fa-envelope"></i> <?= $t['contact_us'] ?? 'Contact Us' ?>
          </a>
        </div>
      </div>

      <!-- Image -->
      <div class="reveal delay-2">
        <img src="<?= IMG_ABOUT_WHO ?>"
             alt="About GRUNDEX BV"
             style="width:100%;border-radius:20px;box-shadow:0 20px 60px rgba(37,63,136,0.2);"
             onerror="this.src='<?= IMG_ABOUT_WHO ?>'">
      </div>

    </div>
  </div>
</section>

<!-- ── MISSION / VISION / GOALS ──────────────────────────────── -->
<section class="section-padding bg-light">
  <div class="container">
    <div class="grid grid-auto-3">

      <div class="reveal" style="background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 20px rgba(37,63,136,0.08);border-top:4px solid var(--primary);">
        <div style="width:52px;height:52px;border-radius:12px;background:var(--gradient-main);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
          <i class="fas fa-bullseye" style="color:#fff;font-size:1.2rem;"></i>
        </div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['about_mission_title'] ?? 'Our Mission' ?></h3>
        <p style="font-size:0.92rem;"><?= $t['about_mission_text'] ?? 'To provide fully integrated real estate solutions that create lasting value for our clients.' ?></p>
      </div>

      <div class="reveal delay-2" style="background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 20px rgba(37,63,136,0.08);border-top:4px solid var(--secondary);">
        <div style="width:52px;height:52px;border-radius:12px;background:var(--gradient-main);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
          <i class="fas fa-eye" style="color:#fff;font-size:1.2rem;"></i>
        </div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['about_vision_title'] ?? 'Our Vision' ?></h3>
        <p style="font-size:0.92rem;"><?= $t['about_vision_text'] ?? 'To be the most trusted and respected real estate firm in the Benelux and German markets.' ?></p>
      </div>

      <div class="reveal delay-3" style="background:#fff;border-radius:20px;padding:2rem;box-shadow:0 4px 20px rgba(37,63,136,0.08);border-top:4px solid var(--primary);">
        <div style="width:52px;height:52px;border-radius:12px;background:var(--gradient-main);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;">
          <i class="fas fa-flag-checkered" style="color:#fff;font-size:1.2rem;"></i>
        </div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['about_goals_title'] ?? 'Our Goals' ?></h3>
        <p style="font-size:0.92rem;"><?= $t['about_goals_text'] ?? 'To expand our portfolio of completed projects, strengthen our presence in key markets.' ?></p>
      </div>

    </div>
  </div>
</section>

<!-- ── OUR VALUES ─────────────────────────────────────────────── -->
<section class="section-padding">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-badge"><?= $t['about_values_badge'] ?? 'Our Values' ?></span>
      <h2 class="section-title"><?= $t['about_values_title'] ?? 'The Principles That Guide Us' ?></h2>
      <div class="gradient-divider center"></div>
    </div>

    <div class="grid grid-auto-4">

      <div class="value-card reveal">
        <div class="value-icon"><i class="fas fa-star"></i></div>
        <h4><?= $t['value_excellence'] ?? 'Excellence' ?></h4>
        <p style="font-size:0.9rem;"><?= $t['value_excellence_desc'] ?? 'We are committed to delivering the highest quality in every project we undertake.' ?></p>
      </div>

      <div class="value-card reveal delay-1">
        <div class="value-icon"><i class="fas fa-handshake"></i></div>
        <h4><?= $t['value_integrity'] ?? 'Integrity' ?></h4>
        <p style="font-size:0.9rem;"><?= $t['value_integrity_desc'] ?? 'We operate with complete transparency and honesty in all our business relationships.' ?></p>
      </div>

      <div class="value-card reveal delay-2">
        <div class="value-icon"><i class="fas fa-lightbulb"></i></div>
        <h4><?= $t['value_innovation'] ?? 'Innovation' ?></h4>
        <p style="font-size:0.9rem;"><?= $t['value_innovation_desc'] ?? 'We continuously seek new and better ways to serve our clients and improve our processes.' ?></p>
      </div>

      <div class="value-card reveal delay-3">
        <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
        <h4><?= $t['value_reliability'] ?? 'Reliability' ?></h4>
        <p style="font-size:0.9rem;"><?= $t['value_reliability_desc'] ?? 'We deliver on our promises, on time and within budget, every single time.' ?></p>
      </div>

    </div>
  </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────────── -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content reveal">
      <h2 class="cta-title"><?= $t['ready_start_project'] ?? 'Ready to Start Your Project?' ?></h2>
      <p class="cta-subtitle"><?= $t['cta_subtitle'] ?? 'Contact us today for a free consultation and let us bring your vision to life.' ?></p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-primary btn-lg">
          <i class="fas fa-envelope"></i> <?= $t['get_in_touch'] ?? 'Get In Touch' ?>
        </a>
        <a href="<?= SITE_URL ?>/projects.php?lang=<?= $lang ?>" class="btn btn-outline btn-lg">
          <i class="fas fa-th-large"></i> <?= $t['view_all_projects'] ?? 'View Our Projects' ?>
        </a>
      </div>
    </div>
  </div>
</section>



<?php include __DIR__ . '/includes/footer.php'; ?>
