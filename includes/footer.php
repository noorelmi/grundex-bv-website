<?php
// includes/footer.php - GRUNDEX BV
$lang = $lang ?? getLang();
?>
<footer class="footer">
  <div class="container">
    <div class="grid grid-auto-4" style="gap:2.5rem;">

      <!-- Column 1: About -->
      <div>
        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1rem;">
          <img src="<?= SITE_URL ?>/assets/images/logo.svg"
               alt="GRUNDEX BV Logo"
               style="height:44px;width:auto;"
               onerror="this.style.display='none'">
          <div class="footer-logo-text">GRUNDEX <span>BV</span></div>
        </div>
        <p class="footer-about">
          <?= $t['footer_about'] ?? 'A dynamic real estate firm dedicated to creating and maintaining high-quality living spaces across Belgium and Germany.' ?>        </p>
        <div class="footer-social">
                      <a href="https://facebook.com/grundexbv" target="_blank" rel="noopener" class="footer-social-link" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
                                <a href="https://instagram.com/grundexbv" target="_blank" rel="noopener" class="footer-social-link" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
                                <a href="https://linkedin.com/company/grundexbv" target="_blank" rel="noopener" class="footer-social-link" aria-label="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
                            </div>
      </div>

      <!-- Column 2: Quick Links -->
      <div>
        <h4 class="footer-heading"><?= $t['footer_quick_links'] ?? 'Quick Links' ?></h4>
        <ul class="footer-links">
          <li><a href="<?= SITE_URL ?>/index.php?lang=<?= $lang ?>" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_home'] ?? 'Home' ?></a></li>
          <li><a href="<?= SITE_URL ?>/about.php?lang=<?= $lang ?>" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_about'] ?? 'About' ?></a></li>
          <li><a href="<?= SITE_URL ?>/projects.php?lang=<?= $lang ?>" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_projects'] ?? 'Projects' ?></a></li>
          <li><a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_contact'] ?? 'Contact Us' ?></a></li>
        </ul>
      </div>

      <!-- Column 3: Services -->
      <div>
        <h4 class="footer-heading"><?= $t['footer_services'] ?? 'Our Services' ?></h4>
        <ul class="footer-links">
          <li><a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_services'] ?? 'Our Services' ?></a></li>
          <li><a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#development" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_dev'] ?? 'Development &amp; Renovation' ?></a></li>
          <li><a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#facility" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_fac'] ?? 'Facility Management' ?></a></li>
          <li><a href="<?= SITE_URL ?>/services.php?lang=<?= $lang ?>#consulting" class="footer-link"><i class="fas fa-chevron-right"></i> <?= $t['footer_link_con'] ?? 'Real Estate Consulting' ?></a></li>
        </ul>
      </div>

      <!-- Column 4: Contact Info -->
      <div>
        <h4 class="footer-heading"><?= $t['footer_contact_info'] ?? 'Contact Info' ?></h4>

        <div class="footer-contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            Bergensesteenweg 423/12<br>
            1600 Sint-Pieters-Leeuw<br>
            Belgium          </div>
        </div>

        <div class="footer-contact-item">
          <i class="fas fa-phone"></i>
          <a href="tel:+32486880255">+32 486 88 02 55</a>
        </div>

        <div class="footer-contact-item">
          <i class="fas fa-envelope"></i>
          <a href="mailto:info@grundex-bv.com">info@grundex-bv.com</a>
        </div>

        <h4 class="footer-heading" style="margin-top:1.5rem;"><?= $t['footer_working_hours'] ?? 'Working Hours' ?></h4>
        <div class="footer-contact-item">
          <i class="fas fa-clock"></i>
          <div><?= $t['footer_hours_text'] ?? 'Monday - Friday: 08:00 - 18:00<br>Saturday: 09:00 - 14:00<br>Sunday: Closed' ?></div>
        </div>
      </div>

    </div><!-- /grid -->
  </div><!-- /container -->

  <!-- Footer Bottom Bar -->
  <div class="footer-bottom">
    <div class="container">
      <div class="footer-bottom-inner">
        <span>© 2026 GRUNDEX BV. <?= $t['footer_rights'] ?? 'All rights reserved.' ?></span>
        <div class="footer-bottom-links">
          <a href="#"><?= $t['footer_privacy'] ?? 'Privacy Policy' ?></a>
          <a href="#"><?= $t['footer_terms'] ?? 'Terms of Service' ?></a>
        </div>
      </div>
    </div>
  </div>

</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="WhatsApp">
  <i class="fab fa-whatsapp"></i>
</a>
<!-- Main JavaScript -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
