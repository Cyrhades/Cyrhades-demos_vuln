<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');
die(json_encode([
    'status' => 'active',
    'secret' => '7b3642a29146aadfd3e3440d30e6dc5cc337590f991d07ec0c7c32298bb99'
]));
