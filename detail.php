<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';
require_once __DIR__ . '/includes/layout.php';

$id = (int) ($_GET['id'] ?? 0);
$slug = trim((string) ($_GET['slug'] ?? ''));
$competition = $id > 0
    ? CompetitionService::findById($id)
    : ($slug !== '' ? CompetitionService::findBySlug($slug) : null);
// UBAH DI SINI: jumlah lomba terkait yang ditampilkan di bawah halaman detail
$relatedCompetitions = $competition
    ? CompetitionService::getRelated((string) $competition['category_slug'], (string) $competition['slug'], 4)
    : [];

if (!$competition) {
    http_response_code(404);
}

$pageTitle = $competition ? $competition['title'] . ' — ACHIEVO' : 'Competition Not Found — ACHIEVO';
public_render_start($pageTitle);
?>
  <main class="detail-main">
    <div class="container">
      <?php if (!$competition): ?>
        <!-- UBAH DI SINI: teks halaman 404 saat lomba tidak ditemukan -->
        <div class="empty-state">
          <div class="empty-state__icon"><i data-lucide="search-x" width="24" height="24"></i></div>
          <span class="pixel-label">404 // NOT FOUND</span>
          <h1 class="empty-state__title">Competition Not Found</h1>
          <p class="empty-state__desc">
            The competition record you requested may have expired or does not exist in the current index.
          </p>
          <div class="hero__actions">
            <a href="<?= e(url('index.php')) ?>" class="btn btn-primary"><span>Back to Home</span></a>
          </div>
        </div>
      <?php else: ?>
        <?php
          $mainPoster = (string) $competition['poster'];
          $mainTitle = (string) $competition['title'];
          $metaRows = [
              ['tag', 'Category', (string) $competition['category_name']],
              ['globe', 'Format', (string) $competition['format']],
              ['wallet', 'Registration Fee', (string) $competition['fee_label']],
              ['users', 'Team Size', (string) $competition['team_size']],
          ];
        ?>

        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= e(url('index.php')) ?>">Home</a>
          <span class="breadcrumb__sep">/</span>
          <a href="<?= e(url('index.php#cat-' . urlencode((string) $competition['category_slug']))) ?>">
            <?= e((string) $competition['category_name']) ?>
          </a>
          <span class="breadcrumb__sep">/</span>
          <span class="breadcrumb__current"><?= e($mainTitle) ?></span>
        </nav>

        <div class="detail-layout">
          <div>
            <?php if ($mainPoster !== ''): ?>
              <div class="detail-poster-card" id="detailPosterTrigger" role="button" tabindex="0" aria-label="Open full-size competition poster">
                <img src="<?= e(asset($mainPoster)) ?>" alt="<?= e($mainTitle) ?> official poster" width="960" height="540">
                <div class="detail-poster-card__badges">
                  <span class="comp-badge comp-badge--category"><?= e((string) $competition['category_name']) ?></span>
                </div>
                <span class="detail-poster-card__zoom" aria-hidden="true">
                  <i data-lucide="maximize-2"></i>
                  <span>View Full</span>
                </span>
              </div>
            <?php endif; ?>

            <div class="detail-header">
              <h1 class="detail-title"><?= e($mainTitle) ?></h1>
            </div>

            <?php if ((string) $competition['prize'] !== ''): ?>
              <section class="detail-panel" aria-labelledby="prizeHeading">
                <h2 class="detail-panel__title" id="prizeHeading">
                  <i data-lucide="trophy" aria-hidden="true"></i>
                  <span>Prize &amp; Recognition</span>
                </h2>
                <div class="detail-prose">
                  <p><strong style="color: var(--text-primary);"><?= nl2br(e((string) $competition['prize'])) ?></strong></p>
                </div>
              </section>
            <?php endif; ?>
          </div>

          <aside class="detail-sidebar" aria-label="Competition summary">
            <div class="detail-action-card">
              <div class="detail-meta-list">
                <?php foreach ($metaRows as [$icon, $label, $value]): ?>
                  <div class="detail-meta-row">
                    <span class="detail-meta-row__key"><i data-lucide="<?= e($icon) ?>"></i> <?= e($label) ?></span>
                    <span class="detail-meta-row__val"><?= e($value !== '' ? $value : 'Not specified') ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <?php if ((string) $competition['source_url'] !== ''): ?>
              <div class="detail-source-box">
                <span class="pixel-label">ORIGINAL SOURCE URL</span>
                <a href="<?= e((string) $competition['source_url']) ?>" target="_blank" rel="noopener noreferrer" class="detail-source-link">
                  <i data-lucide="arrow-up-right" width="15" height="15"></i>
                  <span><?= e((string) $competition['source_url']) ?></span>
                </a>
              </div>
            <?php endif; ?>
          </aside>
        </div>

        <?php if (!empty($relatedCompetitions)): ?>
          <section class="category-section" style="margin-top: 3rem;" aria-labelledby="relatedHeading">
            <div class="section-header">
              <div class="section-header__meta">
                <span class="pixel-label">SIMILAR TRACKS</span>
                <h2 class="section-title" id="relatedHeading">More in <?= e((string) $competition['category_name']) ?></h2>
              </div>
              <div class="section-header__actions">
                <div class="carousel-controls">
                  <button type="button" class="carousel-btn" data-carousel-prev="related" aria-label="Previous related">
                    <i data-lucide="chevron-left"></i>
                  </button>
                  <button type="button" class="carousel-btn" data-carousel-next="related" aria-label="Next related">
                    <i data-lucide="chevron-right"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="carousel-wrapper" data-carousel="related">
              <div class="carousel-track" tabindex="0">
                <?php foreach ($relatedCompetitions as $competition): ?>
                  <?php include __DIR__ . '/includes/competition-card.php'; ?>
                <?php endforeach; ?>
              </div>
              <div class="carousel-progress" role="scrollbar" aria-orientation="horizontal" aria-label="Scroll related competitions">
                <div class="carousel-progress__bar" data-carousel-progress></div>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($mainPoster !== ''): ?>
          <div class="poster-lightbox" id="posterLightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Full-size competition poster">
            <div class="poster-lightbox__backdrop" data-lightbox-close></div>
            <div class="poster-lightbox__stage">
              <img src="<?= e(asset($mainPoster)) ?>" alt="<?= e($mainTitle) ?> full poster" class="poster-lightbox__img">
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main>
<?php public_render_end(); ?>
