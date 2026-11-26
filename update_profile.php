<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

function responseJson(bool $success, string $message, ?string $image = null, int $status = 200): never
{
    http_response_code($status);

    $data = [
        'success' => $success,
        'message' => $message
    ];

    if ($image !== null) {
        $data['image'] = $image;
    }

    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responseJson(false, 'Invalid request method.', null, 405);
}

if (!isset($_SESSION['reg_id'])) {
    responseJson(false, 'Your session has expired. Please log in again.', null, 401);
}

if (!isset($_FILES['profile_image'])) {
    responseJson(false, 'No profile image was selected.', null, 400);
}

$file = $_FILES['profile_image'];

if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
    responseJson(false, 'The image upload failed.', null, 400);
}

if ((int)$file['size'] <= 0 || (int)$file['size'] > 2 * 1024 * 1024) {
    responseJson(false, 'Image must be between 1 byte and 2MB.', null, 400);
}

if (@getimagesize($file['tmp_name']) === false) {
    responseJson(false, 'The selected file is not a valid image.', null, 400);
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
if (!$finfo) {
    responseJson(false, 'Image validation is unavailable on this server.', null, 500);
}

$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($allowed[$mime])) {
    responseJson(false, 'Only JPG, PNG and WEBP images are allowed.', null, 400);
}

$regId = (int)$_SESSION['reg_id'];
$extension = $allowed[$mime];

$uploadDir = __DIR__ .'/assets/image/';

if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    responseJson(false, 'Could not create the upload folder.', null, 500);
}

if (!is_writable($uploadDir)) {
    responseJson(false, 'The upload folder is not writable.', null, 500);
}

$newName = "reg_{$regId}.{$extension}";
$newPath = $uploadDir . $newName;

// delete old profile image

foreach (['jpg','jpeg','png','webp'] as $oldExt) {
    $oldPath = $uploadDir . "reg_{$regId}.{$oldExt}";

    if ($oldExt !== $extension && is_file($oldPath)) {
        @unlink($oldPath);
    }
}
if (!move_uploaded_file($file['tmp_name'], $newPath)) {
    responseJson(false, 'Could not save the profile image.', null, 500);
}

$imageUrl = "assets/image/{$newName}";

responseJson(true, 'Profile picture updated successfully.', $imageUrl, 200);

?>

