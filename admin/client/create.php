<?php
$page_title = 'Tambah Logo Klien';
require_once '../../config/db.php';
requireAdminAuth();
require_once '../../config/upload.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/ClientLogo.php';

use App\Models\ClientLogo;

$error = '';
$nextOrder = 1;

if ($pdo) {
    ClientLogo::ensureSchema($pdo);
    try {
        $maxOrder = (int)$pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM client_logos')->fetchColumn();
        $nextOrder = $maxOrder + 1;
    } catch (Exception $e) {
        $nextOrder = 1;
    }
} else {
    $error = 'Koneksi database belum tersedia.';
}

$name = '';
$sector = '';
$websiteUrl = '';
$sortOrder = $nextOrder;
$isActive = 1;

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $sector = trim((string)($_POST['sector'] ?? ''));
        $websiteUrl = trim((string)($_POST['website_url'] ?? ''));
        $sortOrder = max(0, intval($_POST['sort_order'] ?? $nextOrder));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '') {
            $error = 'Nama perusahaan wajib diisi.';
        } elseif ($websiteUrl !== '' && !preg_match('#^https?://#i', $websiteUrl)) {
            $error = 'URL website harus diawali http:// atau https://';
        } elseif (!isset($_FILES['logo']) || ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $error = 'Silakan pilih file gambar logo perusahaan.';
        } else {
            $upload = uploadImage($_FILES['logo'], 'uploads/clients');
            if (!$upload['success']) {
                $error = $upload['message'];
            } else {
                $logoPath = 'uploads/clients/' . $upload['filename'];
                try {
                    $stmt = $pdo->prepare('
                        INSERT INTO client_logos (name, sector, logo_url, website_url, sort_order, is_active)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ');
                    $stmt->execute([$name, $sector, $logoPath, $websiteUrl, $sortOrder, $isActive]);
                    header('Location: ./list.php?saved=1');
                    exit;
                } catch (Exception $e) {
                    deleteImage($upload['filename'], 'uploads/clients');
                    $error = 'Gagal menyimpan data: ' . $e->getMessage();
                }
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Tambah Logo Klien</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">Logo yang diunggah akan langsung tampil di marquee Klien &amp; Mitra halaman beranda.</p>
    </div>
    <a href="./list.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="adm-panel" style="padding:1.75rem;max-width:780px;">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.15rem;margin-bottom:1.15rem;">
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Nama Perusahaan *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Contoh: PT. Warna Logistic" required maxlength="150" style="width:100%;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Sektor / Industri</label>
                <input type="text" name="sector" value="<?= htmlspecialchars($sector) ?>" placeholder="Contoh: Logistik &amp; Armada" maxlength="120" style="width:100%;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 180px;gap:1.15rem;margin-bottom:1.15rem;">
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Website Perusahaan (Opsional)</label>
                <input type="url" name="website_url" value="<?= htmlspecialchars($websiteUrl) ?>" placeholder="https://perusahaan.com" maxlength="255" style="width:100%;">
                <small style="display:block;margin-top:4px;color:var(--adm-muted);">Jika diisi, logo di marquee bisa diklik menuju website klien.</small>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:block;font-weight:600;margin-bottom:.4rem;">Urutan Tampil</label>
                <input type="number" name="sort_order" value="<?= (int)$sortOrder ?>" min="0" max="999" style="width:100%;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom:1.25rem;">
            <label style="display:block;font-weight:600;margin-bottom:.4rem;">File Logo Perusahaan *</label>
            <input type="file" name="logo" id="logoFileInput" accept="image/png,image/jpeg,image/webp,image/gif" required style="width:100%;">
            <small style="display:block;margin-top:5px;color:var(--adm-muted);">Format: PNG (latar transparan disarankan), JPG, WEBP, atau GIF. Maksimal 5 MB.</small>

            <div id="logoPreviewWrap" style="margin-top:1rem;padding:1.25rem;border-radius:16px;background:linear-gradient(180deg,#fcfaf5,#f3efe4);border:1px dashed #cbd5e1;display:none;align-items:center;gap:1.25rem;flex-wrap:wrap;">
                <div style="width:224px;height:108px;padding:16px 24px;border-radius:18px;background:#fff;border:1px solid rgba(15,27,51,.1);box-shadow:0 12px 24px -16px rgba(15,27,51,.25);display:flex;align-items:center;justify-content:center;">
                    <img id="logoPreviewImg" src="" alt="Preview logo" style="max-width:100%;max-height:100%;object-fit:contain;display:block;">
                </div>
                <span style="font-size:.82rem;color:var(--adm-muted);">Pratinjau tampilan di kartu marquee beranda</span>
            </div>
        </div>

        <div class="form-group" style="margin-bottom:1.5rem;">
            <label style="display:inline-flex;align-items:center;gap:.55rem;font-weight:600;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?> style="width:auto;">
                <span>Aktif — tampilkan di marquee Klien beranda</span>
            </label>
        </div>

        <div style="display:flex;gap:.75rem;">
            <button type="submit" class="btn btn-primary">Simpan Logo Klien</button>
            <a href="./list.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.getElementById('logoFileInput')?.addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    const wrap = document.getElementById('logoPreviewWrap');
    const img = document.getElementById('logoPreviewImg');
    if (!file || !wrap || !img) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
        img.src = ev.target.result;
        wrap.style.display = 'flex';
    };
    reader.readAsDataURL(file);
});
</script>

<?php require_once '../includes/footer.php'; ?>
