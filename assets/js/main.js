/**
 * GRUNDEX BV - Main JavaScript
 * Handles: navbar scroll, mobile menu, hero carousel,
 *          image carousels, project filters, stats counters,
 *          scroll reveal animations, contact form.
 */

(function () {
  'use strict';

  /* ── Navbar ─────────────────────────────────────────────── */
  const navbar = document.getElementById('navbar');

  function updateNavbar() {
    if (!navbar) return;
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
      navbar.classList.remove('transparent');
    } else {
      navbar.classList.remove('scrolled');
      navbar.classList.add('transparent');
    }
  }

  window.addEventListener('scroll', updateNavbar, { passive: true });
  updateNavbar();

  /* ── Mobile Menu ────────────────────────────────────────── */
  const navToggle  = document.querySelector('.nav-toggle');
  const navMenu    = document.querySelector('.nav-menu');
  const navOverlay = document.querySelector('.nav-overlay');

  function openMenu() {
    navMenu?.classList.add('open');
    navOverlay?.classList.add('show');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    navMenu?.classList.remove('open');
    navOverlay?.classList.remove('show');
    document.body.style.overflow = '';
  }

  navToggle?.addEventListener('click', () => {
    navMenu?.classList.contains('open') ? closeMenu() : openMenu();
  });

  navOverlay?.addEventListener('click', closeMenu);

  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  /* ── Hero Carousel ──────────────────────────────────────── */
  const heroSlides = document.querySelectorAll('.hero-slide');
  const heroDots   = document.querySelectorAll('.hero-dot');
  let heroIndex    = 0;
  let heroTimer    = null;

  function showHeroSlide(n) {
    heroSlides.forEach((s, i) => s.classList.toggle('active', i === n));
    heroDots.forEach((d, i)   => d.classList.toggle('active', i === n));
    heroIndex = n;
  }

  function nextHeroSlide() {
    showHeroSlide((heroIndex + 1) % heroSlides.length);
  }

  function startHeroAuto() {
    if (heroSlides.length < 2) return;
    heroTimer = setInterval(nextHeroSlide, 5000);
  }

  if (heroSlides.length) {
    showHeroSlide(0);
    startHeroAuto();

    heroDots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        clearInterval(heroTimer);
        showHeroSlide(i);
        startHeroAuto();
      });
    });
  }

  /* ── Generic Image Carousels ────────────────────────────── */
  document.querySelectorAll('.carousel').forEach(carousel => {
    const track  = carousel.querySelector('.carousel-track');
    const slides = carousel.querySelectorAll('.carousel-slide');
    const dots   = carousel.querySelectorAll('.carousel-dot');
    const prev   = carousel.querySelector('.carousel-btn-prev');
    const next   = carousel.querySelector('.carousel-btn-next');

    if (!track || slides.length < 2) return;

    let current = 0;

    function goTo(n) {
      current = (n + slides.length) % slides.length;
      track.style.transform = `translateX(-${current * 100}%)`;
      dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    prev?.addEventListener('click', () => goTo(current - 1));
    next?.addEventListener('click', () => goTo(current + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));

    // Auto-play
    let timer = setInterval(() => goTo(current + 1), 4000);
    carousel.addEventListener('mouseenter', () => clearInterval(timer));
    carousel.addEventListener('mouseleave', () => {
      timer = setInterval(() => goTo(current + 1), 4000);
    });

    goTo(0);
  });

  /* ── Project Filter ─────────────────────────────────────── */
  const filterBtns    = document.querySelectorAll('.filter-btn');
  const projectCards  = document.querySelectorAll('.project-card[data-category]');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.filter;

      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      projectCards.forEach(card => {
        const show = cat === 'all' || card.dataset.category === cat;
        card.style.display = show ? '' : 'none';
      });

      // Show "no results" message if needed
      const grid = document.querySelector('.projects-grid');
      const noResults = document.querySelector('.no-results');
      if (grid && noResults) {
        const visible = [...projectCards].filter(c => c.style.display !== 'none');
        noResults.style.display = visible.length === 0 ? 'block' : 'none';
      }
    });
  });

  /* ── Stats Counter Animation ────────────────────────────── */
  function animateCounter(el) {
    const target   = parseInt(el.dataset.target, 10);
    const duration = 2000;
    const step     = Math.ceil(target / (duration / 16));
    let current    = 0;

    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = current.toLocaleString();
    }, 16);
  }

  // Trigger counters when stats section enters viewport
  const statsSection = document.querySelector('.stats-section');
  if (statsSection) {
    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        document.querySelectorAll('.stat-number[data-target]').forEach(animateCounter);
        observer.disconnect();
      }
    }, { threshold: 0.3 });
    observer.observe(statsSection);
  }

  /* ── Scroll Reveal ──────────────────────────────────────── */
  const revealEls = document.querySelectorAll('.reveal');

  if (revealEls.length) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    revealEls.forEach(el => revealObserver.observe(el));
  }

  /* ── Contact Form ───────────────────────────────────────── */
  const contactForm = document.getElementById('contactForm');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      const btn = contactForm.querySelector('[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
      }
      // Form submits normally (PHP handles it)
    });
  }

  /* ── Smooth scroll for anchor links ────────────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── Active nav link highlight ──────────────────────────── */
  const currentPath = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes(currentPath)) {
      link.classList.add('active');
    }
  });

  /* ── Image lightbox (simple) ────────────────────────────── */
  const lightbox      = document.getElementById('lightbox');
  const lightboxImg   = document.getElementById('lightboxImg');
  const lightboxClose = document.getElementById('lightboxClose');

  if (lightbox && lightboxImg) {
    document.querySelectorAll('[data-lightbox]').forEach(img => {
      img.style.cursor = 'pointer';
      img.addEventListener('click', () => {
        lightboxImg.src = img.dataset.lightbox || img.src;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    });

    function closeLightbox() {
      lightbox.style.display = 'none';
      document.body.style.overflow = '';
    }

    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', e => {
      if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeLightbox();
    });
  }

  /* ── Gallery Carousel (drag + auto-scroll) ─────────────── */
  const galleryTrack = document.querySelector('.gallery-track');
  if (galleryTrack) {
    let isDragging = false;
    let startX = 0;
    let scrollLeft = 0;
    galleryTrack.addEventListener('mousedown', e => {
      isDragging = true;
      startX = e.pageX - galleryTrack.offsetLeft;
      scrollLeft = galleryTrack.scrollLeft;
      galleryTrack.style.cursor = 'grabbing';
    });
    galleryTrack.addEventListener('mouseleave', () => { isDragging = false; galleryTrack.style.cursor = 'grab'; });
    galleryTrack.addEventListener('mouseup',    () => { isDragging = false; galleryTrack.style.cursor = 'grab'; });
    galleryTrack.addEventListener('mousemove',  e => {
      if (!isDragging) return;
      e.preventDefault();
      galleryTrack.scrollLeft = scrollLeft - (e.pageX - galleryTrack.offsetLeft - startX) * 1.5;
    });
    galleryTrack.addEventListener('touchstart', e => {
      startX = e.touches[0].pageX;
      scrollLeft = galleryTrack.scrollLeft;
    }, { passive: true });
    galleryTrack.addEventListener('touchmove', e => {
      galleryTrack.scrollLeft = scrollLeft - (e.touches[0].pageX - startX);
    }, { passive: true });
    let autoDir = 1;
    setInterval(() => {
      if (isDragging) return;
      galleryTrack.scrollLeft += autoDir;
      if (galleryTrack.scrollLeft + galleryTrack.clientWidth >= galleryTrack.scrollWidth - 2) autoDir = -1;
      if (galleryTrack.scrollLeft <= 0) autoDir = 1;
    }, 20);
  }

  /* ── Admin: confirm delete ──────────────────────────────── */
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });

  /* ── Admin: tab switching ───────────────────────────────── */
  document.querySelectorAll('.admin-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;

      document.querySelectorAll('.admin-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.admin-tab-panel').forEach(p => p.classList.remove('active'));

      btn.classList.add('active');
      document.getElementById(target)?.classList.add('active');
    });
  });

  /* ── Image preview before upload ───────────────────────── */
  document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
    input.addEventListener('change', function () {
      const previewId = this.dataset.preview;
      const preview   = document.getElementById(previewId);
      if (!preview) return;

      const file = this.files[0];
      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      }
    });
  });

})();
