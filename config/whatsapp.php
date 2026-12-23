<?php
/**
 * Desadroid — GoWA (go-whatsapp-web-multidevice) Helper & Service
 *
 * Fitur:
 * - HTTP Basic Auth (tanpa Authorization: Bearer) + X-Device-Id opsional (hanya jika diisi di .env)
 * - Format target chat pribadi (08... -> 628...), Group JID (@g.us), & multi-nomor dipisah koma
 * - Endpoint: /send/message (JSON), /send/image (URL JSON / multipart), /send/file (multipart PDF)
 * - Timeout cURL: connect 5 detik, total 10–12 detik
 * - Logging error ke logs/whatsapp.log + error_log() + tabel sent_whatsapp, serta fallback opsional Email/Fonnte
 */

if (!function_exists('waLoadEnvCandidates')) {
    function waLoadEnvCandidates(array $paths): array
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

if (!function_exists('getWhatsAppConfig')) {
    function getWhatsAppConfig(): array
    {
        $rootDir = dirname(__DIR__);
        $envVars = waLoadEnvCandidates([
            '/home/desq9421/apikey/.env',
            '/home/desadroi/apikey/.env',
            dirname($rootDir) . '/apikey/.env',
            $rootDir . '/.env',
            dirname($rootDir) . '/.env',
        ]);

        $pick = static function (string $key, string $default = '') use ($envVars): string {
            if (array_key_exists($key, $envVars) && $envVars[$key] !== '') {
                return (string)$envVars[$key];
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

        $timeout = intval($pick('GOWA_TIMEOUT', '12'));
        if ($timeout < 10 || $timeout > 15) {
            $timeout = 12;
        }

        return [
            'base_url'       => rtrim($pick('GOWA_URL', 'http://202.155.14.161:3000'), '/'),
            'username'       => $pick('GOWA_USER', 'admin'),
            'password'       => $pick('GOWA_PASS', ''),
            'device_id'      => trim($pick('GOWA_DEVICE_ID', '')),
            'wa_admin'       => $pick('WA_ADMIN', '6289669709021'),
            'fallback_email' => trim($pick('WA_FALLBACK_EMAIL', '')),
            'fonnte_token'   => $pick('FONNTE_TOKEN', ''),
            'timeout'        => $timeout,
            'site_url'       => rtrim($pick('SITE_URL', 'https://desadroid.com'), '/'),
        ];
    }
}

if (!function_exists('waWriteLog')) {
    function waWriteLog(string $level, string $message): void
    {
        $logDir = dirname(__DIR__) . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $ht = $logDir . '/.htaccess';
        if (is_dir($logDir) && !is_file($ht)) {
            @file_put_contents($ht, "Order Allow,Deny\nDeny from all\n");
        }
        $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
        @file_put_contents($logDir . '/whatsapp.log', $line, FILE_APPEND | LOCK_EX);
        error_log('WhatsApp GoWA [' . $level . ']: ' . $message);
    }
}

if (!function_exists('formatWhatsAppTarget')) {
    /**
     * Format satu nomor tujuan WhatsApp:
     * - Group JID berakhiran "@g.us" dipertahankan utuh (misal "120363024512399999@g.us").
     * - Chat pribadi: hapus "+", spasi, "-", "@s.whatsapp.net", dan ubah awalan "08..." -> "628...".
     */
    function formatWhatsAppTarget(string $target): string
    {
        $target = trim($target);
        if ($target === '') {
            return '';
        }

        if (preg_match('/^([0-9\-]+)@g\.us$/i', $target, $m)) {
            return $m[1] . '@g.us';
        }

        $target = preg_replace('/@s\.whatsapp\.net$/i', '', $target);
        $digits = preg_replace('/\D/', '', $target);
        if ($digits === '' || strlen($digits) < 8) {
            return '';
        }

        if (strpos($digits, '0') === 0) {
            $digits = '62' . substr($digits, 1);
        } elseif (strpos($digits, '8') === 0) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}

if (!function_exists('parseWhatsAppTargets')) {
    /**
     * Pecah daftar tujuan dipisah koma/baris menjadi array target terformat & unik.
     */
    function parseWhatsAppTargets(string $rawTargets): array
    {
        $parts = preg_split('/[,;\r\n]+/', $rawTargets) ?: [];
        $out = [];
        foreach ($parts as $part) {
            $formatted = formatWhatsAppTarget($part);
            if ($formatted !== '' && !in_array($formatted, $out, true)) {
                $out[] = $formatted;
            }
        }
        return $out;
    }
}

if (!function_exists('buildGowaAuthHeaders')) {
    /**
     * Header HTTP Basic Auth GoWA (tidak mengirim Authorization: Bearer agar tidak bentrok).
     * X-Device-Id hanya ditambahkan jika diisi di konfigurasi/env.
     */
    function buildGowaAuthHeaders(array $cfg, bool $isJson = true): array
    {
        $headers = [];
        if ($isJson) {
            $headers[] = 'Content-Type: application/json';
        }
        $headers[] = 'Accept: application/json';

        if (($cfg['username'] ?? '') !== '' || ($cfg['password'] ?? '') !== '') {
            $headers[] = 'Authorization: Basic ' . base64_encode(($cfg['username'] ?? '') . ':' . ($cfg['password'] ?? ''));
        }
        if (!empty($cfg['device_id'])) {
            $headers[] = 'X-Device-Id: ' . $cfg['device_id'];
        }

        return $headers;
    }
}

if (!function_exists('ensureSentWhatsappTable')) {
    function ensureSentWhatsappTable(?PDO $pdo): void
    {
        if (!$pdo) {
            return;
        }
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS sent_whatsapp (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    target VARCHAR(100) NOT NULL,
                    recipient_name VARCHAR(150) DEFAULT NULL,
                    message_type ENUM('text','image','file') NOT NULL DEFAULT 'text',
                    message TEXT NOT NULL,
                    media_ref VARCHAR(255) DEFAULT NULL,
                    provider VARCHAR(30) DEFAULT 'gowa',
                    message_id VARCHAR(120) DEFAULT NULL,
                    status ENUM('sent','failed') NOT NULL DEFAULT 'sent',
                    error_message TEXT DEFAULT NULL,
                    sent_by INT DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    KEY idx_wa_created (created_at),
                    KEY idx_wa_status (status)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (Exception $e) {
            error_log('ensureSentWhatsappTable warning: ' . $e->getMessage());
        }
    }
}

if (!function_exists('ensureAdminPhoneColumn')) {
    function ensureAdminPhoneColumn(?PDO $pdo): void
    {
        static $checked = false;
        if ($checked || !$pdo) {
            return;
        }
        $checked = true;
        try {
            $cols = [];
            $stmt = $pdo->query('SHOW COLUMNS FROM admin_users');
            if ($stmt) {
                foreach ($stmt->fetchAll() as $row) {
                    if (!empty($row['Field'])) {
                        $cols[$row['Field']] = true;
                    }
                }
            }
            if (!isset($cols['phone'])) {
                $pdo->exec("ALTER TABLE admin_users ADD COLUMN phone VARCHAR(30) DEFAULT NULL AFTER email");
            }
        } catch (Exception $e) {
            error_log('ensureAdminPhoneColumn warning: ' . $e->getMessage());
        }
    }
}

if (!function_exists('waLogHistory')) {
    function waLogHistory(?PDO $pdo, array $entry): void
    {
        if (!$pdo) {
            return;
        }
        try {
            ensureSentWhatsappTable($pdo);
            $stmt = $pdo->prepare('
                INSERT INTO sent_whatsapp (target, recipient_name, message_type, message, media_ref, provider, message_id, status, error_message, sent_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $entry['target'] ?? '',
                $entry['recipient_name'] ?? null,
                $entry['message_type'] ?? 'text',
                $entry['message'] ?? '',
                $entry['media_ref'] ?? null,
                $entry['provider'] ?? 'gowa',
                $entry['message_id'] ?? null,
                $entry['status'] ?? 'sent',
                $entry['error_message'] ?? null,
                $entry['sent_by'] ?? null,
            ]);
        } catch (Exception $e) {
            error_log('waLogHistory warning: ' . $e->getMessage());
        }
    }
}

if (!function_exists('gowaExecuteRequest')) {
    function gowaExecuteRequest(string $endpoint, $payload, bool $isJson, array $cfg): array
    {
        if (!function_exists('curl_init')) {
            return ['success' => false, 'error' => 'Ekstensi PHP cURL tidak aktif di server.', 'message_id' => '', 'raw' => ''];
        }
        if ($cfg['base_url'] === '' || $cfg['password'] === '') {
            return ['success' => false, 'error' => 'Kredensial GoWA (GOWA_URL / GOWA_PASS) belum lengkap di .env.', 'message_id' => '', 'raw' => ''];
        }

        $url = $cfg['base_url'] . '/' . ltrim($endpoint, '/');
        $headers = buildGowaAuthHeaders($cfg, $isJson);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => $cfg['timeout'],
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => $isJson ? json_encode($payload) : $payload,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '') {
            return ['success' => false, 'error' => 'Koneksi GoWA gagal: ' . $curlErr, 'message_id' => '', 'raw' => ''];
        }

        $decoded = json_decode((string)$response, true);
        $codeOk = is_array($decoded) && strtoupper((string)($decoded['code'] ?? '')) === 'SUCCESS';
        $messageId = is_array($decoded) ? (string)($decoded['results']['message_id'] ?? '') : '';

        if ($httpCode >= 200 && $httpCode < 300 && ($codeOk || $messageId !== '')) {
            return [
                'success'    => true,
                'message'    => (string)($decoded['message'] ?? 'Pesan WhatsApp berhasil dikirim.'),
                'message_id' => $messageId,
                'raw'        => (string)$response,
            ];
        }

        $errDetail = is_array($decoded)
            ? (string)($decoded['message'] ?? $decoded['error'] ?? mb_substr((string)$response, 0, 220))
            : mb_substr((string)$response, 0, 220);

        return [
            'success'    => false,
            'error'      => "GoWA HTTP {$httpCode}: " . ($errDetail !== '' ? $errDetail : 'Respons tidak dikenal'),
            'message_id' => '',
            'raw'        => (string)$response,
        ];
    }
}

if (!function_exists('fonnteFallbackSendText')) {
    function fonnteFallbackSendText(string $target, string $message, array $cfg): array
    {
        if (empty($cfg['fonnte_token']) || strpos($target, '@g.us') !== false || !function_exists('curl_init')) {
            return ['success' => false, 'error' => 'Fallback Fonnte tidak tersedia.'];
        }
        $ch = curl_init('https://api.fonnte.com/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => $cfg['timeout'],
            CURLOPT_POSTFIELDS     => http_build_query([
                'target'  => $target,
                'message' => $message,
            ]),
            CURLOPT_HTTPHEADER     => ['Authorization: ' . $cfg['fonnte_token']],
        ]);
        $resp = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err !== '' || $httpCode >= 400) {
            return ['success' => false, 'error' => 'Fonnte error: ' . ($err ?: "HTTP {$httpCode}")];
        }
        $json = json_decode((string)$resp, true);
        if (is_array($json) && !empty($json['status'])) {
            return ['success' => true, 'message' => 'Terkirim via fallback Fonnte.', 'message_id' => (string)($json['id'][0] ?? '')];
        }
        return ['success' => false, 'error' => 'Fonnte gagal: ' . mb_substr((string)$resp, 0, 180)];
    }
}

if (!function_exists('waTriggerEmailFallback')) {
    function waTriggerEmailFallback(string $toEmail, string $subject, string $body, string $recipientName = ''): bool
    {
        $mailFile = __DIR__ . '/mail.php';
        if ($toEmail === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL) || !is_file($mailFile)) {
            return false;
        }
        require_once $mailFile;
        $mailCfg = getMailConfig();
        if (($mailCfg['password'] ?? '') === '') {
            return false;
        }
        $plainBody = trim(str_replace('*', '', $body));
        $mailRes = sendDesadroidEmail($toEmail, $recipientName, $subject, $plainBody);
        if (!empty($mailRes['success'])) {
            waWriteLog('INFO', 'Email fallback terkirim ke ' . $toEmail . ' (Ref: ' . ($mailRes['ref_id'] ?? '') . ')');
            return true;
        }
        waWriteLog('ERROR', 'Email fallback ke ' . $toEmail . ' juga gagal: ' . ($mailRes['error'] ?? 'unknown'));
        return false;
    }
}

if (!function_exists('gowaDispatchTargets')) {
    /**
     * Helper internal terpadu untuk mengirim 1 atau banyak target (dipisah koma), mencatat log, & menjalankan fallback.
     */
    function gowaDispatchTargets(string $rawTarget, string $msgType, callable $sendForTarget, string $logText, string $mediaRef, ?PDO $pdo, array $meta, string $fallbackPlainMessage = ''): array
    {
        $targets = parseWhatsAppTargets($rawTarget);
        if (empty($targets)) {
            return ['success' => false, 'error' => 'Nomor WhatsApp / Group JID tidak valid.', 'message_id' => ''];
        }

        $cfg = getWhatsAppConfig();
        $successCount = 0;
        $lastMessageId = '';
        $errors = [];
        $usedFallbackEmail = false;

        foreach ($targets as $idx => $formatted) {
            if ($idx > 0) {
                usleep(250000); // Jeda ringan 250ms antar penerima
            }

            $res = $sendForTarget($formatted, $cfg);
            $provider = $res['provider'] ?? 'gowa';

            if (!empty($res['success'])) {
                $successCount++;
                $lastMessageId = (string)($res['message_id'] ?? $lastMessageId);
            } else {
                $errTxt = (string)($res['error'] ?? 'Gagal');
                $errors[] = "{$formatted}: {$errTxt}";
                waWriteLog('ERROR', strtoupper($msgType) . " ke {$formatted} gagal — {$errTxt}");
            }

            waLogHistory($pdo, [
                'target'         => $formatted,
                'recipient_name' => $meta['recipient_name'] ?? null,
                'message_type'   => $msgType,
                'message'        => $logText,
                'media_ref'      => $mediaRef !== '' ? $mediaRef : null,
                'provider'       => $provider,
                'message_id'     => $res['message_id'] ?? null,
                'status'         => !empty($res['success']) ? 'sent' : 'failed',
                'error_message'  => !empty($res['success']) ? null : ($res['error'] ?? 'Gagal'),
                'sent_by'        => $meta['sent_by'] ?? null,
            ]);
        }

        if ($successCount === 0 && !empty($meta['email_fallback_to'])) {
            $subj = (string)($meta['email_fallback_subject'] ?? 'Notifikasi WhatsApp Fallback — Desadroid');
            $usedFallbackEmail = waTriggerEmailFallback(
                (string)$meta['email_fallback_to'],
                $subj,
                $fallbackPlainMessage !== '' ? $fallbackPlainMessage : $logText,
                (string)($meta['recipient_name'] ?? '')
            );
        }

        if ($successCount > 0) {
            return [
                'success'        => true,
                'message'        => count($targets) > 1
                    ? "Terkirim ke {$successCount} dari " . count($targets) . ' tujuan.'
                    : 'Pesan WhatsApp berhasil dikirim.',
                'message_id'     => $lastMessageId,
                'sent_count'     => $successCount,
                'total_targets'  => count($targets),
                'errors'         => $errors,
                'email_fallback' => $usedFallbackEmail,
            ];
        }

        return [
            'success'        => false,
            'error'          => implode(' | ', $errors) ?: 'Gagal mengirim WhatsApp via GoWA.',
            'message_id'     => '',
            'sent_count'     => 0,
            'total_targets'  => count($targets),
            'errors'         => $errors,
            'email_fallback' => $usedFallbackEmail,
        ];
    }
}

if (!function_exists('gowaSendText')) {
    function gowaSendText(string $target, string $message, ?PDO $pdo = null, array $meta = []): array
    {
        $message = trim($message);
        if ($message === '') {
            return ['success' => false, 'error' => 'Isi pesan teks wajib diisi.'];
        }

        return gowaDispatchTargets(
            $target,
            'text',
            static function (string $formatted, array $cfg) use ($message): array {
                $res = gowaExecuteRequest('/send/message', [
                    'phone'   => $formatted,
                    'message' => $message,
                ], true, $cfg);
                $res['provider'] = 'gowa';

                if (!$res['success'] && !empty($cfg['fonnte_token'])) {
                    waWriteLog('WARN', "GoWA gagal ke {$formatted} ({$res['error']}), mencoba fallback Fonnte.");
                    $fb = fonnteFallbackSendText($formatted, $message, $cfg);
                    if (!empty($fb['success'])) {
                        $fb['provider'] = 'fonnte';
                        return $fb;
                    }
                }
                return $res;
            },
            $message,
            '',
            $pdo,
            $meta,
            $message
        );
    }
}

if (!function_exists('gowaSendImage')) {
    function gowaSendImage(string $target, string $imageUrlOrPath, string $caption = '', ?PDO $pdo = null, array $meta = []): array
    {
        $imageUrlOrPath = trim($imageUrlOrPath);
        if ($imageUrlOrPath === '') {
            return ['success' => false, 'error' => 'URL atau file gambar wajib diisi.'];
        }

        $isRemoteUrl = (bool)preg_match('#^https?://#i', $imageUrlOrPath);
        if (!$isRemoteUrl && (!is_file($imageUrlOrPath) || !is_readable($imageUrlOrPath))) {
            return ['success' => false, 'error' => 'File gambar lokal tidak ditemukan.'];
        }

        $caption = trim($caption);
        $mime = !$isRemoteUrl && function_exists('mime_content_type')
            ? ((string)@mime_content_type($imageUrlOrPath) ?: 'image/jpeg')
            : 'image/jpeg';

        return gowaDispatchTargets(
            $target,
            'image',
            static function (string $formatted, array $cfg) use ($isRemoteUrl, $imageUrlOrPath, $caption, $mime): array {
                if ($isRemoteUrl) {
                    $res = gowaExecuteRequest('/send/image', [
                        'phone'     => $formatted,
                        'caption'   => $caption,
                        'image_url' => $imageUrlOrPath,
                    ], true, $cfg);
                } else {
                    $res = gowaExecuteRequest('/send/image', [
                        'phone'   => $formatted,
                        'caption' => $caption,
                        'image'   => new CURLFile($imageUrlOrPath, $mime, basename($imageUrlOrPath)),
                    ], false, $cfg);
                }
                $res['provider'] = 'gowa';
                return $res;
            },
            $caption !== '' ? $caption : '[Gambar]',
            $isRemoteUrl ? $imageUrlOrPath : basename($imageUrlOrPath),
            $pdo,
            $meta,
            $caption
        );
    }
}

if (!function_exists('gowaSendFile')) {
    function gowaSendFile(string $target, string $filePath, string $caption = '', string $filename = '', ?PDO $pdo = null, array $meta = []): array
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            return ['success' => false, 'error' => 'File dokumen tidak ditemukan.'];
        }

        $caption = trim($caption);
        $mime = function_exists('mime_content_type') ? ((string)@mime_content_type($filePath) ?: 'application/pdf') : 'application/pdf';
        $uploadName = $filename !== '' ? $filename : basename($filePath);

        return gowaDispatchTargets(
            $target,
            'file',
            static function (string $formatted, array $cfg) use ($filePath, $caption, $mime, $uploadName): array {
                $res = gowaExecuteRequest('/send/file', [
                    'phone'   => $formatted,
                    'caption' => $caption,
                    'file'    => new CURLFile($filePath, $mime, $uploadName),
                ], false, $cfg);
                $res['provider'] = 'gowa';
                return $res;
            },
            $caption !== '' ? $caption : '[Dokumen: ' . $uploadName . ']',
            $uploadName,
            $pdo,
            $meta,
            $caption
        );
    }
}
