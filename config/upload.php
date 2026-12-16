<?php
// Hardened Image Upload Handler
function uploadImage($file, $folder = 'uploads') {
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!isset($file['tmp_name']) || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error saat upload file'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Sumber file upload tidak valid'];
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar atau kosong (maks 5MB)'];
    }

    // Validasi ekstensi file asli
    $origExt = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($origExt, $allowedExts, true)) {
        return ['success' => false, 'message' => 'Ekstensi file tidak didukung. Gunakan: JPG, PNG, WEBP, GIF'];
    }

    // Validasi MIME asli dari isi file (bukan header browser yang bisa dipalsukan)
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = (string)finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    }
    if ($mime === '' && function_exists('mime_content_type')) {
        $mime = (string)mime_content_type($file['tmp_name']);
    }

    if (!isset($allowedMimes[$mime])) {
        return ['success' => false, 'message' => 'Isi file bukan gambar yang valid (JPG, PNG, WEBP, GIF)'];
    }

    // Pastikan benar-benar image valid
    if (@getimagesize($file['tmp_name']) === false) {
        return ['success' => false, 'message' => 'File gambar rusak atau tidak valid'];
    }

    // Sanitasi folder target agar tidak keluar dari direktori uploads
    $cleanFolder = trim(str_replace(['..', '\\'], ['', '/'], (string)$folder), '/');
    if ($cleanFolder === '' || strpos($cleanFolder, 'uploads') !== 0) {
        $cleanFolder = 'uploads';
    }

    $projectRoot = realpath(dirname(__DIR__));
    $basePath = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanFolder);
    if (!is_dir($basePath) && !mkdir($basePath, 0755, true)) {
        return ['success' => false, 'message' => 'Gagal menyiapkan folder penyimpanan'];
    }

    // Nama file acak & aman dengan ekstensi berdasarkan MIME terverifikasi
    $safeExt = $allowedMimes[$mime];
    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo((string)$file['name'], PATHINFO_FILENAME));
    $safeBase = substr($safeBase ?: 'img', 0, 32);
    $filename = time() . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase . '.' . $safeExt;
    $filepath = $basePath . DIRECTORY_SEPARATOR . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        @chmod($filepath, 0644);
        $publicPath = str_replace('\\', '/', $filepath);
        $docRoot = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
        if ($docRoot !== '' && stripos($publicPath, $docRoot) === 0) {
            $urlPath = substr($publicPath, strlen($docRoot));
        } else {
            $urlPath = '/' . $cleanFolder . '/' . $filename;
        }
        $urlPath = '/' . ltrim($urlPath, '/');

        return [
            'success'  => true,
            'filename' => $filename,
            'url'      => $urlPath,
            'path'     => $filepath,
        ];
    }

    return ['success' => false, 'message' => 'Gagal menyimpan file'];
}

// Delete Image
function deleteImage($filename, $folder = 'uploads') {
    $cleanFolder = trim(str_replace(['..', '\\'], ['', '/'], (string)$folder), '/');
    if ($cleanFolder === '' || strpos($cleanFolder, 'uploads') !== 0) {
        $cleanFolder = 'uploads';
    }
    $projectRoot = realpath(dirname(__DIR__));
    $filepath = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanFolder) . DIRECTORY_SEPARATOR . basename((string)$filename);
    if (file_exists($filepath) && is_file($filepath)) {
        return @unlink($filepath);
    }
    return false;
}
