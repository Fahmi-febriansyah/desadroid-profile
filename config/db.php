<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'desq9421_fahmi');
define('DB_PASS', 'desadroid404');
define('DB_NAME', 'desq9421_inti');

try {
    // Try primary credentials (production/cPanel)
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 2
        ]
    );
} catch (PDOException $e) {
    try {
        // Fallback to local development credentials (XAMPP root)
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=desadroid_portfolio;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 2
            ]
        );
    } catch (PDOException $ex) {
        error_log('Database Error: ' . $ex->getMessage());
        $pdo = null;
    }
}

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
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

