<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

function respond($success, $message, $data = []) {
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
    respond(false, 'Please upload an image.');
}

$file = $_FILES['image'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    respond(false, 'Image upload failed.');
}

if ($file['size'] > 10 * 1024 * 1024) {
    respond(false, 'Image must be smaller than 10 MB.');
}

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

$mime = mime_content_type($file['tmp_name']);

if (!isset($allowed[$mime])) {
    respond(false, 'Only JPG, PNG and WEBP images are allowed.');
}

$id = bin2hex(random_bytes(12));
$originalName = $id . '.' . $allowed[$mime];
$outputName = $id . '.png';

$originalPath = $originalDir . $originalName;
$outputPath = $removedDir . $outputName;

if (!move_uploaded_file($file['tmp_name'], $originalPath)) {
    respond(false, 'Could not save uploaded image.');
}

$imageData = file_get_contents($originalPath);

$boundary = '----BGMagic' . bin2hex(random_bytes(12));

$body = "--$boundary\r\n";
$body .= "Content-Disposition: form-data; name=\"image\"; filename=\"$originalName\"\r\n";
$body .= "Content-Type: $mime\r\n\r\n";
$body .= $imageData . "\r\n";
$body .= "--$boundary--\r\n";

$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: multipart/form-data; boundary=$boundary\r\n",
        'content' => $body,
        'timeout' => 300,
        'ignore_errors' => true
    ]
];

$result = @file_get_contents(
    'http://127.0.0.1:5001/remove',
    false,
    stream_context_create($options)
);

if ($result === false) {
    respond(false, 'Cannot connect to AI server.');
}

$status = 0;
if (isset($http_response_header[0]) &&
    preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
    $status = (int)$matches[1];
}

if ($status !== 200) {
    $error = json_decode($result, true);
    respond(false, $error['message'] ?? 'AI processing failed. HTTP ' . $status);
}

if (file_put_contents($outputPath, $result) === false) {
    respond(false, 'Could not save AI result.');
}

respond(true, 'Background removed successfully!', [
    'image' => 'uploads/removed/' . $outputName
]);
?>
