<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class ClientLogo extends Model
{
    private static bool $schemaChecked = false;

    public static function ensureSchema(?PDO $pdo = null): void
    {
        if (self::$schemaChecked) {
            return;
        }
        $pdo = $pdo ?? self::getPdo();
        if (!$pdo) {
            return;
        }

        try {
            $exists = (bool)$pdo->query("SHOW TABLES LIKE 'client_logos'")->fetchColumn();

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS client_logos (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(150) NOT NULL,
                    sector VARCHAR(120) NOT NULL DEFAULT '',
                    logo_url VARCHAR(255) NOT NULL,
                    website_url VARCHAR(255) NOT NULL DEFAULT '',
                    sort_order INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_active_sort (is_active, sort_order, id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            // Seed awal HANYA saat tabel client_logos pertama kali dibuat
            // sehingga perubahan/penghapusan oleh admin selalu dihormati permanen.
            if (!$exists) {
                self::seedInitialLogos($pdo);
            }

            self::$schemaChecked = true;
        } catch (\Throwable $e) {
            error_log('ClientLogo::ensureSchema error: ' . $e->getMessage());
        }
    }

    private static function seedInitialLogos(PDO $pdo): void
    {
        $normalize = static function (string $value): string {
            return preg_replace('/[^a-z0-9]+/', '', strtolower($value)) ?? '';
        };

        $rows = [];
        $seen = [];
        $order = 1;

        // 1) Migrasi logo yang sudah pernah diunggah di tabel testimonials (jika ada)
        try {
            $hasTestimonials = (bool)$pdo->query("SHOW TABLES LIKE 'testimonials'")->fetchColumn();
            if ($hasTestimonials) {
                $stmt = $pdo->query("SELECT client_name, company, image_url FROM testimonials WHERE image_url IS NOT NULL AND TRIM(image_url) <> '' ORDER BY id ASC");
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $t) {
                    $img = trim((string)($t['image_url'] ?? ''));
                    if ($img === '') {
                        continue;
                    }
                    $company = trim((string)($t['company'] ?? ''));
                    $clientName = trim((string)($t['client_name'] ?? ''));
                    $name = ($clientName !== '' && (strlen($company) < 3 || stripos($clientName, $company) !== false))
                        ? $clientName
                        : ($company !== '' ? $company : $clientName);
                    if ($name === '') {
                        $name = 'Mitra Desadroid';
                    }

                    $k1 = $normalize($name);
                    $k2 = $normalize($company);
                    if (($k1 !== '' && isset($seen[$k1])) || ($k2 !== '' && isset($seen[$k2]))) {
                        continue;
                    }
                    if ($k1 !== '') {
                        $seen[$k1] = true;
                    }
                    if ($k2 !== '') {
                        $seen[$k2] = true;
                    }

                    $rows[] = [
                        'name'        => $name,
                        'sector'      => ($company !== '' && strcasecmp($company, $name) !== 0) ? $company : 'UMKM & Retail',
                        'logo_url'    => $img,
                        'website_url' => '',
                        'sort_order'  => $order++,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel testimonials belum ada
        }

        // 2) Logo bawaan dari proyek nyata Desadroid (tidak diduplikasi bila sudah ada dari testimonials)
        $defaults = [
            ['name' => 'Intime Furniture',           'sector' => 'UMKM & Retail',     'logo_url' => 'src/img/clients/intime-furniture.png',       'keys' => ['intimefurniture', 'intime']],
            ['name' => 'PT. Warna Logistic',         'sector' => 'Logistik & Armada', 'logo_url' => 'src/img/clients/warna-logistic.png',         'keys' => ['ptwarnalogistic', 'warnalogistic', 'wnlogistik']],
            ['name' => 'PT. Tiga Teknologi Mandiri', 'sector' => 'IoT & Hardware',    'logo_url' => 'src/img/clients/tiga-teknologi-mandiri.svg', 'keys' => ['pttigateknologimandiri', 'tigateknologimandiri']],
            ['name' => 'EventTix Organizer',         'sector' => 'Event & Ticketing', 'logo_url' => 'src/img/clients/eventtix.svg',               'keys' => ['eventtixorganizer', 'eventtix']],
            ['name' => 'Codero Tech Academy',        'sector' => 'Edukasi',           'logo_url' => 'src/img/clients/codero.svg',                 'keys' => ['coderotechacademy', 'codero']],
            ['name' => 'Naungan Smart POS',          'sector' => 'Retail & POS',      'logo_url' => 'src/img/clients/naungan.svg',                'keys' => ['naungansmartpos', 'naungan']],
        ];

        foreach ($defaults as $d) {
            $dup = false;
            foreach ($d['keys'] as $k) {
                if (isset($seen[$k])) {
                    $dup = true;
                    break;
                }
            }
            if ($dup) {
                continue;
            }
            foreach ($d['keys'] as $k) {
                $seen[$k] = true;
            }
            $rows[] = [
                'name'        => $d['name'],
                'sector'      => $d['sector'],
                'logo_url'    => $d['logo_url'],
                'website_url' => '',
                'sort_order'  => $order++,
            ];
        }

        $insert = $pdo->prepare("
            INSERT INTO client_logos (name, sector, logo_url, website_url, sort_order, is_active)
            VALUES (?, ?, ?, ?, ?, 1)
        ");
        foreach ($rows as $row) {
            $insert->execute([
                $row['name'],
                $row['sector'],
                $row['logo_url'],
                $row['website_url'],
                $row['sort_order'],
            ]);
        }
    }

    public static function getActive(): array
    {
        self::ensureSchema();
        return self::query("
            SELECT id, name, sector, logo_url, website_url, sort_order
            FROM client_logos
            WHERE is_active = 1 AND logo_url <> ''
            ORDER BY sort_order ASC, id ASC
        ");
    }

    public static function resolvePreviewUrl(string $rawUrl, string $siteRootUrl = ''): string
    {
        $rawUrl = trim($rawUrl);
        if ($rawUrl === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $rawUrl)) {
            return $rawUrl;
        }
        $clean = '/' . ltrim($rawUrl, '/');
        if ($siteRootUrl !== '' && strpos($clean, $siteRootUrl . '/') !== 0) {
            $decodedRoot = rawurldecode($siteRootUrl);
            if ($decodedRoot !== '' && strpos($clean, $decodedRoot . '/') === 0) {
                $clean = substr($clean, strlen($decodedRoot));
            }
            return rtrim($siteRootUrl, '/') . '/' . ltrim($clean, '/');
        }
        return $clean;
    }
}
