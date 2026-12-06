<?php

$verify_token = "ati_karniati_token";

// ================== VERIFIKASI WEBHOOK ==================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $mode = $_GET['hub_mode'] ?? $_GET['hub.mode'] ?? '';
    $token_verify = $_GET['hub_verify_token'] ?? $_GET['hub.verify_token'] ?? '';
    $challenge = $_GET['hub_challenge'] ?? $_GET['hub.challenge'] ?? '';

    if ($mode === "subscribe" && $token_verify === $verify_token) {
        echo $challenge;
        exit;
    }
}

// ================== TERIMA DATA ==================
$input = file_get_contents("php://input");
$data = json_decode($input, true);

echo "EVENT_RECEIVED";
