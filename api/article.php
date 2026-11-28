
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/ai.php';

$input = json_decode(file_get_contents('php://input'), true);

$topic = trim($input['topic'] ?? '');

if (!$topic) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Topik artikel wajib diisi'
    ]);
    exit;
}

$prompt = "
Bertindak sebagai jurnalis profesional InfoNexa.

Buat artikel SEO berkualitas berdasarkan topik:
$topic

Ketentuan:
- Bahasa Indonesia profesional.
- Judul SEO menarik.
- Meta description maksimal 160 karakter.
- Artikel informatif dan orisinal.
- Gunakan heading H2 dan H3.
- Hindari informasi yang tidak terverifikasi.
- Sertakan kesimpulan.
- Sertakan daftar sumber yang perlu diverifikasi.

Format hasil:
Judul:
Meta Description:
Artikel:
Sumber:
";

echo json_encode([
    'success' => true,
    'topic' => $topic,
    'instruction' => $prompt,
    'message' => 'Article prompt prepared'
], JSON_UNESCAPED_UNICODE);
