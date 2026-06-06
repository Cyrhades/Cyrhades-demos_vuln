<?php
/**
 * WAF API – Gère la configuration du WAF fictif via la session.
 * 
 * GET  → Retourne la config actuelle en JSON
 * POST → Met à jour la config et retourne le nouvel état
 */
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$configFile = sys_get_temp_dir() . '/demo_hack_waf_config.json';

// Valeurs par défaut du WAF
$defaults = [
    'enabled' => false,
    'rule_strip_script' => false,
    'rule_detect_script' => false,
    'rule_strip_script_case' => false,
    'rule_detect_script_case' => false,
    'rule_strip_events' => false,
    'rule_detect_events' => false,
    'rule_strip_iframe' => false,
    'rule_detect_iframe' => false,
    'log' => [],
];

// Load config from file
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true) ?: $defaults;
} else {
    $config = $defaults;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($data === null) {
        http_response_code(400);
        echo json_encode(['error' => 'JSON invalide']);
        exit();
    }

    // Mise à jour sélective des clés autorisées
    $allowedKeys = ['enabled', 'rule_strip_script', 'rule_detect_script', 'rule_strip_script_case', 'rule_detect_script_case', 'rule_strip_events', 'rule_detect_events', 'rule_strip_iframe', 'rule_detect_iframe'];
    foreach ($allowedKeys as $key) {
        if (isset($data[$key])) {
            $config[$key] = (bool) $data[$key];
        }
    }

    // Action spéciale : vider les logs
    if (isset($data['clear_log']) && $data['clear_log'] === true) {
        $config['log'] = [];
    }

    // Save to file
    file_put_contents($configFile, json_encode($config));
}

echo json_encode($config);
