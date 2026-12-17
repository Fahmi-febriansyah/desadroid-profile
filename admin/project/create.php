<?php
$page_title = 'Tambah Proyek';
require_once '../../config/db.php';
requireAdminAuth();
require_once '../../config/upload.php';
require_once '../../app/Core/Model.php';
require_once '../../app/Models/Project.php';

use App\Models\Project;

$error = '';
$success = '';

if ($pdo) {
    Project::ensureSchema($pdo);
} else {
    $error = 'Koneksi database belum tersedia.';
}

$formData = [
    'title'       => '',
    'slug'        => '',
    'category'    => 'Web Development',
    'client_name' => '',
    'progress'    => 100,
    'order_num'   => 1,
    'description' => '',
    'details'     => '',
    'features'    => '',
    'tech_stack'  => '',
    'show_link'   => 1,
    'link'        => '',
    'code_link'   => '',
    'is_public'   => 1,
];

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $imageUrl = '';
        if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = uploadImage($_FILES['image'], 'uploads/projects');
            if ($upload['success']) {
                $imageUrl = $upload['url'];
            } else {
                $error = $upload['message'];
            }
        }

        if ($error === '') {
            try {
                $slug = Project::generateUniqueSlug($pdo, $formData['slug'] !== '' ? $formData['slug'] : $formData['title']);
                $stmt = $pdo->prepare('
                    INSERT INTO projects
                    (title, slug, category, client_name, description, details, features, tech_stack, image_url, link, code_link, show_link, is_public, order_num, progress)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $stmt->execute([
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
                ]);
                header('Location: ./list.php?saved=1');
                exit;
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

require_once '../includes/header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Tambah Proyek Baru</h2>
    <a href="./list.php" class="btn btn-secondary">← Kembali</a>
</div>

<?php
$submitLabel = 'Simpan Proyek';
$existingImageUrl = '';
require __DIR__ . '/_form.php';
require_once '../includes/footer.php';
?>
