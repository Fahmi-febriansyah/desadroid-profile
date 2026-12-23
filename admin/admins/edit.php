<?php
$page_title = 'Edit Admin';
require_once '../../config/db.php';
require_once '../../config/whatsapp.php';
require_once '../includes/header.php';

if ($pdo) {
    ensureAdminPhoneColumn($pdo);
}

$id = intval($_GET['id'] ?? 0);
$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'admin';
$isSelf = $id === intval($_SESSION['admin_id']);

if ($id <= 0 || (!$isSuperAdmin && !$isSelf)) {
    echo '<div class="alert alert-error">Anda tidak memiliki izin mengedit akun admin ini.</div>';
    echo '<a href="./list.php" class="btn btn-secondary">Kembali ke Daftar</a>';
    require_once '../includes/footer.php';
    exit;
}

$errors = [];
$success = '';

try {
    $stmt = $pdo->prepare('SELECT id, username, email, phone, full_name, role, status FROM admin_users WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $admin = $stmt->fetch();
    if (!$admin) {
        header('Location: ./list.php');
        exit;
    }
} catch (Exception $e) {
    $errors[] = 'Error DB: ' . $e->getMessage();
    $admin = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $admin) {
    if (!adminVerifyCsrf()) {
        $errors[] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? $admin['username']);
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rawPhone = trim($_POST['phone'] ?? '');
        $phone = $rawPhone !== '' ? formatWhatsAppTarget($rawPhone) : '';
        $newPassword = $_POST['password'] ?? '';
        $role = $isSuperAdmin && in_array($_POST['role'] ?? '', ['admin', 'editor'], true)
            ? $_POST['role']
            : $admin['role'];
        $status = $isSuperAdmin && !$isSelf && in_array($_POST['status'] ?? '', ['active', 'inactive'], true)
            ? $_POST['status']
            : $admin['status'];

        if ($username === '' || $full_name === '') {
            $errors[] = 'Username dan Nama Lengkap wajib diisi.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        } elseif ($rawPhone !== '' && $phone === '') {
            $errors[] = 'Format nomor WhatsApp tidak valid.';
        } elseif ($newPassword !== '' && strlen($newPassword) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        }

        if (empty($errors)) {
            try {
                $chk = $pdo->prepare('SELECT COUNT(*) as c FROM admin_users WHERE id != ? AND (username = ? OR (email != "" AND email = ?))');
                $chk->execute([$id, $username, $email]);
                if (($chk->fetch()['c'] ?? 0) > 0) {
                    $errors[] = 'Username atau email sudah dipakai akun lain.';
                }
            } catch (Exception $e) {
                $errors[] = 'Error DB: ' . $e->getMessage();
            }
        }

        if (empty($errors)) {
            try {
                $phoneVal = $phone !== '' ? $phone : null;
                if ($newPassword !== '') {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare('UPDATE admin_users SET username = ?, email = ?, phone = ?, full_name = ?, role = ?, status = ?, password = ? WHERE id = ?');
                    $upd->execute([$username, $email, $phoneVal, $full_name, $role, $status, $hash, $id]);
                } else {
                    $upd = $pdo->prepare('UPDATE admin_users SET username = ?, email = ?, phone = ?, full_name = ?, role = ?, status = ? WHERE id = ?');
                    $upd->execute([$username, $email, $phoneVal, $full_name, $role, $status, $id]);
                }

                if ($isSelf) {
                    $_SESSION['admin_username'] = $username;
                    $_SESSION['admin_name'] = $full_name;
                    $_SESSION['admin_email'] = $email;
                    $_SESSION['admin_role'] = $role;
                }

                $success = 'Akun admin berhasil diperbarui.';
                $stmt = $pdo->prepare('SELECT id, username, email, phone, full_name, role, status FROM admin_users WHERE id = ? LIMIT 1');
                $stmt->execute([$id]);
                $admin = $stmt->fetch();
            } catch (Exception $e) {
                $errors[] = 'Gagal memperbarui: ' . $e->getMessage();
            }
        }
    }
}
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Edit Admin</h2>
    <a href="./list.php" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<?php if ($admin): ?>
<div class="form-card" style="max-width:720px;">
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div class="form-group">
            <label for="username">Username *</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>
        </div>
        <div class="form-group">
            <label for="full_name">Nama Lengkap *</label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>">
        </div>
        <div class="form-group">
            <label for="phone">No. WhatsApp <small style="font-weight:500;color:#64748b;">(opsional, untuk Reset Password via WA)</small></label>
            <input type="text" id="phone" name="phone" placeholder="0896... / 628..." value="<?= htmlspecialchars($admin['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password Baru <small style="font-weight:500;color:#64748b;">(kosongkan jika tidak ingin mengubah)</small></label>
            <input type="password" id="password" name="password" minlength="6" autocomplete="new-password">
        </div>
        <?php if ($isSuperAdmin): ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="editor" <?= $admin['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                    <option value="admin" <?= $admin['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" <?= $isSelf ? 'disabled' : '' ?>>
                    <option value="active" <?= $admin['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $admin['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <?php endif; ?>
        <div style="margin-top:1rem;display:flex;gap:.75rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="./list.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
