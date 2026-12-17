<?php
$page_title = 'Kelola Proyek';
require_once '../../config/db.php';
require_once '../../config/upload.php';
require_once '../includes/header.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/Project.php';

use App\Models\Project;

$success = isset($_GET['saved']) ? 'Proyek berhasil ditambahkan!' : '';
$error = '';
$projects = [];

if ($pdo) {
    Project::ensureSchema($pdo);
} else {
    $error = 'Koneksi database belum tersedia.';
}

// Handle delete via POST + CSRF
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $delId = intval($_POST['delete_id']);
        try {
            $imgStmt = $pdo->prepare('SELECT image_url FROM projects WHERE id = ? LIMIT 1');
            $imgStmt->execute([$delId]);
            $row = $imgStmt->fetch();

            $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
            $stmt->execute([$delId]);

            if ($row && !empty($row['image_url'])) {
                deleteImage((string)$row['image_url']);
            }
            $success = 'Proyek berhasil dihapus!';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

$search = trim((string)($_GET['search'] ?? ''));
$mode   = trim((string)($_GET['mode'] ?? ''));

if ($pdo) {
    try {
        $query = 'SELECT * FROM projects WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $query .= ' AND (title LIKE ? OR category LIKE ? OR client_name LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($mode === 'direct') {
            $query .= ' AND show_link = 1 AND link IS NOT NULL AND link != ""';
        } elseif ($mode === 'private_link') {
            $query .= ' AND (show_link = 0 OR link IS NULL OR link = "")';
        } elseif ($mode === 'hidden') {
            $query .= ' AND is_public = 0';
        }

        $query .= ' ORDER BY order_num ASC, created_at DESC';
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <div>
        <h2>Portofolio Proyek</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">Kelola proyek publik beserta halaman detail studi kasus, dengan opsi menampilkan atau menyembunyikan direct link.</p>
    </div>
    <a href="./create.php" class="btn btn-primary">+ Tambah Proyek</a>
</div>

<div class="adm-panel" style="padding:1.25rem;margin-bottom:1.5rem;">
    <form method="GET" style="display:flex;gap:.85rem;flex-wrap:wrap;align-items:center;">
        <input type="text" name="search" placeholder="Cari judul, kategori, atau klien..." value="<?= htmlspecialchars($search) ?>" style="flex:1;min-width:220px;">
        <select name="mode">
            <option value="">Semua Mode</option>
            <option value="direct" <?= $mode === 'direct' ? 'selected' : '' ?>>Dengan Direct Link</option>
            <option value="private_link" <?= $mode === 'private_link' ? 'selected' : '' ?>>Tanpa Direct Link (Privat)</option>
            <option value="hidden" <?= $mode === 'hidden' ? 'selected' : '' ?>>Tersembunyi (Draft)</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search !== '' || $mode !== ''): ?>
            <a href="./list.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="adm-panel" style="overflow:hidden;">
    <?php if (empty($projects)): ?>
        <div class="adm-empty">
            <p>Belum ada proyek. <a href="./create.php">Tambah proyek sekarang</a></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width:82px;">Cover</th>
                        <th>Proyek</th>
                        <th>Kategori</th>
                        <th>Progres</th>
                        <th>Direct Link</th>
                        <th>Visibilitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p):
                        $prog = max(0, min(100, intval($p['progress'] ?? 0)));
                        $canDirect = Project::canShowDirectLink($p);
                        $isPub = !isset($p['is_public']) || intval($p['is_public']) === 1;
                        $imgRaw = (string)($p['image_url'] ?? '');
                        $imgSrc = '';
                        if ($imgRaw !== '') {
                            if (preg_match('#^https?://#i', $imgRaw)) {
                                $imgSrc = $imgRaw;
                            } else {
                                $clean = '/' . ltrim(rawurldecode($imgRaw), '/');
                                if ($siteRootUrl !== '' && stripos($clean, rawurldecode($siteRootUrl) . '/') !== 0) {
                                    $imgSrc = $siteRootUrl . $clean;
                                } else {
                                    $imgSrc = $clean;
                                }
                            }
                        }
                        $publicDetailUrl = $siteRootUrl . '/proyek/' . rawurlencode((string)$p['slug']);
                    ?>
                        <tr>
                            <td>
                                <?php if ($imgSrc !== ''): ?>
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="" style="width:68px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--adm-line);" onerror="this.style.display='none'">
                                <?php else: ?>
                                    <span style="display:inline-flex;width:68px;height:48px;align-items:center;justify-content:center;border-radius:8px;background:var(--adm-cream);color:var(--adm-muted);font-size:.75rem;">No img</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($p['title']) ?></strong>
                                <div style="font-size:.78rem;color:var(--adm-muted);margin-top:.15rem;">
                                    /proyek/<?= htmlspecialchars($p['slug']) ?>
                                    <?php if (!empty($p['client_name'])): ?>
                                        · Klien: <?= htmlspecialchars($p['client_name']) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($p['category'] ?: '-') ?></td>
                            <td><strong><?= $prog ?>%</strong></td>
                            <td>
                                <?php if ($canDirect): ?>
                                    <span class="adm-badge adm-badge-green">Direct Aktif</span>
                                <?php else: ?>
                                    <span class="adm-badge adm-badge-amber">Tanpa Link (Privat)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isPub): ?>
                                    <span class="adm-badge adm-badge-blue">Publik</span>
                                <?php else: ?>
                                    <span class="adm-badge adm-badge-muted">Tersembunyi</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <?php if ($isPub && !empty($p['slug'])): ?>
                                        <a href="<?= htmlspecialchars($publicDetailUrl) ?>" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Lihat</a>
                                    <?php endif; ?>
                                    <a href="./edit.php?id=<?= (int)$p['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <input type="hidden" name="delete_id" value="<?= (int)$p['id'] ?>">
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

<?php require_once '../includes/footer.php'; ?>
