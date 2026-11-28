
<?php
header('Content-Type: application/json; charset=utf-8');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

echo json_encode([
    'success' => true,
    'company' => 'AIVC',
    'system' => 'AI Virtual Company',
    'version' => '1.0.0',
    'status' => 'operational',
    'message' => 'AIVC Backend API is running'
], JSON_PRETTY_PRINT);
