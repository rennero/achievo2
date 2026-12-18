<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../services/CompetitionService.php';

require_once __DIR__ . '/../../config/database.php';

function admin_db(): PDO
{
    global $pdo;

    return $pdo;
}
function admin_root_base(): string
{
    static $root = null;
    if ($root !== null) {
        return $root;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/admin/login.php');
    $pos = strpos($scriptName, '/admin/');
    if ($pos !== false) {
        $root = rtrim(substr($scriptName, 0, $pos), '/');
        return $root;
    }

    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $root = ($dir === '' || $dir === '.') ? '' : $dir;
    return $root;
}

function public_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    $base = admin_root_base();
    if ($clean === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . $clean;
}

function public_asset(string $path): string
{
    if (str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return public_url('assets/' . ltrim($path, '/'));
}

function admin_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    $base = admin_root_base();
    return $base . '/admin/' . $clean;
}

function admin_asset(string $path): string
{
    return admin_url('assets/' . ltrim($path, '/'));
}

function admin_redirect(string $path): void
{
    header('Location: ' . admin_url($path));
    exit;
}

function admin_is_logged_in(): bool
{
    return !empty($_SESSION['achievo_admin_auth']['logged_in']);
}

// Verifikasi username & password admin sementara (nanti ganti ke database)
function admin_authenticate(string $username, string $password): ?array
{
    $sql = "SELECT id, username, password, role
            FROM admins
            WHERE username = :username
            LIMIT 1";

    $stmt = admin_db()->prepare($sql);
    $stmt->execute([
        ':username' => $username,
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($password, $admin['password'])) {
        return null;
    }

    return [
        'id' => (int) $admin['id'],
        'username' => $admin['username'],
        'role' => $admin['role'],
    ];
}

function admin_require_auth(): void
{
    if (!admin_is_logged_in()) {
        admin_redirect('login.php');
    }
}

function admin_slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-') ?: 'competition-' . time();
}

// Pilihan format lomba
function admin_competition_formats(): array
{
    return [
        'Online',
        'Offline',
        'Hybrid',
    ];
}

function admin_parse_registration_fee(bool $isFree, string $rawAmount): array
{
    if ($isFree) {
        return [
            'is_free' => true,
            'amount' => '',
            'fee_type' => 'Free',
            'fee_label' => 'Free Registration',
        ];
    }

    $digits = preg_replace('/[^0-9]/', '', $rawAmount) ?? '';
    if ($digits === '') {
        return [
            'is_free' => false,
            'amount' => '',
            'fee_type' => '',
            'fee_label' => '',
        ];
    }

    $num = (int) $digits;
    if ($num === 0) {
        return [
            'is_free' => true,
            'amount' => '',
            'fee_type' => 'Free',
            'fee_label' => 'Free Registration',
        ];
    }

    return [
        'is_free' => false,
        'amount' => (string) $num,
        'fee_type' => 'Paid',
        'fee_label' => 'Rp' . number_format($num, 0, ',', '.'),
    ];
}

function admin_get_categories(): array
{
    return CompetitionService::getCategories();
}

function admin_find_category_by_slug(string $slug): ?array
{
    foreach (admin_get_categories() as $cat) {
        if ($cat['slug'] === $slug) {
            return $cat;
        }
    }
    return null;
}

// Penyimpanan lomba sementara di session (nanti ganti ke database)

function admin_get_competitions(): array
{
    $stmt = admin_db()->query(
        "SELECT * FROM competitions ORDER BY id DESC"
    );

    $rows = $stmt->fetchAll();
    $categories = admin_get_categories();
    $results = [];

    foreach ($rows as $row) {
        $categoryCode = (string) $row['category'];
        $category = null;

        foreach ($categories as $cat) {
            if ($cat['index'] === $categoryCode) {
                $category = $cat;
                break;
            }
        }

        $isFree = (bool) $row['is_free_registration'];
        $amount = (float) $row['registration_fee'];

        $name = (string) $row['competition_name'];

        $results[] = [
            'id' => (int) $row['id'],
            'name' => $name,
            'title' => $name,
            'slug' => admin_slugify($name) . '-' . (int) $row['id'],
            'poster' => (string) $row['poster'],
            'category_slug' => $category['slug'] ?? '',
            'category_name' => $category['name'] ?? '',
            'format' => (string) ($row['competition_format'] ?? ''),
            'is_free_registration' => $isFree,
            'registration_fee_amount' => $isFree ? '' : (string) $amount,
            'fee' => $isFree ? 'Free' : 'Paid',
            'fee_label' => $isFree
                ? 'Free Registration'
                : 'Rp' . number_format($amount, 0, ',', '.'),
            'team_size' => (string) $row['team_size'],
            'source_url' => (string) $row['source_url'],
            'prize' => (string) $row['prize_recognition'],
            'published_at' => (string) $row['created_at'],
            'updated_at' => (string) $row['updated_at'],
        ];
    }

    return $results;
}


function admin_find_competition(int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    foreach (admin_get_competitions() as $item) {
        if ((int) $item['id'] === $id) {
            return $item;
        }
    }

    return null;
}


function admin_store_poster_upload(?array $file, bool $required, string $existingPath = ''): array
{
    $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($uploadError === UPLOAD_ERR_NO_FILE || empty($file['tmp_name'])) {
        if ($required && $existingPath === '') {
            return [
                'path' => null,
                'error' => 'Competition poster is required.'
            ];
        }

        return ['path' => $existingPath, 'error' => null];
    }

    if ($uploadError !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Poster upload failed. Please try again.'];
    }

    $tmpFile = (string) $file['tmp_name'];
    $size = (int) ($file['size'] ?? 0);

    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        return ['path' => null, 'error' => 'Poster image must be smaller than 5 MB.'];
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $mime = '';

    
$mime = '';

if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    if ($finfo !== false) {
        $mime = strtolower(trim((string) finfo_file($finfo, $tmpFile)));
        finfo_close($finfo);
    }
}

// Fallback jika deteksi MIME dari finfo tidak cocok.
if (!isset($allowedMimes[$mime]) && function_exists('getimagesize')) {
    $imageInfo = getimagesize($tmpFile);

    if ($imageInfo !== false) {
        $mime = strtolower(trim((string) ($imageInfo['mime'] ?? '')));
    }
}

// Alias MIME untuk beberapa jenis JPG.
if ($mime === 'image/pjpeg') {
    $mime = 'image/jpeg';
}

if (!isset($allowedMimes[$mime])) {
    return [
        'path' => null,
        'error' => 'Only JPG, JPEG, PNG, and WEBP images are supported.'
    ];
}


    $projectRoot = dirname(__DIR__, 2);
    $uploadDirectory = $projectRoot . '/assets/images/competitions';

    if (!is_dir($uploadDirectory)) {
        if (!mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            return ['path' => null, 'error' => 'Could not create poster directory.'];
        }
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
    $destination = $uploadDirectory . '/' . $filename;

    if (!move_uploaded_file($tmpFile, $destination)) {
        return ['path' => null, 'error' => 'Failed to save poster image.'];
    }

    return [
        'path' => 'images/competitions/' . $filename,
        'error' => null
    ];
}

function admin_validate_competition_form(array $form): array
{
    $errors = [];

    if (trim((string) ($form['name'] ?? '')) === '') {
        $errors['name'] = 'Competition Name is required.';
    }
    if (trim((string) ($form['category_slug'] ?? '')) === '' || admin_find_category_by_slug((string) $form['category_slug']) === null) {
        $errors['category_slug'] = 'Please select a valid ACHIEVO category.';
    }

    $sourceUrl = trim((string) ($form['source_url'] ?? ''));
    if ($sourceUrl !== '' && filter_var($sourceUrl, FILTER_VALIDATE_URL) === false) {
        $errors['source_url'] = 'Please enter a valid URL (including https://).';
    }

    return $errors;
}


function admin_create_competition(array $data, string $posterPath): int
{
    $cat = admin_find_category_by_slug(
        (string) ($data['category_slug'] ?? '')
    );

    if (!$cat) {
        throw new RuntimeException('Kategori kompetisi tidak valid.');
    }

    $feeInfo = admin_parse_registration_fee(
        !empty($data['is_free_registration']),
        (string) ($data['registration_fee_amount'] ?? '')
    );

    $name = trim((string) ($data['name'] ?? ''));

    $format = trim((string) ($data['format'] ?? ''));
    $format = $format !== '' ? $format : null;

    $categoryCode = (string) ($cat['index'] ?? '');

    $feeAmount = !empty($feeInfo['is_free'])
        ? 0
        : (float) $feeInfo['amount'];

    $sql = "INSERT INTO competitions (
        competition_name,
        poster,
        category,
        competition_format,
        registration_fee,
        is_free_registration,
        team_size,
        source_url,
        prize_recognition
    ) VALUES (
        :name,
        :poster,
        :category,
        :format,
        :fee,
        :is_free,
        :team_size,
        :source_url,
        :prize
    )";

    $stmt = admin_db()->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':poster' => $posterPath,
        ':category' => $categoryCode,
        ':format' => $format,
        ':fee' => $feeAmount,
        ':is_free' => !empty($feeInfo['is_free']) ? 1 : 0,
        ':team_size' => trim((string) ($data['team_size'] ?? '')),
        ':source_url' => trim((string) ($data['source_url'] ?? '')),
        ':prize' => trim((string) ($data['prize'] ?? '')),
    ]);

    return (int) admin_db()->lastInsertId();
}

function admin_update_competition(int $id, array $data, string $posterPath): bool
{
    $cat = admin_find_category_by_slug(
        (string) ($data['category_slug'] ?? '')
    );

    if (!$cat) {
        throw new RuntimeException('Kategori kompetisi tidak valid.');
    }

    $feeInfo = admin_parse_registration_fee(
        !empty($data['is_free_registration']),
        (string) ($data['registration_fee_amount'] ?? '')
    );

    $format = trim((string) ($data['format'] ?? ''));
    $format = $format !== '' ? $format : null;

    $feeAmount = !empty($feeInfo['is_free'])
        ? 0
        : (float) $feeInfo['amount'];

    // Pastikan data memang tersedia.
    $check = admin_db()->prepare(
        "SELECT id, poster FROM competitions WHERE id = :id"
    );
    $check->execute([':id' => $id]);

    $existing = $check->fetch(PDO::FETCH_ASSOC);

    if (!$existing) {
        return false;
    }

    // Jika tidak ada poster baru, pertahankan poster lama.
    $poster = $posterPath !== ''
        ? $posterPath
        : (string) $existing['poster'];

    $sql = "UPDATE competitions SET
        competition_name = :name,
        poster = :poster,
        category = :category,
        competition_format = :format,
        registration_fee = :fee,
        is_free_registration = :is_free,
        team_size = :team_size,
        source_url = :source_url,
        prize_recognition = :prize
        WHERE id = :id";

    $stmt = admin_db()->prepare($sql);

    $stmt->execute([
        ':name' => trim((string) ($data['name'] ?? '')),
        ':poster' => $poster,
        ':category' => (string) $cat['index'],
        ':format' => $format,
        ':fee' => $feeAmount,
        ':is_free' => !empty($feeInfo['is_free']) ? 1 : 0,
        ':team_size' => trim((string) ($data['team_size'] ?? '')),
        ':source_url' => trim((string) ($data['source_url'] ?? '')),
        ':prize' => trim((string) ($data['prize'] ?? '')),
        ':id' => $id,
    ]);

    return true;
}
function admin_delete_competition(int $id): bool
{
    $sql = "DELETE FROM competitions WHERE id = :id";

    $stmt = admin_db()->prepare($sql);

    $stmt->execute([
        ':id' => $id,
    ]);

    return $stmt->rowCount() > 0;
}
