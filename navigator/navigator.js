document.addEventListener('DOMContentLoaded', () => {
    const emulator = document.getElementById('emulator-navigator');
    const input = document.getElementById('em-url-input');
    const iframe = document.getElementById('browser-iframe');
    const wafBtn = document.getElementById('em-waf-btn');
    const wafPanel = document.getElementById('waf-panel');
    const wafBackdrop = document.getElementById('waf-panel-backdrop');

    if (!emulator || !iframe || !input) return;

    // Dictionnaire de mapping entre le chemin réel et le faux domaine
    const urlMappings = {
        '/xss_reflected_1': 'http://electroshop.local',
        '/xss_reflected_2': 'http://neonarcade.local',
        '/xss_stored_1': 'http://forum.cyberboard.local',
        '/dom_clobbering_1': 'http://safenotes.local',
    };

    // Transforme une vraie URL (chemin) en fausse URL (domaine)
    function virtualizeUrl(realPath) {
        for (const [real, virtual] of Object.entries(urlMappings)) {
            if (realPath.startsWith(real)) {
                return realPath.replace(real, virtual);
            }
        }
        return null; // fallback
    }

    // Transforme une fausse URL saisie par l'utilisateur en vrai chemin
    function resolveVirtualUrl(virtualUrl) {
        for (const [real, virtual] of Object.entries(urlMappings)) {
            if (virtualUrl.startsWith(virtual)) {
                return virtualUrl.replace(virtual, real);
            }
        }
        return null;
    }

    // Décode uniquement certains caractères spécifiques pour le rendu visuel dans la barre
    // Cela permet aux payloads XSS (", <, >) d'être lisibles, tout en gardant l'encodage strict (%, &, (, ), !, etc.)
    function formatUrlForDisplay(url) {
        return url.replace(/%22/gi, '"')
            .replace(/%3C/gi, '<')
            .replace(/%3E/gi, '>')
            .replace(/%20/g, ' ');
    }

    // ============================================
    // WAF Panel Logic
    // ============================================
    let wafConfig = { enabled: false };

    function updateWafIcon(enabled) {
        if (wafBtn) {
            if (enabled) {
                wafBtn.classList.add('waf-active');
                wafBtn.setAttribute('title', 'WAF Activé – Cliquer pour configurer');
            } else {
                wafBtn.classList.remove('waf-active');
                wafBtn.setAttribute('title', 'WAF Désactivé – Cliquer pour configurer');
            }
        }
    }

    function toggleWafPanel() {
        if (!wafPanel) return;
        const isOpen = wafPanel.style.display === 'flex';
        if (isOpen) {
            closeWafPanel();
        } else {
            openWafPanel();
        }
    }

    function openWafPanel() {
        if (!wafPanel) return;
        wafPanel.style.display = 'flex';
        wafPanel.classList.add('visible');
        if (wafBackdrop) {
            wafBackdrop.style.display = 'block';
            wafBackdrop.classList.add('visible');
        }
        refreshWafConfig();
    }

    function closeWafPanel() {
        if (!wafPanel) return;
        wafPanel.style.display = 'none';
        wafPanel.classList.remove('visible');
        if (wafBackdrop) {
            wafBackdrop.style.display = 'none';
            wafBackdrop.classList.remove('visible');
        }
    }

    // Fetch and render WAF config
    async function refreshWafConfig() {
        try {
            const resp = await fetch('/waf/waf_api.php', { cache: 'no-store' });
            wafConfig = await resp.json();
            renderWafPanel();
        } catch (e) {
            console.error("Erreur WAF API", e);
        }
    }

    // Save config changes
    async function saveWafConfig(updates) {
        try {
            const resp = await fetch('/waf/waf_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updates),
            });
            wafConfig = await resp.json();
            renderWafPanel();
            updateWafIcon(wafConfig.enabled);
        } catch (e) {
            console.error("Erreur WAF save", e);
        }
    }

    // Render panel state
    function renderWafPanel() {
        const on = wafConfig.enabled;
        updateWafIcon(on);

        // Master toggle
        const masterToggle = document.getElementById('waf-master-toggle');
        const statusLabel = document.getElementById('waf-status-label');
        if (masterToggle) masterToggle.checked = on;
        if (statusLabel) {
            statusLabel.textContent = on ? 'Activé' : 'Désactivé';
            statusLabel.classList.toggle('on', on);
        }

        // Rules enabled/disabled
        document.querySelectorAll('.waf-rule').forEach(rule => {
            rule.classList.toggle('enabled', on);
        });

        // Rule button states
        document.querySelectorAll('.waf-rule-btn').forEach(btn => {
            const rule = btn.dataset.rule;
            const isStrip = rule.includes('strip');
            btn.classList.remove('active-strip', 'active-detect');
            if (wafConfig[rule]) {
                btn.classList.add(isStrip ? 'active-strip' : 'active-detect');
            }
        });

        // Logs
        renderWafLogs();
    }

    function renderWafLogs() {
        const logsList = document.getElementById('waf-logs-list');
        if (!logsList) return;
        const logs = wafConfig.log || [];
        if (logs.length === 0) {
            logsList.innerHTML = '<div class="waf-log-empty">Aucune activité.</div>';
            return;
        }
        logsList.innerHTML = logs.slice().reverse().map(log => {
            const isDetect = log.rule.includes('detect');
            return `<div class="waf-log-entry">
                <span class="waf-log-time">${log.time}</span>
                <span class="waf-log-tag ${isDetect ? 'detect' : 'strip'}">${isDetect ? 'BLOCK' : 'STRIP'}</span>
                <span class="waf-log-msg">${escapeHtml(log.param)}: ${escapeHtml(log.value)}</span>
            </div>`;
        }).join('');
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // --- WAF Panel Events ---

    // Master toggle
    const masterToggle = document.getElementById('waf-master-toggle');
    if (masterToggle) {
        masterToggle.addEventListener('change', () => {
            saveWafConfig({ enabled: masterToggle.checked });
        });
    }

    // Rule buttons
    document.querySelectorAll('.waf-rule-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (!wafConfig.enabled) return;
            const rule = btn.dataset.rule;
            const currentlyActive = wafConfig[rule];
            const update = {};
            update[rule] = !currentlyActive;
            // Si on active, désactiver l'autre mode du même groupe
            if (!currentlyActive) {
                const isStrip = rule.includes('strip');
                const counterpart = isStrip
                    ? rule.replace('strip', 'detect')
                    : rule.replace('detect', 'strip');
                update[counterpart] = false;
            }
            saveWafConfig(update);
        });
    });

    // Clear logs
    const clearLogsBtn = document.getElementById('waf-clear-logs');
    if (clearLogsBtn) {
        clearLogsBtn.addEventListener('click', () => {
            saveWafConfig({ clear_log: true });
        });
    }

    // Close backdrop
    if (wafBackdrop) {
        wafBackdrop.addEventListener('click', closeWafPanel);
    }

    // Fetch initial WAF status
    fetch('/waf/waf_api.php')
        .then(r => r.json())
        .then(data => {
            wafConfig = data;
            updateWafIcon(data.enabled);
        })
        .catch(() => { });

    // ============================================
    // Navigator Logic (URL bar, iframe sync)
    // ============================================

    // Met à jour la barre d'URL quand l'iframe charge une nouvelle page
    iframe.addEventListener('load', () => {
        try {
            const cw = iframe.contentWindow;
            const cd = cw.document;
            // On ajoute le hash pour bien capturer les ancres (ex: #)
            const realPath = cw.location.pathname + cw.location.search + cw.location.hash;

            // On met à jour l'affichage avec la fausse URL partiellement décodée
            const virtualUrl = virtualizeUrl(realPath);
            if (virtualUrl) {
                input.value = formatUrlForDisplay(virtualUrl);
            }

            // Récupération du titre et du favicon pour le parent (WinBox)
            const pageTitle = cd.title || 'Browser Emulator';
            const iconLink = cd.querySelector('link[rel="icon"], link[rel="shortcut icon"]');

            if (iconLink && window.parent !== window) {
                const faviconUrl = iconLink.href; // Retourne l'URL absolue

                // On télécharge le favicon pour le convertir en base64 (Data URI)
                fetch(faviconUrl)
                    .then(response => response.blob())
                    .then(blob => {
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            window.parent.postMessage({
                                type: 'EMULATOR_PAGE_UPDATE',
                                title: pageTitle,
                                favicon: reader.result // Format data:image/png;base64,...
                            }, '*');
                        };
                        reader.readAsDataURL(blob);
                    })
                    .catch(err => {
                        console.error("Erreur lors de la conversion du favicon en base64", err);
                        // Envoi du titre uniquement si erreur
                        window.parent.postMessage({
                            type: 'EMULATOR_PAGE_UPDATE',
                            title: pageTitle,
                            favicon: ''
                        }, '*');
                    });
            } else if (window.parent !== window) {
                // Pas de favicon, envoi du titre uniquement
                window.parent.postMessage({
                    type: 'EMULATOR_PAGE_UPDATE',
                    title: pageTitle,
                    favicon: ''
                }, '*');
            }

        } catch (e) {
            console.error("Impossible d'accéder au contenu de l'iframe", e);
        }
    });

    // Écoute de la touche Entrée pour naviguer dans l'iframe
    input.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            let targetUrl = input.value;

            // On résout le faux domaine en vrai chemin serveur
            targetUrl = resolveVirtualUrl(targetUrl);
            if (!targetUrl) {
                alert("URL invalide, attention cette interface est limité aux démonstrations !");
                return;
            }
            // Si c'est un chemin relatif sans slash initial, on le résout par rapport au dossier courant
            if (!targetUrl.startsWith('http') && !targetUrl.startsWith('/')) {
                const currentPath = iframe.contentWindow.location.pathname;
                const dir = currentPath.substring(0, currentPath.lastIndexOf('/'));
                targetUrl = dir + '/' + targetUrl;
            }
            iframe.src = targetUrl;
        }
    });

    // Boutons de la barre (délégation d'événements)
    emulator.addEventListener("click", (e) => {
        if (e.target.closest('#em-home-btn')) {
            try {
                const pathParts = iframe.contentWindow.location.pathname.split('/');
                const demoRoot = '/' + pathParts[1] + '/';
                iframe.src = demoRoot;
            } catch (err) {
                iframe.src = '/xss_reflected_1/';
            }
        } else if (e.target.closest('#em-waf-btn')) {
            // Toggle WAF panel overlay
            toggleWafPanel();
        } else if (e.target.closest('#em-external-btn')) {
            try {
                // Ouvre l'URL réelle de l'iframe dans un nouvel onglet du vrai navigateur
                window.open(iframe.contentWindow.location.href, '_blank');
            } catch (err) {
                console.error("Impossible d'ouvrir le lien externe", err);
            }
        }
    });

    // Initialise les icônes lucide
    if (typeof lucide !== 'undefined') {
        lucide.createIcons({
            root: emulator
        });
    }

    // Gestion des clics sur la barre de favoris
    const bookmarksBar = document.getElementById('bookmarks-bar');
    if (bookmarksBar) {
        bookmarksBar.addEventListener('click', (e) => {
            const item = e.target.closest('.bookmark-item');
            if (item) {
                e.preventDefault();
                const targetUrl = item.getAttribute('data-url');
                if (targetUrl) {
                    iframe.src = targetUrl;
                }
            }
        });
    }
});