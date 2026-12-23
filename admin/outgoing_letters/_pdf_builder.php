<?php
if (!defined('OUTGOING_PDF_INTERNAL')) {
    http_response_code(403);
    exit('Forbidden');
}

use Dompdf\Dompdf;
use Dompdf\Options;

function resolveOutgoingPdfAsset(string $webPath): ?string
{
    if ($webPath === '') {
        return null;
    }
    if (strpos($webPath, 'file://') === 0 || preg_match('#^https?://#i', $webPath)) {
        return $webPath;
    }
    $projectRoot = realpath(__DIR__ . '/../../');
    $candidate = $projectRoot . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $webPath), DIRECTORY_SEPARATOR);
    if (is_file($candidate)) {
        return 'file://' . $candidate;
    }
    $docRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    if ($docRoot !== false) {
        $full = $docRoot . str_replace('/', DIRECTORY_SEPARATOR, $webPath);
        if (is_file($full)) {
            return 'file://' . $full;
        }
    }
    return null;
}

function buildOutgoingLetterPdf(PDO $pdo, int $id): array
{
    if ($id <= 0) {
        return ['success' => false, 'error' => 'ID surat tidak valid.'];
    }

    try {
        $stmt = $pdo->prepare('
            SELECT o.*, u.full_name, u.signature_file AS creator_signature
            FROM outgoing_letters o
            LEFT JOIN admin_users u ON o.created_by = u.id
            WHERE o.id = ?
            LIMIT 1
        ');
        $stmt->execute([$id]);
        $letter = $stmt->fetch();
        if (!$letter) {
            return ['success' => false, 'error' => 'Surat tidak ditemukan.'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Error DB: ' . $e->getMessage()];
    }

    require_once __DIR__ . '/../../vendor/autoload.php';
    if (!class_exists('Dompdf\\Dompdf')) {
        return ['success' => false, 'error' => 'Library Dompdf belum terpasang di vendor/.'];
    }

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new Dompdf($options);

    $logoPath = realpath(__DIR__ . '/../../src/img/logo.png');
    $logoFile = ($logoPath && is_file($logoPath)) ? ('file://' . $logoPath) : resolveOutgoingPdfAsset('../../src/img/logo.png');

    $leftSig = null;
    if (!empty($letter['creator_signature'])) {
        $leftSig = resolveOutgoingPdfAsset((string)$letter['creator_signature']);
    }
    if (!$leftSig && !empty($letter['signature_file'])) {
        $leftSig = resolveOutgoingPdfAsset((string)$letter['signature_file']);
    }

    $rightName = $letter['recipient'] ?? 'Penerima';
    $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $today = date('j') . ' ' . $months[intval(date('n'))] . ' ' . date('Y');
    $creatorName = $letter['full_name'] ?? 'Fahmi Febriansyah';
    $creatorTitle = 'Founder';

    ob_start();
    ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 36pt 48pt; }
        body { font-family: 'Times New Roman', Times, serif; color:#222; }
        .letterhead { display:flex; align-items:center; gap:1rem; margin-bottom:6pt; }
        .letterhead img { max-height:80px; }
        .letterhead .title { flex:1; text-align:center; }
        .letterhead h1 { margin:0; font-size:16pt; letter-spacing:1px; font-weight:700; }
        .letterhead p { margin:0; font-size:10pt; }
        .meta { font-size:10pt; color:#333; margin-bottom:8px; }
        h2.center { text-align:center; font-size:12pt; font-weight:700; margin:18px 0; }
        .content { margin-top:6pt; font-size:11pt; line-height:1.6; }
        .signature { margin-top:36px; display:flex; justify-content:space-between; }
        .sig-block { width:45%; text-align:left; }
        .sig-block.right { text-align:right; }
        .sig-img { max-width:220px; height:auto; display:block; margin-bottom:6px; }
    </style>
</head>
<body>
    <div class="letterhead">
        <?php if ($logoFile): ?>
            <img src="<?= htmlspecialchars($logoFile) ?>" alt="Logo">
        <?php endif; ?>
        <div class="title">
            <h1>DESADROID IT CONSULTANT</h1>
            <p>IT Development &amp; Digital Solutions<br>Jl. Letda Natsir, Cikeas Udik, Nagrak, Kabupaten Bogor, Jawa Barat<br>e-mail: consulting@desadroid.com · Telp: 0896-6970-9021</p>
        </div>
    </div>

    <div class="meta">Nomor: <?= htmlspecialchars((string)$letter['letter_number']) ?></div>
    <h2 class="center"><?= htmlspecialchars((string)$letter['title']) ?></h2>

    <div class="content">
        <?= $letter['content'] ?>
    </div>

    <div class="signature">
        <div class="sig-block left">
            <div><?= 'Bogor, ' . $today ?></div>
            <?php if ($leftSig): ?><img class="sig-img" src="<?= htmlspecialchars($leftSig) ?>" alt="Signature"><?php endif; ?>
            <div style="font-weight:700;margin-top:6px;"><?= htmlspecialchars($creatorName) ?></div>
            <div><?= htmlspecialchars($creatorTitle) ?></div>
        </div>
        <div class="sig-block right">
            <div><?= htmlspecialchars($rightName) ?></div>
            <div style="font-weight:700;margin-top:36px;">(<?= htmlspecialchars($rightName) ?>)</div>
            <div style="font-size:10pt;color:#666;">Penerima / Customer</div>
        </div>
    </div>
</body>
</html>
    <?php
    $html = (string)ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $filename = preg_replace('/[^A-Za-z0-9_-]/', '_', (string)($letter['letter_number'] ?: 'surat')) . '.pdf';

    return [
        'success'  => true,
        'bytes'    => $dompdf->output(),
        'filename' => $filename,
        'letter'   => $letter,
    ];
}
