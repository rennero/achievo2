<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';

admin_require_auth();

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$competition = admin_find_competition($id);

if ($competition === null) {
    admin_redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_delete_competition($id);
    admin_redirect('dashboard.php');
}

admin_render_start(
    'Delete Competition',
    'Confirm permanent removal from the ACHIEVO catalog.',
    'competitions',
    [
        'label' => 'Back to Competitions',
        'href' => admin_url('dashboard.php'),
        'icon' => 'arrow-left',
    ]
);
?>

<section class="delete-confirm-card" aria-labelledby="deleteHeading">
  <h2 class="admin-modal__title" id="deleteHeading">Confirm Delete</h2>
  <p class="admin-modal__desc">
    Are you sure you want to delete this competition from the catalog? This action cannot be undone.
  </p>

  <div class="delete-confirm__summary">
    <img
      src="<?= e(public_asset((string) $competition['poster'])) ?>"
      alt="<?= e((string) $competition['name']) ?>"
      class="delete-confirm__thumb"
    >
    <div>
      <div class="admin-comp-card__title" style="font-size:0.95rem;"><?= e((string) $competition['name']) ?></div>
      <div class="admin-topbar__subtitle" style="font-size:0.8rem;">
        <?= e((string) $competition['category_name']) ?><?= !empty($competition['format']) ? ' · ' . e((string) $competition['format']) : '' ?>
      </div>
    </div>
  </div>

  <form action="<?= e(admin_url('competitions/delete.php')) ?>" method="POST" class="admin-modal__actions">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <a href="<?= e(admin_url('dashboard.php')) ?>" class="admin-btn admin-btn--outline">
      <span>Cancel</span>
    </a>
    <button type="submit" class="admin-btn admin-btn--primary">
      <i data-lucide="trash-2"></i>
      <span>Confirm Delete</span>
    </button>
  </form>
</section>

<?php admin_render_end(); ?>
