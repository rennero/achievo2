<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';

admin_require_auth();

$categories = admin_get_categories();
$errors = [];
$isEdit = false;
$existingPoster = '';
$form = admin_read_competition_form();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = admin_read_competition_form($_POST);
    $errors = admin_validate_competition_form($form);
    $uploadResult = admin_store_poster_upload($_FILES['poster'] ?? null, true, '');

    if ($uploadResult['error'] !== null) {
        $errors['poster'] = $uploadResult['error'];
    }

    if (empty($errors) && $uploadResult['path'] !== null) {
        admin_create_competition($form, $uploadResult['path']);
        admin_redirect('dashboard.php');
    }
}

// UBAH DI SINI: judul & subjudul halaman tambah lomba
admin_render_start(
    'Add Competition',
    'Enter competition details to publish directly to the ACHIEVO user catalog.',
    'add-competition',
    ['label' => 'Back to Competitions', 'href' => admin_url('dashboard.php'), 'icon' => 'arrow-left']
);
?>
<form action="<?= e(admin_url('competitions/create.php')) ?>" method="POST" enctype="multipart/form-data" class="admin-form" novalidate>
  <?php include __DIR__ . '/_form_fields.php'; ?>

  <div class="admin-form-footer">
    <a href="<?= e(admin_url('dashboard.php')) ?>" class="admin-btn admin-btn--outline"><span>Cancel</span></a>
    <button type="submit" class="admin-btn admin-btn--primary"><i data-lucide="check"></i><span>Save Competition</span></button>
  </div>
</form>
<?php admin_render_end(); ?>
