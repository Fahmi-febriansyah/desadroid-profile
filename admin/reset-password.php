<?php
require_once '../config/db.php';
sendAdminSecurityHeaders();
require_once '../config/mail.php';

$error = '';
$tokenValid = false;
$token = trim((string)($_GET['token'] ?? $_POST['token'] ?? ''));

$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$pos = strpos($script, '/admin');
$siteRoot = $pos !== false ? substr($script, 0, $pos) : rtrim(dirname($script), '/');
if ($siteRoot === '/' || $siteRoot === '') {
    $siteRoot = '';
}
$siteRootSegments = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
$siteRootUrl = empty($siteRootSegments) ? '' : '/' . implode('/', array_map('rawurlencode', $siteRootSegments));

$resetRow = null;

if (!$pdo) {
    $error = 'Koneksi database sedang tidak tersedia.';
} elseif (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    $error = 'Tautan reset password tidak valid atau sudah rusak.';
} else {
    try {
        ensureAdminPasswordResetsTable($pdo);
        $tokenHash = hash('sha256', $token);
        $stmt = $pdo->prepare('
            SELECT r.id AS reset_id, r.admin_id, r.expires_at, r.used_at, u.username, u.status
            FROM admin_password_resets r
            JOIN admin_users u ON u.id = r.admin_id
            WHERE r.token_hash = ?
            LIMIT 1
        ');
        $stmt->execute([$tokenHash]);
        $resetRow = $stmt->fetch();

        if (!$resetRow || ($resetRow['status'] ?? '') !== 'active') {
            $error = 'Tautan reset password tidak valid atau akun tidak aktif.';
        } elseif (!empty($resetRow['used_at'])) {
            $error = 'Tautan reset password ini sudah pernah digunakan. Silakan ajukan permintaan baru.';
        } elseif (strtotime((string)$resetRow['expires_at']) <= time()) {
            $error = 'Tautan reset password sudah kedaluwarsa (lebih dari 30 menit). Silakan ajukan permintaan baru.';
        } else {
            $tokenValid = true;
        }
    } catch (Exception $e) {
        error_log('Reset password lookup error: ' . $e->getMessage());
        $error = 'Terjadi kesalahan sistem saat memeriksa tautan reset.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValid && $resetRow) {
    if (!adminVerifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $newPassword = (string)($_POST['password'] ?? '');
        $confirmPassword = (string)($_POST['password_confirm'] ?? '');

        if (strlen($newPassword) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Konfirmasi password tidak cocok.';
        } else {
            try {
                $pdo->beginTransaction();

                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $updUser = $pdo->prepare('UPDATE admin_users SET password = ? WHERE id = ?');
                $updUser->execute([$newHash, (int)$resetRow['admin_id']]);

                $updToken = $pdo->prepare('UPDATE admin_password_resets SET used_at = ? WHERE id = ?');
                $updToken->execute([date('Y-m-d H:i:s'), (int)$resetRow['reset_id']]);

                $pdo->commit();

                unset($_SESSION['admin_csrf_token']);
                header('Location: ./login.php?reset=1');
                exit;
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Reset password update error: ' . $e->getMessage());
                $error = 'Gagal menyimpan password baru. Silakan coba lagi.';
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
    <title>Atur Ulang Password — Desadroid Admin</title>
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
            background: #fdebe7;
            color: #7f2112;
            border: 1px solid #f6c2b6;
            padding: .85rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            font-size: .88rem;
            font-weight: 600;
            line-height: 1.5;
        }
        .form-group { margin-bottom: 1.15rem; }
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
        .password-wrapper { position: relative; display: flex; align-items: center; }
        .password-wrapper input { padding-right: 3rem; }
        .password-toggle {
            position: absolute;
            right: .65rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: .45rem;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        .password-toggle:hover { color: #1f5fe0; background: rgba(31, 95, 224, .08); }
        .btn-login {
            width: 100%;
            margin-top: .5rem;
            padding: .95rem 1.4rem;
            background: #1f5fe0;
            color: #fff;
            border: none;
            border-radius: 999px;
            font: 700 .98rem/1 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            box-shadow: 0 12px 26px -10px rgba(31, 95, 224, .65);
            transition: transform .2s, background .2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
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
                <h1>Buat Password Baru</h1>
                <?php if ($tokenValid && $resetRow): ?>
                    <p>Akun: <strong><?= htmlspecialchars($resetRow['username']) ?></strong>. Masukkan password baru minimal 8 karakter.</p>
                <?php else: ?>
                    <p>Validasi tautan pengaturan ulang password akun admin.</p>
                <?php endif; ?>
            </div>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($tokenValid): ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($formCsrf) ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    <div class="form-group">
                        <label for="password">Password Baru *</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required autofocus autocomplete="new-password">
                            <button type="button" class="password-toggle" data-target="password" aria-label="Tampilkan password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password_confirm">Ulangi Password Baru *</label>
                        <div class="password-wrapper">
                            <input type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi password baru" minlength="8" required autocomplete="new-password">
                            <button type="button" class="password-toggle" data-target="password_confirm" aria-label="Tampilkan konfirmasi password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">Simpan Password Baru</button>
                </form>
            <?php else: ?>
                <a href="./forgot-password.php" class="btn-login">Minta Link Reset Baru</a>
            <?php endif; ?>
        </div>

        <div class="login-back">
            <a href="./login.php">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali ke halaman login</span>
            </a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var input = document.getElementById(this.dataset.target);
                if (!input) return;
                var isPass = input.type === 'password';
                input.type = isPass ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>
