<?php
$page_title = 'Edit Logo Klien';
require_once '../../config/db.php';
requireAdminAuth();
require_once '../../config/upload.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/ClientLogo.php';

use App\Models\ClientLogo;

$error = '';
$client = null;
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ./list.php');
    exit;
}

if ($pdo) {
    ClientLogo::ensureSchema($pdo);
    try {
        $stmt = $pdo->prepare('SELECT * FROM client_logos WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $client = $stmt->fetch();
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
} else {
    $error = 'Koneksi database belum tersedia.';
}

if (!$client && $error === '') {
    header('Location: ./list.php');
    exit;
}

if ($pdo && $client && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $sector = trim((string)($_POST['sector'] ?? ''));
        $websiteUrl = trim((string)($_POST['website_url'] ?? ''));
        $sortOrder = max(0, intval($_POST['sort_order'] ?? 0));
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $logoUrl = (string)($client['logo_url'] ?? '');
        $oldLogoUrl = $logoUrl;
        $uploadedNew = false;

        if ($name === '') {
            $error = 'Nama perusahaan wajib diisi.';
        } elseif ($websiteUrl !== '' && !preg_match('#^https?://#i', $websiteUrl)) {
            $error = 'URL website harus diawali http:// atau https://';
        } else {
            if (isset($_FILES['logo']) && ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $upload = uploadImage($_FILES['logo'], 'uploads/clients');
                if ($upload['success']) {
                    $logoUrl = 'uploads/clients/' . $upload['filename'];
                    $uploadedNew = true;
                } else {
                    $error = $upload['message'];
                }
            }

            if ($error === '') {
                try {
                    $stmt = $pdo->prepare('
                        UPDATE client_logos
                        SET name = ?, sector = ?, logo_url = ?, website_url = ?, sort_order = ?, is_active = ?
                        WHERE id = ?
                    ');
                    $stmt->execute([$name, $sector, $logoUrl, $websiteUrl, $sortOrder, $isActive, $id]);

                    if ($uploadedNew && $oldLogoUrl !== '' && $oldLogoUrl !== $logoUrl && strpos($oldLogoUrl, 'uploads/clients/') !== false) {
                        deleteImage(basename($oldLogoUrl), 'uploads/clients');
                    }

                    header('Location: ./list.php?updated=1');
                    exit;
                } catch (Exception $e) {
                    if ($uploadedNew) {
                        deleteImage(basename($logoUrl), 'uploads/clients');
                    }
                    $error = 'Gagal memperbarui data: ' . $e->getMessage();
                }
            }
        }

        // Keep user-submitted values on validation error
        $client['name'] = $name;
        $client['sector'] = $sector;
        $client['website_url'] = $websiteUrl;
        $client['sort_order'] = $sortOrder;
        $client['is_active'] = $isActive;
    }
}

require_once '../includes/header.php';
$currentPreview = $client ? ClientLogo::resolvePreviewUrl((string)$client['logo_url'], $siteRootUrl) : '';
?>

<div class="page-header">
    <div>
        <h2>Edit Logo Klien</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">Perbarui nama, sektor, urutan, status tampil, atau ganti file logo perusahaan.</p>
    </div>
    <a href="./list.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($client): ?>
<div class="adm-panel" style="padding:1.75rem;max-width:780px;">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.15rem;margin-bottom:1.15rem;">
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Nama Perusahaan *</label>
                <input type="text" name="name" value="<?= htmlspecialchars((string)$client['name']) ?>" required maxlength="150" style="width:100%;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Sektor / Industri</label>
                <input type="text" name="sector" value="<?= htmlspecialchars((string)($client['sector'] ?? '')) ?>" placeholder="Contoh: Logistik &amp; Armada" maxlength="120" style="width:100%;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 180px;gap:1.15rem;margin-bottom:1.15rem;">
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Website Perusahaan (Opsional)</label>
                <input type="url" name="website_url" value="<?= htmlspecialchars((string)($client['website_url'] ?? '')) ?>" placeholder="https://perusahaan.com" maxlength="255" style="width:100%;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Urutan Tampil</label>
                <input type="number" name="sort_order" value="<?= (int)($client['sort_order'] ?? 0) ?>" min="0" max="999" style="width:100%;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom:1.25rem;">
            <label style="display:block;font-weight:600;margin-bottom:.4rem;">Ganti Logo Perusahaan (Opsional)</label>
            <input type="file" name="logo" id="logoFileInput" accept="image/png,image/jpeg,image/webp,image/gif" style="width:100%;">
            <small style="display:block;margin-top:5px;color:var(--adm-muted);">Biarkan kosong jika tidak ingin mengganti logo saat ini. Format: PNG, JPG, WEBP, GIF (maks. 5 MB).</small>

            <div style="margin-top:1rem;padding:1.25rem;border-radius:16px;background:linear-gradient(180deg,#fcfaf5,#f3efe4);border:1px dashed #cbd5e1;display:flex;align-items:center;gap:1.25rem;flex-wrap:wrap;">
                <div style="width:224px;height:108px;padding:16px 24px;border-radius:18px;background:#fff;border:1px solid rgba(15,27,51,.1);box-shadow:0 12px 24px -16px rgba(15,27,51,.25);display:flex;align-items:center;justify-content:center;">
                    <img id="logoPreviewImg" src="<?= htmlspecialchars($currentPreview) ?>" alt="<?= htmlspecialchars((string)$client['name']) ?>" style="max-width:100%;max-height:100%;object-fit:contain;display:block;">
                </div>
                <span style="font-size:.82rem;color:var(--adm-muted);">Pratinjau logo di kartu marquee beranda</span>
            </div>
        </div>

        <div class="form-group" style="margin-bottom:1.5rem;">
            <label style="display:inline-flex;align-items:center;gap:.55rem;font-weight:600;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" <?= ((int)($client['is_active'] ?? 1) === 1) ? 'checked' : '' ?> style="width:auto;">
                <span>Aktif — tampilkan di marquee Klien beranda</span>
            </label>
        </div>

        <div style="display:flex;gap:.75rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="./list.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.getElementById('logoFileInput')?.addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    const img = document.getElementById('logoPreviewImg');
    if (!file || !img) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
});
</script>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
