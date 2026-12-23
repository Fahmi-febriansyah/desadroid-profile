<?php
require_once '../config/db.php';
sendAdminSecurityHeaders();
require_once '../config/mail.php';
require_once '../config/whatsapp.php';

$error = '';
$success = '';
$channel = (($_POST['channel'] ?? $_GET['channel'] ?? 'email') === 'whatsapp') ? 'whatsapp' : 'email';

$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$pos = strpos($script, '/admin');
$siteRoot = $pos !== false ? substr($script, 0, $pos) : rtrim(dirname($script), '/');
if ($siteRoot === '/' || $siteRoot === '') {
    $siteRoot = '';
}
$siteRootSegments = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
$siteRootUrl = empty($siteRootSegments) ? '' : '/' . implode('/', array_map('rawurlencode', $siteRootSegments));
$adminBase = $siteRootUrl . '/admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $now = time();
    $_SESSION['reset_requests'] = array_values(array_filter($_SESSION['reset_requests'] ?? [], fn($t) => ($now - $t) < 600));

    if (!adminVerifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif (count($_SESSION['reset_requests']) >= 3) {
        $error = 'Terlalu banyak permintaan reset password. Silakan tunggu beberapa menit.';
    } else {
        $identifier = trim((string)($_POST['identifier'] ?? ''));
        if ($identifier === '') {
            $error = 'Masukkan username, email, atau nomor WhatsApp admin Anda.';
        } else {
            $mailCfg = getMailConfig();
            $waCfg   = getWhatsAppConfig();
            if ($channel === 'email' && $mailCfg['password'] === '') {
                $error = 'Konfigurasi SMTP server belum lengkap (SMTP_PASS kosong). Coba pilih kirim via WhatsApp atau hubungi administrator.';
            } elseif ($channel === 'whatsapp' && $waCfg['password'] === '' && $waCfg['fonnte_token'] === '') {
                $error = 'Konfigurasi WhatsApp Gateway GoWA belum lengkap (GOWA_PASS kosong). Coba pilih kirim via Email atau hubungi administrator.';
            } elseif (!$pdo) {
                $error = 'Koneksi database sedang tidak tersedia.';
            } else {
                $_SESSION['reset_requests'][] = $now;
                try {
                    ensureAdminPasswordResetsTable($pdo);
                    ensureAdminPhoneColumn($pdo);

                    $normalizedPhone = formatWhatsAppTarget($identifier);
                    $stmt = $pdo->prepare('
                        SELECT id, username, email, phone, full_name, role, status
                        FROM admin_users
                        WHERE username = ?
                           OR email = ?
                           OR (? != "" AND phone IS NOT NULL AND phone != "" AND phone = ?)
                        LIMIT 1
                    ');
                    $stmt->execute([$identifier, $identifier, $normalizedPhone, $normalizedPhone]);
                    $user = $stmt->fetch();

                    if ($user && ($user['status'] ?? '') === 'active') {
                        $emailTarget = trim((string)($user['email'] ?? ''));
                        $waTarget = !empty($user['phone'])
                            ? formatWhatsAppTarget((string)$user['phone'])
                            : (($user['role'] ?? '') === 'admin' ? trim((string)($waCfg['wa_admin'] ?? '')) : '');

                        $canDeliver = ($channel === 'email' && filter_var($emailTarget, FILTER_VALIDATE_EMAIL))
                            || ($channel === 'whatsapp' && !empty(parseWhatsAppTargets($waTarget)));

                        if ($canDeliver) {
                            $rawToken  = bin2hex(random_bytes(32));
                            $tokenHash = hash('sha256', $rawToken);
                            $expiresAt = date('Y-m-d H:i:s', $now + 1800);

                            $inv = $pdo->prepare('UPDATE admin_password_resets SET used_at = ? WHERE admin_id = ? AND used_at IS NULL');
                            $inv->execute([date('Y-m-d H:i:s', $now), (int)$user['id']]);

                            $ins = $pdo->prepare('INSERT INTO admin_password_resets (admin_id, token_hash, expires_at) VALUES (?, ?, ?)');
                            $ins->execute([(int)$user['id'], $tokenHash, $expiresAt]);

                            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                                || (($_SERVER['SERVER_PORT'] ?? '') == 443)
                                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
                            $rawHost = (string)($_SERVER['HTTP_HOST'] ?? '');
                            $safeHost = preg_match('/^[a-zA-Z0-9.\-:]+$/', $rawHost)
                                ? $rawHost
                                : (string)(parse_url($mailCfg['site_url'], PHP_URL_HOST) ?: 'desadroid.com');
                            $scheme = $isHttps ? 'https' : 'http';
                            $resetUrl = $scheme . '://' . $safeHost . $adminBase . '/reset-password.php?token=' . urlencode($rawToken);

                            $displayName = trim((string)($user['full_name'] ?: $user['username']));

                            if ($channel === 'whatsapp') {
                                $waMsg = "*[RESET PASSWORD ADMIN - DESADROID]*\n\n"
                                    . "Halo *{$displayName}*,\n"
                                    . "Kami menerima permintaan reset password untuk akun admin *{$user['username']}*.\n\n"
                                    . "Buka tautan berikut (berlaku 30 menit, sekali pakai):\n{$resetUrl}\n\n"
                                    . "_Jika Anda tidak merasa meminta reset password, abaikan pesan ini._";

                                $waRes = gowaSendText($waTarget, $waMsg, $pdo, [
                                    'recipient_name' => $displayName,
                                ]);
                                if (empty($waRes['success'])) {
                                    waWriteLog('WARN', 'Forgot password WA failed (' . ($waRes['error'] ?? 'unknown') . '); checking email fallback.');
                                    if (filter_var($emailTarget, FILTER_VALIDATE_EMAIL) && ($mailCfg['password'] ?? '') !== '') {
                                        $fbMsg = "Halo {$displayName},\n\nKami menerima permintaan untuk mengatur ulang (reset) password akun Admin Desadroid Anda (username: {$user['username']}).\n\nLink ini berlaku 30 menit dan hanya dapat digunakan satu kali.\n\nJika Anda tidak merasa meminta reset password, abaikan email ini.";
                                        sendDesadroidEmail($emailTarget, $displayName, 'Reset Password Admin — Desadroid Consulting', $fbMsg, $resetUrl, 'Reset Password Sekarang');
                                    }
                                }
                            } else {
                                $msg = "Halo {$displayName},\n\nKami menerima permintaan untuk mengatur ulang (reset) password akun Admin Desadroid Anda (username: {$user['username']}).\n\nKlik tombol di bawah ini untuk membuat password baru. Link ini hanya berlaku selama 30 menit dan hanya dapat digunakan satu kali.\n\nJika Anda tidak merasa meminta reset password, abaikan saja email ini—password lama Anda tetap aman.";

                                $res = sendDesadroidEmail(
                                    $emailTarget,
                                    $displayName,
                                    'Reset Password Admin — Desadroid Consulting',
                                    $msg,
                                    $resetUrl,
                                    'Reset Password Sekarang'
                                );
                                if (!$res['success']) {
                                    error_log('Forgot password email failed: ' . ($res['error'] ?? 'unknown'));
                                }
                            }
                        }
                    }

                    $success = $channel === 'whatsapp'
                        ? 'Jika akun aktif dan nomor WhatsApp terdaftar, tautan reset password (berlaku 30 menit) telah dikirim ke WhatsApp Anda.'
                        : 'Jika akun aktif dan email terdaftar, tautan reset password (berlaku 30 menit) telah dikirim. Silakan periksa kotak masuk atau folder spam Anda.';
                } catch (Exception $e) {
                    error_log('Forgot password error: ' . $e->getMessage());
                    $error = 'Terjadi kesalahan saat memproses permintaan. Silakan coba lagi.';
                }
            }
        }
    }
}

$formCsrf = adminCsrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Desadroid Admin</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($siteRootUrl . '/src/icon/icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background:
                radial-gradient(60% 50% at 85% 15%, rgba(56, 189, 248, .22), transparent 60%),
                radial-gradient(50% 45% at 15% 85%, rgba(31, 95, 224, .28), transparent 65%),
                #0b1a3a;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            color: #0f1b33;
        }
        .login-wrap { width: 100%; max-width: 440px; }
        .login-card {
            background: #ffffff;
            border-radius: 26px;
            padding: 2.4rem 2.2rem;
            box-shadow: 0 30px 70px -25px rgba(5, 12, 32, .65);
            border: 1px solid rgba(255, 255, 255, .14);
        }
        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.5rem;
            font: 800 1.45rem/1 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.04em;
            color: #0b1a3a;
            text-decoration: none;
        }
        .login-brand b { color: #1f5fe0; font-weight: 800; }
        .login-header { margin-bottom: 1.65rem; }
        .login-header h1 {
            font: 800 1.55rem/1.2 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.025em;
            color: #0f1b33;
            margin-bottom: .4rem;
        }
        .login-header p { color: #64748b; font-size: .92rem; line-height: 1.55; }
        .alert {
            padding: .85rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            font-size: .88rem;
            font-weight: 600;
            line-height: 1.5;
        }
        .alert-error {
            background: #fdebe7;
            color: #7f2112;
            border: 1px solid #f6c2b6;
        }
        .alert-success {
            background: #e4f7ec;
            color: #14532d;
            border: 1px solid #b6e6c8;
        }
        .form-group { margin-bottom: 1.2rem; }
        label {
            display: block;
            margin-bottom: .45rem;
            font: 700 .85rem/1.2 'Plus Jakarta Sans', sans-serif;
            color: #0f1b33;
        }
        input {
            width: 100%;
            padding: .85rem 1rem;
            border: 1.5px solid rgba(15, 27, 51, .12);
            border-radius: 14px;
            background: #fbf8f2;
            font: 500 .96rem/1.4 'Inter', sans-serif;
            color: #0f1b33;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        input:focus {
            outline: none;
            background: #fff;
            border-color: #1f5fe0;
            box-shadow: 0 0 0 4px rgba(31, 95, 224, .14);
        }
        .btn-login {
            width: 100%;
            margin-top: .35rem;
            padding: .95rem 1.4rem;
            background: #1f5fe0;
            color: #fff;
            border: none;
            border-radius: 999px;
            font: 700 .98rem/1 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            box-shadow: 0 12px 26px -10px rgba(31, 95, 224, .65);
            transition: transform .2s, background .2s;
        }
        .btn-login:hover { background: #1544b0; transform: translateY(-2px); }
        .login-back {
            display: flex;
            justify-content: center;
            margin-top: 1.4rem;
        }
        .login-back a {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: #c3d0ee;
            font: 600 .88rem/1 'Plus Jakarta Sans', sans-serif;
            text-decoration: none;
            transition: color .2s;
        }
        .login-back a:hover { color: #fff; }
        @media (max-width: 480px) {
            body { padding: 1rem; }
            .login-card { padding: 1.8rem 1.35rem; border-radius: 22px; }
            input { font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <a href="<?= htmlspecialchars(($siteRootUrl ?: '') . '/') ?>" class="login-brand">
                <img src="<?= htmlspecialchars($siteRootUrl . '/src/icon/icon.png') ?>" alt="" width="34" height="34">
                <span>desa<b>droid</b></span>
            </a>

            <div class="login-header">
                <h1>Lupa Password?</h1>
                <p>Masukkan username atau email admin yang terdaftar. Kami akan mengirimkan tautan aman untuk mengatur ulang password Anda.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($formCsrf) ?>">
                <div class="form-group">
                    <label>Metode Pengiriman Tautan Reset</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-top:.35rem;">
                        <label style="display:flex;align-items:center;gap:.45rem;padding:.65rem .8rem;border:1.5px solid rgba(15,27,51,.12);border-radius:12px;background:#fbf8f2;cursor:pointer;margin:0;font-weight:600;">
                            <input type="radio" name="channel" value="email" <?= $channel === 'email' ? 'checked' : '' ?> style="width:auto;">
                            <span>Email Resmi</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:.45rem;padding:.65rem .8rem;border:1.5px solid rgba(15,27,51,.12);border-radius:12px;background:#fbf8f2;cursor:pointer;margin:0;font-weight:600;">
                            <input type="radio" name="channel" value="whatsapp" <?= $channel === 'whatsapp' ? 'checked' : '' ?> style="width:auto;">
                            <span>WhatsApp (GoWA)</span>
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="identifier">Username, Email, atau No. WhatsApp Admin</label>
                    <input type="text" id="identifier" name="identifier" placeholder="Contoh: admin / consulting@desadroid.com / 0896..." value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>" required autofocus autocomplete="username">
                </div>
                <button type="submit" class="btn-login">Kirim Link Reset Password</button>
            </form>
        </div>

        <div class="login-back">
            <a href="./login.php">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali ke halaman login</span>
            </a>
        </div>
    </div>
</body>
</html>
