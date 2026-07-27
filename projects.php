<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_images.php';
require_once __DIR__ . '/config_projects.php';
$lang = getLang();
$t    = getTranslations($lang);
$activePage  = 'projects';
$pageTitle   = 'Projects - GRUNDEX BV';
$pageDescription = 'GRUNDEX BV - Real Estate Development, Facility Management & Consulting in Belgium.';

function getProjectImages($projectSlug) {
    $dir = __DIR__ . '/assets/images/projects/' . $projectSlug . '/';
    $images = [];
    if (is_dir($dir)) {
        $allowed = ['jpg','jpeg','png','webp','gif'];
        foreach (scandir($dir) as $f) {
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) $images[] = $f;
        }
        sort($images);
    }
    return $images;
}

foreach ($projects as &$p) {
    if (is_array($p['title'])) {
        $p['title'] = $p['title'][$lang] ?? $p['title']['en'] ?? '';
    }
    if (isset($p['badge']) && is_array($p['badge'])) {
        $p['badge'] = $p['badge'][$lang] ?? $p['badge']['en'] ?? 'Development';
    }
    if (isset($p['description']) && is_array($p['description'])) {
        $p['description'] = $p['description'][$lang] ?? $p['description']['en'] ?? '';
    }
    $p['images'] = getProjectImages($p['slug']);
}
unset($p);

include __DIR__ . '/includes/header.php';
?>

<!-- ── PAGE HERO ──────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="page-hero-bg" style="background-image:url('<?= IMG_PROJECTS_HERO_BG ?>')"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb">
      <a href="<?= SITE_URL ?>/index.php?lang=<?= $lang ?>"><?= $t['home'] ?? 'Home' ?></a>
      <span class="sep"><i class="fas fa-chevron-right" style="font-size:0.7rem;"></i></span>
      <span><?= $t['projects_breadcrumb'] ?? 'Projects' ?></span>
    </div>
    <h1 class="page-hero-title animate-fade-up"><?= $t['projects_hero_title'] ?? 'Our Projects' ?></h1>
    <p class="page-hero-subtitle animate-fade-up delay-1"><?= $t['projects_hero_subtitle'] ?? 'A legacy of excellence — projects completed across Belgium and Germany.' ?></p>
  </div>
</section>

<!-- ── ALL PROJECTS GRID ──────────────────────────────────────── -->
<section class="section-padding">
  <div class="container">

    <!-- Filter Bar -->
    <div class="filter-bar reveal">
      <button class="filter-btn active" data-filter="all"><?= $t['filter_all'] ?? 'All Projects' ?></button>
      <button class="filter-btn" data-filter="development"><?= $t['filter_development'] ?? 'Development &amp; Renovation' ?></button>
      <button class="filter-btn" data-filter="facility"><?= $t['filter_facility'] ?? 'Facility Management' ?></button>
      <button class="filter-btn" data-filter="consulting"><?= $t['filter_consulting'] ?? 'Real Estate Consulting' ?></button>
    </div>

    <!-- Projects Grid — max 3 columns -->
    <div class="projects-grid-3" id="projectsGrid">

      <?php foreach ($projects as $proj):
        // Build JSON data for modal
        $modalImages = [];
        if (!empty($proj['images'])) {
            foreach ($proj['images'] as $img) {
                $modalImages[] = SITE_URL . '/assets/images/projects/' . $proj['slug'] . '/' . $img;
            }
        } else {
            $modalImages[] = $proj['fallback'];
        }
        $modalData = json_encode([
            'title'       => $proj['title'],
            'badge'       => $proj['badge'] ?? '',
            'location'    => $proj['location'],
            'value'       => $proj['value'],
            'year'        => $proj['year'] ?? '',
            'description' => $proj['description'] ?? '',
            'images'      => $modalImages,
            'fallback'    => $proj['fallback'],
        ], JSON_HEX_APOS | JSON_HEX_QUOT);
      ?>
      <div class="project-card reveal" data-category="<?= $proj['category'] ?>"
           onclick="openProjectModal(<?= htmlspecialchars($modalData, ENT_QUOTES) ?>)"
           style="cursor:pointer;">
        <div class="project-card-img">

          <?php if (!empty($proj['images'])): ?>
          <div class="proj-slideshow" id="slideshow-<?= $proj['id'] ?>">
            <?php foreach ($proj['images'] as $idx => $img): ?>
            <img src="<?= SITE_URL ?>/assets/images/projects/<?= $proj['slug'] ?>/<?= htmlspecialchars($img) ?>"
                 alt="<?= htmlspecialchars($proj['title']) ?>"
                 class="proj-slide<?= $idx === 0 ? ' active' : '' ?>"
                 loading="lazy"
                 onerror="this.src='<?= htmlspecialchars($proj['fallback']) ?>'">
            <?php endforeach; ?>
            <?php if (count($proj['images']) > 1): ?>
            <button class="proj-slide-prev" onclick="event.stopPropagation();projSlide(<?= $proj['id'] ?>,-1)" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <button class="proj-slide-next" onclick="event.stopPropagation();projSlide(<?= $proj['id'] ?>, 1)" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="proj-slide-dots">
              <?php for ($d=0; $d<count($proj['images']); $d++): ?>
              <span class="proj-dot<?= $d===0?' active':'' ?>"></span>
              <?php endfor; ?>
            </div>
            <?php endif; ?>
          </div>
          <?php else: ?>
          <img src="<?= htmlspecialchars($proj['fallback']) ?>"
               alt="<?= htmlspecialchars($proj['title']) ?>"
               onerror="this.src='<?= htmlspecialchars($proj['fallback']) ?>'">
          <?php endif; ?>

          <div class="project-category-badge"><?= htmlspecialchars($proj['badge'] ?? '') ?></div>
          <!-- View details hint -->
          <div class="proj-view-hint"><i class="fas fa-expand-alt"></i></div>
        </div>
        <div class="project-card-body">
          <h3 class="project-card-title"><?= htmlspecialchars($proj['title']) ?></h3>
          <?php if (!empty($proj['description'])): ?>
          <p class="project-card-desc">
            <?= htmlspecialchars(mb_strimwidth($proj['description'], 0, 120, '...')) ?>
          </p>
          <?php endif; ?>
          <div class="project-card-meta">
            <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($proj['location']) ?></span>
            <?php if (!empty($proj['year'])): ?>
            <span><i class="fas fa-calendar"></i> <?= htmlspecialchars($proj['year']) ?></span>
            <?php endif; ?>
          </div>
          <?php if (!empty($proj['value'])): ?>
          <div class="project-card-value"><?= htmlspecialchars($proj['value']) ?></div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>

    </div>

    <!-- No results message -->
    <div class="no-results text-center" id="noResultsMsg" style="display:none;padding:3rem;">
      <i class="fas fa-search" style="font-size:2rem;color:var(--gray-300);margin-bottom:1rem;display:block;"></i>
      <p><?= $t['no_projects_found'] ?? 'No projects found in this category.' ?></p>
    </div>

  </div>
</section>

<!-- ── PROJECT DETAIL MODAL ───────────────────────────────────── -->
<div id="projectModal" style="display:none;position:fixed;inset:0;z-index:9000;background:rgba(0,0,0,0.75);align-items:center;justify-content:center;padding:1rem;">
  <div id="projectModalInner" style="background:#fff;border-radius:20px;width:100%;max-width:960px;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.4);position:relative;">

    <!-- Close button -->
    <button onclick="closeProjectModal()" style="position:absolute;top:1rem;right:1rem;z-index:10;background:rgba(0,0,0,0.5);color:#fff;border:none;border-radius:50%;width:36px;height:36px;font-size:1.1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;">
      <i class="fas fa-times"></i>
    </button>

    <!-- Modal body: two columns -->
    <div style="display:flex;flex:1;overflow:hidden;min-height:0;">

      <!-- Left: Image Gallery -->
      <div style="width:55%;flex-shrink:0;background:#111;position:relative;display:flex;flex-direction:column;">
        <div id="modalGallery" style="flex:1;position:relative;overflow:hidden;">
          <!-- images injected by JS -->
        </div>
        <!-- Gallery nav -->
        <div id="modalGalleryNav" style="display:none;position:absolute;bottom:0;left:0;right:0;padding:0.75rem;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(transparent,rgba(0,0,0,0.6));">
          <button onclick="modalGallerySlide(-1)" style="background:rgba(255,255,255,0.2);color:#fff;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;font-size:0.9rem;"><i class="fas fa-chevron-left"></i></button>
          <div id="modalDots" style="display:flex;gap:6px;"></div>
          <button onclick="modalGallerySlide(1)" style="background:rgba(255,255,255,0.2);color:#fff;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;font-size:0.9rem;"><i class="fas fa-chevron-right"></i></button>
        </div>
      </div>

      <!-- Right: Details (scrollable) -->
      <div style="flex:1;overflow-y:auto;padding:2rem 2rem 2rem 1.75rem;display:flex;flex-direction:column;gap:1rem;">
        <div>
          <span id="modalBadge" style="display:inline-block;background:var(--gradient-main);color:#fff;font-size:0.75rem;font-weight:700;padding:0.3rem 0.85rem;border-radius:20px;margin-bottom:0.75rem;"></span>
          <h2 id="modalTitle" style="font-size:1.5rem;font-weight:800;color:var(--text-dark);line-height:1.3;margin:0;"></h2>
        </div>

        <div id="modalMeta" style="display:flex;flex-direction:column;gap:0.5rem;font-size:0.9rem;color:var(--text-body);border-top:1px solid var(--gray-200);border-bottom:1px solid var(--gray-200);padding:0.85rem 0;">
          <!-- injected by JS -->
        </div>

        <div id="modalDesc" style="font-size:0.95rem;color:var(--text-body);line-height:1.75;white-space:pre-line;"></div>
      </div>

    </div>
  </div>
</div>

<!-- ── CTA ───────────────────────────────────────────────────── -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content reveal">
      <h2 class="cta-title"><?= $t['ready_start_project'] ?? 'Ready to Start Your Project?' ?></h2>
      <p class="cta-subtitle"><?= $t['cta_subtitle'] ?? 'Contact us today for a free consultation and let us bring your vision to life.' ?></p>
      <a href="<?= SITE_URL ?>/contact.php?lang=<?= $lang ?>" class="btn btn-primary btn-lg">
        <i class="fas fa-envelope"></i> <?= $t['get_in_touch'] ?? 'Get In Touch' ?>
      </a>
    </div>
  </div>
</section>

<!-- ── INLINE STYLES ──────────────────────────────────────────── -->
<style>
/* 3-column grid — max 3 per row, wraps automatically */
.projects-grid-3 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
  margin-top: 2rem;
}
@media (max-width: 900px) {
  .projects-grid-3 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 580px) {
  .projects-grid-3 { grid-template-columns: 1fr; }
}

/* Keep card width consistent even when fewer items in row */
.projects-grid-3 .project-card {
  max-width: 100%;
}

/* Card image container — fixed height, dark bg, no crop */
.project-card-img {
  position: relative;
  overflow: hidden;
  background: #111;
  height: 220px;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Card images: full visible, no crop */
.project-card-img > img,
.proj-slideshow,
.proj-slideshow img.proj-slide {
  width: 100%;
  height: 100%;
  object-fit: contain;
  background: #111;
}
.proj-slideshow {
  position: relative;
  display: block;
}

/* View hint overlay on card hover */
.proj-view-hint {
  position: absolute;
  inset: 0;
  background: rgba(37,63,136,0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.8rem;
  opacity: 0;
  transition: opacity 0.25s;
  pointer-events: none;
}
.project-card:hover .proj-view-hint { opacity: 1; }

/* Project card description */
.project-card-desc {
  font-size: 0.86rem;
  color: var(--text-body);
  margin: 0.4rem 0 0.6rem;
  line-height: 1.55;
}

/* Modal gallery — full image visible, no crop */
#modalGallery {
  background: #111;
}
#modalGallery img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: contain;
  background: #111;
  opacity: 0;
  transition: opacity 0.35s;
}
#modalGallery img.active { opacity: 1; }

/* Modal dots */
.modal-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: rgba(255,255,255,0.4);
  cursor: pointer;
  transition: background 0.2s;
}
.modal-dot.active { background: #fff; }

/* Mobile modal: stack vertically */
@media (max-width: 680px) {
  #projectModalInner { flex-direction: column; max-height: 95vh; }
  #projectModalInner > div[style*="flex:1;overflow:hidden"] { flex-direction: column; }
  #projectModalInner > div > div:first-child { width: 100% !important; height: 240px; flex-shrink: 0; }
}
</style>

<script>
// ── Slideshow on cards ────────────────────────────────────────
var projState = {};
function projSlide(id, dir) {
  var ss = document.getElementById('slideshow-' + id);
  if (!ss) return;
  var slides = ss.querySelectorAll('.proj-slide');
  var dots   = ss.querySelectorAll('.proj-dot');
  if (!slides.length) return;
  if (projState[id] === undefined) projState[id] = 0;
  slides[projState[id]].classList.remove('active');
  if (dots[projState[id]]) dots[projState[id]].classList.remove('active');
  projState[id] = (projState[id] + dir + slides.length) % slides.length;
  slides[projState[id]].classList.add('active');
  if (dots[projState[id]]) dots[projState[id]].classList.add('active');
}
document.addEventListener('DOMContentLoaded', function() {
  <?php foreach ($projects as $proj): ?>
  <?php if (count($proj['images']) > 1): ?>
  projState[<?= $proj['id'] ?>] = 0;
  setInterval((function(id){ return function(){ projSlide(id, 1); }; })(<?= $proj['id'] ?>), 4000);
  <?php endif; ?>
  <?php endforeach; ?>
});

// ── Filter ────────────────────────────────────────────────────
(function(){
  var btns  = document.querySelectorAll('.filter-btn');
  var cards = document.querySelectorAll('#projectsGrid .project-card');
  var noMsg = document.getElementById('noResultsMsg');
  btns.forEach(function(btn){
    btn.addEventListener('click', function(){
      btns.forEach(function(b){ b.classList.remove('active'); });
      btn.classList.add('active');
      var filter = btn.getAttribute('data-filter');
      var visible = 0;
      cards.forEach(function(card){
        if (filter === 'all' || card.getAttribute('data-category') === filter) {
          card.style.display = '';
          visible++;
        } else {
          card.style.display = 'none';
        }
      });
      if (noMsg) noMsg.style.display = visible === 0 ? 'block' : 'none';
    });
  });
})();

// ── Project Modal ─────────────────────────────────────────────
var modalImgs = [];
var modalIdx  = 0;

function openProjectModal(data) {
  var modal = document.getElementById('projectModal');
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';

  // Title & badge
  document.getElementById('modalTitle').textContent = data.title || '';
  var badge = document.getElementById('modalBadge');
  badge.textContent = data.badge || '';
  badge.style.display = data.badge ? 'inline-block' : 'none';

  // Meta info
  var meta = document.getElementById('modalMeta');
  meta.innerHTML = '';
  if (data.location) meta.innerHTML += '<span><i class="fas fa-map-marker-alt" style="width:16px;color:var(--primary);margin-right:6px;"></i>' + escHtml(data.location) + '</span>';
  if (data.year)     meta.innerHTML += '<span><i class="fas fa-calendar" style="width:16px;color:var(--primary);margin-right:6px;"></i>' + escHtml(data.year) + '</span>';
  if (data.value)    meta.innerHTML += '<span><i class="fas fa-euro-sign" style="width:16px;color:var(--primary);margin-right:6px;"></i>' + escHtml(data.value) + '</span>';

  // Description
  document.getElementById('modalDesc').textContent = data.description || '';

  // Gallery
  var gallery = document.getElementById('modalGallery');
  var dotsEl  = document.getElementById('modalDots');
  var navEl   = document.getElementById('modalGalleryNav');
  gallery.innerHTML = '';
  dotsEl.innerHTML  = '';
  modalImgs = data.images || [];
  modalIdx  = 0;

  modalImgs.forEach(function(src, i) {
    var img = document.createElement('img');
    img.src = src;
    img.alt = data.title || '';
    if (i === 0) img.classList.add('active');
    img.onerror = function(){ this.src = data.fallback || ''; };
    gallery.appendChild(img);

    var dot = document.createElement('span');
    dot.className = 'modal-dot' + (i === 0 ? ' active' : '');
    dot.onclick = function(){ modalGalleryGoTo(i); };
    dotsEl.appendChild(dot);
  });

  navEl.style.display = modalImgs.length > 1 ? 'flex' : 'none';
}

function modalGallerySlide(dir) {
  modalGalleryGoTo((modalIdx + dir + modalImgs.length) % modalImgs.length);
}

function modalGalleryGoTo(idx) {
  var gallery = document.getElementById('modalGallery');
  var dots    = document.getElementById('modalDots').querySelectorAll('.modal-dot');
  var imgs    = gallery.querySelectorAll('img');
  if (imgs[modalIdx]) imgs[modalIdx].classList.remove('active');
  if (dots[modalIdx]) dots[modalIdx].classList.remove('active');
  modalIdx = idx;
  if (imgs[modalIdx]) imgs[modalIdx].classList.add('active');
  if (dots[modalIdx]) dots[modalIdx].classList.add('active');
}

function closeProjectModal() {
  document.getElementById('projectModal').style.display = 'none';
  document.body.style.overflow = '';
}

// Close on backdrop click
document.getElementById('projectModal').addEventListener('click', function(e){
  if (e.target === this) closeProjectModal();
});

// Close on Escape key
document.addEventListener('keydown', function(e){
  if (e.key === 'Escape') closeProjectModal();
});

function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
