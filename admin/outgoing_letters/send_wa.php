<?php
/**
 * Kirim PDF Surat Keluar ke WhatsApp melalui GoWA (/send/file)
 */
header('Content-Type: application/json; charset=utf-8');
ob_start();

require_once '../../config/db.php';
sendAdminSecurityHeaders();
requireAdminAuth(true);
require_once '../../config/whatsapp.php';

define('OUTGOING_PDF_INTERNAL', true);
require_once __DIR__ . '/_pdf_builder.php';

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

if (!$pdo) {
    $respond(500, ['success' => false, 'error' => 'Koneksi database tidak tersedia.']);
}

$raw = file_get_contents('php://input');
$data = json_decode((string)$raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$letterId = isset($data['letter_id']) ? intval($data['letter_id']) : 0;
$phone    = trim((string)($data['phone'] ?? ''));
$caption  = trim((string)($data['caption'] ?? ''));

$targets = parseWhatsAppTargets($phone);
if (empty($targets)) {
    $respond(400, ['success' => false, 'error' => 'Nomor WhatsApp / Group JID tidak valid.']);
}
$targetSummary = implode(', ', $targets);

$pdfRes = buildOutgoingLetterPdf($pdo, $letterId);
if (empty($pdfRes['success'])) {
    $respond(404, ['success' => false, 'error' => $pdfRes['error'] ?? 'Surat tidak ditemukan.']);
}

$letter = $pdfRes['letter'];
if ($caption === '') {
    $caption = "Yth. " . ($letter['recipient'] ?: 'Bapak/Ibu') . ",\n\n"
        . "Berikut kami lampirkan dokumen resmi *{$letter['title']}* (No: {$letter['letter_number']}) dari Desadroid IT Consultant.\n\n"
        . "Terima kasih.";
}

$tmpDir = sys_get_temp_dir();
$tmpPath = tempnam($tmpDir, 'dsd_pdf_');
if ($tmpPath === false) {
    $respond(500, ['success' => false, 'error' => 'Gagal membuat file PDF sementara.']);
}
$pdfPath = $tmpPath . '.pdf';
@rename($tmpPath, $pdfPath);

try {
    if (file_put_contents($pdfPath, $pdfRes['bytes']) === false) {
        $respond(500, ['success' => false, 'error' => 'Gagal menulis PDF sementara ke disk.']);
    }

    $sendRes = gowaSendFile($phone, $pdfPath, $caption, $pdfRes['filename'], $pdo, [
        'recipient_name' => $letter['recipient'] ?? null,
        'sent_by'        => intval($_SESSION['admin_id'] ?? 0) ?: null,
    ]);

    if (!empty($sendRes['success'])) {
        $respond(200, [
            'success'    => true,
            'message'    => 'PDF surat berhasil dikirim ke WhatsApp (' . $targetSummary . ')!',
            'message_id' => $sendRes['message_id'] ?? '',
        ]);
    }

    $respond(500, ['success' => false, 'error' => $sendRes['error'] ?? 'Gagal mengirim PDF lewat GoWA.']);
} finally {
    if (is_file($pdfPath)) {
        @unlink($pdfPath);
    }
    if (is_file($tmpPath)) {
        @unlink($tmpPath);
    }
}
