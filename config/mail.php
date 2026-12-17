<?php
/**
 * Konfigurasi SMTP & Template Email HTML Desadroid
 * Membaca kredensial SMTP dari environment / file .env di luar public_html (atau lokal)
 * agar tidak ada password SMTP yang tersimpan di repository.
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

if (!function_exists('loadMailEnvCandidates')) {
    function loadMailEnvCandidates(array $paths): array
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

if (!function_exists('getMailConfig')) {
    function getMailConfig(): array
    {
        $rootDir = dirname(__DIR__);
        $envFileVars = loadMailEnvCandidates([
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

        $port = intval($pick('SMTP_PORT', '465'));
        if ($port <= 0 || $port > 65535) {
            $port = 465;
        }

        $secure = strtolower($pick('SMTP_SECURE', $port === 587 ? 'tls' : 'ssl'));
        if (!in_array($secure, ['ssl', 'tls', 'none'], true)) {
            $secure = $port === 587 ? 'tls' : 'ssl';
        }

        $fromEmail = $pick('SMTP_FROM_EMAIL', $pick('SMTP_USER', 'consulting@desadroid.com'));
        $fromName  = $pick('SMTP_FROM_NAME', 'Desadroid Consulting');
        $replyTo   = $pick('SMTP_REPLY_TO', $fromEmail);

        return [
            'host'       => $pick('SMTP_HOST', 'mail.desadroid.com'),
            'port'       => $port,
            'secure'     => $secure,
            'username'   => $pick('SMTP_USER', 'consulting@desadroid.com'),
            'password'   => $pick('SMTP_PASS', ''),
            'from_email' => $fromEmail,
            'from_name'  => $fromName,
            'reply_to'   => $replyTo,
            'site_url'   => rtrim($pick('SITE_URL', 'https://desadroid.com'), '/'),
        ];
    }
}

if (!function_exists('renderDesadroidEmailHtml')) {
    function renderDesadroidEmailHtml(string $message, string $refId, string $siteUrl = 'https://desadroid.com', string $ctaUrl = '', string $ctaLabel = ''): string
    {
        $messageHtml = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        $safeSiteUrl = htmlspecialchars(rtrim($siteUrl, '/'), ENT_QUOTES, 'UTF-8');
        $displayHost = htmlspecialchars(preg_replace('#^https?://#i', '', rtrim($siteUrl, '/')), ENT_QUOTES, 'UTF-8');
        $safeRef     = htmlspecialchars($refId, ENT_QUOTES, 'UTF-8');
        $year        = date('Y');

        $ctaHtml = '';
        if ($ctaUrl !== '' && $ctaLabel !== '') {
            $safeCtaUrl   = htmlspecialchars($ctaUrl, ENT_QUOTES, 'UTF-8');
            $safeCtaLabel = htmlspecialchars($ctaLabel, ENT_QUOTES, 'UTF-8');
            $ctaHtml = "<div style=\"margin-top:26px;text-align:center;\">
                <a href=\"{$safeCtaUrl}\" style=\"display:inline-block;padding:13px 28px;background:#1f5fe0;color:#ffffff;text-decoration:none;border-radius:999px;font-weight:700;font-size:14px;\">{$safeCtaLabel}</a>
            </div>";
        }

        return "<!DOCTYPE html>
<html lang=\"id\">
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
        .email-wrapper { padding: 40px 20px; background-color: #f8fafc; }
        .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0; }
        .email-header { background: linear-gradient(135deg, #0b1a3a 0%, #0f172a 100%); padding: 30px 40px; text-align: center; }
        .email-header h1 { color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 0.5px; }
        .email-header span { color: #3b82f6; }
        .email-header p { color: #94a3b8; margin: 6px 0 0; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; }
        .email-body { padding: 38px 40px; color: #334155; font-size: 15px; line-height: 1.8; word-break: break-word; }
        .email-footer { background-color: #f1f5f9; padding: 24px 40px; text-align: center; color: #64748b; font-size: 13px; border-top: 1px solid #e2e8f0; }
        .email-footer a { color: #1f5fe0; text-decoration: none; font-weight: 600; }
        .ref-id { font-size: 11px; color: #94a3b8; margin-top: 14px; }
    </style>
</head>
<body>
    <div class=\"email-wrapper\">
        <div class=\"email-container\">
            <div class=\"email-header\">
                <h1>Desadroid <span>Consulting</span></h1>
                <p>IT Consultant · Software &amp; IoT Solutions</p>
            </div>
            <div class=\"email-body\">
                {$messageHtml}
                {$ctaHtml}
            </div>
            <div class=\"email-footer\">
                <strong>Desadroid Consulting</strong><br>
                <a href=\"{$safeSiteUrl}\">{$displayHost}</a><br><br>
                &copy; {$year} Desadroid Consulting. Semua Hak Dilindungi.<br>
                <div class=\"ref-id\">Ref: {$safeRef}</div>
            </div>
        </div>
    </div>
</body>
</html>";
    }
}

if (!function_exists('sendDesadroidEmail')) {
    function sendDesadroidEmail(string $to, string $recipientName, string $subject, string $message, string $ctaUrl = '', string $ctaLabel = ''): array
    {
        $cfg = getMailConfig();
        if ($cfg['password'] === '') {
            return [
                'success' => false,
                'error'   => 'Password SMTP (SMTP_PASS) belum diatur di file .env (/home/desq9421/apikey/.env atau .env lokal).',
                'ref_id'  => '',
            ];
        }

        require_once dirname(__DIR__) . '/vendor/autoload.php';

        $refId = date('YmdHis') . '-' . random_int(1000, 9999);
        $mail = new PHPMailer(true);

        try {
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $cfg['username'];
            $mail->Password   = $cfg['password'];
            $mail->Port       = $cfg['port'];
            if ($cfg['secure'] === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($cfg['secure'] === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }
            $mail->Timeout = 15;

            $mail->setFrom($cfg['from_email'], $cfg['from_name']);
            $mail->addReplyTo($cfg['reply_to'], $cfg['from_name']);
            if ($recipientName !== '') {
                $mail->addAddress($to, $recipientName);
            } else {
                $mail->addAddress($to);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = renderDesadroidEmailHtml($message, $refId, $cfg['site_url'], $ctaUrl, $ctaLabel);
            $mail->AltBody = $message . ($ctaUrl !== '' ? "\n\nLink: " . $ctaUrl : '') . "\n\n--\nDesadroid Consulting\n" . $cfg['site_url'] . "\nRef: " . $refId;

            $mail->send();
            return ['success' => true, 'error' => '', 'ref_id' => $refId];
        } catch (PHPMailerException $e) {
            return ['success' => false, 'error' => ($mail->ErrorInfo !== '' ? $mail->ErrorInfo : $e->getMessage()), 'ref_id' => $refId];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'ref_id' => $refId];
        }
    }
}

if (!function_exists('ensureSentEmailsTable')) {
    function ensureSentEmailsTable(?PDO $pdo): void
    {
        if (!$pdo) {
            return;
        }
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS sent_emails (
                id INT AUTO_INCREMENT PRIMARY KEY,
                recipient_email VARCHAR(150) NOT NULL,
                recipient_name VARCHAR(150) DEFAULT NULL,
                subject VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                template_key VARCHAR(50) DEFAULT 'custom',
                ref_id VARCHAR(64) DEFAULT NULL,
                status ENUM('sent','failed') NOT NULL DEFAULT 'sent',
                error_message TEXT DEFAULT NULL,
                sent_by INT DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                KEY idx_sent_created (created_at),
                KEY idx_sent_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
}

if (!function_exists('ensureAdminPasswordResetsTable')) {
    function ensureAdminPasswordResetsTable(?PDO $pdo): void
    {
        if (!$pdo) {
            return;
        }
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                admin_id INT NOT NULL,
                token_hash CHAR(64) NOT NULL,
                expires_at DATETIME NOT NULL,
                used_at DATETIME DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uq_token_hash (token_hash),
                KEY idx_reset_admin (admin_id),
                KEY idx_reset_expires (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
}
