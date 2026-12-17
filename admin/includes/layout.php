<?php
declare(strict_types=1);

function admin_render_start(
    string $pageTitle,
    string $pageSubtitle = '',
    string $activeNav = 'competitions',
    ?array $headerAction = null
): void {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#080808">
  <title><?= e($pageTitle) ?> — ACHIEVO ADMIN</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(public_asset('images/logo/achievo-mark.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(public_asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(admin_asset('css/admin.css')) ?>">

  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="admin-body">
  <div class="admin-shell">

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation">
      <div class="admin-sidebar__top">
        <a href="<?= e(admin_url('dashboard.php')) ?>" class="admin-brand" aria-label="ACHIEVO Admin">
          <span class="admin-brand__mark">
            <img src="<?= e(public_asset('images/logo/achievo-mark.svg')) ?>" alt="" width="20" height="20">
          </span>
          <span class="admin-brand__info">
            <span class="admin-brand__name">ACHIEVO</span>
            <span class="admin-brand__sub">ADMIN</span>
          </span>
        </a>
      </div>

      <!-- Menu sidebar admin -->
      <nav class="admin-nav">
        <a
          href="<?= e(admin_url('dashboard.php')) ?>"
          class="admin-nav__item <?= $activeNav === 'competitions' ? 'is-active' : '' ?>"
        >
          <i data-lucide="layout-grid"></i>
          <span>Competitions</span>
        </a>

        <a
          href="<?= e(admin_url('competitions/create.php')) ?>"
          class="admin-nav__item <?= $activeNav === 'add-competition' ? 'is-active' : '' ?>"
        >
          <i data-lucide="plus-circle"></i>
          <span>Add Competition</span>
        </a>
      </nav>

      <div class="admin-sidebar__footer">
        <a
          href="<?= e(public_url('index.php')) ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="admin-nav__item"
        >
          <i data-lucide="external-link"></i>
          <span>View Public Website</span>
        </a>

        <a href="<?= e(admin_url('logout.php')) ?>" class="admin-nav__item admin-nav__item--logout">
          <i data-lucide="log-out"></i>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar__left">
          <div class="admin-topbar__heading">
            <h1 class="admin-topbar__title"><?= e($pageTitle) ?></h1>
            <?php if ($pageSubtitle !== ''): ?>
              <p class="admin-topbar__subtitle"><?= e($pageSubtitle) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($headerAction !== null): ?>
          <div class="admin-topbar__right">
            <a href="<?= e($headerAction['href']) ?>" class="admin-btn admin-btn--primary">
              <?php if (!empty($headerAction['icon'])): ?>
                <i data-lucide="<?= e($headerAction['icon']) ?>"></i>
              <?php endif; ?>
              <span><?= e($headerAction['label']) ?></span>
            </a>
          </div>
        <?php endif; ?>
      </header>

      <main class="admin-content">
    <?php
}

function admin_render_end(): void
{
    ?>
      </main>
    </div>
  </div>

  <script src="<?= e(admin_asset('js/admin.js')) ?>" defer></script>
</body>
</html>
    <?php
}
