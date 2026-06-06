<?php
/**
 * WAF Middleware – À inclure dans chaque démo AVANT le traitement des paramètres.
 * 
 * Applique les règles WAF configurées via la session.
 * - Strip : supprime le contenu malveillant silencieusement
 * - Detect : bloque la requête et affiche un message d'erreur WAF
 */

$configFile = sys_get_temp_dir() . '/demo_hack_waf_config.json';
$defaults = ['enabled' => false];

if (file_exists($configFile)) {
    $waf_config = json_decode(file_get_contents($configFile), true) ?: $defaults;
} else {
    $waf_config = $defaults;
}

$waf_blocked = false;
$waf_blocked_rule = '';
$waf_blocked_value = '';

if (!empty($waf_config['enabled'])) {

    // Fonction de nettoyage récursive sur un tableau (GET/POST)
    function waf_filter_params(&$params, $config, &$blocked, &$blocked_rule, &$blocked_value)
    {
        if (!is_array($config['log']))
            $config['log'] = [];

        foreach ($params as $key => &$value) {
            if (is_array($value)) {
                waf_filter_params($value, $config, $blocked, $blocked_rule, $blocked_value);
                continue;
            }

            // Règle : <script>
            if (!empty($config['rule_detect_script'])) {
                if (preg_match('/<\s*script[\s>]/i', $value) || preg_match('/<\s*\/\s*script\s*>/i', $value)) {
                    $blocked = true;
                    $blocked_rule = 'Détection de balise &lt;script&gt;';
                    $blocked_value = $value;
                    // Log
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'detect_script',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    return $config['log'];
                }
            }
            if (!empty($config['rule_strip_script'])) {
                $cleaned = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/is', '', $value);
                $cleaned = preg_replace('/<\s*script[^>]*>/i', '', $cleaned);
                $cleaned = preg_replace('/<\s*\/\s*script\s*>/i', '', $cleaned);
                if ($cleaned !== $value) {
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'strip_script',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    $value = $cleaned;
                    $params[$key] = $cleaned;
                }
            }

            // Règle : <script> (Sensible à la casse - sans /i)
            if (!empty($config['rule_detect_script_case'])) {
                if (preg_match('/<\s*script[\s>]/', $value) || preg_match('/<\s*\/\s*script\s*>/', $value)) {
                    $blocked = true;
                    $blocked_rule = 'Détection de balise &lt;script&gt; (Casse stricte)';
                    $blocked_value = $value;
                    // Log
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'detect_script_case',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    return $config['log'];
                }
            }
            if (!empty($config['rule_strip_script_case'])) {
                $cleaned = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/s', '', $value);
                $cleaned = preg_replace('/<\s*script[^>]*>/', '', $cleaned);
                $cleaned = preg_replace('/<\s*\/\s*script\s*>/', '', $cleaned);
                if ($cleaned !== $value) {
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'strip_script_case',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    $value = $cleaned;
                    $params[$key] = $cleaned;
                }
            }

            // Règle : attributs on* (onclick, onerror, onload, etc.)
            if (!empty($config['rule_detect_events'])) {
                if (preg_match('/\bon\w+\s*=/i', $value)) {
                    $blocked = true;
                    $blocked_rule = 'Détection d\'attribut événementiel (on*)';
                    $blocked_value = $value;
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'detect_events',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    return $config['log'];
                }
            }
            if (!empty($config['rule_strip_events'])) {
                $cleaned = preg_replace('/\s+on\w+\s*=\s*(["\']?).*?\1/i', '', $value);
                if ($cleaned !== $value) {
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'strip_events',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    $value = $cleaned;
                    $params[$key] = $cleaned;
                }
            }

            // Règle : <iframe>
            if (!empty($config['rule_detect_iframe'])) {
                if (preg_match('/<\s*iframe[\s>]/i', $value) || preg_match('/<\s*\/\s*iframe\s*>/i', $value)) {
                    $blocked = true;
                    $blocked_rule = 'Détection de balise &lt;iframe&gt;';
                    $blocked_value = $value;
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'detect_iframe',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    return $config['log'];
                }
            }
            if (!empty($config['rule_strip_iframe'])) {
                $cleaned = preg_replace('/<\s*iframe[^>]*>.*?<\s*\/\s*iframe\s*>/is', '', $value);
                $cleaned = preg_replace('/<\s*iframe[^>]*>/i', '', $cleaned);
                $cleaned = preg_replace('/<\s*\/\s*iframe\s*>/i', '', $cleaned);
                if ($cleaned !== $value) {
                    $config['log'][] = [
                        'time' => date('H:i:s'),
                        'rule' => 'strip_iframe',
                        'param' => $key,
                        'value' => substr($value, 0, 100),
                    ];
                    $value = $cleaned;
                    $params[$key] = $cleaned;
                }
            }
        }
        return $config['log'] ?? [];
    }

    // Appliquer le filtre sur GET et POST
    $original_log_count = count($waf_config['log'] ?? []);
    $waf_config['log'] = waf_filter_params($_GET, $waf_config, $waf_blocked, $waf_blocked_rule, $waf_blocked_value);
    if (!$waf_blocked) {
        $waf_config['log'] = waf_filter_params($_POST, $waf_config, $waf_blocked, $waf_blocked_rule, $waf_blocked_value);
    }

    // Save logs to file if any changes occurred during filtering
    if ($waf_blocked || count($waf_config['log']) > $original_log_count) {
        // Limite à 50 logs
        if (count($waf_config['log']) > 50) {
            $waf_config['log'] = array_slice($waf_config['log'], -50);
        }
        file_put_contents($configFile, json_encode($waf_config));
    }

    // Si une règle "detect" a bloqué → afficher la page d'erreur WAF et mourir
    if ($waf_blocked) {
        http_response_code(403);
        ?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <title>WAF – Requête Bloquée</title>
            <link rel="icon" href="/waf/waf_logo.png" type="image/png">
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #0f1a2e;
                    background-image:
                        radial-gradient(ellipse at 30% 20%, rgba(37, 78, 140, 0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 80%, rgba(30, 58, 108, 0.1) 0%, transparent 50%);
                    font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
                    color: #c8d6e5;
                    overflow: hidden;
                }

                /* Subtle grid background */
                body::before {
                    content: '';
                    position: fixed;
                    inset: 0;
                    background-image:
                        linear-gradient(rgba(55, 100, 160, 0.04) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(55, 100, 160, 0.04) 1px, transparent 1px);
                    background-size: 40px 40px;
                    pointer-events: none;
                }

                /* Scanline animation */
                body::after {
                    content: '';
                    position: fixed;
                    top: -100%;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: linear-gradient(180deg,
                            transparent 0%,
                            rgba(239, 68, 68, 0.03) 50%,
                            transparent 100%);
                    animation: scanline 4s linear infinite;
                    pointer-events: none;
                }

                @keyframes scanline {
                    0% {
                        top: -100%;
                    }

                    100% {
                        top: 100%;
                    }
                }

                .waf-card {
                    background: linear-gradient(145deg, rgba(20, 35, 65, 0.9), rgba(15, 26, 46, 0.95));
                    backdrop-filter: blur(20px);
                    border: 1px solid rgba(55, 100, 160, 0.25);
                    border-radius: 20px;
                    padding: 2.5rem 2.5rem 2rem;
                    max-width: 520px;
                    width: 92%;
                    text-align: center;
                    box-shadow:
                        0 0 0 1px rgba(239, 68, 68, 0.08),
                        0 4px 40px rgba(0, 0, 0, 0.4),
                        0 0 80px rgba(239, 68, 68, 0.06);
                    animation: cardIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
                    position: relative;
                    overflow: hidden;
                }

                /* Top accent line */
                .waf-card::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                    background: linear-gradient(90deg, transparent, #ef4444, #f59e0b, #ef4444, transparent);
                    opacity: 0.8;
                }

                @keyframes cardIn {
                    from {
                        opacity: 0;
                        transform: translateY(24px) scale(0.97);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0) scale(1);
                    }
                }

                .waf-logo {
                    width: 72px;
                    height: 72px;
                    border-radius: 16px;
                    object-fit: contain;
                    margin-bottom: 1.25rem;
                    filter: drop-shadow(0 4px 16px rgba(55, 100, 160, 0.3));
                    animation: logoPulse 3s ease-in-out infinite;
                }

                @keyframes logoPulse {

                    0%,
                    100% {
                        filter: drop-shadow(0 4px 16px rgba(55, 100, 160, 0.3));
                    }

                    50% {
                        filter: drop-shadow(0 4px 24px rgba(239, 68, 68, 0.25));
                    }
                }

                .waf-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    background: rgba(239, 68, 68, 0.12);
                    border: 1px solid rgba(239, 68, 68, 0.25);
                    border-radius: 20px;
                    padding: 4px 14px;
                    font-size: 0.7rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                    color: #ef4444;
                    margin-bottom: 1rem;
                }

                .waf-badge-dot {
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    background: #ef4444;
                    animation: blink 1.5s ease-in-out infinite;
                }

                @keyframes blink {

                    0%,
                    100% {
                        opacity: 1;
                    }

                    50% {
                        opacity: 0.3;
                    }
                }

                .waf-card h1 {
                    font-size: 1.3rem;
                    font-weight: 800;
                    color: #f1f5f9;
                    margin-bottom: 0.5rem;
                    letter-spacing: -0.01em;
                }

                .waf-card .waf-subtitle {
                    color: #7a8da6;
                    font-size: 0.85rem;
                    line-height: 1.6;
                    margin-bottom: 1.5rem;
                }

                /* Details box */
                .waf-details {
                    background: rgba(0, 0, 0, 0.25);
                    border: 1px solid rgba(55, 100, 160, 0.15);
                    border-radius: 12px;
                    padding: 1rem 1.25rem;
                    text-align: left;
                    margin-bottom: 1.5rem;
                }

                .waf-detail-row {
                    display: flex;
                    align-items: flex-start;
                    gap: 8px;
                    padding: 6px 0;
                }

                .waf-detail-row:not(:last-child) {
                    border-bottom: 1px solid rgba(55, 100, 160, 0.1);
                }

                .waf-detail-label {
                    font-size: 0.7rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    color: #4a6a8f;
                    min-width: 70px;
                    flex-shrink: 0;
                    padding-top: 2px;
                }

                .waf-detail-value {
                    font-family: 'Consolas', 'SF Mono', monospace;
                    font-size: 0.8rem;
                    color: #c8d6e5;
                    word-break: break-all;
                    line-height: 1.5;
                }

                .waf-detail-value.rule {
                    color: #f59e0b;
                    font-family: 'Inter', sans-serif;
                    font-weight: 600;
                }

                .waf-detail-value.payload {
                    color: #ef4444;
                    opacity: 0.85;
                }

                /* Actions */
                .waf-actions {
                    display: flex;
                    gap: 10px;
                    justify-content: center;
                }

                .waf-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 0.6rem 1.4rem;
                    border: none;
                    border-radius: 10px;
                    font-size: 0.8rem;
                    font-weight: 600;
                    font-family: inherit;
                    cursor: pointer;
                    text-decoration: none;
                    transition: all 0.25s ease;
                }

                .waf-btn-primary {
                    background: linear-gradient(135deg, #1e3a6c, #254e8c);
                    color: #c8d6e5;
                    border: 1px solid rgba(55, 100, 160, 0.3);
                }

                .waf-btn-primary:hover {
                    background: linear-gradient(135deg, #254e8c, #2d5fa0);
                    transform: translateY(-2px);
                    box-shadow: 0 4px 20px rgba(37, 78, 140, 0.3);
                }

                .waf-btn-ghost {
                    background: rgba(255, 255, 255, 0.04);
                    color: #7a8da6;
                    border: 1px solid rgba(55, 100, 160, 0.15);
                }

                .waf-btn-ghost:hover {
                    background: rgba(255, 255, 255, 0.08);
                    color: #c8d6e5;
                    transform: translateY(-2px);
                }

                /* Footer */
                .waf-footer {
                    margin-top: 1.25rem;
                    padding-top: 1rem;
                    border-top: 1px solid rgba(55, 100, 160, 0.1);
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    font-size: 0.65rem;
                    color: #3d5575;
                }

                .waf-footer-engine {
                    font-weight: 600;
                }
            </style>
        </head>

        <body>
            <div class="waf-card">
                <img src="/waf/waf_logo.png" alt="WAF" class="waf-logo">

                <h1>Accès Refusé</h1>
                <p class="waf-subtitle">Le pare-feu applicatif (WAF) a intercepté du contenu potentiellement malveillant dans
                    votre requête.</p>

                <div class="waf-details">
                    <div class="waf-detail-row">
                        <span class="waf-detail-label">Règle</span>
                        <span class="waf-detail-value rule"><?= $waf_blocked_rule ?></span>
                    </div>
                    <div class="waf-detail-row">
                        <span class="waf-detail-label">Payload</span>
                        <span
                            class="waf-detail-value payload"><?= htmlspecialchars(substr($waf_blocked_value, 0, 150)) ?></span>
                    </div>
                    <div class="waf-detail-row">
                        <span class="waf-detail-label">Heure</span>
                        <span class="waf-detail-value"><?= date('H:i:s') ?></span>
                    </div>
                    <div class="waf-detail-row">
                        <span class="waf-detail-label">Code</span>
                        <span class="waf-detail-value">HTTP 403 Forbidden</span>
                    </div>
                </div>

                <div class="waf-actions">
                    <a href="javascript:history.back()" class="waf-btn waf-btn-primary">← Retour</a>
                </div>

                <div class="waf-footer">
                    <span class="waf-footer-engine">WAF Engine v1.0</span>
                    <span>ID: <?= substr(md5(uniqid()), 0, 12) ?></span>
                </div>
            </div>
        </body>

        </html>
        <?php
        exit();
    }
}
