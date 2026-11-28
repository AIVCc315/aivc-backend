
<?php
require_once __DIR__ . '/ai.php';

header('Content-Type: application/json; charset=utf-8');

function sendResponse($success, $data = [], $status = 200) {
    http_response_code($status);
    echo json_encode(
        array_merge(['success' => $success], $data),
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, [
        'message' => 'Gunakan metode POST.'
    ], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

$topic = trim($input['topic'] ?? '');

if (empty($topic)) {
    sendResponse(false, [
        'message' => 'Topik artikel belum diisi.'
    ], 400);
}

try {
    $article = generateArticle($topic);

    sendResponse(true, [
        'message' => 'Artikel InfoNexa berhasil dibuat.',
        'platform' => 'InfoNexa',
        'article' => $article
    ]);

} catch (Throwable $e) {
    sendResponse(false, [
        'message' => $e->getMessage()
    ], 500);
}
