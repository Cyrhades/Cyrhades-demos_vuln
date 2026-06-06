<?php
$configFile = sys_get_temp_dir() . '/demo_hack_waf_config.json';
$defaults = [
    'enabled'           => false,
    'rule_strip_script' => false,
    'rule_detect_script'=> false,
    'rule_strip_script_case' => false,
    'rule_detect_script_case'=> false,
    'rule_strip_events' => false,
    'rule_detect_events'=> false,
    'rule_strip_iframe' => false,
    'rule_detect_iframe'=> false,
    'log'               => [],
];

if (file_exists($configFile)) {
    $waf = json_decode(file_get_contents($configFile), true) ?: $defaults;
} else {
    $waf = $defaults;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛡️ Configuration WAF</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
    <script>window.__PHPSESSID = "<?= session_id() ?>";</script>
    <script src="/navigator/iframe_session.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg-primary: #0a0e1a;
            --bg-secondary: #111827;
            --bg-card: rgba(17, 24, 39, 0.8);
            --bg-card-hover: rgba(30, 41, 59, 0.8);
            --border: rgba(99, 102, 241, 0.15);
            --border-active: rgba(99, 102, 241, 0.4);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent: #6366f1;
            --accent-glow: rgba(99, 102, 241, 0.3);
            --success: #10b981;
            --success-glow: rgba(16, 185, 129, 0.3);
            --danger: #ef4444;
            --danger-glow: rgba(239, 68, 68, 0.3);
            --warning: #f59e0b;
            --warning-glow: rgba(245, 158, 11, 0.3);
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(16, 185, 129, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(139, 92, 246, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1.5rem 3rem;
            position: relative;
            z-index: 1;
        }

        /* Header */
        .waf-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .waf-logo {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            object-fit: contain;
            margin-bottom: 1.25rem;
            box-shadow: 0 0 40px var(--accent-glow);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .waf-header h1 {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #f1f5f9, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .waf-header p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Master toggle */
        .master-toggle {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .master-toggle.active {
            border-color: var(--success);
            box-shadow: 0 0 30px var(--success-glow);
        }

        .master-toggle .toggle-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .master-toggle .toggle-icon.off {
            background: rgba(239, 68, 68, 0.15);
        }
        .master-toggle .toggle-icon.on {
            background: rgba(16, 185, 129, 0.15);
        }

        .master-toggle .toggle-info {
            flex: 1;
        }

        .master-toggle .toggle-info h2 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .master-toggle .toggle-info p {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        /* Toggle switch */
        .switch {
            position: relative;
            width: 52px;
            height: 28px;
            flex-shrink: 0;
        }

        .switch input { display: none; }

        .switch .slider {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: #374151;
            border-radius: 28px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .switch .slider::before {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .switch input:checked + .slider {
            background: linear-gradient(135deg, var(--success), #059669);
        }

        .switch input:checked + .slider::before {
            transform: translateX(24px);
        }

        /* Rules section */
        .rules-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 1rem;
            padding-left: 0.5rem;
        }

        .rule-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
            opacity: 0.5;
            pointer-events: none;
        }

        .rule-card.enabled {
            opacity: 1;
            pointer-events: all;
        }

        .rule-card:hover {
            border-color: var(--border-active);
            background: var(--bg-card-hover);
        }

        .rule-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .rule-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        .rule-icon.script { background: rgba(239, 68, 68, 0.15); }
        .rule-icon.event { background: rgba(245, 158, 11, 0.15); }
        .rule-icon.iframe { background: rgba(99, 102, 241, 0.15); }

        .rule-title {
            font-size: 1rem;
            font-weight: 600;
        }

        .rule-desc {
            color: var(--text-secondary);
            font-size: 0.8rem;
            margin-top: 0.15rem;
        }

        .rule-actions {
            display: flex;
            gap: 0.75rem;
            margin-left: auto;
        }

        .rule-options {
            display: flex;
            gap: 0.5rem;
            padding-left: 3.5rem;
        }

        .rule-option {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            background: rgba(0,0,0,0.2);
            border: 1px solid transparent;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .rule-option:hover {
            background: rgba(0,0,0,0.3);
        }

        .rule-option.active-strip {
            border-color: var(--warning);
            background: rgba(245, 158, 11, 0.1);
        }

        .rule-option.active-detect {
            border-color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .rule-option .option-radio {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .rule-option.active-strip .option-radio {
            border-color: var(--warning);
            background: var(--warning);
        }

        .rule-option.active-detect .option-radio {
            border-color: var(--danger);
            background: var(--danger);
        }

        .rule-option .option-radio::after {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: white;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .rule-option.active-strip .option-radio::after,
        .rule-option.active-detect .option-radio::after {
            opacity: 1;
        }

        .option-label {
            font-size: 0.85rem;
            font-weight: 500;
        }

        .option-badge {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            margin-left: auto;
        }

        .badge-strip {
            background: rgba(245, 158, 11, 0.2);
            color: var(--warning);
        }

        .badge-detect {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
        }

        /* Logs section */
        .logs-section {
            margin-top: 2rem;
        }

        .logs-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .logs-header .section-title { margin-bottom: 0; }

        .btn-clear-logs {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--danger);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-clear-logs:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        .logs-container {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            max-height: 300px;
            overflow-y: auto;
        }

        .log-empty {
            padding: 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .log-entry {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            font-size: 0.8rem;
            transition: background 0.2s;
        }

        .log-entry:hover {
            background: rgba(255,255,255,0.02);
        }

        .log-entry:last-child { border-bottom: none; }

        .log-time {
            color: var(--text-muted);
            font-family: 'Consolas', monospace;
            font-size: 0.75rem;
            flex-shrink: 0;
            padding-top: 0.1rem;
        }

        .log-tag {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .log-tag.strip { background: rgba(245, 158, 11, 0.2); color: var(--warning); }
        .log-tag.detect { background: rgba(239, 68, 68, 0.2); color: var(--danger); }

        .log-msg {
            color: var(--text-secondary);
            word-break: break-all;
            font-family: 'Consolas', monospace;
        }

        .log-msg strong {
            color: var(--text-primary);
        }

        /* Status bar */
        .status-bar {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
            animation: blink 2s ease-in-out infinite;
        }

        .status-dot.on { background: var(--success); box-shadow: 0 0 8px var(--success-glow); }
        .status-dot.off { background: var(--danger); box-shadow: 0 0 8px var(--danger-glow); animation: none; }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .status-text {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .status-text strong {
            color: var(--text-primary);
        }

        /* Sites shortcuts */
        .sites-section {
            margin-top: 2rem;
        }

        .sites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 0.75rem;
        }

        .site-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--text-primary);
        }

        .site-card:hover {
            border-color: var(--accent);
            background: var(--bg-card-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.15);
        }

        .site-card .site-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .site-card .site-info h3 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .site-card .site-info p {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Scrollbar */
        .logs-container::-webkit-scrollbar { width: 6px; }
        .logs-container::-webkit-scrollbar-track { background: transparent; }
        .logs-container::-webkit-scrollbar-thumb { background: #374151; border-radius: 3px; }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-size: 0.85rem;
            color: var(--text-primary);
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success { border-color: var(--success); }
        .toast.error { border-color: var(--danger); }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="waf-header">
            <img src="/waf/waf_logo.png" alt="WAF" class="waf-logo">
            <h1>Web Application Firewall</h1>
            <p>Configurez les règles de filtrage pour protéger les applications web contre les attaques XSS et injections.</p>
        </div>

        <!-- Master Toggle -->
        <div class="master-toggle" id="master-toggle">
            <div class="toggle-icon" id="toggle-icon">
                <span id="toggle-emoji">🔴</span>
            </div>
            <div class="toggle-info">
                <h2 id="toggle-title">WAF Désactivé</h2>
                <p id="toggle-desc">Activez le pare-feu pour protéger les applications</p>
            </div>
            <label class="switch">
                <input type="checkbox" id="waf-enabled" <?= $waf['enabled'] ? 'checked' : '' ?>>
                <span class="slider"></span>
            </label>
        </div>

        <!-- Rules -->
        <div class="rules-section">
            <div class="section-title">📋 Règles de Filtrage</div>

            <!-- Script Rule -->
            <div class="rule-card" id="rule-script">
                <div class="rule-header">
                    <div class="rule-icon script">⚡</div>
                    <div>
                        <div class="rule-title">Balises &lt;script&gt;</div>
                        <div class="rule-desc">Protection contre l'injection de scripts JavaScript</div>
                    </div>
                </div>
                <div class="rule-options">
                    <div class="rule-option" data-rule="rule_strip_script" id="opt-strip-script">
                        <div class="option-radio"></div>
                        <span class="option-label">Supprimer</span>
                        <span class="option-badge badge-strip">strip</span>
                    </div>
                    <div class="rule-option" data-rule="rule_detect_script" id="opt-detect-script">
                        <div class="option-radio"></div>
                        <span class="option-label">Détecter & Bloquer</span>
                        <span class="option-badge badge-detect">block</span>
                    </div>
                </div>
            </div>

            <!-- Script Rule (Case Sensitive) -->
            <div class="rule-card" id="rule-script-case">
                <div class="rule-header">
                    <div class="rule-icon script">⚡</div>
                    <div>
                        <div class="rule-title">Balises &lt;script&gt; (Sensible à la casse)</div>
                        <div class="rule-desc">Ne détecte que le texte exact (bypass avec &lt;ScRiPt&gt;)</div>
                    </div>
                </div>
                <div class="rule-options">
                    <div class="rule-option" data-rule="rule_strip_script_case" id="opt-strip-script-case">
                        <div class="option-radio"></div>
                        <span class="option-label">Supprimer</span>
                        <span class="option-badge badge-strip">strip</span>
                    </div>
                    <div class="rule-option" data-rule="rule_detect_script_case" id="opt-detect-script-case">
                        <div class="option-radio"></div>
                        <span class="option-label">Détecter & Bloquer</span>
                        <span class="option-badge badge-detect">block</span>
                    </div>
                </div>
            </div>

            <!-- Event Attributes Rule -->
            <div class="rule-card" id="rule-events">
                <div class="rule-header">
                    <div class="rule-icon event">🎯</div>
                    <div>
                        <div class="rule-title">Attributs Événementiels (on*)</div>
                        <div class="rule-desc">Bloque onclick, onerror, onload et autres gestionnaires d'événements</div>
                    </div>
                </div>
                <div class="rule-options">
                    <div class="rule-option" data-rule="rule_strip_events" id="opt-strip-events">
                        <div class="option-radio"></div>
                        <span class="option-label">Supprimer</span>
                        <span class="option-badge badge-strip">strip</span>
                    </div>
                    <div class="rule-option" data-rule="rule_detect_events" id="opt-detect-events">
                        <div class="option-radio"></div>
                        <span class="option-label">Détecter & Bloquer</span>
                        <span class="option-badge badge-detect">block</span>
                    </div>
                </div>
            </div>

            <!-- Iframe Rule -->
            <div class="rule-card" id="rule-iframe">
                <div class="rule-header">
                    <div class="rule-icon iframe">🖼️</div>
                    <div>
                        <div class="rule-title">Balises &lt;iframe&gt;</div>
                        <div class="rule-desc">Empêche l'injection de cadres intégrés malveillants</div>
                    </div>
                </div>
                <div class="rule-options">
                    <div class="rule-option" data-rule="rule_strip_iframe" id="opt-strip-iframe">
                        <div class="option-radio"></div>
                        <span class="option-label">Supprimer</span>
                        <span class="option-badge badge-strip">strip</span>
                    </div>
                    <div class="rule-option" data-rule="rule_detect_iframe" id="opt-detect-iframe">
                        <div class="option-radio"></div>
                        <span class="option-label">Détecter & Bloquer</span>
                        <span class="option-badge badge-detect">block</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sites shortcuts -->
        <div class="sites-section">
            <div class="section-title">🌐 Sites Disponibles</div>
            <div class="sites-grid">
                <a class="site-card" href="/xss_reflected_1/" target="_top">
                    <div class="site-icon" style="background: rgba(99,102,241,0.15);">🛒</div>
                    <div class="site-info">
                        <h3>ElectroShop</h3>
                        <p>XSS Reflected – Niveau 1</p>
                    </div>
                </a>
                <a class="site-card" href="/xss_reflected_2/" target="_top">
                    <div class="site-icon" style="background: rgba(236,72,153,0.15);">🕹️</div>
                    <div class="site-info">
                        <h3>NeonArcade</h3>
                        <p>XSS Reflected – Niveau 2</p>
                    </div>
                </a>
                <a class="site-card" href="/xss_stored_1/" target="_top">
                    <div class="site-icon" style="background: rgba(16,185,129,0.15);">💬</div>
                    <div class="site-info">
                        <h3>CyberBoard Forum</h3>
                        <p>XSS Stored – Niveau 1</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Logs -->
        <div class="logs-section">
            <div class="logs-header">
                <div class="section-title">📊 Journal des Détections</div>
                <button class="btn-clear-logs" id="btn-clear-logs">Vider les logs</button>
            </div>
            <div class="logs-container" id="logs-container">
                <div class="log-empty" id="log-empty">Aucune activité détectée pour le moment.</div>
            </div>
        </div>

        <!-- Status bar -->
        <div class="status-bar">
            <div class="status-dot" id="status-dot"></div>
            <div class="status-text">
                <strong>WAF Engine v1.0</strong> · Protection en temps réel des applications CTF
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast"></div>

    <script>
        // --- State ---
        let config = <?= json_encode($waf) ?>;

        // --- DOM refs ---
        const masterToggle = document.getElementById('master-toggle');
        const wafEnabled = document.getElementById('waf-enabled');
        const toggleIcon = document.getElementById('toggle-icon');
        const toggleEmoji = document.getElementById('toggle-emoji');
        const toggleTitle = document.getElementById('toggle-title');
        const toggleDesc = document.getElementById('toggle-desc');
        const statusDot = document.getElementById('status-dot');
        const logsContainer = document.getElementById('logs-container');
        const logEmpty = document.getElementById('log-empty');
        const toast = document.getElementById('toast');

        // --- API ---
        async function saveConfig(updates) {
            try {
                const resp = await fetch('/waf/waf_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(updates),
                });
                config = await resp.json();
                updateUI();
                showToast('✅ Configuration sauvegardée', 'success');
            } catch (e) {
                showToast('❌ Erreur de sauvegarde', 'error');
            }
        }

        // --- UI update ---
        function updateUI() {
            const on = config.enabled;

            // Master toggle
            masterToggle.classList.toggle('active', on);
            toggleIcon.className = 'toggle-icon ' + (on ? 'on' : 'off');
            toggleEmoji.textContent = on ? '🟢' : '🔴';
            toggleTitle.textContent = on ? 'WAF Activé' : 'WAF Désactivé';
            toggleDesc.textContent = on
                ? 'Le pare-feu filtre activement les requêtes'
                : 'Activez le pare-feu pour protéger les applications';
            wafEnabled.checked = on;
            statusDot.className = 'status-dot ' + (on ? 'on' : 'off');

            // Rule cards
            document.querySelectorAll('.rule-card').forEach(card => {
                card.classList.toggle('enabled', on);
            });

            // Rule options
            document.querySelectorAll('.rule-option').forEach(opt => {
                const rule = opt.dataset.rule;
                const isStrip = rule.includes('strip');
                const isDetect = rule.includes('detect');
                const active = config[rule];

                opt.classList.remove('active-strip', 'active-detect');
                if (active) {
                    opt.classList.add(isStrip ? 'active-strip' : 'active-detect');
                }
            });

            // Logs
            renderLogs();

            // Notify parent (navigator) of WAF status change
            if (window.parent !== window) {
                window.parent.postMessage({
                    type: 'WAF_STATUS_UPDATE',
                    enabled: on
                }, '*');
            }
        }

        function renderLogs() {
            const logs = config.log || [];
            if (logs.length === 0) {
                logsContainer.innerHTML = '<div class="log-empty">Aucune activité détectée pour le moment.</div>';
                return;
            }

            logsContainer.innerHTML = logs.map(log => {
                const isDetect = log.rule.includes('detect');
                const tagClass = isDetect ? 'detect' : 'strip';
                const tagLabel = isDetect ? 'BLOQUÉ' : 'NETTOYÉ';
                return `
                    <div class="log-entry">
                        <span class="log-time">${log.time}</span>
                        <span class="log-tag ${tagClass}">${tagLabel}</span>
                        <span class="log-msg"><strong>${log.param}</strong> : ${escapeHtml(log.value)}</span>
                    </div>
                `;
            }).reverse().join('');
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function showToast(msg, type) {
            toast.textContent = msg;
            toast.className = 'toast ' + type + ' show';
            setTimeout(() => toast.classList.remove('show'), 2500);
        }

        // --- Events ---
        wafEnabled.addEventListener('change', () => {
            saveConfig({ enabled: wafEnabled.checked });
        });

        document.querySelectorAll('.rule-option').forEach(opt => {
            opt.addEventListener('click', () => {
                if (!config.enabled) return;

                const rule = opt.dataset.rule;
                const currentlyActive = config[rule];

                // Build update: toggle this option
                const update = {};
                update[rule] = !currentlyActive;

                // If activating, deactivate the other mode of the same rule group
                if (!currentlyActive) {
                    const isStrip = rule.includes('strip');
                    const counterpart = isStrip
                        ? rule.replace('strip', 'detect')
                        : rule.replace('detect', 'strip');
                    update[counterpart] = false;
                }

                saveConfig(update);
            });
        });

        document.getElementById('btn-clear-logs').addEventListener('click', () => {
            saveConfig({ clear_log: true });
        });

        // Handle navigation to sites via target _top with proper URL mapping
        document.querySelectorAll('.site-card').forEach(card => {
            card.addEventListener('click', (e) => {
                e.preventDefault();
                const href = card.getAttribute('href');
                // Navigate the parent page to load the site in the emulator
                if (window.parent !== window) {
                    window.parent.location.href = '/?url=' + encodeURIComponent(href);
                } else {
                    window.location.href = href;
                }
            });
        });

        // --- Init ---
        updateUI();

        // Refresh logs periodically
        setInterval(async () => {
            try {
                const resp = await fetch('/waf/waf_api.php');
                config = await resp.json();
                renderLogs();

                // Keep status dot in sync
                const on = config.enabled;
                statusDot.className = 'status-dot ' + (on ? 'on' : 'off');
            } catch(e) {}
        }, 5000);
    </script>
</body>
</html>
