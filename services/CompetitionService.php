<?php
declare(strict_types=1);

class CompetitionService
{
    // UBAH DI SINI: daftar kategori lomba (index, slug, nama, dan ikon Lucide)
    public static function getCategories(): array
    {
        return [
            ['index' => '01', 'slug' => 'programming-hackathon', 'name' => 'Programming & Hackathon', 'icon' => 'code-2'],
            ['index' => '02', 'slug' => 'cyber-security-ctf', 'name' => 'Cyber Security & CTF', 'icon' => 'shield'],
            ['index' => '03', 'slug' => 'ui-ux-design', 'name' => 'UI/UX Design', 'icon' => 'layers'],
            ['index' => '04', 'slug' => 'data-science', 'name' => 'Data Science', 'icon' => 'bar-chart-3'],
            ['index' => '05', 'slug' => 'artificial-intelligence', 'name' => 'Artificial Intelligence', 'icon' => 'cpu'],
            ['index' => '06', 'slug' => 'robotics-iot', 'name' => 'Robotics & IoT', 'icon' => 'bot'],
            ['index' => '07', 'slug' => 'game-development', 'name' => 'Game Development', 'icon' => 'gamepad-2'],
            ['index' => '08', 'slug' => 'business-startup', 'name' => 'Business & Startup', 'icon' => 'briefcase'],
            ['index' => '09', 'slug' => 'scientific-writing', 'name' => 'Scientific Writing', 'icon' => 'file-text'],
            ['index' => '10', 'slug' => 'technology-innovation', 'name' => 'Technology Innovation', 'icon' => 'sparkles'],
        ];
    }

    private static function db(): PDO
    {
        static $connection = null;

        if ($connection instanceof PDO) {
            return $connection;
        }

        require __DIR__ . '/../config/database.php';

        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Database connection tidak tersedia.');
        }

        $connection = $pdo;
        return $connection;
    }

    public static function getAllCompetitions(): array
    {
        $stmt = self::db()->query(
            "SELECT * FROM competitions ORDER BY id DESC"
        );

        $rows = $stmt->fetchAll();
        $categories = self::getCategories();
        $results = [];

        foreach ($rows as $row) {
            $categoryCode = (string) ($row['category'] ?? '');
            $category = null;

            foreach ($categories as $item) {
                if ($item['index'] === $categoryCode) {
                    $category = $item;
                    break;
                }
            }

            $title = trim((string) ($row['competition_name'] ?? ''));
            $slugBase = preg_replace('/[^a-z0-9]+/', '-', strtolower($title)) ?? '';
            $slug = trim($slugBase, '-') . '-' . (int) $row['id'];

            $isFree = (bool) ($row['is_free_registration'] ?? false);
            $amount = (float) ($row['registration_fee'] ?? 0);

            $results[] = self::normalizeRow([
                'id' => $row['id'],
                'slug' => $slug,
                'title' => $title,
                'category_slug' => $category['slug'] ?? '',
                'category_name' => $category['name'] ?? '',
                'format' => $row['competition_format'] ?? '',
                'fee' => $isFree ? 'Free' : 'Paid',
                // UBAH DI SINI: label biaya gratis & format mata uang
                'fee_label' => $isFree ? 'Free Registration' : 'Rp' . number_format($amount, 0, ',', '.'),
                'team_size' => $row['team_size'] ?? '',
                'prize' => $row['prize_recognition'] ?? '',
                'poster' => $row['poster'] ?? '',
                'source_url' => $row['source_url'] ?? '',
                'published_at' => $row['created_at'] ?? '',
                'updated_at' => $row['updated_at'] ?? '',
            ]);
        }

        return $results;
    }

    public static function normalizeRow(array $row): array
    {
        $title = trim((string) ($row['title'] ?? $row['name'] ?? ''));
        $str = static fn(string $key): string => trim((string) ($row[$key] ?? ''));

        return [
            'id' => (int) ($row['id'] ?? 0),
            'slug' => $str('slug'),
            'title' => $title,
            'name' => $title,
            'category_slug' => $str('category_slug'),
            'category_name' => $str('category_name'),
            'format' => $str('format'),
            'fee' => $str('fee'),
            'fee_label' => $str('fee_label'),
            'team_size' => $str('team_size'),
            'prize' => $str('prize'),
            'poster' => $str('poster'),
            'source_url' => $str('source_url'),
            'published_at' => $str('published_at'),
            'updated_at' => $str('updated_at'),
        ];
    }

    private static function findBy(string $key, int|string $value): ?array
    {
        foreach (self::getAllCompetitions() as $item) {
            if ($item[$key] === $value) {
                return $item;
            }
        }
        return null;
    }

    public static function findById(int $id): ?array
    {
        return $id > 0 ? self::findBy('id', $id) : null;
    }

    public static function findBySlug(string $slug): ?array
    {
        return $slug !== '' ? self::findBy('slug', $slug) : null;
    }

    public static function getGroupedByCategory(): array
    {
        $grouped = array_fill_keys(array_column(self::getCategories(), 'slug'), []);
        foreach (self::getAllCompetitions() as $item) {
            if (isset($grouped[$item['category_slug']])) {
                $grouped[$item['category_slug']][] = $item;
            }
        }
        return $grouped;
    }

    // UBAH DI SINI: batas jumlah lomba terkait di halaman detail ($limit)
    public static function getRelated(string $categorySlug, string $excludeSlug, int $limit = 4): array
    {
        $related = array_values(array_filter(
            self::getAllCompetitions(),
            static fn(array $item): bool => $item['category_slug'] === $categorySlug && $item['slug'] !== $excludeSlug
        ));
        return array_slice($related, 0, $limit);
    }

    public static function filter(array $params): array
    {
        $q = strtolower(trim($params['q'] ?? ''));
        $category = trim($params['category'] ?? '');
        $format = trim($params['format'] ?? '');
        $fee = trim($params['fee'] ?? '');
        $sort = trim($params['sort'] ?? 'latest');

        $results = array_values(array_filter(
            self::getAllCompetitions(),
            static function (array $item) use ($q, $category, $format, $fee): bool {
                if ($q !== '') {
                    $haystack = strtolower("{$item['title']} {$item['category_name']} {$item['format']} {$item['team_size']} {$item['prize']}");
                    if (!str_contains($haystack, $q)) {
                        return false;
                    }
                }
                if ($category !== '' && $item['category_slug'] !== $category) {
                    return false;
                }
                if ($format !== '' && strcasecmp($item['format'], $format) !== 0) {
                    return false;
                }
                return $fee === '' || strcasecmp($item['fee'], $fee) === 0;
            }
        ));

        usort(
            $results,
            $sort === 'az'
                ? static fn(array $a, array $b): int => strcasecmp($a['title'], $b['title'])
                : static fn(array $a, array $b): int => $b['id'] <=> $a['id']
        );

        return $results;
    }
}
