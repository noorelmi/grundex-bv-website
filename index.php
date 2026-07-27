<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_images.php';
$lang = getLang();
$t    = getTranslations($lang);
$activePage  = 'home';
$pageTitle   = 'GRUNDEX BV - Real Estate Development & Facility Management';
$pageDescription = 'GRUNDEX BV - Real Estate Development, Facility Management & Consulting in Belgium.';
include __DIR__ . '/includes/header.php';
?>

<!-- ── HERO SECTION (Static + Video Playlist) ───────────────── -->
<?php
// Load gallery images from assets/images/gallery/
$galleryDir = __DIR__ . '/assets/images/gallery/';
$galleryImages = [];
if (is_dir($galleryDir)) {
    $allowed = ['jpg','jpeg','png','webp','gif'];
    foreach (scandir($galleryDir) as $f) {
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) $galleryImages[] = $f;
    }
    sort($galleryImages);
}
// Load videos from assets/videos/
$videosDir = __DIR__ . '/assets/videos/';
$heroVideos = [];
if (is_dir($videosDir)) {
    $vAllowed = ['mp4','webm','ogg'];
    foreach (scandir($videosDir) as $vf) {
        $vext = strtolower(pathinfo($vf, PATHINFO_EXTENSION));
        if (in_array($vext, $vAllowed)) $heroVideos[] = $vf;
    }
    sort($heroVideos);
}
?>
<section class="hero">
  <div class="hero-bg" style="background-image: url('<?= IMG_HERO_BG ?>');"></div>
  <div class="hero-overlay"></div>
  <div class="hero-slide-inner">
    <div class="container">
      <div class="hero-content-wrap">
        <!-- Text Side -->
        <div class="hero-text">
          <div class="hero-badge"><i class="fas fa-building"></i> <?= htmlspecialchars(SITE_NAME) ?></div>
          <h1 class="hero-title"><?= $t['hero_title'] ?? 'Real Estate Development &<br>Facility Management' ?></h1>
          <p class="hero-subtitle"><?= $t['hero_subtitle'] ?? 'Your trusted partner for real estate development, facility management and consulting in Belgium.' ?></p>
          <div class="hero-actions">
            <a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>" class="btn btn-primary"><i class="fas fa-hard-hat"></i> <?= $t['our_services'] ?? 'Our Services' ?></a>
            <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-outline"><i class="fas fa-envelope"></i> <?= $t['contact_us'] ?? 'Contact Us' ?></a>
          </div>
        </div>
        <!-- Video Side -->
        <div class="hero-video-panel">
          <div class="hero-video-wrap">
            <?php if (!empty($heroVideos)): ?>
            <video id="heroVideoPlayer" autoplay muted playsinline style="width:100%;height:100%;object-fit:cover;display:block;">
              <source id="heroVideoSource" src="<?= SITE_URL ?>/assets/videos/<?= htmlspecialchars($heroVideos[0]) ?>" type="video/mp4">
            </video>
            <?php else: ?>
            <div style="width:100%;height:100%;background:rgba(37,63,136,0.3);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.9rem;"><i class="fas fa-video" style="margin-right:8px;"></i> Add videos to assets/videos/</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php if (!empty($heroVideos)): ?>
  <script>
  (function(){
    var videos = <?= json_encode(array_values($heroVideos)) ?>;
    var baseUrl = '<?= SITE_URL ?>/assets/videos/';
    var player  = document.getElementById('heroVideoPlayer');
    var source  = document.getElementById('heroVideoSource');
    var idx = 0;
    if (!player) return;
    player.addEventListener('ended', function(){
      idx = (idx + 1) % videos.length;
      source.src = baseUrl + videos[idx];
      player.load();
      player.play();
    });
  })();
  </script>
  <?php endif; ?>
</section>

<!-- ── GALLERY CAROUSEL ──────────────────────────────────────── -->
<section class="gallery-carousel-section">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-badge"><?= $t['gallery_badge'] ?? 'Our Work' ?></span>
      <h2 class="section-title"><?= $t['gallery_title'] ?? 'Project Gallery' ?></h2>
    </div>
  </div>
  <div class="gallery-track-wrap">
    <div class="gallery-track" style="overflow-x: auto; scrollbar-width: none; -ms-overflow-style: none; padding: 8px 24px;">
      <?php
      $placeholderUrls = [
        'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=400&q=80',
        'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=400&q=80',
        'https://images.unsplash.com/photo-1554469384-e58fac16e23a?w=400&q=80',
        'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=400&q=80',
        'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=400&q=80',
        'https://images.unsplash.com/photo-1523217582562-09d0def993a6?w=400&q=80',
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=400&q=80',
        'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&q=80',
        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400&q=80',
        'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?w=400&q=80',
        'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=400&q=80',
        'https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4?w=400&q=80',
      ];
      if (!empty($galleryImages)) {
        foreach ($galleryImages as $img): ?>
          <div class="gallery-item">
            <img src="<?= SITE_URL ?>/assets/images/gallery/<?= htmlspecialchars($img) ?>" alt="Gallery" loading="lazy">
          </div>
        <?php endforeach;
      } else {
        foreach ($placeholderUrls as $url): ?>
          <div class="gallery-item">
            <img src="<?= $url ?>" alt="Gallery" loading="lazy">
          </div>
        <?php endforeach;
      }
      ?>
    </div>
  </div>
</section>

<!-- ── ABOUT SECTION ─────────────────────────────────────────── -->
<section class="section-padding bg-light">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;" class="reveal">

      <!-- Image -->
      <div style="position:relative;">
        <img src="<?= IMG_HOME_ABOUT ?>"
             alt="About GRUNDEX BV"
             style="width:100%;border-radius:20px;box-shadow:0 20px 60px rgba(37,63,136,0.2);"
             onerror="this.src='<?= IMG_HOME_ABOUT ?>'">
        <!-- Floating badge -->
        <div style="position:absolute;bottom:-20px;right:-20px;background:var(--gradient-main);color:#fff;border-radius:16px;padding:1.25rem 1.5rem;box-shadow:0 10px 30px rgba(37,63,136,0.4);text-align:center;">
          <div style="font-size:2rem;font-weight:900;line-height:1;">3+</div>
          <div style="font-size:0.8rem;font-weight:600;opacity:0.9;"><?= $t['home_about_years'] ?? 'Years Experience' ?></div>
        </div>
      </div>

      <!-- Text -->
      <div>
        <span class="section-badge"><?= $t['home_about_badge'] ?? 'About GRUNDEX BV' ?></span>
        <h2 class="section-title"><?= $t['home_about_title'] ?? 'A Legacy of Excellence in Real Estate' ?></h2>
        <div class="gradient-divider"></div>
        <p><?= $t['home_about_p1'] ?? 'GRUNDEX BV is a dynamic real estate firm dedicated to creating and maintaining high-quality living spaces that stand the test of time.' ?></p>
        <p><?= $t['home_about_p2'] ?? 'Our strength lies in our deep-rooted experience in the Belgian and German markets.' ?></p>
        <a href="<?= SITE_URL ?>/about.php?lang=<?= $lang ?>" class="btn btn-primary">
          <i class="fas fa-arrow-right"></i> <?= $t['learn_more_about_us'] ?? 'Learn More About Us' ?>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ── SERVICES SECTION ──────────────────────────────────────── -->
<section class="section-padding">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-badge"><?= $t['home_services_badge'] ?? 'What We Do' ?></span>
      <h2 class="section-title"><?= $t['home_services_title'] ?? 'Our Core Services' ?></h2>
      <div class="gradient-divider center"></div>
      <p class="section-subtitle"><?= $t['home_services_subtitle'] ?? 'We offer a fully integrated approach to property management and development.' ?></p>
    </div>

    <div class="grid grid-auto-3">

      <!-- Service 1 -->
      <div class="service-card reveal">
        <div class="service-icon"><i class="fas fa-hard-hat"></i></div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['service_dev_title'] ?? 'Development &amp; Renovation' ?></h3>
        <p style="font-size:0.92rem;color:var(--text-body);margin-bottom:1.5rem;"><?= $t['service_dev_desc'] ?? 'From ground-up new constructions to the meticulous renovation of urban properties, we manage the entire lifecycle of a project.' ?></p>
        <a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#development" class="btn btn-outline-primary btn-sm">
          <?= $t['learn_more'] ?? 'Learn More' ?> <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <!-- Service 2 -->
      <div class="service-card reveal delay-2">
        <div class="service-icon"><i class="fas fa-cogs"></i></div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['service_fac_title'] ?? 'Facility Management' ?></h3>
        <p style="font-size:0.92rem;color:var(--text-body);margin-bottom:1.5rem;"><?= $t['service_fac_desc'] ?? 'We go beyond construction to offer comprehensive facility management.' ?></p>
        <a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#facility" class="btn btn-outline-primary btn-sm">
          <?= $t['learn_more'] ?? 'Learn More' ?> <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <!-- Service 3 -->
      <div class="service-card reveal delay-3">
        <div class="service-icon"><i class="fas fa-chart-line"></i></div>
        <h3 style="font-size:1.2rem;margin-bottom:0.75rem;"><?= $t['service_con_title'] ?? 'Real Estate Consulting' ?></h3>
        <p style="font-size:0.92rem;color:var(--text-body);margin-bottom:1.5rem;"><?= $t['service_con_desc'] ?? 'Leveraging our extensive market knowledge in Belgium and Germany, we provide strategic consulting services.' ?></p>
        <a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#consulting" class="btn btn-outline-primary btn-sm">
          <?= $t['learn_more'] ?? 'Learn More' ?> <i class="fas fa-arrow-right"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ── STATISTICS SECTION ────────────────────────────────────── -->
<section class="stats-section">
  <div class="container">
    <div class="text-center" style="margin-bottom:2.5rem;">
      <span class="section-badge" style="background:rgba(255,255,255,0.15);color:#fff;border-color:rgba(255,255,255,0.3);">
        <?= $t['stats_badge'] ?? 'Our Achievements' ?>
      </span>
      <h2 style="color:#fff;font-size:clamp(1.6rem,3vw,2.4rem);font-weight:800;margin-top:0.5rem;">
        <?= $t['stats_heading'] ?? 'Numbers That Speak for Themselves' ?>
      </h2>
    </div>

    <div class="grid grid-auto-4">
      <div class="stat-item reveal">
        <div class="stat-icon"><i class="fas fa-smile"></i></div>
        <div class="stat-number" data-target="3">0</div>
        <div class="stat-label"><?= $t['stats_clients'] ?? 'Happy Clients' ?></div>
      </div>
      <div class="stat-item reveal">
        <div class="stat-icon"><i class="fas fa-building"></i></div>
        <div class="stat-number" data-target="4">0</div>
        <div class="stat-label"><?= $t['stats_projects'] ?? 'Projects Completed' ?></div>
      </div>
      <div class="stat-item reveal">
        <div class="stat-icon"><i class="fas fa-thumbs-up"></i></div>
        <div class="stat-number" data-target="95">0</div>
        <div class="stat-label"><?= $t['stats_feedback'] ?? 'Positive Feedback' ?></div>
      </div>
      <div class="stat-item reveal">
        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-number" data-target="3">0</div>
        <div class="stat-label"><?= $t['stats_years'] ?? 'Years Experience' ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ── WHY CHOOSE US ─────────────────────────────────────────── -->
<section class="section-padding bg-light">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">

      <!-- Left: Text -->
      <div class="reveal">
        <span class="section-badge"><?= $t['why_badge'] ?? 'Why Choose Us' ?></span>
        <h2 class="section-title"><?= $t['why_title'] ?? 'Excellence in Every Project' ?></h2>
        <div class="gradient-divider"></div>
        <p style="margin-bottom:2rem;"><?= $t['why_subtitle'] ?? 'We bring together expertise, innovation, and dedication to deliver outstanding results.' ?></p>

        <div style="display:flex;flex-direction:column;gap:0.5rem;">
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-trophy"></i></div>
            <div class="why-content">
              <h4><?= $t['why_item1_title'] ?? 'Proven Track Record' ?></h4>
              <p><?= $t['why_item1_desc'] ?? 'A portfolio of successfully completed projects across Belgium and Germany, with total values exceeding €3 million.' ?></p>
            </div>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-layer-group"></i></div>
            <div class="why-content">
              <h4><?= $t['why_item2_title'] ?? 'Integrated Approach' ?></h4>
              <p><?= $t['why_item2_desc'] ?? 'From initial consulting through construction to ongoing facility management, we handle every stage under one roof.' ?></p>
            </div>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-map-marked-alt"></i></div>
            <div class="why-content">
              <h4><?= $t['why_item3_title'] ?? 'Market Expertise' ?></h4>
              <p><?= $t['why_item3_desc'] ?? 'Deep-rooted knowledge of the Belgian and German real estate markets, ensuring informed decisions at every step.' ?></p>
            </div>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-medal"></i></div>
            <div class="why-content">
              <h4><?= $t['why_item4_title'] ?? 'Quality Commitment' ?></h4>
              <p><?= $t['why_item4_desc'] ?? 'We use only premium materials and proven methodologies, ensuring every project meets the highest standards.' ?></p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="reveal delay-2">
        <img src="<?= IMG_HOME_WHY_US ?>"
             alt="Why Choose GRUNDEX BV"
             style="width:100%;border-radius:20px;box-shadow:0 20px 60px rgba(37,63,136,0.2);"
             onerror="this.src='<?= IMG_HOME_WHY_US ?>'">
      </div>

    </div>
  </div>
</section>

<!-- ── CTA SECTION ───────────────────────────────────────────── -->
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
