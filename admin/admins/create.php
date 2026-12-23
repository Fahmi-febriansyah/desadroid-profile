<?php
$page_title = 'Tambah Admin';
require_once '../../config/db.php';
require_once '../../config/whatsapp.php';
require_once '../includes/header.php';

if ($pdo) {
    ensureAdminPhoneColumn($pdo);
}

$errors = [];
$success = '';
$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'admin';

if (!$isSuperAdmin) {
    echo '<div class="alert alert-error">Akses ditolak: hanya akun role admin yang dapat menambah admin baru.</div>';
    echo '<a href="./list.php" class="btn btn-secondary">Kembali ke Daftar</a>';
    require_once '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!adminVerifyCsrf()) {
        $errors[] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rawPhone = trim($_POST['phone'] ?? '');
        $phone = $rawPhone !== '' ? formatWhatsAppTarget($rawPhone) : '';
        $password = $_POST['password'] ?? '';
        $role = in_array($_POST['role'] ?? '', ['admin', 'editor'], true) ? $_POST['role'] : 'editor';
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';

        if ($username === '' || $password === '' || $full_name === '') {
            $errors[] = 'Username, Nama Lengkap, dan Password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        } elseif ($rawPhone !== '' && $phone === '') {
            $errors[] = 'Format nomor WhatsApp tidak valid.';
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare('SELECT COUNT(*) as c FROM admin_users WHERE username = ? OR (email != "" AND email = ?)');
                $stmt->execute([$username, $email]);
                if (($stmt->fetch()['c'] ?? 0) > 0) {
                    $errors[] = 'Username atau email sudah digunakan.';
                }
            } catch (Exception $e) {
                $errors[] = 'Error DB: ' . $e->getMessage();
            }
        }

        if (empty($errors)) {
            try {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO admin_users (username, email, phone, password, full_name, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
                $insert->execute([$username, $email, $phone !== '' ? $phone : null, $hashedPassword, $full_name, $role, $status]);
                header('Location: ./list.php');
                exit;
            } catch (Exception $e) {
                $errors[] = 'Gagal menyimpan: ' . $e->getMessage();
            }
        }
    }
}
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Tambah Admin</h2>
    <a href="./list.php" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<div class="form-card" style="max-width:720px;">
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div class="form-group">
            <label for="username">Username *</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="full_name">Nama Lengkap *</label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="phone">No. WhatsApp (Opsional, untuk Reset Password via WA)</label>
            <input type="text" id="phone" name="phone" placeholder="0896... / 628..." value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password (minimal 6 karakter) *</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="editor" <?= (($_POST['role'] ?? '') === 'editor') ? 'selected' : '' ?>>Editor</option>
                    <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" <?= (($_POST['status'] ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= (($_POST['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn-primary">Buat Admin</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
