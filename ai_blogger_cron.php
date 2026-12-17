<?php
/**
 * AI Auto Blogger Cron Endpoint
 * - CLI Cron (cPanel): selalu diizinkan
 * - HTTP: wajib menyertakan CRON_SECRET (?token=... / X-Cron-Token) atau memiliki sesi admin aktif
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/ai_blogger.php';

$cfg = getAiBloggerConfig();

if (php_sapi_name() !== 'cli') {
    $isAdminSession = !empty($_SESSION['admin_id']);
    $token = (string)($_GET['token'] ?? ($_SERVER['HTTP_X_CRON_TOKEN'] ?? ''));
    $hasValidCronSecret = $cfg['cron_secret'] !== '' && $token !== '' && hash_equals($cfg['cron_secret'], $token);

    if (!$isAdminSession && !$hasValidCronSecret) {
        http_response_code(403);
        exit('Akses ditolak: jalankan via CLI cron, gunakan token CRON_SECRET, atau login sebagai admin.');
    }
}

$result = runAiBlogger($pdo);

if (!$result['success']) {
    echo ($result['error'] ?? 'Gagal membuat artikel AI.') . "\n";
    exit(1);
}

if ($result['wa_notified'] === false) {
    echo "Artikel berhasil dibuat (ID: {$result['article_id']}), tetapi gagal kirim WA ke admin.\n";
    exit(0);
}

echo "Artikel AI berhasil dibuat (ID: {$result['article_id']}, judul: {$result['title']}, status: {$result['status']}).\n";
