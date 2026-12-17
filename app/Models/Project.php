<?php
namespace App\Models;

use App\Core\Model;
use PDO;
use Exception;

class Project extends Model
{
    private static bool $schemaChecked = false;

    /**
     * Pastikan tabel projects memiliki kolom detail, fitur, teknologi, dan kontrol privasi link.
     * Aman dipanggil berulang kali (idempotent).
     */
    public static function ensureSchema(?PDO $pdo = null): void
    {
        if (self::$schemaChecked) {
            return;
        }
        $pdo = $pdo ?? self::getPdo();
        if (!$pdo) {
            return;
        }

        self::$schemaChecked = true;
        try {
            $cols = [];
            $stmt = $pdo->query('SHOW COLUMNS FROM projects');
            if ($stmt) {
                foreach ($stmt->fetchAll() as $row) {
                    if (!empty($row['Field'])) {
                        $cols[$row['Field']] = true;
                    }
                }
            }

            $alterations = [
                'client_name' => "ALTER TABLE projects ADD COLUMN client_name VARCHAR(150) DEFAULT NULL AFTER category",
                'details'     => "ALTER TABLE projects ADD COLUMN details LONGTEXT DEFAULT NULL AFTER description",
                'features'    => "ALTER TABLE projects ADD COLUMN features TEXT DEFAULT NULL AFTER details",
                'tech_stack'  => "ALTER TABLE projects ADD COLUMN tech_stack VARCHAR(255) DEFAULT NULL AFTER features",
                'show_link'   => "ALTER TABLE projects ADD COLUMN show_link TINYINT(1) NOT NULL DEFAULT 1 AFTER code_link",
                'is_public'   => "ALTER TABLE projects ADD COLUMN is_public TINYINT(1) NOT NULL DEFAULT 1 AFTER show_link",
            ];

            foreach ($alterations as $col => $sql) {
                if (!isset($cols[$col])) {
                    $pdo->exec($sql);
                }
            }
        } catch (Exception $e) {
            error_log('Project::ensureSchema warning: ' . $e->getMessage());
        }
    }

    public static function getFeatured(int $limit = 3): array
    {
        self::ensureSchema();
        $limit = max(1, (int)$limit);
        return self::query(
            "SELECT * FROM projects WHERE is_public = 1 ORDER BY order_num ASC, created_at DESC LIMIT {$limit}"
        );
    }

    public static function getAll(): array
    {
        self::ensureSchema();
        return self::query(
            "SELECT * FROM projects WHERE is_public = 1 ORDER BY order_num ASC, created_at DESC"
        );
    }

    public static function getBySlug(string $slug): ?array
    {
        self::ensureSchema();
        $slug = trim($slug);
        if ($slug === '') {
            return null;
        }
        return self::fetchOne(
            "SELECT * FROM projects WHERE slug = ? AND is_public = 1 LIMIT 1",
            [$slug]
        );
    }

    public static function getRelated(int $currentId, int $limit = 3): array
    {
        self::ensureSchema();
        $limit = max(1, (int)$limit);
        return self::query(
            "SELECT * FROM projects WHERE is_public = 1 AND id != ? ORDER BY order_num ASC, created_at DESC LIMIT {$limit}",
            [$currentId]
        );
    }

    public static function getCategories(): array
    {
        $projects = self::getAll();
        $categories = ['Semua'];
        foreach ($projects as $p) {
            $cat = trim((string)($p['category'] ?? ''));
            if ($cat !== '' && !in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
        }
        return $categories;
    }

    public static function isValidHttpUrl(?string $url): bool
    {
        $url = trim((string)$url);
        return $url !== '' && (bool)preg_match('#^https?://#i', $url);
    }

    public static function canShowDirectLink(array $project): bool
    {
        $showLink = !isset($project['show_link']) || intval($project['show_link']) === 1;
        return $showLink && self::isValidHttpUrl($project['link'] ?? '');
    }

    public static function canShowCodeLink(array $project): bool
    {
        $showLink = !isset($project['show_link']) || intval($project['show_link']) === 1;
        return $showLink && self::isValidHttpUrl($project['code_link'] ?? '');
    }

    /**
     * Bersihkan HTML penjelasan proyek dari tag/atribut berbahaya sebelum disimpan atau ditampilkan.
     */
    public static function sanitizeDetailsHtml(?string $html): string
    {
        $html = trim((string)$html);
        if ($html === '') {
            return '';
        }
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)[^>]*?/?>#is', '', $html);

        $allowed = '<p><br><h2><h3><h4><h5><ul><ol><li><strong><b><em><i><u><s><blockquote><a><img><code><pre><hr><table><thead><tbody><tr><th><td><span>';
        $html = strip_tags($html, $allowed);

        // Hapus event handler on* dan URI berbahaya (quoted maupun unquoted)
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace_callback(
            '/\b(href|src)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
            static function (array $m): string {
                $attr = $m[1];
                $val  = $m[2] !== '' ? $m[2] : (($m[3] ?? '') !== '' ? $m[3] : ($m[4] ?? ''));
                $norm = preg_replace('/[\x00-\x20]+/', '', html_entity_decode($val, ENT_QUOTES, 'UTF-8'));
                if (preg_match('/^(?:javascript|vbscript|data):/i', $norm)) {
                    if (!(strtolower($attr) === 'src' && preg_match('#^data:image/(?:png|jpeg|jpg|gif|webp);base64,#i', $norm))) {
                        return $attr . '="#"';
                    }
                }
                return $m[0];
            },
            $html
        );

        return $html;
    }

    public static function generateUniqueSlug(PDO $pdo, string $text, int $excludeId = 0): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '-', $text), '-'));
        $slug = preg_replace('/-+/', '-', $slug);
        if ($slug === '') {
            $slug = 'proyek-' . time();
        }

        $base = $slug;
        $counter = 2;
        while (true) {
            if ($excludeId > 0) {
                $stmt = $pdo->prepare('SELECT id FROM projects WHERE slug = ? AND id != ? LIMIT 1');
                $stmt->execute([$slug, $excludeId]);
            } else {
                $stmt = $pdo->prepare('SELECT id FROM projects WHERE slug = ? LIMIT 1');
                $stmt->execute([$slug]);
            }
            if (!$stmt->fetch()) {
                return $slug;
            }
            $slug = $base . '-' . $counter;
            $counter++;
        }
    }
}
