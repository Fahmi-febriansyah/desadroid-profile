<?php
require_once '../../config/db.php';
require_once '../../config/upload.php';

requireAdminAuth(true);

reset($_FILES);
$temp = current($_FILES);

if ($temp && isset($temp['tmp_name']) && is_uploaded_file($temp['tmp_name'])) {
    $upload = uploadImage($temp, 'uploads/articles/content');

    if ($upload['success']) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['location' => $upload['url']]);
    } else {
        http_response_code(400);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['error' => $upload['message']]);
    }
} else {
    http_response_code(400);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['error' => 'File upload tidak valid']);
}
