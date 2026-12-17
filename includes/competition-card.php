<?php
declare(strict_types=1);
$competition = $competition ?? [];
$detailHref = !empty($competition['id'])
    ? url('detail.php?id=' . (int) $competition['id'])
    : url('detail.php?slug=' . urlencode((string) ($competition['slug'] ?? '')));
$teamLabel = trim((string) ($competition['team_size'] ?? ''));
$feeLabel = trim((string) ($competition['fee_label'] ?? ''));
$formatLabel = trim((string) ($competition['format'] ?? ''));
$prizeLabel = trim((string) ($competition['prize'] ?? ''));
?>
<a
  href="<?= e($detailHref) ?>"
  class="comp-card"
  data-comp-title="<?= e(strtolower((string) $competition['title'])) ?>"
  data-comp-org="<?= e(strtolower($teamLabel . ' ' . $feeLabel . ' ' . $prizeLabel)) ?>"
  data-comp-category="<?= e((string) $competition['category_slug']) ?>"
  data-comp-format="<?= e($formatLabel) ?>"
>
  <div class="comp-card__media">
    <img
      src="<?= e(asset((string) $competition['poster'])) ?>"
      alt="<?= e((string) $competition['title']) ?> poster"
      class="comp-card__poster"
      loading="lazy"
      width="640"
      height="400"
    >
    <div class="comp-card__vignette" aria-hidden="true"></div>

    <div class="comp-card__badges">
      <span class="comp-badge comp-badge--category"><?= e((string) $competition['category_name']) ?></span>
    </div>
  </div>

  <div class="comp-card__body">
    <h3 class="comp-card__title"><?= e((string) $competition['title']) ?></h3>

    <?php if ($formatLabel !== ''): ?>
      <div class="comp-card__format">
        <span class="comp-badge comp-badge--format"><?= e($formatLabel) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($teamLabel !== ''): ?>
      <p class="comp-card__organizer">
        <i data-lucide="users" aria-hidden="true"></i>
        <span><?= e($teamLabel) ?></span>
      </p>
    <?php endif; ?>

    <?php if ($prizeLabel !== ''): ?>
      <p class="comp-card__organizer">
        <i data-lucide="trophy" aria-hidden="true"></i>
        <span><?= e($prizeLabel) ?></span>
      </p>
    <?php endif; ?>

    <div class="comp-card__footer">
      <span class="comp-card__deadline">
        <i data-lucide="wallet" aria-hidden="true"></i>
        <span><strong><?= e($feeLabel !== '' ? $feeLabel : 'Not specified') ?></strong></span>
      </span>
      <span class="comp-card__cta" aria-hidden="true">
        <i data-lucide="arrow-up-right"></i>
      </span>
    </div>
  </div>
</a>
