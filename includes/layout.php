<?php
declare(strict_types=1);

function public_render_start(string $title, string $description = '', bool $loadFonts = true): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if ($description !== ''): ?>
    <meta name="description" content="<?= e($description) ?>">
  <?php endif; ?>
  <!-- UBAH DI SINI: warna tema browser & ikon tab -->
  <meta name="theme-color" content="#080808">
  <title><?= e($title) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo/achievo-mark.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php if ($loadFonts): ?>
    <!-- UBAH DI SINI: URL font Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/public.css')) ?>">
  <!-- UBAH DI SINI: URL library ikon Lucide -->
  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
  <header class="site-header" id="siteHeader">
    <div class="container navbar">
      <!-- UBAH DI SINI: logo dan nama brand navbar -->
      <a href="<?= e(url('index.php')) ?>" class="brand-logo" aria-label="ACHIEVO Home">
        <span class="brand-logo__mark">
          <img src="<?= e(asset('images/logo/achievo-mark.svg')) ?>" alt="" width="20" height="20">
        </span>
        <span class="brand-logo__text">ACHIEVO</span>
      </a>
    </div>
  </header>
    <?php
}

function public_render_end(): void
{
    ?>
  <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
    <?php
}
