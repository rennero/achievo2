<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (admin_is_logged_in()) {
    admin_redirect('dashboard.php');
}

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $admin = admin_authenticate($username, $password);

        if ($admin !== null) {
            $_SESSION['achievo_admin_auth'] = [
                'logged_in' => true,
                'username' => (string) $admin['username'],
                'role' => (string) $admin['role'],
                'logged_in_at' => date('Y-m-d H:i'),
            ];
            admin_redirect('dashboard.php');
        }

        $error = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#080808">
  <title>ADMIN PORTAL — ACHIEVO</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(public_asset('images/logo/achievo-mark.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(public_asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(admin_asset('css/login.css')) ?>">
  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body class="login-body">
  <div class="login-wrapper">
    <section class="login-card" aria-labelledby="adminPortalHeading">
      <span class="login-card__corner login-card__corner--tl" aria-hidden="true"></span>
      <span class="login-card__corner login-card__corner--tr" aria-hidden="true"></span>
      <span class="login-card__corner login-card__corner--bl" aria-hidden="true"></span>
      <span class="login-card__corner login-card__corner--br" aria-hidden="true"></span>

      <header class="login-header">
        <a href="<?= e(public_url('index.php')) ?>" class="login-brand" aria-label="ACHIEVO Public Website">
          <span class="login-brand__mark">
            <img src="<?= e(public_asset('images/logo/achievo-mark.svg')) ?>" alt="" width="22" height="22">
          </span>
          <span class="login-brand__text">ACHIEVO</span>
        </a>
      </header>

      <?php if ($error !== ''): ?>
        <div class="login-alert" role="alert">
          <i data-lucide="alert-circle" aria-hidden="true"></i>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= e(admin_url('login.php')) ?>" method="POST" class="login-form" novalidate>
        <div class="login-field">
          <label for="adminUsername" class="login-label">Username</label>
          <div class="login-input-wrap">
            <span class="login-input-icon" aria-hidden="true">
              <i data-lucide="user"></i>
            </span>
            <input
              type="text"
              id="adminUsername"
              name="username"
              class="login-input"
              value="<?= e($username) ?>"
              placeholder="Enter administrator username"
              autocomplete="username"
              required
              autofocus
            >
          </div>
        </div>

        <div class="login-field">
          <label for="adminPassword" class="login-label">Password</label>
          <div class="login-input-wrap">
            <span class="login-input-icon" aria-hidden="true">
              <i data-lucide="lock"></i>
            </span>
            <input
              type="password"
              id="adminPassword"
              name="password"
              class="login-input"
              placeholder="Enter administrator password"
              autocomplete="current-password"
              required
            >
          </div>
        </div>

        <button type="submit" class="login-submit">
          <span>Login to Dashboard</span>
          <i data-lucide="arrow-right"></i>
        </button>
      </form>
    </section>

    <footer class="login-footer">
      <a href="<?= e(public_url('index.php')) ?>">
        <i data-lucide="arrow-left"></i>
        <span>Back to Public Website</span>
      </a>
    </footer>
  </div>

  <script src="<?= e(admin_asset('js/admin.js')) ?>" defer></script>
</body>
</html>
