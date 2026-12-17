<?php
declare(strict_types=1);

$form = $form ?? [];
$errors = $errors ?? [];
$categories = $categories ?? [];
$isEdit = $isEdit ?? false;
$existingPoster = $existingPoster ?? '';
$competitionFormats = admin_competition_formats();
$hasPoster = $existingPoster !== '';
$posterPreviewSrc = $hasPoster ? public_asset($existingPoster) : '';
?>

<!-- Bagian 1: Informasi Dasar -->
<section class="admin-form-section" aria-labelledby="sectionBasicInfo">
  <div class="admin-form-section__head">
    <span class="admin-form-section__index">01</span>
    <div>
      <h2 class="admin-form-section__title" id="sectionBasicInfo">Basic Information</h2>
      <p class="admin-form-section__desc">Competition title, poster image, category, and format.</p>
    </div>
  </div>

  <div class="admin-form-grid">

    <div class="admin-field admin-field--full">
      <label for="compName" class="admin-field__label">
        Competition Name <span class="admin-field__req">*</span>
      </label>
      <input
        type="text"
        id="compName"
        name="name"
        class="admin-input"
        value="<?= e((string) $form['name']) ?>"
        placeholder="Enter competition title"
        required
      >
      <?php if (!empty($errors['name'])): ?>
        <span class="admin-field__error"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </div>

    <div class="admin-field admin-field--full">
      <label for="compPoster" class="admin-field__label">
        Competition Poster <?php if (!$isEdit): ?><span class="admin-field__req">*</span><?php endif; ?>
      </label>
      <div class="poster-upload-grid">
        <div class="poster-preview-box <?= $hasPoster ? 'has-image' : '' ?>" id="posterPreviewBox">
          <img
            src="<?= e($posterPreviewSrc) ?>"
            alt="Competition poster preview"
            id="competitionPosterPreview"
            class="<?= $hasPoster ? '' : 'is-empty' ?>"
          >
          <div class="poster-preview-placeholder" id="posterPreviewPlaceholder" <?= $hasPoster ? 'style="display:none;"' : '' ?>>
            <i data-lucide="image" aria-hidden="true"></i>
            <span>No image selected</span>
          </div>
        </div>

        <label class="poster-dropzone" for="compPoster">
          <input
            type="file"
            id="compPoster"
            name="poster"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            data-poster-input="competitionPosterPreview"
            data-poster-placeholder="posterPreviewPlaceholder"
            <?= !$isEdit ? 'required' : '' ?>
          >
          <i data-lucide="upload-cloud" aria-hidden="true"></i>
          <span class="poster-dropzone__title">
            <?= $isEdit ? 'Upload a new poster to replace current image' : 'Click to upload or drag poster image here' ?>
          </span>
          <span class="poster-dropzone__meta" data-poster-filename>
            <?= $isEdit
                ? 'Leave empty to keep existing poster (JPG, JPEG, PNG, WEBP · max 5MB)'
                : 'Supported formats: JPG, JPEG, PNG, WEBP (max 5MB)' ?>
          </span>
        </label>
      </div>
      <?php if (!empty($errors['poster'])): ?>
        <span class="admin-field__error"><?= e($errors['poster']) ?></span>
      <?php endif; ?>
    </div>

    <div class="admin-field">
      <label for="compCategory" class="admin-field__label">
        Category <span class="admin-field__req">*</span>
      </label>
      <select id="compCategory" name="category_slug" class="admin-select" required>
        <option value="">Select category...</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e((string) $cat['slug']) ?>" <?= (string) $form['category_slug'] === (string) $cat['slug'] ? 'selected' : '' ?>>
            <?= e((string) $cat['index']) ?> — <?= e((string) $cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['category_slug'])): ?>
        <span class="admin-field__error"><?= e($errors['category_slug']) ?></span>
      <?php endif; ?>
    </div>

    <div class="admin-field">
      <label for="compFormat" class="admin-field__label">Format</label>
      <select id="compFormat" name="format" class="admin-select">
        <option value="">Not specified</option>
        <?php foreach ($competitionFormats as $fmt): ?>
          <option value="<?= e($fmt) ?>" <?= (string) $form['format'] === $fmt ? 'selected' : '' ?>>
            <?= e($fmt) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</section>

<!-- Bagian 2: Detail & Sumber -->
<section class="admin-form-section" aria-labelledby="sectionCompDetails">
  <div class="admin-form-section__head">
    <span class="admin-form-section__index">02</span>
    <div>
      <h2 class="admin-form-section__title" id="sectionCompDetails">Details &amp; Source</h2>
      <p class="admin-form-section__desc">Registration fee, team size, prize &amp; recognition, and original source link.</p>
    </div>
  </div>

  <div class="admin-form-grid">

    <div class="admin-field admin-field--full">
      <label for="compFeeAmount" class="admin-field__label">Registration Fee</label>
      <div class="fee-input-group">
        <div class="fee-rupiah-wrap">
          <span class="fee-rupiah-prefix" aria-hidden="true">Rp</span>
          <input
            type="text"
            inputmode="numeric"
            id="compFeeAmount"
            name="registration_fee_amount"
            class="admin-input fee-rupiah-input"
            value="<?= e((string) $form['registration_fee_amount']) ?>"
            placeholder="e.g. 100000"
            data-fee-amount
            <?= !empty($form['is_free_registration']) ? 'disabled' : '' ?>
          >
        </div>

        <label class="fee-free-toggle" for="compFreeRegistration">
          <input
            type="checkbox"
            id="compFreeRegistration"
            name="is_free_registration"
            value="1"
            data-fee-free-toggle
            <?= !empty($form['is_free_registration']) ? 'checked' : '' ?>
          >
          <span>Free Registration</span>
        </label>
      </div>
      <span class="admin-field__hint">Check Free Registration for free events, or enter nominal amount in Rupiah.</span>
    </div>

    <div class="admin-field">
      <label for="compTeamSize" class="admin-field__label">Team Size</label>
      <input
        type="text"
        id="compTeamSize"
        name="team_size"
        class="admin-input"
        value="<?= e((string) $form['team_size']) ?>"
        placeholder="e.g. Individual, 2 Students / Team, 3 Students / Team"
      >
    </div>

    <div class="admin-field">
      <label for="compSourceUrl" class="admin-field__label">Original Source URL</label>
      <input
        type="url"
        id="compSourceUrl"
        name="source_url"
        class="admin-input"
        value="<?= e((string) $form['source_url']) ?>"
        placeholder="https://instagram.com/... or official website"
      >
      <?php if (!empty($errors['source_url'])): ?>
        <span class="admin-field__error"><?= e($errors['source_url']) ?></span>
      <?php endif; ?>
    </div>

    <div class="admin-field admin-field--full">
      <label for="compPrize" class="admin-field__label">Prize &amp; Recognition</label>
      <textarea
        id="compPrize"
        name="prize"
        class="admin-textarea admin-textarea--compact"
        placeholder="e.g. Rp50.000.000 + Trophy & E-Certificate"
      ><?= e((string) $form['prize']) ?></textarea>
    </div>
  </div>
</section>
