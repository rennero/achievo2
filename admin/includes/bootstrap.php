<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../services/CompetitionService.php';

// Username & password login admin sementara
define('ADMIN_DEMO_USERNAME', 'akurajakaumember');
define('ADMIN_DEMO_PASSWORD', 'limaribubos');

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
    if ($username === ADMIN_DEMO_USERNAME && $password === ADMIN_DEMO_PASSWORD) {
        return [
            'username' => $username,
            'role' => 'Super Administrator',
        ];
    }
    return null;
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
    unset($_SESSION['achievo_admin_competitions']);

    if (!isset($_SESSION['achievo_competitions']) || !is_array($_SESSION['achievo_competitions'])) {
        $_SESSION['achievo_competitions'] = [];
    }

    return $_SESSION['achievo_competitions'];
}

function admin_find_competition(int $id): ?array
{
    foreach (admin_get_competitions() as $item) {
        if ((int) ($item['id'] ?? 0) === $id) {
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
            return ['path' => null, 'error' => 'Competition poster is required.'];
        }
        return ['path' => $existingPath, 'error' => null];
    }

    if ($uploadError !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Poster upload failed. Please try again.'];
    }

    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        return ['path' => null, 'error' => 'Poster image must be smaller than 5 MB.'];
    }

    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $detected = finfo_file($finfo, (string) $file['tmp_name']);
            finfo_close($finfo);
            if (is_string($detected)) {
                $mime = $detected;
            }
        }
    }
    if ($mime === '' && function_exists('mime_content_type')) {
        $mime = (string) (mime_content_type((string) $file['tmp_name']) ?: '');
    }
    if ($mime === '' && function_exists('getimagesize')) {
        $imgInfo = @getimagesize((string) $file['tmp_name']);
        if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
            $mime = (string) $imgInfo['mime'];
        }
    }

    if (!in_array($mime, $allowedMimes, true)) {
        return ['path' => null, 'error' => 'Only JPG, JPEG, PNG, and WEBP images are supported.'];
    }

    $bytes = file_get_contents((string) $file['tmp_name']);
    if ($bytes === false) {
        return ['path' => null, 'error' => 'Failed to read uploaded poster image.'];
    }

    return ['path' => 'data:' . $mime . ';base64,' . base64_encode($bytes), 'error' => null];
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
    $items = admin_get_competitions();
    $maxId = 0;
    foreach ($items as $item) {
        $maxId = max($maxId, (int) ($item['id'] ?? 0));
    }
    $newId = $maxId + 1;

    $cat = admin_find_category_by_slug((string) ($data['category_slug'] ?? ''));
    $catName = $cat ? (string) $cat['name'] : '';
    $catSlug = $cat ? (string) $cat['slug'] : '';

    $feeInfo = admin_parse_registration_fee(
        !empty($data['is_free_registration']),
        (string) ($data['registration_fee_amount'] ?? '')
    );

    $now = date('Y-m-d H:i:s');
    $name = trim((string) $data['name']);
    $slug = admin_slugify($name) . '-' . $newId;

    array_unshift($items, [
        'id' => $newId,
        'slug' => $slug,
        'name' => $name,
        'title' => $name,
        'poster' => $posterPath,
        'category_slug' => $catSlug,
        'category_name' => $catName,
        'format' => trim((string) ($data['format'] ?? '')),
        'is_free_registration' => $feeInfo['is_free'],
        'registration_fee_amount' => $feeInfo['amount'],
        'fee' => $feeInfo['fee_type'],
        'fee_label' => $feeInfo['fee_label'],
        'team_size' => trim((string) ($data['team_size'] ?? '')),
        'source_url' => trim((string) ($data['source_url'] ?? '')),
        'prize' => trim((string) ($data['prize'] ?? '')),
        'published_at' => $now,
        'updated_at' => $now,
    ]);

    $_SESSION['achievo_competitions'] = $items;
    return $newId;
}

function admin_update_competition(int $id, array $data, string $posterPath): bool
{
    $items = admin_get_competitions();
    $updated = false;

    $cat = admin_find_category_by_slug((string) ($data['category_slug'] ?? ''));
    $catName = $cat ? (string) $cat['name'] : '';
    $catSlug = $cat ? (string) $cat['slug'] : '';

    $feeInfo = admin_parse_registration_fee(
        !empty($data['is_free_registration']),
        (string) ($data['registration_fee_amount'] ?? '')
    );

    foreach ($items as &$item) {
        if ((int) ($item['id'] ?? 0) === $id) {
            $name = trim((string) $data['name']);
            $item['name'] = $name;
            $item['title'] = $name;
            $item['poster'] = $posterPath !== '' ? $posterPath : (string) ($item['poster'] ?? '');
            $item['category_slug'] = $catSlug;
            $item['category_name'] = $catName;
            $item['format'] = trim((string) ($data['format'] ?? ''));
            $item['is_free_registration'] = $feeInfo['is_free'];
            $item['registration_fee_amount'] = $feeInfo['amount'];
            $item['fee'] = $feeInfo['fee_type'];
            $item['fee_label'] = $feeInfo['fee_label'];
            $item['team_size'] = trim((string) ($data['team_size'] ?? ''));
            $item['source_url'] = trim((string) ($data['source_url'] ?? ''));
            $item['prize'] = trim((string) ($data['prize'] ?? ''));
            $item['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    unset($item);

    if ($updated) {
        $_SESSION['achievo_competitions'] = $items;
    }

    return $updated;
}

function admin_delete_competition(int $id): bool
{
    $items = admin_get_competitions();
    $remaining = array_values(array_filter(
        $items,
        static fn(array $item): bool => (int) ($item['id'] ?? 0) !== $id
    ));

    if (count($remaining) === count($items)) {
        return false;
    }

    $_SESSION['achievo_competitions'] = $remaining;
    return true;
}
