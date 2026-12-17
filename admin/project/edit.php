<?php
$page_title = 'Edit Proyek';
require_once '../../config/db.php';
requireAdminAuth();
require_once '../../config/upload.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/Project.php';

use App\Models\Project;

$error = '';
$success = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0 || !$pdo) {
    header('Location: ./list.php');
    exit;
}

Project::ensureSchema($pdo);

try {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    if (!$project) {
        header('Location: ./list.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: ./list.php');
    exit;
}

$formData = $project;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'title'       => trim((string)($_POST['title'] ?? '')),
        'slug'        => trim((string)($_POST['slug'] ?? '')),
        'category'    => trim((string)($_POST['category'] ?? 'Web Development')),
        'client_name' => trim((string)($_POST['client_name'] ?? '')),
        'progress'    => max(0, min(100, intval($_POST['progress'] ?? 0))),
        'order_num'   => max(0, intval($_POST['order_num'] ?? 1)),
        'description' => trim((string)($_POST['description'] ?? '')),
        'details'     => Project::sanitizeDetailsHtml($_POST['details'] ?? ''),
        'features'    => trim((string)($_POST['features'] ?? '')),
        'tech_stack'  => trim((string)($_POST['tech_stack'] ?? '')),
        'show_link'   => (intval($_POST['show_link'] ?? 1) === 1) ? 1 : 0,
        'link'        => trim((string)($_POST['link'] ?? '')),
        'code_link'   => trim((string)($_POST['code_link'] ?? '')),
        'is_public'   => isset($_POST['is_public']) ? 1 : 0,
    ];

    if (!adminVerifyCsrf()) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } elseif ($formData['title'] === '' || $formData['description'] === '') {
        $error = 'Judul proyek dan ringkasan singkat wajib diisi.';
    } elseif ($formData['link'] !== '' && !Project::isValidHttpUrl($formData['link'])) {
        $error = 'URL Website harus diawali dengan http:// atau https://';
    } elseif ($formData['code_link'] !== '' && !Project::isValidHttpUrl($formData['code_link'])) {
        $error = 'URL Repository harus diawali dengan http:// atau https://';
    } else {
        $imageUrl = (string)($project['image_url'] ?? '');
        if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = uploadImage($_FILES['image'], 'uploads/projects');
            if ($upload['success']) {
                if ($imageUrl !== '') {
                    deleteImage($imageUrl);
                }
                $imageUrl = $upload['url'];
            } else {
                $error = $upload['message'];
            }
        }

        if ($error === '') {
            try {
                $slug = Project::generateUniqueSlug($pdo, $formData['slug'] !== '' ? $formData['slug'] : $formData['title'], $id);
                $upd = $pdo->prepare('
                    UPDATE projects
                    SET title = ?, slug = ?, category = ?, client_name = ?, description = ?, details = ?, features = ?, tech_stack = ?,
                        image_url = ?, link = ?, code_link = ?, show_link = ?, is_public = ?, order_num = ?, progress = ?
                    WHERE id = ?
                ');
                $upd->execute([
                    $formData['title'],
                    $slug,
                    $formData['category'],
                    $formData['client_name'] !== '' ? $formData['client_name'] : null,
                    $formData['description'],
                    $formData['details'] !== '' ? $formData['details'] : null,
                    $formData['features'] !== '' ? $formData['features'] : null,
                    $formData['tech_stack'] !== '' ? $formData['tech_stack'] : null,
                    $imageUrl !== '' ? $imageUrl : null,
                    $formData['link'] !== '' ? $formData['link'] : null,
                    $formData['code_link'] !== '' ? $formData['code_link'] : null,
                    $formData['show_link'],
                    $formData['is_public'],
                    $formData['order_num'],
                    $formData['progress'],
                    $id,
                ]);
                $formData['slug'] = $slug;
                $project['slug'] = $slug;
                $project['image_url'] = $imageUrl;
                $success = 'Proyek berhasil diperbarui!';
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

require_once '../includes/header.php';

$existingImageUrl = '';
$rawImg = (string)($project['image_url'] ?? '');
if ($rawImg !== '') {
    if (preg_match('#^https?://#i', $rawImg)) {
        $existingImageUrl = $rawImg;
    } else {
        $clean = '/' . ltrim(rawurldecode($rawImg), '/');
        if ($siteRootUrl !== '' && stripos($clean, rawurldecode($siteRootUrl) . '/') !== 0) {
            $existingImageUrl = $siteRootUrl . $clean;
        } else {
            $existingImageUrl = $clean;
        }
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
        <h2>Edit Proyek</h2>
        <?php if (!empty($project['slug'])): ?>
            <p style="color:var(--adm-muted);font-size:.86rem;margin-top:.2rem;">
                Halaman detail: <a href="<?= htmlspecialchars($siteRootUrl . '/proyek/' . rawurlencode($project['slug'])) ?>" target="_blank" rel="noopener">/proyek/<?= htmlspecialchars($project['slug']) ?> ↗</a>
            </p>
        <?php endif; ?>
    </div>
    <a href="./list.php" class="btn btn-secondary">← Kembali</a>
</div>

<?php
$submitLabel = 'Simpan Perubahan';
require __DIR__ . '/_form.php';
require_once '../includes/footer.php';
?>
