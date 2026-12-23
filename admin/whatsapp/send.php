<?php
/**
 * Desadroid Admin — Endpoint Kirim WhatsApp (GoWA)
 * Mendukung Teks (/send/message), Gambar (/send/image), dan File PDF/Dokumen (/send/file)
 */
header('Content-Type: application/json; charset=utf-8');
ob_start();

require_once '../../config/db.php';
sendAdminSecurityHeaders();
requireAdminAuth(true);
require_once '../../config/whatsapp.php';

$respond = static function (int $statusCode, array $payload): void {
    if (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respond(405, ['success' => false, 'error' => 'Metode tidak diizinkan.']);
}

if (!adminVerifyCsrf()) {
    $respond(403, ['success' => false, 'error' => 'Token keamanan tidak valid. Silakan muat ulang halaman.']);
}

$contentType = (string)($_SERVER['CONTENT_TYPE'] ?? '');
$data = $_POST;
if (stripos($contentType, 'application/json') !== false) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode((string)$raw, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

$targetRaw     = trim((string)($data['phone'] ?? ''));
$recipientName = trim((string)($data['recipient_name'] ?? ''));
$msgType       = strtolower(trim((string)($data['message_type'] ?? 'text')));
$message       = trim((string)($data['message'] ?? ''));
$imageUrl      = trim((string)($data['image_url'] ?? ''));
$contactId     = isset($data['contact_id']) ? intval($data['contact_id']) : 0;

if (!in_array($msgType, ['text', 'image', 'file'], true)) {
    $msgType = 'text';
}

$targets = parseWhatsAppTargets($targetRaw);
if (empty($targets)) {
    $respond(400, ['success' => false, 'error' => 'Format nomor WhatsApp atau Group JID (@g.us) tidak valid.']);
}
$targetSummary = implode(', ', $targets);

$meta = [
    'recipient_name' => $recipientName !== '' ? $recipientName : null,
    'sent_by'        => intval($_SESSION['admin_id'] ?? 0) ?: null,
];

$tempCleanup = [];
try {
    if ($msgType === 'text') {
        if ($message === '') {
            $respond(400, ['success' => false, 'error' => 'Isi pesan teks wajib diisi.']);
        }
        $res = gowaSendText($targetRaw, $message, $pdo, $meta);
    } elseif ($msgType === 'image') {
        $hasFile = !empty($_FILES['media_file']) && ($_FILES['media_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $f = $_FILES['media_file'];
            if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
                $respond(400, ['success' => false, 'error' => 'Upload gambar tidak valid.']);
            }
            if (($f['size'] ?? 0) <= 0 || $f['size'] > 8 * 1024 * 1024) {
                $respond(400, ['success' => false, 'error' => 'Ukuran gambar maksimal 8MB.']);
            }
            $imgInfo = @getimagesize($f['tmp_name']);
            $allowedImg = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $mime = is_array($imgInfo) ? ($imgInfo['mime'] ?? '') : '';
            if (!isset($allowedImg[$mime])) {
                $respond(400, ['success' => false, 'error' => 'File harus berupa gambar valid (JPG, PNG, WEBP, GIF).']);
            }
            $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'dsd_img_' . bin2hex(random_bytes(5)) . '.' . $allowedImg[$mime];
            if (!@move_uploaded_file($f['tmp_name'], $tmpPath)) {
                $respond(500, ['success' => false, 'error' => 'Gagal memproses file gambar sementara.']);
            }
            $tempCleanup[] = $tmpPath;
            $res = gowaSendImage($targetRaw, $tmpPath, $message, $pdo, $meta);
        } elseif ($imageUrl !== '') {
            if (!preg_match('#^https?://#i', $imageUrl)) {
                $respond(400, ['success' => false, 'error' => 'URL gambar harus diawali http:// atau https://']);
            }
            $res = gowaSendImage($targetRaw, $imageUrl, $message, $pdo, $meta);
        } else {
            $respond(400, ['success' => false, 'error' => 'Upload gambar atau isi URL gambar terlebih dahulu.']);
        }
    } else {
        // file / dokumen PDF
        if (empty($_FILES['media_file']) || ($_FILES['media_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($_FILES['media_file']['tmp_name'])) {
            $respond(400, ['success' => false, 'error' => 'Pilih file PDF / dokumen terlebih dahulu.']);
        }
        $f = $_FILES['media_file'];
        if (($f['size'] ?? 0) <= 0 || $f['size'] > 12 * 1024 * 1024) {
            $respond(400, ['success' => false, 'error' => 'Ukuran file dokumen maksimal 12MB.']);
        }

        $allowedDocs = [
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];
        $mime = '';
        if (function_exists('finfo_open')) {
            $fi = finfo_open(FILEINFO_MIME_TYPE);
            if ($fi) {
                $mime = (string)finfo_file($fi, $f['tmp_name']);
                finfo_close($fi);
            }
        }
        if (!isset($allowedDocs[$mime])) {
            $respond(400, ['success' => false, 'error' => 'Format dokumen tidak didukung. Gunakan PDF, DOC/DOCX, XLS/XLSX, atau JPG/PNG.']);
        }

        $origBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo((string)$f['name'], PATHINFO_FILENAME)) ?: 'dokumen';
        $safeFilename = substr($origBase, 0, 50) . '.' . $allowedDocs[$mime];
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'dsd_doc_' . bin2hex(random_bytes(5)) . '.' . $allowedDocs[$mime];
        if (!@move_uploaded_file($f['tmp_name'], $tmpPath)) {
            $respond(500, ['success' => false, 'error' => 'Gagal memproses dokumen sementara.']);
        }
        $tempCleanup[] = $tmpPath;
        $res = gowaSendFile($targetRaw, $tmpPath, $message, $safeFilename, $pdo, $meta);
    }

    if (!empty($res['success'])) {
        if ($contactId > 0 && $pdo) {
            try {
                $upd = $pdo->prepare("UPDATE contact_messages SET status = 'replied', replied_at = NOW() WHERE id = ?");
                $upd->execute([$contactId]);
            } catch (Exception $e) {
                error_log('Contact WA reply update warning: ' . $e->getMessage());
            }
        }
        $respond(200, [
            'success'    => true,
            'message'    => 'Pesan WhatsApp berhasil dikirim ke ' . $targetSummary . '!',
            'message_id' => $res['message_id'] ?? '',
        ]);
    }

    $respond(500, [
        'success' => false,
        'error'   => $res['error'] ?? 'Gagal mengirim pesan WhatsApp via GoWA.',
    ]);
} finally {
    foreach ($tempCleanup as $tmpFile) {
        if ($tmpFile !== '' && is_file($tmpFile)) {
            @unlink($tmpFile);
        }
    }
}
