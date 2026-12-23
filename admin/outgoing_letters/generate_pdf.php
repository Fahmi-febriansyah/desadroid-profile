<?php
require_once '../../config/db.php';
requireAdminAuth();

define('OUTGOING_PDF_INTERNAL', true);
require_once __DIR__ . '/_pdf_builder.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$pdo) {
    exit('Koneksi database tidak tersedia');
}

$res = buildOutgoingLetterPdf($pdo, $id);
if (empty($res['success'])) {
    echo htmlspecialchars($res['error'] ?? 'Gagal membuat PDF.');
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $res['filename'] . '"');
echo $res['bytes'];
exit;
