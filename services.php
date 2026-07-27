<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_images.php';
$lang = getLang();
$t    = getTranslations($lang);
$activePage  = 'services';
$pageTitle   = 'Our Services - GRUNDEX BV';
$pageDescription = 'GRUNDEX BV - Real Estate Development, Facility Management & Consulting in Belgium.';
include __DIR__ . '/includes/header.php';
?>

<!-- ── PAGE HERO ──────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="page-hero-bg" style="background-image:url('<?= IMG_SERVICES_HERO_BG ?>')"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb">
      <a href="<?= SITE_URL ?>/index.php?lang=<?= $lang ?>"><?= $t['home'] ?? 'Home' ?></a>
      <span class="sep"><i class="fas fa-chevron-right" style="font-size:0.7rem;"></i></span>
      <span><?= $t['services_breadcrumb'] ?? 'Our Services' ?></span>
    </div>
    <h1 class="page-hero-title animate-fade-up"><?= $t['services_hero_title'] ?? 'Our Services' ?></h1>
    <p class="page-hero-subtitle animate-fade-up delay-1"><?= $t['services_hero_subtitle'] ?? 'Comprehensive real estate and construction solutions under one roof, tailored to your needs across Belgium and Germany.' ?></p>
  </div>
</section>

<!-- ── SERVICE ANCHOR NAV ─────────────────────────────────────── -->
<div class="services-anchor-nav">
  <div class="container">
    <div class="services-anchor-inner">
      <a href="#development" class="services-anchor-btn active" data-target="development">
        <i class="fas fa-hard-hat"></i>
        <span><?= $t['dev_title'] ?? 'Development &amp; Renovation' ?></span>
      </a>
      <a href="#facility" class="services-anchor-btn" data-target="facility">
        <i class="fas fa-cogs"></i>
        <span><?= $t['fac_title'] ?? 'Facility Management' ?></span>
      </a>
      <a href="#consulting" class="services-anchor-btn" data-target="consulting">
        <i class="fas fa-chart-line"></i>
        <span><?= $t['con_title'] ?? 'Real Estate Consulting' ?></span>
      </a>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 1: DEVELOPMENT & RENOVATION
     ══════════════════════════════════════════════════════════════ -->
<section id="development" class="service-section section-padding">
  <div class="container">

    <!-- Section Header -->
    <div class="service-section-header reveal">
      <div class="service-section-icon-wrap">
        <i class="fas fa-hard-hat"></i>
      </div>
      <div>
        <span class="section-badge"><?= $t['services_expertise'] ?? 'Our Expertise' ?></span>
        <h2 class="section-title"><?= $t['dev_title'] ?? 'Development &amp; Renovation' ?></h2>
        <p class="section-subtitle"><?= $t['dev_subtitle'] ?? 'From ground-up new constructions to the meticulous renovation of urban properties, we manage the entire lifecycle of a project.' ?></p>
      </div>
    </div>

    <!-- Two-column intro -->
    <div class="grid grid-2 service-intro-grid reveal">
      <div class="service-intro-text">
        <p><?= $t['dev_intro_p1'] ?? 'From ground-up new constructions to the meticulous renovation of urban properties, we manage the entire lifecycle of a project, ensuring modern design, structural integrity, and enhanced property value.' ?></p>
        <p style="margin-top:1rem;"><?= $t['dev_intro_p2'] ?? 'Our team brings together architects, engineers, and project managers with deep experience in both the Belgian and German markets.' ?></p>
        <ul class="service-scope-list" style="margin-top:1.5rem;">
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_1'] ?? 'Complete interior structural reconfiguration to create modern, open-plan layouts' ?></li>
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_2'] ?? 'Full upgrade of all MEP (Mechanical, Electrical, Plumbing) systems' ?></li>
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_3'] ?? 'Restoration of classic facades and period features' ?></li>
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_4'] ?? 'High-end finishes and material selection' ?></li>
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_5'] ?? 'Full-cycle development from land acquisition to final handover' ?></li>
          <li><i class="fas fa-check-circle"></i> <?= $t['dev_scope_6'] ?? 'Design and construction of thoughtfully designed apartments' ?></li>
        </ul>
      </div>
      <div class="service-intro-image">
        <img src="<?= IMG_SERVICE_DEV ?>" alt="Development &amp; Renovation" loading="lazy">
      </div>
    </div>

    <!-- Process Steps -->
    <div style="margin-top:4rem;">
      <h3 class="subsection-title reveal"><?= $t['dev_process_title'] ?? 'Our Process' ?></h3>
      <div class="grid grid-auto-4" style="margin-top:2rem;">
        <div class="process-card reveal" style="animation-delay:0s">
          <div class="process-step-num">01</div>
          <div class="process-icon"><i class="fas fa-comments"></i></div>
          <h4><?= $t['dev_step1_title'] ?? 'Consultation' ?></h4>
          <p><?= $t['dev_step1_desc'] ?? 'We begin with a thorough consultation to understand your goals, requirements, and budget.' ?></p>
        </div>
        <div class="process-card reveal" style="animation-delay:0.1s">
          <div class="process-step-num">02</div>
          <div class="process-icon"><i class="fas fa-drafting-compass"></i></div>
          <h4><?= $t['dev_step2_title'] ?? 'Design &amp; Planning' ?></h4>
          <p><?= $t['dev_step2_desc'] ?? 'Our team develops detailed plans and specifications tailored to your project.' ?></p>
        </div>
        <div class="process-card reveal" style="animation-delay:0.2s">
          <div class="process-step-num">03</div>
          <div class="process-icon"><i class="fas fa-tools"></i></div>
          <h4><?= $t['dev_step3_title'] ?? 'Execution' ?></h4>
          <p><?= $t['dev_step3_desc'] ?? 'Skilled craftsmen and project managers bring the plans to life with precision.' ?></p>
        </div>
        <div class="process-card reveal" style="animation-delay:0.3s">
          <div class="process-step-num">04</div>
          <div class="process-icon"><i class="fas fa-flag-checkered"></i></div>
          <h4><?= $t['dev_step4_title'] ?? 'Delivery' ?></h4>
          <p><?= $t['dev_step4_desc'] ?? 'Final inspection, handover, and ongoing support to ensure your complete satisfaction.' ?></p>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="service-cta-strip reveal">
      <div>
        <h4><?= $t['dev_cta_title'] ?? 'Have a Development Project in Mind?' ?></h4>
        <p><?= $t['dev_cta_desc'] ?? 'Contact us today to discuss your project requirements and get a free consultation.' ?></p>
      </div>
      <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-white">
        <i class="fas fa-envelope"></i> <?= $t['start_conversation'] ?? 'Start a Conversation' ?>
      </a>
    </div>

  </div>
</section>

<!-- ── Divider ─────────────────────────────────────────────────── -->
<div class="service-divider">
  <div class="container">
    <div class="service-divider-line"></div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 2: FACILITY MANAGEMENT
     ══════════════════════════════════════════════════════════════ -->
<section id="facility" class="service-section section-padding" style="background:var(--gray-100);">
  <div class="container">

    <!-- Section Header -->
    <div class="service-section-header reveal">
      <div class="service-section-icon-wrap" style="background:linear-gradient(135deg,#9f3288,#c045a8);">
        <i class="fas fa-cogs"></i>
      </div>
      <div>
        <span class="section-badge"><?= $t['services_our_services'] ?? 'Our Services' ?></span>
        <h2 class="section-title"><?= $t['fac_title'] ?? 'Facility Management' ?></h2>
        <p class="section-subtitle"><?= $t['fac_subtitle'] ?? 'We go beyond construction to offer comprehensive facility management.' ?></p>
      </div>
    </div>

    <!-- Services Grid -->
    <div class="grid grid-auto-3" style="margin-top:2.5rem;">
      <div class="service-card reveal" style="animation-delay:0s">
        <div class="service-card-icon">
          <i class="fas fa-truck"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card1_title'] ?? 'Delivery &amp; Moving' ?></h4>
        <p class="service-card-text"><?= $t['fac_card1_desc'] ?? 'Professional delivery and moving services for residential and commercial properties.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.08s">
        <div class="service-card-icon">
          <i class="fas fa-leaf"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card2_title'] ?? 'Gardening &amp; Landscaping' ?></h4>
        <p class="service-card-text"><?= $t['fac_card2_desc'] ?? 'Expert gardening and landscaping services to maintain and enhance the outdoor spaces of your property.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.16s">
        <div class="service-card-icon">
          <i class="fas fa-broom"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card3_title'] ?? 'Professional Cleaning' ?></h4>
        <p class="service-card-text"><?= $t['fac_card3_desc'] ?? 'Comprehensive cleaning services for residential and commercial properties, ensuring spotless environments.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.24s">
        <div class="service-card-icon">
          <i class="fas fa-home"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card4_title'] ?? 'Real Estate Management' ?></h4>
        <p class="service-card-text"><?= $t['fac_card4_desc'] ?? 'Complete property management services including tenant relations, maintenance coordination, and financial reporting.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.32s">
        <div class="service-card-icon">
          <i class="fas fa-tools"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card5_title'] ?? 'Technical Maintenance' ?></h4>
        <p class="service-card-text"><?= $t['fac_card5_desc'] ?? 'Preventive and corrective maintenance for all building systems including HVAC, electrical, and plumbing.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.4s">
        <div class="service-card-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h4 class="service-card-title"><?= $t['fac_card6_title'] ?? 'Security Services' ?></h4>
        <p class="service-card-text"><?= $t['fac_card6_desc'] ?? 'Access control, surveillance systems, and security personnel coordination for your properties.' ?></p>
      </div>
    </div>

    <!-- Two-column image + text -->
    <div class="grid grid-2 service-intro-grid reveal" style="margin-top:4rem;">
      <div class="service-intro-image">
        <img src="<?= IMG_SERVICE_FAC ?>" alt="Facility Management" loading="lazy">
      </div>
      <div class="service-intro-text">
        <h3 style="font-size:1.5rem;font-weight:800;color:var(--text-dark);margin-bottom:1rem;">
          <?= $t['fac_beyond_title'] ?? 'Beyond Construction' ?>
        </h3>
        <p><?= $t['fac_beyond_text'] ?? 'We go beyond construction to offer comprehensive facility management. Our proactive approach ensures the long-term durability, operational efficiency, and optimal condition of your property assets.' ?></p>
        <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-primary" style="margin-top:1.5rem;display:inline-flex;">
          <i class="fas fa-envelope"></i> <?= $t['contact_us'] ?? 'Contact Us' ?>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- ── Divider ─────────────────────────────────────────────────── -->
<div class="service-divider">
  <div class="container">
    <div class="service-divider-line"></div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 3: REAL ESTATE CONSULTING
     ══════════════════════════════════════════════════════════════ -->
<section id="consulting" class="service-section section-padding">
  <div class="container">

    <!-- Section Header -->
    <div class="service-section-header reveal">
      <div class="service-section-icon-wrap" style="background:linear-gradient(135deg,#1a2d63,#253f88);">
        <i class="fas fa-chart-line"></i>
      </div>
      <div>
        <span class="section-badge"><?= $t['services_expertise'] ?? 'Our Expertise' ?></span>
        <h2 class="section-title"><?= $t['con_title'] ?? 'Real Estate Consulting' ?></h2>
        <p class="section-subtitle"><?= $t['con_subtitle'] ?? 'Leveraging our extensive market knowledge in Belgium and Germany, we provide strategic consulting services for investors and owners.' ?></p>
      </div>
    </div>

    <!-- Two-column intro -->
    <div class="grid grid-2 service-intro-grid reveal">
      <div class="service-intro-text">
        <p><?= $t['con_intro_p1'] ?? 'Leveraging our extensive market knowledge in Belgium and Germany, we provide strategic consulting services for investors and owners, guiding you through every stage of the real estate lifecycle.' ?></p>
        <p style="margin-top:1rem;"><?= $t['con_intro_p2'] ?? 'Whether you are looking to invest, develop, or optimize your existing portfolio, our team of experts provides the insights and guidance you need to make informed decisions.' ?></p>
      </div>
      <div class="service-intro-image">
        <img src="<?= IMG_SERVICE_CON ?>" alt="Real Estate Consulting" loading="lazy">
      </div>
    </div>

    <!-- Consulting Services Grid -->
    <div class="grid grid-auto-3" style="margin-top:3rem;">
      <div class="service-card reveal" style="animation-delay:0s">
        <div class="service-card-icon" style="background:linear-gradient(135deg,#1a2d63,#253f88);">
          <i class="fas fa-chart-bar"></i>
        </div>
        <h4 class="service-card-title"><?= $t['con_card1_title'] ?? 'Investment Analysis' ?></h4>
        <p class="service-card-text"><?= $t['con_card1_desc'] ?? 'In-depth market analysis and investment opportunity assessment for the Belgian and German real estate markets.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.08s">
        <div class="service-card-icon" style="background:linear-gradient(135deg,#1a2d63,#253f88);">
          <i class="fas fa-briefcase"></i>
        </div>
        <h4 class="service-card-title"><?= $t['con_card2_title'] ?? 'Portfolio Optimization' ?></h4>
        <p class="service-card-text"><?= $t['con_card2_desc'] ?? 'Strategic review and optimization of your existing real estate portfolio to maximize returns.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.16s">
        <div class="service-card-icon" style="background:linear-gradient(135deg,#1a2d63,#253f88);">
          <i class="fas fa-search"></i>
        </div>
        <h4 class="service-card-title"><?= $t['con_card3_title'] ?? 'Market Research' ?></h4>
        <p class="service-card-text"><?= $t['con_card3_desc'] ?? 'Comprehensive market research and trend analysis to support your investment decisions.' ?></p>
      </div>
      <div class="service-card reveal" style="animation-delay:0.24s">
        <div class="service-card-icon" style="background:linear-gradient(135deg,#1a2d63,#253f88);">
          <i class="fas fa-file-contract"></i>
        </div>
        <h4 class="service-card-title"><?= $t['con_card4_title'] ?? 'Transaction Support' ?></h4>
        <p class="service-card-text"><?= $t['con_card4_desc'] ?? 'End-to-end support for property acquisitions and disposals, from due diligence to closing.' ?></p>
      </div>
    </div>

    <!-- CTA -->
    <div class="service-cta-strip reveal" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));">
      <div>
        <h4><?= $t['con_cta_title'] ?? 'Need Expert Real Estate Advice?' ?></h4>
        <p><?= $t['con_cta_desc'] ?? 'Our consulting team is ready to help you navigate the Belgian and German real estate markets.' ?></p>
      </div>
      <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-white">
        <i class="fas fa-calendar-check"></i> <?= $t['book_consultation'] ?? 'Book a Consultation' ?>
      </a>
    </div>

  </div>
</section>



<?php include __DIR__ . '/includes/footer.php'; ?>
