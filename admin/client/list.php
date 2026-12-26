<?php
$page_title = 'Kelola Logo Klien';
require_once '../../config/db.php';
require_once '../../config/upload.php';
require_once '../includes/header.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/ClientLogo.php';

use App\Models\ClientLogo;

$success = '';
if (isset($_GET['saved'])) {
    $success = 'Logo klien berhasil ditambahkan!';
} elseif (isset($_GET['updated'])) {
    $success = 'Logo klien berhasil diperbarui!';
}
$error = '';
$clients = [];

if ($pdo) {
    ClientLogo::ensureSchema($pdo);
} else {
    $error = 'Koneksi database belum tersedia.';
}

// Handle POST actions (toggle / delete) + CSRF
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } elseif (isset($_POST['toggle_id']) && is_numeric($_POST['toggle_id'])) {
        $toggleId = intval($_POST['toggle_id']);
        try {
            $stmt = $pdo->prepare('UPDATE client_logos SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
            $stmt->execute([$toggleId]);
            $success = 'Status tampil logo klien berhasil diubah.';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } elseif (isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
        $delId = intval($_POST['delete_id']);
        try {
            $imgStmt = $pdo->prepare('SELECT logo_url FROM client_logos WHERE id = ? LIMIT 1');
            $imgStmt->execute([$delId]);
            $row = $imgStmt->fetch();

            $stmt = $pdo->prepare('DELETE FROM client_logos WHERE id = ?');
            $stmt->execute([$delId]);

            if ($row && !empty($row['logo_url']) && strpos((string)$row['logo_url'], 'uploads/clients/') !== false) {
                deleteImage(basename((string)$row['logo_url']), 'uploads/clients');
            }
            $success = 'Logo klien berhasil dihapus.';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

$search = trim((string)($_GET['search'] ?? ''));
$statusFilter = trim((string)($_GET['status'] ?? ''));

if ($pdo) {
    try {
        $query = 'SELECT * FROM client_logos WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $query .= ' AND (name LIKE ? OR sector LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if ($statusFilter === 'active') {
            $query .= ' AND is_active = 1';
        } elseif ($statusFilter === 'hidden') {
            $query .= ' AND is_active = 0';
        }

        $query .= ' ORDER BY sort_order ASC, id ASC';
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $clients = $stmt->fetchAll();
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

$activeCount = 0;
foreach ($clients as $cl) {
    if ((int)($cl['is_active'] ?? 0) === 1) {
        $activeCount++;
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
        <h2>Logo Klien &amp; Mitra</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">Kelola logo perusahaan yang tampil berjalan di marquee klien halaman beranda (tambah, ubah, atur urutan, sembunyikan, atau hapus).</p>
    </div>
    <a href="./create.php" class="btn btn-primary">+ Tambah Logo Klien</a>
</div>

<div class="adm-panel" style="padding:1.25rem;margin-bottom:1.5rem;">
    <form method="GET" style="display:flex;gap:.85rem;flex-wrap:wrap;align-items:center;">
        <input type="text" name="search" placeholder="Cari nama perusahaan atau sektor..." value="<?= htmlspecialchars($search) ?>" style="flex:1;min-width:220px;">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Tampil di Beranda</option>
            <option value="hidden" <?= $statusFilter === 'hidden' ? 'selected' : '' ?>>Disembunyikan</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search !== '' || $statusFilter !== ''): ?>
            <a href="./list.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
        <span style="margin-left:auto;font-size:.82rem;color:var(--adm-muted);font-weight:600;">
            Total: <?= count($clients) ?> &middot; Aktif: <?= $activeCount ?>
        </span>
    </form>
</div>

<div class="adm-panel" style="overflow:hidden;">
    <?php if (empty($clients)): ?>
        <div style="padding:2.5rem 1.5rem;text-align:center;color:var(--adm-muted);">
            <p style="margin-bottom:1rem;">Belum ada logo klien yang tersimpan.</p>
            <a href="./create.php" class="btn btn-primary">+ Tambah Logo Pertama</a>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width:130px;">Logo</th>
                        <th>Nama Perusahaan</th>
                        <th>Sektor</th>
                        <th style="width:85px;">Urutan</th>
                        <th style="width:120px;">Status</th>
                        <th style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $c):
                        $logoSrc = ClientLogo::resolvePreviewUrl((string)$c['logo_url'], $siteRootUrl);
                        $isActive = (int)($c['is_active'] ?? 1) === 1;
                    ?>
                    <tr>
                        <td>
                            <div style="width:108px;height:52px;padding:6px 10px;border-radius:10px;background:#fff;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;">
                                <img src="<?= htmlspecialchars($logoSrc) ?>" alt="<?= htmlspecialchars($c['name']) ?>" style="max-width:100%;max-height:100%;object-fit:contain;display:block;">
                            </div>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($c['name']) ?></strong>
                            <?php if (!empty($c['website_url'])): ?>
                                <div style="font-size:.78rem;color:var(--adm-muted);margin-top:2px;">
                                    <a href="<?= htmlspecialchars($c['website_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--adm-blue);text-decoration:none;"><?= htmlspecialchars($c['website_url']) ?></a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($c['sector'] !== '' ? $c['sector'] : '-') ?></td>
                        <td><span style="font-weight:700;color:var(--adm-muted);">#<?= (int)$c['sort_order'] ?></span></td>
                        <td>
                            <?php if ($isActive): ?>
                                <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;font-size:.76rem;font-weight:700;background:#dcfce7;color:#15803d;">Tampil</span>
                            <?php else: ?>
                                <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;font-size:.76rem;font-weight:700;background:#f1f5f9;color:#64748b;">Disembunyikan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-btns" style="display:flex;gap:.4rem;flex-wrap:wrap;">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="toggle_id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" class="btn btn-secondary btn-sm" title="<?= $isActive ? 'Sembunyikan dari beranda' : 'Tampilkan di beranda' ?>">
                                        <?= $isActive ? 'Sembunyikan' : 'Tampilkan' ?>
                                    </button>
                                </form>
                                <a href="./edit.php?id=<?= (int)$c['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus logo <?= htmlspecialchars(addslashes($c['name'])) ?>?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int)$c['id'] ?>">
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
