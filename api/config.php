
<?php
// AIVC CONFIGURATION

define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');

define('GEMINI_MODEL', 'gemini-2.5-flash');

define('AIVC_NAME', 'AI Virtual Company');
define('AIVC_PLATFORM', 'InfoNexa');

define('AIVC_TIMEZONE', 'Asia/Jakarta');

if (!GEMINI_API_KEY) {
    http_response_code(500);
    exit(json_encode([
        'success' => false,
        'message' => 'Gemini API Key belum dikonfigurasi.'
    ]));
}
