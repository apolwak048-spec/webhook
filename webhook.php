<?php
$logFile = DIR . '/log.txt';
$method  = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
$rawBody = file_get_contents('php://input');

$catatan = "[" . date('Y-m-d H:i:s') . "] METHOD: " . $method . "\n";
if (!empty($_GET)) {
    $catatan .= "GET: " . json_encode($_GET) . "\n";
}
if ($rawBody !== '' && $rawBody !== false) {
    $catatan .= "BODY: " . $rawBody . "\n";
}
$catatan .= str_repeat("-", 40) . "\n";

@file_put_contents($logFile, $catatan, FILE_APPEND | LOCK_EX);

if ($method === 'GET') {
    $verify_token = 'ati_karniati_token';
    $mode         = $_GET['hub_mode'] ?? '';
    $token        = $_GET['hub_verify_token'] ?? '';
    $challenge    = $_GET['hub_challenge'] ?? '';

    if ($mode === 'subscribe' && $token === $verify_token) {
        http_response_code(200);
        echo $challenge;
        exit;
    }

    http_response_code(403);
    echo 'Forbidden';
    exit;
}

http_response_code(200);
echo 'EVENT_RECEIVED';
