<?php
/**
 * AI Auto Blogger Cron
 * Generate artikel SEO via Gemini API, unduh ilustrasi lokal, simpan ke DB,
 * dan kirim notifikasi ringkas ke WhatsApp admin (via Fonnte).
 */

require_once __DIR__ . '/config/db.php';

/**
 * Muat variabel .env dari lokasi paling aman (luar public_html) hingga lokal.
 */
function loadEnvCandidates(array $paths): array
{
    $env = [];
    foreach ($paths as $path) {
        if (!$path || !file_exists($path) || !is_readable($path)) {
            continue;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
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

$env = loadEnvCandidates([
    '/home/desadroi/apikey/.env',
    dirname(__DIR__) . '/apikey/.env',
    dirname(__DIR__) . '/.env',
    __DIR__ . '/.env',
]);

define('GEMINI_API_KEY', $env['GEMINI_API_KEY'] ?? '');
define('FONNTE_TOKEN', $env['FONNTE_TOKEN'] ?? '');
define('WA_ADMIN', $env['WA_ADMIN'] ?? '');
define('AUTHOR_ID', isset($env['AUTHOR_ID']) ? (int)$env['AUTHOR_ID'] : 1);
define('CRON_SECRET', $env['CRON_SECRET'] ?? '');
$autoStatus = $env['AI_AUTO_STATUS'] ?? 'published';
define('AI_AUTO_STATUS', in_array($autoStatus, ['published', 'draft'], true) ? $autoStatus : 'published');

// Proteksi akses HTTP jika CRON_SECRET disetel di .env (CLI cron tetap bebas berjalan)
if (php_sapi_name() !== 'cli' && CRON_SECRET !== '') {
    $token = $_GET['token'] ?? ($_SERVER['HTTP_X_CRON_TOKEN'] ?? '');
    if (!hash_equals(CRON_SECRET, (string)$token)) {
        http_response_code(403);
        exit('Akses ditolak: token cron tidak valid.');
    }
}

if (GEMINI_API_KEY === '') {
    error_log('AI Blogger Cron: GEMINI_API_KEY kosong atau file .env tidak ditemukan.');
    exit("Gagal: GEMINI_API_KEY belum dikonfigurasi di .env (cek ~/public_html/.env atau ~/apikey/.env).\n");
}

function formatWaNumber(string $number): string
{
    $number = preg_replace('/\D/', '', $number);
    if (strpos($number, '62') === 0) return $number;
    if (strpos($number, '0') === 0) return '62' . substr($number, 1);
    return $number;
}

/**
 * Panggil Gemini API dengan output JSON terstruktur + fallback model.
 */
function generateArticle(string $prompt): array
{
    $models = ['gemini-2.5-flash', 'gemini-flash-latest'];
    $lastError = 'Unknown error';

    foreach ($models as $model) {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . urlencode(GEMINI_API_KEY);
        $payload = [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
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
            continue;
        }

        $result = json_decode((string)$response, true);
        if ($httpCode !== 200 || !isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $lastError = "API error ($model, HTTP $httpCode): $response";
            // Jika 403/400 terkait API key ditolak, tidak perlu retry model lain
            if ($httpCode === 403 || $httpCode === 401) {
                break;
            }
            continue;
        }

        $rawText = trim($result['candidates'][0]['content']['parts'][0]['text']);
        // Bersihkan kemungkinan wrapper ```json ... ```
        $rawText = preg_replace('/^```json\s*|\s*```$/i', '', $rawText);
        $parsed = json_decode($rawText, true);

        if (is_array($parsed) && !empty($parsed['title']) && !empty($parsed['content'])) {
            $title = trim(strip_tags((string)$parsed['title']));
            $category = trim(strip_tags((string)($parsed['category'] ?? 'Teknologi'))) ?: 'Teknologi';
            $content = trim((string)$parsed['content']);
            $keyword = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($parsed['keyword'] ?? 'technology')) ?: 'technology';
            $excerpt = trim(strip_tags((string)($parsed['excerpt'] ?? '')));
            if ($excerpt === '') {
                $excerpt = mb_substr(trim(strip_tags($content)), 0, 155) . '…';
            }
            $wordCount = str_word_count(strip_tags($content));
            $readTime = max(2, (int)round($wordCount / 200));

            return [true, [
                'title'     => $title,
                'category'  => $category,
                'content'   => $content,
                'keyword'   => $keyword,
                'excerpt'   => $excerpt,
                'read_time' => $readTime,
            ]];
        }

        $lastError = "Format JSON dari $model tidak valid: " . mb_substr($rawText, 0, 200);
    }

    return [false, $lastError];
}

function downloadImageToLocal(string $slug, string $keyword): ?string
{
    $uploadDir = __DIR__ . '/uploads/articles';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        error_log('Gagal membuat direktori uploads/articles: ' . $uploadDir);
        return null;
    }

    $urls = [
        'https://loremflickr.com/1200/675/' . urlencode($keyword),
        'https://picsum.photos/1200/675',
    ];

    foreach ($urls as $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_USERAGENT => 'DesadroidAutoBlogger/2.0',
        ]);
        $imgData = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if ($imgData !== false && $httpCode === 200 && strlen($imgData) > 1024) {
            $ext = strpos($contentType, 'png') !== false ? 'png'
                 : (strpos($contentType, 'webp') !== false ? 'webp' : 'jpg');
            $filename = substr($slug, 0, 60) . '_' . time() . '.' . $ext;
            $fullPath = $uploadDir . '/' . $filename;
            if (file_put_contents($fullPath, $imgData) !== false) {
                return '/uploads/articles/' . $filename;
            }
        }
    }

    return null;
}

function saveArticle(PDO $pdo, array $data): array
{
    $baseSlug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '-', $data['title']), '-'));
    $slug = ($baseSlug ?: 'artikel-ai') . '-' . time();
    $featuredImage = downloadImageToLocal($slug, $data['keyword']) ?? '';

    $stmt = $pdo->prepare('
        INSERT INTO articles (title, slug, category, excerpt, content, featured_image, author_id, read_time, status, published_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $data['title'],
        $slug,
        $data['category'],
        $data['excerpt'],
        $data['content'],
        $featuredImage,
        AUTHOR_ID,
        $data['read_time'] ?? 4,
        AI_AUTO_STATUS,
        date('Y-m-d H:i:s'),
    ]);

    return [(string)$pdo->lastInsertId(), $slug];
}

function sendWhatsApp(string $number, string $message)
{
    $number = formatWaNumber($number);
    if ($number === '' || FONNTE_TOKEN === '') {
        return false;
    }
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_TIMEOUT => 20,
        CURLOPT_POSTFIELDS => http_build_query([
            'target'  => $number,
            'message' => $message,
        ]),
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . FONNTE_TOKEN,
        ],
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    return $err ? false : $response;
}

// Pilih topik secara bergantian agar konten bervariasi
$topics = [
    'Pengembangan Website & SEO untuk Bisnis Lokal',
    'Digitalisasi Operasional UMKM & Sistem Kasir/Inventaris',
    'Internet of Things (IoT) & Monitoring Real-Time untuk Usaha',
    'Keamanan Aplikasi Web & Perlindungan Data Pelanggan',
    'Integrasi Payment Gateway & Otomatisasi Transaksi Online',
    'Pemanfaatan AI Praktis untuk Efisiensi Bisnis',
];
$pickedTopic = $topics[array_rand($topics)];

$prompt = "Tulis satu artikel blog berbahasa Indonesia yang humanis, praktis, SEO-friendly, dan mudah dipahami pemilik bisnis maupun pembaca awam.
Topik utama: {$pickedTopic}.
Gunakan gaya penulisan Desadroid IT Consultant Bogor (ramah, profesional, tidak kaku, tidak memakai istilah teknis tanpa penjelasan sederhana).

Kembalikan HANYA JSON valid dengan format persis seperti ini:
{
  \"title\": \"Judul menarik, jelas, dan mengandung kata kunci utama (maksimal 80 karakter)\",
  \"category\": \"Pilih salah satu: Web Development, Bisnis Digital, Solusi IoT, Keamanan Web, AI & Otomasi\",
  \"excerpt\": \"Ringkasan singkat 1-2 kalimat (maksimal 150 karakter)\",
  \"keyword\": \"satu kata kunci bahasa Inggris untuk gambar ilustrasi, misal: technology, coding,iot,office\",
  \"content\": \"Isi artikel lengkap minimal 600 kata dalam HTML bersih menggunakan tag <p>, <h2>, <h3>, <ul>, <li>, dan <strong>. Mulai dengan hook yang memancing rasa ingin tahu di paragraf pertama. Jangan pakai tag <h1> dan jangan pakai Markdown.\"
}";

[$ok, $result] = generateArticle($prompt);
if (!$ok) {
    error_log('AI Blogger Cron Error: ' . $result);
    echo 'Gagal generate artikel: ' . htmlspecialchars((string)$result) . "\n";
    exit(1);
}

try {
    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }
    [$articleId, $slug] = saveArticle($pdo, $result);
} catch (Throwable $e) {
    error_log('DB Error AI Blogger: ' . $e->getMessage());
    echo 'Gagal simpan artikel ke database: ' . htmlspecialchars($e->getMessage()) . "\n";
    exit(1);
}

if (FONNTE_TOKEN !== '' && WA_ADMIN !== '') {
    $statusLabel = AI_AUTO_STATUS === 'published' ? 'TERBIT OTOMATIS' : 'DRAFT (PERLU REVIEW)';
    $waMessage = "[AI AUTO BLOGGER - {$statusLabel}]\n\n"
        . "Judul: {$result['title']}\n"
        . "Kategori: {$result['category']}\n\n"
        . "{$result['excerpt']}\n\n"
        . "Link: https://desadroid.com/artikel/{$slug}\n"
        . "ID Artikel: #{$articleId}";

    $waSend = sendWhatsApp(WA_ADMIN, $waMessage);
    if (!$waSend) {
        error_log('AI Blogger Cron: Artikel #' . $articleId . ' tersimpan, tapi gagal kirim WA.');
        echo "Artikel berhasil dibuat (ID: {$articleId}), tetapi gagal kirim WA ke admin.\n";
        exit(0);
    }
}

echo "Artikel AI berhasil dibuat (ID: {$articleId}, status: " . AI_AUTO_STATUS . ").\n";
