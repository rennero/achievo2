<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';
require_once __DIR__ . '/includes/layout.php';

$categories = CompetitionService::getCategories();
$groupedCompetitions = CompetitionService::getGroupedByCategory();

// UBAH DI SINI: judul tab & deskripsi SEO beranda
public_render_start(
    'ACHIEVO — Find Your Next Achievement.',
    'ACHIEVO — Find Your Next Achievement. Discover national technology, academic, and innovation competitions across Indonesia for high school and university students.',
    false
);
?>
  <main>
    <section class="hero" aria-labelledby="heroHeading">
      <div class="container hero__inner">
        <!-- UBAH DI SINI: judul utama & deskripsi hero -->
        <h1 class="hero__title" id="heroHeading">
          Find Your Next <span class="hero__title-accent">Achievement.</span>
        </h1>
        <p class="hero__desc">
          Discover national technology competitions, explore opportunities, and take your skills to the next level.
        </p>

        <?php include __DIR__ . '/includes/search-bar.php'; ?>
      </div>
    </section>

    <nav class="category-jump-strip" aria-label="Jump to competition categories">
      <div class="container category-jump-strip__wrap">
        <button type="button" class="category-strip-btn category-strip-btn--prev" id="categoryStripPrev" aria-label="Scroll categories left">
          <i data-lucide="chevron-left"></i>
        </button>

        <div class="category-jump-strip__inner" id="categoryStripTrack">
          <?php foreach ($categories as $catIdx => $cat): ?>
            <a href="#cat-<?= e($cat['slug']) ?>" class="jump-pill <?= $catIdx === 0 ? 'is-active' : '' ?>" data-target-section="cat-<?= e($cat['slug']) ?>">
              <i data-lucide="<?= e($cat['icon']) ?>"></i>
              <span><?= e($cat['name']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>

        <button type="button" class="category-strip-btn category-strip-btn--next" id="categoryStripNext" aria-label="Scroll categories right">
          <i data-lucide="chevron-right"></i>
        </button>
      </div>
    </nav>

    <div id="categories">
      <?php foreach ($categories as $category): ?>
        <?php
          $competitions = $groupedCompetitions[$category['slug']] ?? [];
          include __DIR__ . '/includes/category-section.php';
        ?>
      <?php endforeach; ?>
    </div>
  </main>
<?php public_render_end(); ?>
