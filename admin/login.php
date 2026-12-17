<?php
require_once '../config/db.php';
sendAdminSecurityHeaders();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $now = time();
    $_SESSION['login_attempts'] = array_values(array_filter($_SESSION['login_attempts'] ?? [], fn($t) => ($now - $t) < 300));

    if (!adminVerifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif (count($_SESSION['login_attempts']) >= 5) {
        $error = 'Terlalu banyak percobaan login gagal. Silakan tunggu 5 menit.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username dan password harus diisi!';
        } else {
            try {
                $stmt = $pdo->prepare('SELECT id, username, email, password, full_name, role, status FROM admin_users WHERE username = ? LIMIT 1');
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                $passwordOk = false;
                $needsRehash = false;
                if ($user) {
                    $stored = (string)$user['password'];
                    if (password_get_info($stored)['algo'] !== null && password_get_info($stored)['algo'] !== 0) {
                        $passwordOk = password_verify($password, $stored);
                        $needsRehash = $passwordOk && password_needs_rehash($stored, PASSWORD_DEFAULT);
                    } else {
                        // Kompatibilitas akun lama sebelum di-hash; langsung di-upgrade ke password_hash
                        $passwordOk = hash_equals($stored, $password);
                        $needsRehash = $passwordOk;
                    }
                }

                if (!$user || !$passwordOk) {
                    $_SESSION['login_attempts'][] = $now;
                    $error = 'Username atau password salah.';
                } elseif ($user['status'] !== 'active') {
                    $error = 'Akun tidak aktif. Hubungi administrator.';
                } else {
                    $_SESSION['login_attempts'] = [];
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_username'] = $user['username'];
                    $_SESSION['admin_email'] = $user['email'];
                    $_SESSION['admin_name'] = $user['full_name'];
                    $_SESSION['admin_role'] = $user['role'];
                    $_SESSION['last_activity'] = time();
                    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));

                    if ($needsRehash) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $pdo->prepare('UPDATE admin_users SET password = ?, last_login = NOW() WHERE id = ?')->execute([$newHash, $user['id']]);
                    } else {
                        $pdo->prepare('UPDATE admin_users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);
                    }

                    header('Location: index.php');
                    exit;
                }
            } catch (Exception $e) {
                error_log('Admin login error: ' . $e->getMessage());
                $error = 'Terjadi kendala saat memproses login.';
            }
        }
    }
}

$loginCsrf = adminCsrfToken();

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$pos = strpos($script, '/admin');
$siteRoot = $pos !== false ? substr($script, 0, $pos) : rtrim(dirname($script), '/');
if ($siteRoot === '/' || $siteRoot === '') $siteRoot = '';
$siteRootSegs = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
$siteRootUrl = empty($siteRootSegs) ? '' : '/' . implode('/', array_map('rawurlencode', $siteRootSegs));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Desadroid</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($siteRootUrl . '/src/icon/icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(60% 55% at 85% 15%, rgba(56, 189, 248, .22), transparent 65%),
                radial-gradient(50% 55% at 10% 90%, rgba(31, 95, 224, .35), transparent 65%),
                #0b1a3a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #0f1b33;
        }
        .login-wrap { width: 100%; max-width: 430px; }
        .login-card {
            background: #ffffff;
            padding: 2.5rem 2.25rem;
            border-radius: 26px;
            box-shadow: 0 28px 65px -20px rgba(0, 0, 0, .55);
            border: 1px solid rgba(255, 255, 255, .2);
        }
        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font: 800 1.45rem/1 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.04em;
            color: #0f1b33;
            text-decoration: none;
            margin-bottom: 1.4rem;
        }
        .login-brand img { height: 34px; width: auto; display: block; }
        .login-brand b { color: #1f5fe0; font-weight: 800; }

        .login-header h1 {
            font: 800 1.5rem/1.2 'Plus Jakarta Sans', sans-serif;
            color: #0f1b33;
            letter-spacing: -.025em;
            margin-bottom: .45rem;
        }
        .login-header p { color: #64748b; font-size: .92rem; line-height: 1.55; margin-bottom: 1.5rem; }

        .alert {
            padding: .85rem 1rem;
            margin-bottom: 1.2rem;
            border-radius: 12px;
            font-size: .88rem;
            font-weight: 600;
            background: #fdebe7;
            color: #7f2112;
            border: 1px solid #f6c2b6;
        }

        .form-group { margin-bottom: 1.1rem; }
        label {
            display: block;
            margin-bottom: .45rem;
            font: 700 .84rem/1.2 'Plus Jakarta Sans', sans-serif;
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
            width: auto;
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
                <h1>Selamat datang kembali</h1>
                <p>Masuk ke Admin Workspace untuk mengelola artikel, testimoni klien, dan surat keluar.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['expired'])): ?>
                <div class="alert">Sesi kamu berakhir karena tidak aktif. Silakan masuk kembali.</div>
            <?php endif; ?>

            <?php if (isset($_GET['reset'])): ?>
                <div class="alert" style="background:#e4f7ec;color:#14532d;border-color:#b6e6c8;">Password berhasil diperbarui. Silakan masuk dengan password baru Anda.</div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($loginCsrf) ?>">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus autocomplete="username">
                </div>
                <div class="form-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.45rem;">
                        <label for="password" style="margin-bottom:0;">Password</label>
                        <a href="./forgot-password.php" style="font-size:.82rem;font-weight:700;color:#1f5fe0;text-decoration:none;">Lupa password?</a>
                    </div>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="password-toggle" id="toggle-password" aria-label="Tampilkan password">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-login">Masuk ke Dashboard</button>
            </form>
        </div>

        <div class="login-back">
            <a href="<?= htmlspecialchars(($siteRootUrl ?: '') . '/') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali ke website utama</span>
            </a>
        </div>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePasswordBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            eyeIcon.innerHTML = isPassword
                ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
                : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        });
    </script>
</body>
</html>
