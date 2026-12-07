<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $verify_token = 'ati_karniati_token';
    if (($_GET['hub_mode'] ?? '') === 'subscribe' && ($_GET['hub_verify_token'] ?? '') === $verify_token) {
        echo $_GET['hub_challenge'] ?? '';
        exit;
    }
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$raw = file_get_contents('php://input');
if ($raw !== '' && $raw !== false) {
    file_put_contents(DIR . '/log.txt', date('H:i:s') . ' ' . $raw . PHP_EOL, FILE_APPEND);
}

echo 'EVENT_RECEIVED';
