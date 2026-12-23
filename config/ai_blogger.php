<?php
/**
 * AI Auto Blogger Core Service
 * Memuat konfigurasi dari .env (aman terhadap open_basedir), memanggil Gemini API
 * dengan fallback & discovery model terbaru, mengunduh gambar tervalidasi, dan
 * menyimpan artikel ke database secara aman.
 */

require_once __DIR__ . '/whatsapp.php';

if (!function_exists('aiLoadEnvCandidates')) {
    function aiLoadEnvCandidates(array $paths): array
    {
        $env = [];
        foreach ($paths as $path) {
            if (!$path || !@file_exists($path) || !@is_readable($path)) {
                continue;
            }
            $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines === false) {
                continue;
            }
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
                    continue;
                }
                [$key, $val] = explode('=', $line, 2);
                $key = trim($key);
                $val = trim($val, " \t\n\r\0\x0B\"'");
                if ($key !== '' && !array_key_exists($key, $env)) {
                    $env[$key] = $val;
                }
            }
        }
        return $env;
    }
}

if (!function_exists('getAiBloggerConfig')) {
    function getAiBloggerConfig(): array
    {
        $rootDir = dirname(__DIR__);
        $envFileVars = aiLoadEnvCandidates([
            '/home/desq9421/apikey/.env',
            '/home/desadroi/apikey/.env',
            dirname($rootDir) . '/apikey/.env',
            $rootDir . '/.env',
            dirname($rootDir) . '/.env',
        ]);

        $pick = static function (string $key, string $default = '') use ($envFileVars): string {
            if (array_key_exists($key, $envFileVars) && $envFileVars[$key] !== '') {
                return (string)$envFileVars[$key];
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return (string)$_ENV[$key];
            }
            $g = getenv($key);
            if ($g !== false && $g !== '') {
                return (string)$g;
            }
            return $default;
        };

        $autoStatus = strtolower($pick('AI_AUTO_STATUS', 'published'));
        if (!in_array($autoStatus, ['published', 'draft'], true)) {
            $autoStatus = 'published';
        }

        return [
            'gemini_api_key' => $pick('GEMINI_API_KEY', ''),
            'gemini_model'   => $pick('GEMINI_MODEL', ''),
            'fonnte_token'   => $pick('FONNTE_TOKEN', ''),
            'wa_admin'       => $pick('WA_ADMIN', ''),
            'author_id'      => max(1, intval($pick('AUTHOR_ID', '1'))),
            'cron_secret'    => $pick('CRON_SECRET', ''),
            'auto_status'    => $autoStatus,
            'site_url'       => rtrim($pick('SITE_URL', 'https://desadroid.com'), '/'),
        ];
    }
}

if (!function_exists('aiBloggerDefaultTopics')) {
    function aiBloggerDefaultTopics(): array
    {
        return [
            'Pengembangan Website & SEO untuk Bisnis Lokal',
            'Digitalisasi Operasional UMKM & Sistem Kasir/Inventaris',
            'Internet of Things (IoT) & Monitoring Real-Time untuk Usaha',
            'Keamanan Aplikasi Web & Perlindungan Data Pelanggan',
            'Integrasi Payment Gateway & Otomatisasi Transaksi Online',
            'Pemanfaatan AI Praktis untuk Efisiensi Bisnis',
        ];
    }
}

if (!function_exists('aiSanitizeArticleHtml')) {
    function aiSanitizeArticleHtml(string $html): string
    {
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)[^>]*?/?>#is', '', $html);
        $allowed = '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><blockquote><code><pre><hr>';
        $html = strip_tags($html, $allowed);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        return trim($html);
    }
}

if (!function_exists('aiDiscoverFlashModel')) {
    function aiDiscoverFlashModel(string $apiKey): ?string
    {
        if (!function_exists('curl_init') || $apiKey === '') {
            return null;
        }
        $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models?key=' . urlencode($apiKey));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || !$resp) {
            return null;
        }
        $json = json_decode((string)$resp, true);
        if (!is_array($json) || empty($json['models'])) {
            return null;
        }
        $candidates = [];
        foreach ($json['models'] as $m) {
            $name = (string)($m['name'] ?? '');
            $methods = $m['supportedGenerationMethods'] ?? [];
            if (stripos($name, 'flash') !== false
                && stripos($name, 'image') === false
                && stripos($name, 'tts') === false
                && is_array($methods)
                && in_array('generateContent', $methods, true)) {
                $candidates[] = preg_replace('#^models/#', '', $name);
            }
        }
        if (empty($candidates)) {
            return null;
        }
        rsort($candidates, SORT_NATURAL);
        return $candidates[0];
    }
}

if (!function_exists('aiCallGeminiArticle')) {
    function aiCallGeminiArticle(string $apiKey, string $prompt, string $preferredModel = ''): array
    {
        if (!function_exists('curl_init')) {
            return [false, 'Ekstensi PHP cURL tidak aktif di server.'];
        }

        $models = array_values(array_unique(array_filter([
            $preferredModel,
            'gemini-flash-latest',
            'gemini-2.5-flash',
            'gemini-2.5-flash-lite',
        ])));

        $lastError = 'Unknown error';
        $triedNotFound = false;

        $attemptModel = static function (string $model) use ($apiKey, $prompt, &$lastError, &$triedNotFound): ?array {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent?key=' . urlencode($apiKey);
            $payload = [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.75,
                ],
            ];

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_TIMEOUT => 45,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => json_encode($payload),
            ]);
            $response = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                $lastError = "Curl error ($model): $err";
                return null;
            }

            $result = json_decode((string)$response, true);
            if ($httpCode !== 200 || !isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                $msg = $result['error']['message'] ?? mb_substr((string)$response, 0, 220);
                $lastError = "API error ($model, HTTP $httpCode): $msg";
                if ($httpCode === 404) {
                    $triedNotFound = true;
                }
                if ($httpCode === 401 || $httpCode === 403) {
                    return ['fatal_auth' => true];
                }
                return null;
            }

            $rawText = trim((string)$result['candidates'][0]['content']['parts'][0]['text']);
            $rawText = preg_replace('/^```(?:json)?\s*|\s*```$/is', '', $rawText);
            $parsed = json_decode($rawText, true);
            if (!is_array($parsed) && preg_match('/\{.*\}/s', $rawText, $m)) {
                $parsed = json_decode($m[0], true);
            }

            if (is_array($parsed) && !empty($parsed['title']) && !empty($parsed['content'])) {
                $title = trim(strip_tags((string)$parsed['title']));
                $category = trim(strip_tags((string)($parsed['category'] ?? 'Teknologi'))) ?: 'Teknologi';
                $content = aiSanitizeArticleHtml((string)$parsed['content']);
                $keyword = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($parsed['keyword'] ?? 'technology')) ?: 'technology';
                $excerpt = trim(strip_tags((string)($parsed['excerpt'] ?? '')));
                if ($excerpt === '') {
                    $plain = trim(strip_tags($content));
                    $excerpt = mb_substr($plain, 0, 155) . (mb_strlen($plain) > 155 ? '…' : '');
                }
                $wordCount = str_word_count(strip_tags($content));
                $readTime = max(2, (int)round($wordCount / 200));

                return [
                    'ok' => true,
                    'data' => [
                        'title'     => $title,
                        'category'  => $category,
                        'content'   => $content,
                        'keyword'   => $keyword,
                        'excerpt'   => $excerpt,
                        'read_time' => $readTime,
                    ],
                ];
            }

            $lastError = "Format JSON dari $model tidak valid: " . mb_substr($rawText, 0, 180);
            return null;
        };

        foreach ($models as $model) {
            $res = $attemptModel($model);
            if ($res !== null) {
                if (!empty($res['fatal_auth'])) {
                    return [false, $lastError];
                }
                if (!empty($res['ok'])) {
                    return [true, $res['data']];
                }
            }
        }

        // Jika model statis 404 (berubah/deprecated), coba temukan model flash aktif lewat API list
        if ($triedNotFound) {
            $discovered = aiDiscoverFlashModel($apiKey);
            if ($discovered && !in_array($discovered, $models, true)) {
                $res = $attemptModel($discovered);
                if ($res !== null && !empty($res['ok'])) {
                    return [true, $res['data']];
                }
            }
        }

        return [false, $lastError];
    }
}

if (!function_exists('aiDownloadImageToLocal')) {
    function aiDownloadImageToLocal(string $slug, string $keyword): ?string
    {
        if (!function_exists('curl_init')) {
            return null;
        }
        $uploadDir = dirname(__DIR__) . '/uploads/articles';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
            error_log('Gagal membuat direktori uploads/articles: ' . $uploadDir);
            return null;
        }

        $safeSeed = rawurlencode($keyword . '-' . date('YmdHis'));
        $urls = [
            "https://picsum.photos/seed/{$safeSeed}/1200/675",
            'https://picsum.photos/1200/675',
        ];

        $allowedMimeExt = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        foreach ($urls as $url) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_USERAGENT => 'DesadroidAutoBlogger/2.1',
            ]);
            $imgData = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($imgData !== false && $httpCode === 200 && strlen($imgData) > 1024) {
                $imgInfo = @getimagesizefromstring($imgData);
                $mime = is_array($imgInfo) ? ($imgInfo['mime'] ?? '') : '';
                if (!isset($allowedMimeExt[$mime])) {
                    continue;
                }
                $ext = $allowedMimeExt[$mime];
                $filename = substr($slug, 0, 56) . '_' . time() . '_' . bin2hex(random_bytes(2)) . '.' . $ext;
                $fullPath = $uploadDir . '/' . $filename;
                if (@file_put_contents($fullPath, $imgData) !== false) {
                    @chmod($fullPath, 0644);
                    return '/uploads/articles/' . $filename;
                }
            }
        }

        return null;
    }
}

if (!function_exists('aiResolveAuthorId')) {
    function aiResolveAuthorId(PDO $pdo, int $preferredId): int
    {
        $chk = $pdo->prepare('SELECT id FROM admin_users WHERE id = ? LIMIT 1');
        $chk->execute([$preferredId]);
        $row = $chk->fetch();
        if ($row) {
            return (int)$row['id'];
        }
        $fallback = $pdo->query("SELECT id FROM admin_users WHERE status = 'active' ORDER BY id ASC LIMIT 1")->fetch();
        if ($fallback) {
            return (int)$fallback['id'];
        }
        $any = $pdo->query('SELECT id FROM admin_users ORDER BY id ASC LIMIT 1')->fetch();
        if ($any) {
            return (int)$any['id'];
        }
        throw new RuntimeException('Belum ada akun admin di tabel admin_users.');
    }
}

if (!function_exists('aiSendWhatsApp')) {
    function aiSendWhatsApp(?PDO $pdo, string $target, string $message, string $localImageRel = '', array $meta = []): bool
    {
        if ($target === '' || $message === '') {
            return false;
        }
        if ($localImageRel !== '') {
            $imgAbs = dirname(__DIR__) . '/' . ltrim($localImageRel, '/');
            if (is_file($imgAbs)) {
                $imgRes = gowaSendImage($target, $imgAbs, $message, $pdo, $meta);
                if (!empty($imgRes['success'])) {
                    return true;
                }
            }
        }
        $txtRes = gowaSendText($target, $message, $pdo, $meta);
        return !empty($txtRes['success']);
    }
}

if (!function_exists('runAiBlogger')) {
    function runAiBlogger(?PDO $pdo, array $options = []): array
    {
        $cfg = getAiBloggerConfig();
        if ($cfg['gemini_api_key'] === '') {
            error_log('AI Blogger: GEMINI_API_KEY kosong atau .env tidak ditemukan.');
            return [
                'success' => false,
                'error'   => 'GEMINI_API_KEY belum dikonfigurasi di .env (cek public_html/.env atau /home/desq9421/apikey/.env).',
            ];
        }

        if (!$pdo instanceof PDO) {
            return [
                'success' => false,
                'error'   => 'Koneksi database tidak tersedia.',
            ];
        }

        $topics = aiBloggerDefaultTopics();
        $customTopic = trim((string)($options['topic'] ?? ''));
        $pickedTopic = $customTopic !== '' ? $customTopic : $topics[array_rand($topics)];

        $status = (string)($options['status'] ?? $cfg['auto_status']);
        if (!in_array($status, ['published', 'draft'], true)) {
            $status = $cfg['auto_status'];
        }

        $prompt = "Tulis satu artikel blog berbahasa Indonesia yang humanis, praktis, SEO-friendly, dan mudah dipahami pemilik bisnis maupun pembaca awam.
Topik utama: {$pickedTopic}.
Gunakan gaya penulisan Desadroid IT Consultant Bogor (ramah, profesional, tidak kaku, tidak memakai istilah teknis tanpa penjelasan sederhana).

Kembalikan HANYA JSON valid dengan format persis seperti ini:
{
  \"title\": \"Judul menarik, jelas, dan mengandung kata kunci utama (maksimal 80 karakter)\",
  \"category\": \"Pilih salah satu: Web Development, Bisnis Digital, Solusi IoT, Keamanan Web, AI & Otomasi\",
  \"excerpt\": \"Ringkasan singkat 1-2 kalimat (maksimal 150 karakter)\",
  \"keyword\": \"satu kata kunci bahasa Inggris untuk gambar ilustrasi, misal: technology, coding, iot, office\",
  \"content\": \"Isi artikel lengkap minimal 600 kata dalam HTML bersih menggunakan tag <p>, <h2>, <h3>, <ul>, <li>, dan <strong>. Mulai dengan hook yang memancing rasa ingin tahu di paragraf pertama. Jangan pakai tag <h1> dan jangan pakai Markdown.\"
}";

        [$ok, $gen] = aiCallGeminiArticle($cfg['gemini_api_key'], $prompt, $cfg['gemini_model']);
        if (!$ok) {
            error_log('AI Blogger Error: ' . (string)$gen);
            return [
                'success' => false,
                'error'   => 'Gagal generate artikel: ' . (string)$gen,
            ];
        }

        try {
            $authorId = aiResolveAuthorId($pdo, $cfg['author_id']);
            $baseSlug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '-', $gen['title']), '-')) ?: 'artikel-ai';
            $slug = $baseSlug . '-' . time();
            $checkStmt = $pdo->prepare('SELECT id FROM articles WHERE slug = ? LIMIT 1');
            $suffix = 2;
            while (true) {
                $checkStmt->execute([$slug]);
                if (!$checkStmt->fetch()) {
                    break;
                }
                $slug = $baseSlug . '-' . time() . '-' . $suffix;
                $suffix++;
            }

            $featuredImage = aiDownloadImageToLocal($slug, $gen['keyword']) ?? '';

            $stmt = $pdo->prepare('
                INSERT INTO articles (title, slug, category, excerpt, content, featured_image, author_id, read_time, status, published_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $gen['title'],
                $slug,
                $gen['category'],
                $gen['excerpt'],
                $gen['content'],
                $featuredImage,
                $authorId,
                $gen['read_time'] ?? 4,
                $status,
                date('Y-m-d H:i:s'),
            ]);
            $articleId = (string)$pdo->lastInsertId();
        } catch (Throwable $e) {
            error_log('DB Error AI Blogger: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => 'Gagal menyimpan artikel ke database: ' . $e->getMessage(),
            ];
        }

        $waNotified = null;
        $waCfg = getWhatsAppConfig();
        $waTarget = trim((string)($cfg['wa_admin'] ?: $waCfg['wa_admin']));
        $canSendWa = ($waCfg['password'] !== '' || $cfg['fonnte_token'] !== '');
        if (!empty($options['send_wa'] ?? true) && $waTarget !== '' && $canSendWa) {
            $statusLabel = $status === 'published' ? 'TERBIT OTOMATIS' : 'DRAFT (PERLU REVIEW)';
            $waMessage = "*[AI AUTO BLOGGER - {$statusLabel}]*\n\n"
                . "*Judul:* {$gen['title']}\n"
                . "*Kategori:* {$gen['category']}\n\n"
                . "{$gen['excerpt']}\n\n"
                . "Link: {$cfg['site_url']}/artikel/{$slug}\n"
                . "ID Artikel: #{$articleId}";
            $waNotified = aiSendWhatsApp($pdo, $waTarget, $waMessage, (string)$featuredImage, [
                'recipient_name'         => 'Admin Desadroid',
                'email_fallback_to'      => $waCfg['fallback_email'] ?? '',
                'email_fallback_subject' => 'Notifikasi AI Auto Blogger — ' . $gen['title'],
            ]);
            if (!$waNotified) {
                error_log('AI Blogger: Artikel #' . $articleId . ' tersimpan, tapi gagal kirim WA.');
            }
        }

        return [
            'success'     => true,
            'article_id'  => $articleId,
            'slug'        => $slug,
            'title'       => $gen['title'],
            'category'    => $gen['category'],
            'status'      => $status,
            'image'       => $featuredImage,
            'wa_notified' => $waNotified,
        ];
    }
}
