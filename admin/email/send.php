<?php
/**
 * Desadroid Admin — Backend Pengirim Email SMTP (PHPMailer)
 */
header('Content-Type: application/json; charset=utf-8');
ob_start();

require_once '../../config/db.php';
sendAdminSecurityHeaders();
requireAdminAuth(true);
require_once '../../config/mail.php';

$respondJson = static function (int $statusCode, array $payload): void {
    if (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respondJson(405, ['success' => false, 'error' => 'Metode tidak diizinkan.']);
}

if (!adminVerifyCsrf()) {
    $respondJson(403, ['success' => false, 'error' => 'Token keamanan tidak valid. Silakan muat ulang halaman.']);
}

$raw = file_get_contents('php://input');
$data = json_decode((string)$raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$to            = trim((string)($data['email'] ?? ''));
$recipientName = trim((string)($data['recipient_name'] ?? ''));
$subject       = trim((string)($data['subject'] ?? ''));
$message       = trim((string)($data['message'] ?? ''));
$templateKey   = trim((string)($data['template'] ?? 'custom'));
$contactId     = isset($data['contact_id']) ? intval($data['contact_id']) : 0;

if ($to === '' || $subject === '' || $message === '') {
    $respondJson(400, ['success' => false, 'error' => 'Email tujuan, subjek, dan pesan wajib diisi.']);
}

if (preg_match('/[\r\n]/', $to) || preg_match('/[\r\n]/', $subject) || preg_match('/[\r\n]/', $recipientName)) {
    $respondJson(400, ['success' => false, 'error' => 'Format input tidak valid.']);
}

if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
    $respondJson(400, ['success' => false, 'error' => 'Alamat email tujuan tidak valid.']);
}

$allowedTemplates = ['custom', 'payment', 'completed', 'update', 'consultation'];
if (!in_array($templateKey, $allowedTemplates, true)) {
    $templateKey = 'custom';
}

$sendResult = sendDesadroidEmail($to, $recipientName, $subject, $message);
$refId = $sendResult['ref_id'] ?? '';

if ($sendResult['success']) {
    try {
        if ($pdo) {
            ensureSentEmailsTable($pdo);
            $logStmt = $pdo->prepare('
                INSERT INTO sent_emails (recipient_email, recipient_name, subject, message, template_key, ref_id, status, sent_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $logStmt->execute([
                $to,
                $recipientName !== '' ? $recipientName : null,
                $subject,
                $message,
                $templateKey,
                $refId,
                'sent',
                intval($_SESSION['admin_id'] ?? 0) ?: null,
            ]);

            if ($contactId > 0) {
                $upd = $pdo->prepare("UPDATE contact_messages SET status = 'replied', replied_at = NOW() WHERE id = ?");
                $upd->execute([$contactId]);
            }
        }
    } catch (Exception $dbEx) {
        error_log('Sent email log warning: ' . $dbEx->getMessage());
    }

    $respondJson(200, [
        'success' => true,
        'message' => 'Email berhasil dikirim via SMTP!',
        'ref_id'  => $refId,
    ]);
}

$errMsg = $sendResult['error'] ?? 'Gagal mengirim email.';
if ($refId !== '') {
    try {
        if ($pdo) {
            ensureSentEmailsTable($pdo);
            $logStmt = $pdo->prepare('
                INSERT INTO sent_emails (recipient_email, recipient_name, subject, message, template_key, ref_id, status, error_message, sent_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $logStmt->execute([
                $to,
                $recipientName !== '' ? $recipientName : null,
                $subject,
                $message,
                $templateKey,
                $refId,
                'failed',
                $errMsg,
                intval($_SESSION['admin_id'] ?? 0) ?: null,
            ]);
        }
    } catch (Exception $dbEx) {
        error_log('Failed email log warning: ' . $dbEx->getMessage());
    }
}

$statusCode = ($refId === '') ? 400 : 500;
$respondJson($statusCode, [
    'success' => false,
    'error'   => 'Gagal mengirim email: ' . $errMsg,
]);
