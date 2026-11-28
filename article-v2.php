
<?php
/**
 * AIVC ARTICLE ENGINE V2
 * Platform: InfoNexa
 * Method: POST
 * Input: {"topic":"Topik artikel"}
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function aivcResponse($success, $data = [], $status = 200) {
    http_response_code($status);
    echo json_encode(
        array_merge(['success' => $success], $data),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// Hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST, OPTIONS');
    aivcResponse(false, [
        'message' => 'Gunakan metode POST.'
    ], 405);
}

// Proteksi API opsional tetapi direkomendasikan
$token = getenv('AIVC_API_TOKEN') ?: '';

if ($token !== '') {
    $headers = function_exists('getallheaders')
        ? getallheaders() : [];

    $auth = $headers['Authorization']
        ?? $headers['authorization'] ?? '';

    $provided = '';

    if (preg_match('/^Bearer\s+(.+)$/i', $auth, $m)) {
        $provided = trim($m[1]);
    }

    if (!hash_equals($token, $provided)) {
        aivcResponse(false, [
            'message' => 'Token API tidak valid.'
        ], 401);
    }
}

// Ambil konfigurasi Gemini
$apiKey = getenv('GEMINI_API_KEY') ?: '';

$model = getenv('GEMINI_MODEL')
    ?: 'gemini-2.5-flash';

if ($apiKey === '') {
    aivcResponse(false, [
        'message' => 'GEMINI_API_KEY belum dikonfigurasi.'
    ], 500);
}

if (!function_exists('curl_init')) {
    aivcResponse(false, [
        'message' => 'PHP cURL belum aktif.'
    ], 500);
}

// Membaca input
$input = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($input)) {
    aivcResponse(false, [
        'message' => 'Format JSON tidak valid.'
    ], 400);
}

$topic = trim((string)($input['topic'] ?? ''));

if ($topic === '') {
    aivcResponse(false, [
        'message' => 'Topik artikel wajib diisi.'
    ], 400);
}

if (strlen($topic) > 2000) {
    aivcResponse(false, [
        'message' => 'Topik terlalu panjang.'
    ], 400);
}

// Instruksi AI
$prompt = "
Kamu adalah jurnalis dan editor profesional InfoNexa.

Buat artikel berdasarkan topik:

{$topic}

IDENTITAS:
Nama media: InfoNexa
Slogan: Explore What's Next.

KETENTUAN:
1. Gunakan bahasa Indonesia profesional dan natural.
2. Buat judul SEO menarik dan relevan.
3. Meta description maksimal 160 karakter.
4. Gunakan struktur H2 dan H3.
5. Artikel harus informatif dan mendalam.
6. Hindari pengulangan kalimat.
7. Jangan mengarang fakta, statistik, atau kutipan.
8. Jangan membuat sumber palsu.
9. Sertakan kesimpulan.
10. Sertakan 3 FAQ relevan.
11. Sertakan 5-8 keyword SEO.
12. Gunakan HTML sederhana untuk isi artikel.

OUTPUT WAJIB JSON:

{
  \"title\": \"Judul artikel\",
  \"description\": \"Meta description\",
  \"keywords\": [\"keyword 1\", \"keyword 2\"],
  \"content\": \"<h2>...</h2><p>...</p>\",
  \"faq\": [
    {
      \"question\": \"Pertanyaan\",
      \"answer\": \"Jawaban\"
    }
  ]
}

Kembalikan hanya JSON tanpa Markdown.
";

// Endpoint Gemini
$url = 'https://generativelanguage.googleapis.com/v1beta/models/'
    . rawurlencode($model)
    . ':generateContent';

// Payload
$payload = [
    'contents' => [[
        'parts' => [[
            'text' => $prompt
        ]]
    ]],
    'generationConfig' => [
        'responseMimeType' => 'application/json',
        'temperature' => 0.65
    ]
];

// Kirim permintaan
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE
    ),
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 120
]);

$result = curl_exec($ch);
$error = curl_error($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

// Periksa koneksi
if ($result === false) {
    aivcResponse(false, [
        'message' => 'Koneksi Gemini gagal.'
    ], 502);
}

// Periksa respons Gemini
$data = json_decode($result, true);

if ($status < 200 || $status >= 300) {
    aivcResponse(false, [
        'message' => $data['error']['message']
            ?? 'Gemini API mengalami kesalahan.',
        'http_status' => $status
    ], 502);
}

// Ambil hasil AI
$text = $data['candidates'][0]['content']['parts'][0]['text']
    ?? '';

$article = json_decode($text, true);

if (
    !is_array($article) ||
    empty($article['title']) ||
    empty($article['content'])
) {
    aivcResponse(false, [
        'message' => 'Format artikel Gemini tidak valid.'
    ], 502);
}

// Normalisasi hasil
$article['title'] = trim($article['title']);
$article['description'] = trim(
    $article['description'] ?? ''
);
$article['keywords'] = is_array($article['keywords'] ?? null)
    ? $article['keywords'] : [];
$article['content'] = $article['content'];
$article['faq'] = is_array($article['faq'] ?? null)
    ? $article['faq'] : [];

// Hasil akhir
aivcResponse(true, [
    'platform' => 'InfoNexa',
    'engine' => 'AIVC Article Engine V2',
    'model' => $model,
    'message' => 'Artikel berhasil dibuat.',
    'article' => $article
]);
