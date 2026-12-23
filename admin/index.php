<?php
$page_title = 'Beranda';
require_once '../config/db.php';
require_once './includes/header.php';

$artikel_count = 0;
$draft_count = 0;
$total_views = 0;
$project_count = 0;
$messages_count = 0;
$recent_articles = [];
$recent_messages = [];

try {
    if ($pdo) {
        $artikel_count = (int)($pdo->query('SELECT COUNT(*) as count FROM articles WHERE status = "published"')->fetch()['count'] ?? 0);
    $draft_count = (int)($pdo->query('SELECT COUNT(*) as count FROM articles WHERE status = "draft"')->fetch()['count'] ?? 0);
    $total_views = (int)($pdo->query('SELECT SUM(views) as total FROM articles')->fetch()['total'] ?? 0);
    $project_count = (int)($pdo->query('SELECT COUNT(*) as count FROM projects')->fetch()['count'] ?? 0);
    $messages_count = (int)($pdo->query('SELECT COUNT(*) as count FROM contact_messages WHERE status = "new"')->fetch()['count'] ?? 0);

    $recent_articles = $pdo->query('
        SELECT a.*, u.full_name
        FROM articles a
        JOIN admin_users u ON a.author_id = u.id
        ORDER BY a.created_at DESC
        LIMIT 5
    ')->fetchAll();

    $recent_messages = $pdo->query('
        SELECT id, name, email, phone, message, status, created_at
        FROM contact_messages
        ORDER BY created_at DESC
        LIMIT 5
    ')->fetchAll();
    } else {
        $error = 'Koneksi database belum tersedia saat ini.';
    }
} catch (Exception $e) {
    $error = 'Error: ' . $e->getMessage();
}
?>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Welcome Banner -->
<section class="adm-welcome">
    <div>
        <span class="adm-welcome-kicker">Desadroid Workspace</span>
        <h2>Halo, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></h2>
        <p>Ringkasan aktivitas konten, proyek, dan pesan masuk hari ini.</p>
    </div>
    <div class="adm-quick-actions">
        <a href="./artikel/create.php" class="btn adm-btn-light">+ Tulis Artikel</a>
        <a href="./project/create.php" class="btn adm-btn-ghost-light">+ Tambah Proyek</a>
        <a href="./client/create.php" class="btn adm-btn-ghost-light">+ Tambah Klien</a>
        <a href="./outgoing_letters/create.php" class="btn adm-btn-ghost-light">+ Buat Surat</a>
        <a href="./email/" class="btn adm-btn-ghost-light">Kirim Email</a>
        <a href="./whatsapp/" class="btn adm-btn-ghost-light">Kirim WA</a>
    </div>
</section>

<!-- Stat Cards -->
<section class="adm-stats">
    <div class="adm-stat-card">
        <span class="adm-stat-ico tone-blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </span>
        <div>
            <strong><?= $artikel_count ?></strong>
            <span>Artikel Published</span>
        </div>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-ico tone-amber">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </span>
        <div>
            <strong><?= $draft_count ?></strong>
            <span>Draft Artikel</span>
        </div>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-ico tone-sky">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </span>
        <div>
            <strong><?= $project_count ?></strong>
            <span>Total Proyek</span>
        </div>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-ico tone-green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </span>
        <div>
            <strong><?= number_format($total_views) ?></strong>
            <span>Total Views</span>
        </div>
    </div>

    <div class="adm-stat-card">
        <span class="adm-stat-ico tone-coral">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </span>
        <div>
            <strong><?= $messages_count ?></strong>
            <span>Pesan Baru</span>
        </div>
    </div>
</section>

<!-- Two-column Overview -->
<section class="adm-grid-2">
    <!-- Recent Articles -->
    <div class="adm-panel" style="overflow:hidden;">
        <div class="adm-panel-head">
            <h3>Artikel Terbaru</h3>
            <a href="./artikel/list.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>

        <?php if (empty($recent_articles)): ?>
            <div class="adm-empty">
                <p>Belum ada artikel. <a href="./artikel/create.php">Buat artikel sekarang</a></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_articles as $article): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars(mb_strimwidth($article['title'], 0, 38, '…')) ?></strong>
                                    <div style="font-size:.78rem;color:#64748b;margin-top:.15rem;">
                                        <?= htmlspecialchars($article['full_name']) ?> · <?= date('d M Y', strtotime($article['created_at'])) ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($article['category']) ?></td>
                                <td>
                                    <span class="adm-badge <?= $article['status'] === 'published' ? 'adm-badge-green' : 'adm-badge-amber' ?>">
                                        <?= ucfirst($article['status']) ?>
                                    </span>
                                </td>
                                <td><?= number_format($article['views']) ?></td>
                                <td>
                                    <a href="./artikel/edit.php?id=<?= (int)$article['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Contact Messages -->
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h3>Pesan Kontak Masuk</h3>
            <span class="adm-badge <?= $messages_count > 0 ? 'adm-badge-blue' : 'adm-badge-muted' ?>">
                <?= $messages_count ?> baru
            </span>
        </div>

        <?php if (empty($recent_messages)): ?>
            <div class="adm-empty">
                <p>Belum ada pesan masuk dari pengunjung.</p>
            </div>
        <?php else: ?>
            <div class="adm-msg-list">
                <?php foreach ($recent_messages as $msg): ?>
                    <div class="adm-msg-item">
                        <div class="adm-msg-top">
                            <strong><?= htmlspecialchars($msg['name']) ?></strong>
                            <span class="adm-badge <?= ($msg['status'] ?? 'new') === 'new' ? 'adm-badge-blue' : 'adm-badge-muted' ?>">
                                <?= ucfirst($msg['status'] ?? 'new') ?>
                            </span>
                        </div>
                        <span class="adm-msg-email"><?= htmlspecialchars($msg['email']) ?><?= !empty($msg['phone']) ? ' · ' . htmlspecialchars($msg['phone']) : '' ?></span>
                        <p class="adm-msg-body"><?= htmlspecialchars(mb_strimwidth($msg['message'] ?? '', 0, 95, '…')) ?></p>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;margin-top:.35rem;flex-wrap:wrap;">
                            <span class="adm-msg-date"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></span>
                            <div style="display:flex;gap:.35rem;">
                                <?php if (!empty($msg['phone'])): ?>
                                    <a href="./whatsapp/?to=<?= urlencode($msg['phone']) ?>&name=<?= urlencode($msg['name']) ?>&contact_id=<?= (int)$msg['id'] ?>" class="btn btn-primary btn-sm">Balas WA</a>
                                <?php endif; ?>
                                <a href="./email/?to=<?= urlencode($msg['email']) ?>&name=<?= urlencode($msg['name']) ?>&contact_id=<?= (int)$msg['id'] ?>" class="btn btn-secondary btn-sm">Balas Email</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once './includes/footer.php'; ?>
