<?php
// Verifikasi GET dari Meta
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $verify_token = 'ati_karniati_token';
    $mode = $_GET['hub_mode'] ?? '';
    $token = $_GET['hub_verify_token'] ?? '';
    $challenge = $_GET['hub_challenge'] ?? '';

    if ($mode === 'subscribe' && $token === $verify_token) {
        http_response_code(200);
        echo $challenge;
        exit;
    }
    http_response_code(403);
    exit;
}

// Penerimaan POST dan pencatatan log
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawBody = file_get_contents('php://input');
    $logEntry = "[" . date('Y-m-d H:i:s') . "] " . $rawBody . PHP_EOL . str_repeat("-", 50) . PHP_EOL;

    // Simpan data masuk ke webhook_log.txt di folder yang sama
    file_put_contents(DIR . '/webhook_log.txt', $logEntry, FILE_APPEND | LOCK_EX);

    // Contoh opsional: ambil teks pesan masuk dan nomor pengirim jika ada
    $data = json_decode($rawBody, true);
    $message = $data['entry'][0]['changes'][0]['value']['messages'][0] ?? null;

    if ($message && ($message['type'] ?? '') === 'text') {
        $from = $message['from'];
        $text = $message['text']['body'];

        // Tempatkan logika balasan baru di sini bila sudah siap
        // (memerlukan Access Token dan Phone Number ID yang valid)
    }

    http_response_code(200);
    echo 'EVENT_RECEIVED';
    exit;
}

echo 'EVENT_RECEIVED';
