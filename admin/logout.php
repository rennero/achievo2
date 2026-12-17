<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

unset($_SESSION['achievo_admin_auth']);
admin_redirect('login.php');
