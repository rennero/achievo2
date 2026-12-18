<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';

admin_require_auth();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$competition = admin_find_competition($id);

if ($competition === null) {
    admin_redirect('dashboard.php');
}

$categories = admin_get_categories();
$errors = [];
$isEdit = true;
$existingPoster = (string) ($competition['poster'] ?? '');
$form = admin_read_competition_form(null, $competition);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = admin_read_competition_form($_POST);
    $errors = admin_validate_competition_form($form);
    $uploadResult = admin_store_poster_upload($_FILES['poster'] ?? null, false, $existingPoster);

    if ($uploadResult['error'] !== null) {
        $errors['poster'] = $uploadResult['error'];
    }

    if (empty($errors) && $uploadResult['path'] !== null) {
        admin_update_competition($id, $form, $uploadResult['path']);
        admin_redirect('dashboard.php');
    }
}

// UBAH DI SINI: judul halaman edit lomba
admin_render_start(
    'Edit Competition',
    '',
    'competitions',
    ['label' => 'Back to Competitions', 'href' => admin_url('dashboard.php'), 'icon' => 'arrow-left']
);
?>
<form action="<?= e(admin_url('competitions/edit.php?id=' . (int) $id)) ?>" method="POST" enctype="multipart/form-data" class="admin-form" novalidate>
  <input type="hidden" name="id" value="<?= (int) $id ?>">
  <?php include __DIR__ . '/_form_fields.php'; ?>

  <div class="admin-form-footer">
    <a href="<?= e(admin_url('dashboard.php')) ?>" class="admin-btn admin-btn--outline"><span>Cancel</span></a>
    <button type="submit" class="admin-btn admin-btn--primary"><i data-lucide="save"></i><span>Save Competition</span></button>
  </div>
</form>
<?php admin_render_end(); ?>
