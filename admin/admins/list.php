<?php
$page_title = 'Daftar Admin';
require_once '../../config/db.php';
require_once '../includes/header.php';

$success = '';
$error = '';
$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'admin';

// Handle delete via POST + CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!$isSuperAdmin) {
        $error = 'Hanya akun dengan role admin yang dapat menghapus admin.';
    } elseif (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $delId = intval($_POST['delete_id']);
        if ($delId === intval($_SESSION['admin_id'])) {
            $error = 'Anda tidak dapat menghapus akun yang sedang digunakan.';
        } else {
            try {
                $stmt = $pdo->prepare('DELETE FROM admin_users WHERE id = ?');
                $stmt->execute([$delId]);
                $success = 'Akun admin berhasil dihapus.';
            } catch (Exception $e) {
                $error = 'Gagal menghapus admin: ' . $e->getMessage();
            }
        }
    }
}

try {
    $stmt = $pdo->query('SELECT id, username, email, full_name, role, status, created_at FROM admin_users ORDER BY id ASC');
    $admins = $stmt->fetchAll();
} catch (Exception $e) {
    $admins = [];
    $error = 'Error mengambil data: ' . $e->getMessage();
}
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Daftar Admin</h2>
    <?php if ($isSuperAdmin): ?>
        <a href="./create.php" class="btn btn-primary">+ Tambah Admin</a>
    <?php endif; ?>
</div>

<div style="background: white; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,.06); overflow: hidden;">
    <?php if (empty($admins)): ?>
        <p style="color:#666; padding:1.5rem; text-align:center;">Belum ada admin terdaftar.</p>
    <?php else: ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $a): ?>
                <tr>
                    <td><?= (int)$a['id'] ?></td>
                    <td><strong><?= htmlspecialchars($a['username']) ?></strong></td>
                    <td><?= htmlspecialchars($a['full_name']) ?></td>
                    <td><?= htmlspecialchars($a['email']) ?></td>
                    <td>
                        <span class="adm-badge <?= $a['role'] === 'admin' ? 'adm-badge-blue' : 'adm-badge-muted' ?>">
                            <?= htmlspecialchars(ucfirst($a['role'])) ?>
                        </span>
                    </td>
                    <td>
                        <span class="adm-badge <?= $a['status'] === 'active' ? 'adm-badge-green' : 'adm-badge-amber' ?>">
                            <?= htmlspecialchars(ucfirst($a['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <?php if ($isSuperAdmin || (int)$a['id'] === (int)$_SESSION['admin_id']): ?>
                                <a href="./edit.php?id=<?= (int)$a['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <?php endif; ?>
                            <?php if ($isSuperAdmin && (int)$a['id'] !== (int)$_SESSION['admin_id']): ?>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus akun admin ini?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            <?php endif; ?>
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
