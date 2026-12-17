<?php
$page_title = 'Artikel';
require_once '../../config/db.php';
require_once '../includes/header.php';
require_once '../../config/ai_blogger.php';

$success = '';
$error = '';
$aiCfg = getAiBloggerConfig();
$aiTopics = aiBloggerDefaultTopics();
$aiReady = $aiCfg['gemini_api_key'] !== '';
$articles = [];

// Handle generate article via AI + CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'generate_ai') {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $aiTopicChoice = trim((string)($_POST['ai_topic'] ?? ''));
        $aiTopicCustom = trim((string)($_POST['ai_topic_custom'] ?? ''));
        $chosenTopic = $aiTopicCustom !== '' ? $aiTopicCustom : $aiTopicChoice;
        $aiStatus = (($_POST['ai_status'] ?? 'draft') === 'published') ? 'published' : 'draft';

        $genRes = runAiBlogger($pdo, [
            'topic'   => $chosenTopic,
            'status'  => $aiStatus,
            'send_wa' => false,
        ]);

        if (!empty($genRes['success'])) {
            $success = 'Artikel AI berhasil dibuat: "' . $genRes['title'] . '" (ID #' . $genRes['article_id'] . ', status: ' . strtoupper($genRes['status']) . ').';
        } else {
            $error = $genRes['error'] ?? 'Gagal membuat artikel AI.';
        }
    }
}

// Handle delete via POST + CSRF
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        try {
            $stmt = $pdo->prepare('DELETE FROM articles WHERE id = ?');
            $stmt->execute([intval($_POST['delete_id'])]);
            $success = 'Artikel berhasil dihapus!';
        } catch(Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// Get all articles
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

if ($pdo) {
    try {
        $query = 'SELECT a.*, u.full_name FROM articles a JOIN admin_users u ON a.author_id = u.id WHERE 1=1';
        $params = [];

        if ($search) {
            $query .= ' AND (a.title LIKE ? OR a.category LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        if ($status) {
            $query .= ' AND a.status = ?';
            $params[] = $status;
        }

        $query .= ' ORDER BY a.created_at DESC';

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $articles = $stmt->fetchAll();
    } catch(Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
} else {
    $error = $error ?: 'Koneksi database belum tersedia.';
}
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Daftar Artikel</h2>
    <a href="./create.php" class="btn btn-primary">+ Buat Artikel Baru</a>
</div>

<div class="adm-panel" style="padding:1.25rem;margin-bottom:1.25rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:.85rem;">
        <div>
            <strong style="font-size:1rem;">AI Auto Blogger (Gemini)</strong>
            <div style="font-size:.82rem;color:var(--adm-muted);">Buat 1 artikel SEO + gambar ilustrasi secara otomatis langsung ke database.</div>
        </div>
        <?php if ($aiReady): ?>
            <span class="adm-badge adm-badge-green">GEMINI_API_KEY Siap</span>
        <?php else: ?>
            <span class="adm-badge adm-badge-amber">GEMINI_API_KEY Belum Diatur di .env</span>
        <?php endif; ?>
    </div>
    <?php if (!$aiReady): ?>
        <p style="font-size:.84rem;color:#92400e;margin-bottom:.75rem;">
            Tambahkan <code>GEMINI_API_KEY=api_key_gemini_anda</code> ke file <code>public_html/.env</code> agar tombol Generate AI dan cron otomatis dapat berjalan.
        </p>
    <?php endif; ?>
    <form method="POST" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="action" value="generate_ai">
        <select name="ai_topic" style="min-width:220px;flex:1;">
            <option value="">-- Topik Otomatis (Acak) --</option>
            <?php foreach ($aiTopics as $tp): ?>
                <option value="<?= htmlspecialchars($tp) ?>"><?= htmlspecialchars($tp) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="ai_topic_custom" placeholder="Atau tulis topik khusus..." style="min-width:200px;flex:1;">
        <select name="ai_status" style="min-width:140px;">
            <option value="draft">Simpan sebagai Draft</option>
            <option value="published">Langsung Publish</option>
        </select>
        <button type="submit" class="btn btn-primary" onclick="this.textContent='Membuat artikel AI...';"><?= $aiReady ? 'Generate Artikel AI' : 'Tes Generate AI' ?></button>
    </form>
</div>

<div style="background: white; padding: 1.5rem; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Cari artikel..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; min-width: 200px; padding: 0.6rem; border: 1px solid #ddd; border-radius: 4px;">
        <select name="status" style="padding: 0.6rem; border: 1px solid #ddd; border-radius: 4px;">
            <option value="">Semua Status</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>
</div>

<div style="background: white; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); overflow: hidden;">
    <?php if (empty($articles)): ?>
        <div style="padding: 2rem; text-align: center; color: #999;">
            <p>Tidak ada artikel. <a href="./create.php">Buat artikel sekarang</a></p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td>
                            <?php if ($article['featured_image']): ?>
                                <img src="<?= htmlspecialchars($article['featured_image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 60px; height: 60px; background: #e0e0e0; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #999;">N/A</div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars(substr($article['title'], 0, 40)) ?></strong></td>
                        <td><?= htmlspecialchars($article['category']) ?></td>
                        <td><?= htmlspecialchars($article['full_name']) ?></td>
                        <td>
                            <span style="padding: 0.25rem 0.5rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; background: <?= $article['status'] === 'published' ? '#d4edda' : '#fff3cd' ?>; color: <?= $article['status'] === 'published' ? '#155724' : '#856404' ?>;">
                                <?= ucfirst($article['status']) ?>
                            </span>
                        </td>
                        <td><?= number_format($article['views']) ?></td>
                        <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="./edit.php?id=<?= $article['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus artikel ini?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int)$article['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<style>
@media (max-width: 768px) {
    div[style*="display: flex; gap: 1rem; flex-wrap"] {
        flex-direction: column !important;
    }
    
    input[type="text"],
    select,
    .btn {
        min-height: 44px !important;
        font-size: 1rem !important;
        width: 100% !important;
    }
    
    table {
        font-size: 0.85rem !important;
    }
    
    table th,
    table td {
        padding: 0.5rem !important;
    }
    
    .btn-sm {
        padding: 0.35rem 0.75rem !important;
        font-size: 0.8rem !important;
        min-height: auto !important;
    }
    
    .action-btns {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.25rem !important;
    }
}

@media (max-width: 480px) {
    .page-header {
        flex-direction: column !important;
        gap: 1rem !important;
    }
    
    .page-header h2 {
        font-size: 1.5rem !important;
        margin: 0 !important;
    }
    
    .page-header .btn {
        width: 100% !important;
    }
    
    div[style*="padding: 1.5rem"] {
        padding: 0.75rem !important;
    }
    
    table {
        font-size: 0.75rem !important;
    }
    
    table th,
    table td {
        padding: 0.35rem !important;
        white-space: nowrap !important;
    }
    
    img {
        width: 40px !important;
        height: 40px !important;
    }
    
    div[style*="width: 60px"] {
        width: 40px !important;
        height: 40px !important;
        font-size: 0.7rem !important;
    }
    
    input[type="text"],
    select {
        font-size: 16px !important;
    }
    
    .btn-sm {
        padding: 0.3rem 0.5rem !important;
        font-size: 0.7rem !important;
    }
    
    .action-btns {
        display: flex !important;
        gap: 0.25rem !important;
        flex-direction: row !important;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
