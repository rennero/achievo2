<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';

$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'category' => trim((string) ($_GET['category'] ?? '')),
    'format' => trim((string) ($_GET['format'] ?? '')),
    'fee' => trim((string) ($_GET['fee'] ?? '')),
    'sort' => trim((string) ($_GET['sort'] ?? 'latest')),
];

$results = CompetitionService::filter($filters);

$headline = $filters['q'] !== ''
    ? 'Search Results for "' . $filters['q'] . '"'
    : 'Search Competitions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#080808">
  <title><?= e($headline) ?> — ACHIEVO</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo/achievo-mark.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/navbar.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/cards.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/detail.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">

  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main>
    <section class="page-hero">
      <div class="container page-hero__inner">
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

  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
