<?php
requireAdminAuth();
$csrfToken = adminCsrfToken();

// Get current page for active menu - determine if in subfolders
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$is_admin_root = $current_dir === 'admin';
$is_artikel = $current_dir === 'artikel';
$is_project = $current_dir === 'project';
$is_client = $current_dir === 'client';
$is_admins = $current_dir === 'admins';
$is_letters = $current_dir === 'outgoing_letters';
$is_email = $current_dir === 'email';
$is_whatsapp = $current_dir === 'whatsapp';

// Generate correct absolute site root and admin base for pretty admin URLs
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$pos = strpos($script, '/admin');
if ($pos !== false) {
    $siteRoot = substr($script, 0, $pos);
} else {
    $siteRoot = rtrim(dirname($script), '/');
}
if ($siteRoot === '/' || $siteRoot === '') $siteRoot = '';
$siteRootSegments = array_filter(explode('/', ltrim($siteRoot, '/')), fn($s) => $s !== '');
$siteRootUrl = empty($siteRootSegments) ? '' : '/' . implode('/', array_map('rawurlencode', $siteRootSegments));
$adminBase = $siteRootUrl . '/admin';
$prefix = $is_admin_root ? './' : '../';

$adminCssFs = __DIR__ . '/admin.css';
$adminCssVer = file_exists($adminCssFs) ? filemtime($adminCssFs) : '1.0';
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$adminRole = $_SESSION['admin_role'] ?? 'admin';
$adminInitial = strtoupper(mb_substr(trim($adminName), 0, 1) ?: 'A');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken) ?>">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>Desadroid Admin</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($siteRootUrl . '/src/icon/icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($adminBase . '/includes/admin.css?v=' . $adminCssVer) ?>">
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="<?= htmlspecialchars($adminBase . '/') ?>" class="sidebar-brand">
                    <img src="<?= htmlspecialchars($siteRootUrl . '/src/icon/icon.png') ?>" alt="" width="32" height="32">
                    <span>desa<b>droid</b></span>
                </a>
                <span class="sidebar-subtitle">Admin Workspace</span>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/') ?>" class="<?= $is_admin_root && $current_page === 'index.php' ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        <span>Beranda</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/artikel/list') ?>" class="<?= $is_artikel ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span>Artikel &amp; Blog</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/project/list') ?>" class="<?= $is_project ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        <span>Proyek</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/client/list') ?>" class="<?= $is_client ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>Klien &amp; Testimoni</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/outgoing_letters/list') ?>" class="<?= $is_letters ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>Surat Keluar</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/email/') ?>" class="<?= $is_email ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span>Kirim Email</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/whatsapp/') ?>" class="<?= $is_whatsapp ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        <span>Kirim WhatsApp</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($adminBase . '/admins/list') ?>" class="<?= $is_admins ? 'active' : '' ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Kelola Admin</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <a href="<?= htmlspecialchars(($siteRootUrl ?: '') . '/') ?>" target="_blank" rel="noopener">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    <span>Lihat Website</span>
                </a>
                <a href="<?= htmlspecialchars($adminBase . '/logout') ?>" class="logout-link">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Keluar (Logout)</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <button id="sidebarToggle" aria-label="Buka menu navigasi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <h1><?= isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard' ?></h1>
                </div>
                <div class="topbar-right">
                    <a href="<?= htmlspecialchars(($siteRootUrl ?: '') . '/') ?>" target="_blank" rel="noopener" class="topbar-site-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        <span>Lihat Website</span>
                    </a>
                    <div class="user-info">
                        <span class="user-avatar" aria-hidden="true"><?= htmlspecialchars($adminInitial) ?></span>
                        <div class="user-meta">
                            <strong><?= htmlspecialchars($adminName) ?></strong>
                            <small><?= htmlspecialchars($adminRole) ?></small>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="content">
