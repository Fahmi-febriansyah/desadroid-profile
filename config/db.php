<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'desq9421_fahmi');
define('DB_PASS', 'desadroid404');
define('DB_NAME', 'desq9421_inti');

$httpHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$isLocalEnv = (DIRECTORY_SEPARATOR === '\\')
    || (stripos(__DIR__, 'xampp') !== false)
    || (strpos($httpHost, 'localhost') !== false)
    || (strpos($httpHost, '127.0.0.1') !== false)
    || (strpos($httpHost, '.local') !== false);

$pdo = null;
$dbAttempts = $isLocalEnv
    ? [
        ['host' => DB_HOST, 'name' => 'desadroid_portfolio', 'user' => 'root', 'pass' => ''],
        ['host' => DB_HOST, 'name' => DB_NAME, 'user' => DB_USER, 'pass' => DB_PASS],
    ]
    : [
        ['host' => DB_HOST, 'name' => DB_NAME, 'user' => DB_USER, 'pass' => DB_PASS],
        ['host' => DB_HOST, 'name' => 'desadroid_portfolio', 'user' => 'root', 'pass' => ''],
    ];

foreach ($dbAttempts as $cred) {
    try {
        $pdo = new PDO(
            'mysql:host=' . $cred['host'] . ';dbname=' . $cred['name'] . ';charset=utf8mb4',
            $cred['user'],
            $cred['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 2
            ]
        );
        break;
    } catch (PDOException $e) {
        error_log('Database Error (' . $cred['name'] . '): ' . $e->getMessage());
    }
}

// Session Configuration with secure cookie attributes
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    } else {
        session_set_cookie_params(0, '/; samesite=Lax', '', $isHttps, true);
    }
    session_start();
}

// Session Timeout for Admin (30 minutes)
$timeout = 30 * 60;
if (isset($_SESSION['admin_id'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
        unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_email'], $_SESSION['admin_name'], $_SESSION['admin_role']);
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $pos = strpos($script, '/admin');
        $siteRoot = $pos !== false ? substr($script, 0, $pos) : '';
        $segs = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
        $loginPath = (empty($segs) ? '' : '/' . implode('/', array_map('rawurlencode', $segs))) . '/admin/login.php?expired=1';
        header('Location: ' . $loginPath);
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// Admin Security Helpers
function adminCsrfToken(): string {
    if (empty($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf_token'];
}

function adminVerifyCsrf(?string $token = null): bool {
    $submitted = $token ?? ($_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
    $expected = $_SESSION['admin_csrf_token'] ?? '';
    return $expected !== '' && is_string($submitted) && hash_equals($expected, $submitted);
}

function sendAdminSecurityHeaders(): void {
    if (!headers_sent()) {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: same-origin');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }
}

function requireAdminAuth(bool $jsonResponse = false): void {
    sendAdminSecurityHeaders();
    if (empty($_SESSION['admin_id'])) {
        if ($jsonResponse) {
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'Unauthorized: silakan login terlebih dahulu']);
            exit;
        }
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $pos = strpos($script, '/admin');
        $siteRoot = $pos !== false ? substr($script, 0, $pos) : '';
        $segs = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
        $loginPath = (empty($segs) ? '' : '/' . implode('/', array_map('rawurlencode', $segs))) . '/admin/login.php';
        header('Location: ' . $loginPath);
        exit;
    }
}
