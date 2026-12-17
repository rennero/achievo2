<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

admin_require_auth();

$categories = admin_get_categories();
$competitions = admin_get_competitions();
$totalCompetitions = count($competitions);

$searchQuery = trim((string) ($_GET['q'] ?? ''));
$categoryFilter = trim((string) ($_GET['category'] ?? ''));

admin_render_start(
    'Competition Management',
    'Manage all competitions displayed on ACHIEVO.',
    'competitions'
);
?>

<!-- Total lomba & filter pencarian -->
<section class="admin-counter-row" aria-label="Catalog overview and filters">
  <article class="admin-total-card" aria-label="Total competitions">
    <div class="admin-total-card__meta">
      <span class="admin-total-card__label">TOTAL COMPETITIONS</span>
      <div class="admin-total-card__value"><?= $totalCompetitions ?></div>
    </div>
    <span class="admin-total-card__icon" aria-hidden="true">
      <i data-lucide="trophy"></i>
    </span>
  </article>

  <form action="<?= e(admin_url('dashboard.php')) ?>" method="GET" class="admin-toolbar" role="search">
    <div class="admin-toolbar__filters">
      <div class="admin-search-box">
        <i data-lucide="search" aria-hidden="true"></i>
        <input
          type="search"
          id="adminCatalogSearch"
          name="q"
          class="admin-input"
          value="<?= e($searchQuery) ?>"
          placeholder="Search competition name..."
          aria-label="Search competition name"
        >
      </div>

      <select
        id="adminCatalogCategory"
        name="category"
        class="admin-select admin-toolbar__select"
        aria-label="Filter by category"
      >
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e((string) $cat['slug']) ?>" <?= $categoryFilter === (string) $cat['slug'] ? 'selected' : '' ?>>
            <?= e((string) $cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <a
      href="<?= e(admin_url('dashboard.php')) ?>"
      id="adminCatalogReset"
      class="admin-btn admin-btn--outline admin-btn--sm"
      <?= ($searchQuery !== '' || $categoryFilter !== '') ? '' : 'style="display: none;"' ?>
    >
      <i data-lucide="rotate-ccw"></i>
      <span>Reset</span>
    </a>
  </form>
</section>

<!-- Katalog kartu lomba -->
<?php if (!empty($competitions)): ?>
  <section class="admin-catalog-grid" id="adminCatalogGrid" aria-label="Competition catalog">
    <?php foreach ($competitions as $item): ?>
      <article
        class="admin-comp-card"
        data-comp-name="<?= e((string) ($item['name'] ?? $item['title'] ?? '')) ?>"
        data-comp-organizer=""
        data-comp-category="<?= e((string) ($item['category_slug'] ?? '')) ?>"
      >
        <div class="admin-comp-card__media">
          <a href="<?= e(public_url('detail.php?id=' . (int) $item['id'])) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e((string) $item['name']) ?> detail page">
            <img
              src="<?= e(public_asset((string) $item['poster'])) ?>"
              alt="<?= e((string) $item['name']) ?> poster"
              class="admin-comp-card__poster"
              loading="lazy"
            >
          </a>
          <span class="admin-comp-card__category"><?= e((string) $item['category_name']) ?></span>
        </div>

        <div class="admin-comp-card__body">
          <h2 class="admin-comp-card__title"><?= e((string) $item['name']) ?></h2>

          <div class="admin-comp-card__meta">
            <?php if (!empty($item['format'])): ?>
              <div class="admin-comp-card__row">
                <i data-lucide="globe" aria-hidden="true"></i>
                <span>Format: <strong><?= e((string) $item['format']) ?></strong></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($item['team_size'])): ?>
              <div class="admin-comp-card__row">
                <i data-lucide="users" aria-hidden="true"></i>
                <span>Team: <strong><?= e((string) $item['team_size']) ?></strong></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($item['fee_label'])): ?>
              <div class="admin-comp-card__row">
                <i data-lucide="wallet" aria-hidden="true"></i>
                <span>Fee: <strong><?= e((string) $item['fee_label']) ?></strong></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($item['prize'])): ?>
              <div class="admin-comp-card__row">
                <i data-lucide="trophy" aria-hidden="true"></i>
                <span>Prize: <strong><?= e((string) $item['prize']) ?></strong></span>
              </div>
            <?php endif; ?>
          </div>

          <div class="admin-comp-card__actions">
            <a
              href="<?= e(admin_url('competitions/edit.php?id=' . (int) $item['id'])) ?>"
              class="admin-btn admin-btn--outline admin-btn--sm"
            >
              <i data-lucide="pencil"></i>
              <span>Edit</span>
            </a>
            <button
              type="button"
              class="admin-btn admin-btn--danger admin-btn--sm"
              data-open-delete-modal
              data-comp-id="<?= (int) $item['id'] ?>"
              data-comp-name="<?= e((string) $item['name']) ?>"
            >
              <i data-lucide="trash-2"></i>
              <span>Delete</span>
            </button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

<!-- Modal konfirmasi hapus -->
<div class="admin-modal" id="deleteConfirmModal" aria-hidden="true">
  <div class="admin-modal__backdrop" data-close-delete-modal></div>
  <div class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="admin-modal__head">
      <span class="admin-modal__icon" aria-hidden="true">
        <i data-lucide="trash-2"></i>
      </span>
      <h2 class="admin-modal__title" id="deleteModalTitle">Delete Competition</h2>
    </div>

    <p class="admin-modal__desc">
      Are you sure you want to delete this competition from the catalog? This action cannot be undone.
    </p>

    <div class="admin-modal__target" id="deleteConfirmName"></div>

    <form action="<?= e(admin_url('competitions/delete.php')) ?>" method="POST" class="admin-modal__actions">
      <input type="hidden" name="id" id="deleteConfirmId" value="">
      <button type="button" class="admin-btn admin-btn--outline" data-close-delete-modal>
        <span>Cancel</span>
      </button>
      <button type="submit" class="admin-btn admin-btn--primary">
        <i data-lucide="trash-2"></i>
        <span>Confirm Delete</span>
      </button>
    </form>
  </div>
</div>

<?php admin_render_end(); ?>
