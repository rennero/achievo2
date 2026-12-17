<?php
declare(strict_types=1);
$category = $category ?? ['slug' => '', 'name' => ''];
$competitions = $competitions ?? [];
$sectionId = 'cat-' . $category['slug'];
$hasCompetitions = !empty($competitions);
?>
<section class="category-section" id="<?= e($sectionId) ?>" aria-labelledby="heading-<?= e($sectionId) ?>">
  <div class="container">
    <div class="section-header">
      <div class="section-header__meta">
        <h2 class="section-title" id="heading-<?= e($sectionId) ?>"><?= e((string) $category['name']) ?></h2>
      </div>

      <div class="section-header__actions">
        <div class="carousel-controls" aria-label="Scroll <?= e((string) $category['name']) ?> competitions">
          <button type="button" class="carousel-btn" data-carousel-prev="<?= e($sectionId) ?>" aria-label="Previous competitions" <?= $hasCompetitions ? '' : 'disabled' ?>>
            <i data-lucide="chevron-left"></i>
          </button>
          <button type="button" class="carousel-btn" data-carousel-next="<?= e($sectionId) ?>" aria-label="Next competitions" <?= $hasCompetitions ? '' : 'disabled' ?>>
            <i data-lucide="chevron-right"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="carousel-wrapper" data-carousel="<?= e($sectionId) ?>">
      <?php if ($hasCompetitions): ?>
        <div class="carousel-track" tabindex="0" role="region" aria-label="<?= e((string) $category['name']) ?> carousel">
          <?php foreach ($competitions as $competition): ?>
            <?php include __DIR__ . '/competition-card.php'; ?>
          <?php endforeach; ?>
        </div>

        <div class="carousel-progress" role="scrollbar" aria-orientation="horizontal" aria-label="Scroll <?= e((string) $category['name']) ?> competitions">
          <div class="carousel-progress__bar" data-carousel-progress></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
