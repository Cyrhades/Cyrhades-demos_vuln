<?php
session_start();
// demo_hack/index.php
// Point d'entrée principal de l'émulateur.

// On récupère l'URL initiale passée en paramètre, ou on redirige par défaut vers la démo ecommerce
$initialUrl = $_GET['url'] ?? '/xss_reflected_1/';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browser Emulator</title>
    <!-- Styles de l'émulateur (inlined pour robustesse cross-origin/iframe) -->
    <style>
        #emulator-navigator {
            display: flex;
            width: 100%;
            height: 50px;
            background: #222222;
            border-bottom: 1px solid #444;
            align-items: center;
            padding: 0 15px;
            box-sizing: border-box;
            gap: 10px;
            font-family: system-ui, -apple-system, sans-serif;
            position: relative;
            z-index: 100;
        }

        #emulator-navigator i,
        #emulator-navigator svg {
            color: #888;
            width: 20px;
            height: 20px;
            cursor: pointer;
            transition: color 0.2s;
        }

        #emulator-navigator i:hover,
        #emulator-navigator svg:hover {
            color: #ccc;
        }

        #emulator-navigator .fb-url {
            flex: 1;
            background: #1a1a1a;
            border: 1px solid #555;
            padding: 6px 12px;
            color: #fff;
            font-family: 'Consolas', monospace;
            font-size: 14px;
            border-radius: 4px;
            outline: none;
            transition: all 0.2s;
        }

        #emulator-navigator .fb-url:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        .bookmarks-bar {
            display: flex;
            align-items: center;
            background: #1a1a1a;
            padding: 8px 15px;
            gap: 20px;
            border-bottom: 1px solid #333;
            font-family: system-ui, -apple-system, sans-serif;
            position: relative;
            z-index: 100;
        }

        .bookmark-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.2s ease;
            background: #2a2a2a;
            border: 1px solid #444;
        }

        .bookmark-item:hover {
            background: #3a3a3a;
            color: #fff;
            border-color: #555;
            transform: translateY(-1px);
        }

        .bookmark-icon {
            width: 16px;
            height: 16px;
            object-fit: contain;
        }

        #em-home-btn {
            color: #888;
            width: 20px;
            height: 20px;
            cursor: pointer;
            transition: color 0.2s;
        }

        /* WAF Shield Icon */
        #em-waf-btn {
            position: relative;
            color: #555;
            width: 20px;
            height: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #em-waf-btn:hover {
            color: #8b5cf6 !important;
            filter: drop-shadow(0 0 4px rgba(139, 92, 246, 0.4));
        }

        #em-waf-btn.waf-active {
            color: #10b981 !important;
            filter: drop-shadow(0 0 6px rgba(16, 185, 129, 0.5));
            animation: waf-pulse 2s ease-in-out infinite;
        }

        @keyframes waf-pulse {

            0%,
            100% {
                filter: drop-shadow(0 0 4px rgba(16, 185, 129, 0.3));
            }

            50% {
                filter: drop-shadow(0 0 8px rgba(16, 185, 129, 0.6));
            }
        }

        /* ============================================
           WAF Panel – Overlay dropdown
           ============================================ */

        .waf-panel-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 199;
        }

        .waf-panel-backdrop.visible {
            display: block;
        }

        .waf-panel {
            display: none;
            position: absolute;
            top: 50px;
            right: 30px;
            width: 750px;
            /* Élargi pour 2 colonnes */
            max-height: calc(100vh - 70px);
            background: #1a1a2e;
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 12px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(99, 102, 241, 0.1);
            z-index: 200;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #e2e8f0;
            animation: wafSlideIn 0.25s ease-out;
            /* Flex layout pour header fixe et body scrollable */
            flex-direction: column;
            overflow: hidden;
        }

        .waf-panel.visible {
            display: flex;
            /* Remplacé block par flex */
        }

        @keyframes wafSlideIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Arrow */
        .waf-panel-arrow {
            position: absolute;
            top: -6px;
            right: 14px;
            width: 12px;
            height: 12px;
            background: #1a1a2e;
            border-left: 1px solid rgba(99, 102, 241, 0.2);
            border-top: 1px solid rgba(99, 102, 241, 0.2);
            transform: rotate(45deg);
            z-index: 1;
        }

        /* Header */
        .waf-panel-header {
            padding: 14px 16px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            flex-shrink: 0;
            background: #1a1a2e;
            z-index: 2;
        }

        /* Body (2 colonnes) */
        .waf-panel-body {
            display: flex;
            flex-direction: row;
            overflow: hidden;
            flex: 1;
            min-height: 0;
        }

        .waf-panel-title-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .waf-panel-logo {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .waf-panel-title {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .waf-master-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0, 0, 0, 0.25);
            border-radius: 8px;
            padding: 8px 12px;
        }

        .waf-status-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            transition: color 0.3s;
        }

        .waf-status-label.on {
            color: #10b981;
        }

        /* Toggle switch (compact) */
        .waf-switch {
            position: relative;
            width: 40px;
            height: 22px;
            flex-shrink: 0;
        }

        .waf-switch input {
            display: none;
        }

        .waf-switch-slider {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: #374151;
            border-radius: 22px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .waf-switch-slider::before {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .waf-switch input:checked+.waf-switch-slider {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .waf-switch input:checked+.waf-switch-slider::before {
            transform: translateX(18px);
        }

        /* Rules */
        .waf-panel-rules {
            padding: 8px 0;
            flex: 1;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .waf-rule {
            padding: 10px 16px;
            transition: background 0.2s;
            opacity: 0.4;
            pointer-events: none;
        }

        .waf-rule.enabled {
            opacity: 1;
            pointer-events: all;
        }

        .waf-rule:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .waf-rule-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .waf-rule-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .waf-rule-name {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .waf-rule-desc {
            font-size: 0.65rem;
            color: #64748b;
            margin-top: 1px;
        }

        .waf-rule-btns {
            display: flex;
            gap: 6px;
            padding-left: 40px;
        }

        .waf-rule-btn {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            color: #94a3b8;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .waf-rule-btn:hover {
            background: rgba(0, 0, 0, 0.35);
        }

        .waf-btn-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            border: 2px solid #475569;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        /* Active states */
        .waf-rule-btn.active-strip {
            border-color: rgba(245, 158, 11, 0.4);
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .waf-rule-btn.active-strip .waf-btn-dot {
            border-color: #f59e0b;
            background: #f59e0b;
        }

        .waf-rule-btn.active-detect {
            border-color: rgba(239, 68, 68, 0.4);
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .waf-rule-btn.active-detect .waf-btn-dot {
            border-color: #ef4444;
            background: #ef4444;
        }

        /* Logs */
        .waf-panel-logs {
            padding: 10px 16px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .waf-logs-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .waf-logs-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .waf-logs-clear {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .waf-logs-clear:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .waf-logs-list {
            flex: 1;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 6px;
            min-height: 150px;
        }

        .waf-logs-list::-webkit-scrollbar {
            width: 4px;
        }

        .waf-logs-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .waf-logs-list::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 2px;
        }

        .waf-log-empty {
            padding: 12px;
            text-align: center;
            color: #475569;
            font-size: 0.72rem;
        }

        .waf-log-entry {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            font-size: 0.68rem;
        }

        .waf-log-entry:last-child {
            border-bottom: none;
        }

        .waf-log-time {
            color: #475569;
            font-family: 'Consolas', monospace;
            font-size: 0.65rem;
            flex-shrink: 0;
        }

        .waf-log-tag {
            font-size: 0.55rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 1px 4px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .waf-log-tag.strip {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .waf-log-tag.detect {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        .waf-log-msg {
            color: #94a3b8;
            font-family: 'Consolas', monospace;
            font-size: 0.65rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Panel scrollbar */
        .waf-panel::-webkit-scrollbar {
            width: 4px;
        }

        .waf-panel::-webkit-scrollbar-track {
            background: transparent;
        }

        .waf-panel::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 2px;
        }
    </style>
    <!-- Icônes Lucide -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        /* On s'assure que la fenêtre prend tout l'espace sans scroll global */
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            background: #ffffff;
            display: flex;
            flex-direction: column;
        }

        /* L'iframe prend tout l'espace restant sous la barre d'URL */
        #browser-iframe {
            width: 100%;
            flex: 1;
            border: none;
            display: block;
        }
    </style>
</head>

<body>
    <!-- Barre de favoris (uniquement sur la page d'accueil) -->
    <?php if (empty($_GET['url']) || $_GET['url'] === '/'): ?>
    <div id="bookmarks-bar" class="bookmarks-bar">
        <a href="#" data-url="/xss_reflected_1/" class="bookmark-item">
            <img src="/xss_reflected_1/assets/images/favicon.png" class="bookmark-icon" alt="icon">
            <span>ElectroShop</span>
        </a>
        <a href="#" data-url="/xss_reflected_2/" class="bookmark-item">
            <img src="/xss_reflected_2/assets/images/favicon.png" class="bookmark-icon" alt="icon">
            <span>NEON⚡ARCADE</span>
        </a>
        <a href="#" data-url="/xss_stored_1/" class="bookmark-item">
            <img src="/xss_stored_1/assets/images/favicon.png" class="bookmark-icon" alt="icon">
            <span>CyberBoard</span>
        </a>
        <a href="#" data-url="/dom_clobbering_1/" class="bookmark-item">
            <img src="/dom_clobbering_1/assets/images/favicon.png" class="bookmark-icon" alt="icon">
            <span>SafeNotes</span>
        </a>
    </div>
    <?php endif; ?>

    <!-- Inclusion de la barre d'URL -->
    <?php include __DIR__ . '/navigator/emulator.php'; ?>

    <!-- Panneau de configuration WAF (overlay) -->
    <div id="waf-panel" class="waf-panel" style="display:none;">
        <div class="waf-panel-arrow"></div>
        <div class="waf-panel-header">
            <div class="waf-panel-title-row">
                <img src="/waf/waf_logo.png" alt="WAF" class="waf-panel-logo">
                <span class="waf-panel-title">Web Application Firewall</span>
            </div>
            <div class="waf-master-row">
                <span class="waf-status-label" id="waf-status-label">Désactivé</span>
                <label class="waf-switch">
                    <input type="checkbox" id="waf-master-toggle">
                    <span class="waf-switch-slider"></span>
                </label>
            </div>
        </div>

        <div class="waf-panel-body">
            <div class="waf-panel-rules" id="waf-rules-list">
                <!-- Rule: <script> -->
                <div class="waf-rule" data-strip="rule_strip_script" data-detect="rule_detect_script">
                    <div class="waf-rule-info">
                        <span class="waf-rule-icon" style="background:rgba(239,68,68,0.15);color:#ef4444;">⚡</span>
                        <div>
                            <div class="waf-rule-name">Balises &lt;script&gt;</div>
                            <div class="waf-rule-desc">Injection de scripts JavaScript</div>
                        </div>
                    </div>
                    <div class="waf-rule-btns">
                        <button class="waf-rule-btn waf-btn-strip" data-rule="rule_strip_script"
                            title="Supprimer silencieusement">
                            <span class="waf-btn-dot"></span>Strip
                        </button>
                        <button class="waf-rule-btn waf-btn-detect" data-rule="rule_detect_script"
                            title="Détecter et bloquer">
                            <span class="waf-btn-dot"></span>Block
                        </button>
                    </div>
                </div>

                <!-- Rule: <script> (Case Sensitive) -->
                <div class="waf-rule" data-strip="rule_strip_script_case" data-detect="rule_detect_script_case">
                    <div class="waf-rule-info">
                        <span class="waf-rule-icon" style="background:rgba(239,68,68,0.15);color:#ef4444;">⚡</span>
                        <div>
                            <div class="waf-rule-name">Balises &lt;script&gt; (Casse)</div>
                            <div class="waf-rule-desc">Sensible à la casse (bypass avec &lt;ScRiPt&gt;)</div>
                        </div>
                    </div>
                    <div class="waf-rule-btns">
                        <button class="waf-rule-btn waf-btn-strip" data-rule="rule_strip_script_case"
                            title="Supprimer silencieusement">
                            <span class="waf-btn-dot"></span>Strip
                        </button>
                        <button class="waf-rule-btn waf-btn-detect" data-rule="rule_detect_script_case"
                            title="Détecter et bloquer">
                            <span class="waf-btn-dot"></span>Block
                        </button>
                    </div>
                </div>

                <!-- Rule: on* events -->
                <div class="waf-rule" data-strip="rule_strip_events" data-detect="rule_detect_events">
                    <div class="waf-rule-info">
                        <span class="waf-rule-icon" style="background:rgba(245,158,11,0.15);color:#f59e0b;">🎯</span>
                        <div>
                            <div class="waf-rule-name">Attributs on*</div>
                            <div class="waf-rule-desc">onclick, onerror, onload…</div>
                        </div>
                    </div>
                    <div class="waf-rule-btns">
                        <button class="waf-rule-btn waf-btn-strip" data-rule="rule_strip_events"
                            title="Supprimer silencieusement">
                            <span class="waf-btn-dot"></span>Strip
                        </button>
                        <button class="waf-rule-btn waf-btn-detect" data-rule="rule_detect_events"
                            title="Détecter et bloquer">
                            <span class="waf-btn-dot"></span>Block
                        </button>
                    </div>
                </div>

                <!-- Rule: <iframe> -->
                <div class="waf-rule" data-strip="rule_strip_iframe" data-detect="rule_detect_iframe">
                    <div class="waf-rule-info">
                        <span class="waf-rule-icon" style="background:rgba(99,102,241,0.15);color:#6366f1;">🖼️</span>
                        <div>
                            <div class="waf-rule-name">Balises &lt;iframe&gt;</div>
                            <div class="waf-rule-desc">Cadres intégrés malveillants</div>
                        </div>
                    </div>
                    <div class="waf-rule-btns">
                        <button class="waf-rule-btn waf-btn-strip" data-rule="rule_strip_iframe"
                            title="Supprimer silencieusement">
                            <span class="waf-btn-dot"></span>Strip
                        </button>
                        <button class="waf-rule-btn waf-btn-detect" data-rule="rule_detect_iframe"
                            title="Détecter et bloquer">
                            <span class="waf-btn-dot"></span>Block
                        </button>
                    </div>
                </div>
            </div>

            <!-- Logs summary -->
            <div class="waf-panel-logs" id="waf-panel-logs">
                <div class="waf-logs-header">
                    <span class="waf-logs-title">📊 Journal</span>
                    <button class="waf-logs-clear" id="waf-clear-logs">Vider</button>
                </div>
                <div class="waf-logs-list" id="waf-logs-list">
                    <div class="waf-log-empty">Aucune activité.</div>
                </div>
            </div>
            <!-- End of waf-panel-logs -->
        </div>
        <!-- End of waf-panel-body -->
    </div>
    <!-- End of waf-panel -->

    <!-- Fond semi-transparent pour fermer le panel -->
    <div id="waf-panel-backdrop" class="waf-panel-backdrop" style="display:none;"></div>

    <!-- Le vrai site est chargé ici -->
    <iframe id="browser-iframe" src="<?= htmlspecialchars($initialUrl) ?>"></iframe>

    <!-- Script gérant la synchronisation entre l'iframe et la barre d'URL -->
    <script src="/navigator/navigator.js"></script>
</body>

</html>