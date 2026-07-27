<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_images.php';
$lang = getLang();
$t    = getTranslations($lang);
$activePage  = 'contact';
$pageTitle   = 'Contact Us - GRUNDEX BV';
$pageDescription = 'GRUNDEX BV - Real Estate Development, Facility Management & Consulting in Belgium.';
include __DIR__ . '/includes/header.php';
?>

<!-- ── PAGE HERO ──────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="page-hero-bg" style="background-image:url('<?= IMG_CONTACT_HERO_BG ?>')"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb">
      <a href="<?= SITE_URL ?>/index.php?lang=<?= $lang ?>"><?= $t['home'] ?? 'Home' ?></a>
      <span class="sep"><i class="fas fa-chevron-right" style="font-size:0.7rem;"></i></span>
      <span><?= $t['contact_breadcrumb'] ?? 'Contact Us' ?></span>
    </div>
    <h1 class="page-hero-title animate-fade-up"><?= $t['contact_hero_title'] ?? 'Contact Us' ?></h1>
    <p class="page-hero-subtitle animate-fade-up delay-1"><?= $t['contact_hero_subtitle'] ?? 'We are here to help. Get in touch with our team today.' ?></p>
  </div>
</section>

<!-- ── CONTACT SECTION ───────────────────────────────────────── -->
<section class="contact-section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:2.5rem;align-items:start;">

      <!-- Contact Info Card -->
      <div class="contact-info-card reveal">
        <h3 style="font-size:1.4rem;font-weight:800;color:#fff;margin-bottom:1.75rem;">
          <?= $t['contact_get_in_touch'] ?? 'Get In Touch' ?>        </h3>

        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div class="contact-info-text">
            <h4><?= $t['contact_address_label'] ?? 'Our Address' ?></h4>
            <p>Bergensesteenweg 423/12<br>1600 Sint-Pieters-Leeuw<br>Belgium</p>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
          <div class="contact-info-text">
            <h4><?= $t['contact_phone_label'] ?? 'Phone Number' ?></h4>
            <a href="tel:+32486880255">+32 486 88 02 55</a>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
          <div class="contact-info-text">
            <h4><?= $t['contact_email_label'] ?? 'Email Address' ?></h4>
            <a href="mailto:info@grundex-bv.com">info@grundex-bv.com</a>
          </div>
        </div>

        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
          <div class="contact-info-text">
            <h4><?= $t['contact_hours_label'] ?? 'Working Hours' ?></h4>
            <p><?= $t['contact_hours_text'] ?? 'Monday - Friday: 08:00 - 18:00<br>Saturday: 09:00 - 14:00<br>Sunday: Closed' ?></p>
          </div>
        </div>

        <!-- Social Links -->
        <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,0.2);">
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.7);margin-bottom:0.75rem;"><?= $t['contact_follow_us'] ?? 'Follow Us' ?></p>
          <div style="display:flex;gap:0.75rem;">
                          <a href="https://facebook.com/grundexbv" target="_blank" rel="noopener" class="footer-social-link">
                <i class="fab fa-facebook-f"></i>
              </a>
                                      <a href="https://instagram.com/grundexbv" target="_blank" rel="noopener" class="footer-social-link">
                <i class="fab fa-instagram"></i>
              </a>
                                      <a href="https://linkedin.com/company/grundexbv" target="_blank" rel="noopener" class="footer-social-link">
                <i class="fab fa-linkedin-in"></i>
              </a>
                      </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form-card reveal delay-2">
        <h3 style="font-size:1.4rem;font-weight:800;color:var(--text-dark);margin-bottom:1.5rem;">
          <?= $t['contact_form_title'] ?? 'Send Us a Message' ?>        </h3>

        
        
                <form id="contactForm" method="POST" action="contact.php?lang=en">

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
            <div class="form-group">
              <label class="form-label"><?= $t['contact_name'] ?? 'Your Name *' ?></label>
              <input type="text" name="name" class="form-control"
                     placeholder="<?= htmlspecialchars($t['contact_name_ph'] ?? 'Your Name') ?>"
                     value=""
                     required>
            </div>
            <div class="form-group">
              <label class="form-label"><?= $t['contact_email'] ?? 'Your Email *' ?></label>
              <input type="email" name="email" class="form-control"
                     placeholder="<?= htmlspecialchars($t['contact_email_ph'] ?? 'Your Email') ?>"
                     value=""
                     required>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
            <div class="form-group">
              <label class="form-label"><?= $t['contact_phone'] ?? 'Your Phone (optional)' ?></label>
              <input type="tel" name="phone" class="form-control"
                     placeholder="+32 xxx xx xx xx"
                     value="">
            </div>
            <div class="form-group">
              <label class="form-label"><?= $t['contact_subject'] ?? 'Subject *' ?></label>
              <input type="text" name="subject" class="form-control"
                     placeholder="<?= htmlspecialchars($t['contact_subject_ph'] ?? 'Subject') ?>"
                     value=""
                     required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label"><?= $t['contact_message'] ?? 'Your Message *' ?></label>
            <textarea name="message" class="form-control" rows="6"
                      placeholder="<?= htmlspecialchars($t['contact_message_ph'] ?? 'Your Message') ?>"
                      required></textarea>
          </div>

          <button type="submit" name="contact_submit" class="btn btn-primary btn-lg" style="width:100%;">
            <i class="fas fa-paper-plane"></i> <?= $t['contact_send'] ?? 'Send Message' ?>          </button>

        </form>
              </div>

    </div>
  </div>
</section>

<!-- ── MAP SECTION ───────────────────────────────────────────── -->
<section style="height:400px;background:var(--gray-200);">
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2522.4491599718176!2d4.2750679!3d50.785784!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c3c614f8d4fb41%3A0x16f4144daf836e37!2sBergensesteenweg%20423%2F12%2C%201600%20Sint-Pieters-Leeuw%2C%20Belgium!5e0!3m2!1sen!2s!4v1775914589136!5m2!1sen!2s"
    width="100%"
    height="400"
    style="border:0;display:block;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    title="GRUNDEX BV Location">
  </iframe>
</section>



<?php include __DIR__ . '/includes/footer.php'; ?>
