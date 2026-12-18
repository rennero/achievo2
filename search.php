<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';
require_once __DIR__ . '/includes/layout.php';

$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'category' => trim((string) ($_GET['category'] ?? '')),
    'format' => trim((string) ($_GET['format'] ?? '')),
    'fee' => trim((string) ($_GET['fee'] ?? '')),
    'sort' => trim((string) ($_GET['sort'] ?? 'latest')),
];

$results = CompetitionService::filter($filters);
// UBAH DI SINI: teks judul halaman pencarian
$headline = $filters['q'] !== '' ? 'Search Results for "' . $filters['q'] . '"' : 'Search Competitions';

public_render_start($headline . ' — ACHIEVO');
?>
  <main>
    <section class="page-hero">
      <div class="container page-hero__inner">
        <!-- UBAH DI SINI: label & deskripsi header pencarian -->
        <span class="pixel-label pixel-label--bright">
          <span class="pixel-dot"></span>
          SEARCH ENGINE // NATIONAL INDEX
        </span>
        <h1 class="page-hero__title"><?= e($headline) ?></h1>
        <p class="page-hero__desc">
          Search across competition names, organizers, categories, formats, and registration fees.
        </p>
      </div>
    </section>

    <section class="catalog-section">
      <div class="container">
        <div class="catalog-toolbar">
          <p class="catalog-count">
            <?= count($results) ?> <span>matching <?= count($results) === 1 ? 'competition' : 'competitions' ?></span>
          </p>

          <label class="sort-control" for="catalogSortSelect">
            <span>Sort:</span>
            <select id="catalogSortSelect" aria-label="Sort search results">
              <option value="latest" <?= $filters['sort'] !== 'az' ? 'selected' : '' ?>>Latest First</option>
              <option value="az" <?= $filters['sort'] === 'az' ? 'selected' : '' ?>>Name (A–Z)</option>
            </select>
          </label>
        </div>

        <?php if (!empty($results)): ?>
          <div class="catalog-grid">
            <?php foreach ($results as $competition): ?>
              <?php include __DIR__ . '/includes/competition-card.php'; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>
<?php public_render_end(); ?>
