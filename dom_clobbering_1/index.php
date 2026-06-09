<?php
// Support des iframes cross-domain
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}
session_start();

// WAF Middleware
require_once $_SERVER['DOCUMENT_ROOT'] . '/waf/waf_middleware.php';

$comments = $_SESSION['dom_clobbering_comments'] ?? [];
if (!empty($comments) && is_string($comments[0])) {
    $comments = array_map(function ($c) {
        return ['icon' => 'message-square', 'text' => $c];
    }, $comments);
    $_SESSION['dom_clobbering_comments'] = $comments;
}


if (isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    $icon = str_replace(['<', '>'], '', $_POST['icon'] ?? 'message-square');

    $comments[] = ['icon' => $icon, 'text' => $comment];
    $_SESSION['dom_clobbering_comments'] = $comments;
}

if (isset($_GET['reset'])) {
    unset($_SESSION['dom_clobbering_comments']);
    header("Location: /dom_clobbering_1/");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeNotes - Secure Note Taking</title>
    <link rel="icon" href="/dom_clobbering_1/assets/images/favicon.png" type="image/png">
    <link href="/dom_clobbering_1/assets/css/style.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script>window.__PHPSESSID = "<?= session_id() ?>";</script>
    <script src="/navigator/iframe_session.js"></script>
</head>

<body>
    <div class="container">
        <header>
            <h1>SafeNotes</h1>
        </header>
        <main>
            <div class="notes-list">
                <?php foreach ($comments as $c): ?>
                    <div class="note">
                        <div class="note-icon"><i data-lucide="<?= $c['icon'] ?>"></i></div>
                        <div class="note-content"><?= htmlspecialchars($c['text']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="POST" action="/dom_clobbering_1/">
                <div class="icon-selector">
                    <p class="icon-selector-title">Choisissez un icône :</p>
                    <input type="hidden" name="icon" id="selected-icon" value="message-square">
                    <div class="icon-grid" id="icon-grid">
                        <!-- Filled by JS -->
                    </div>
                </div>
                <textarea name="comment" placeholder="Laissez une note... HTML autorisé, scripts bloqués."
                    required></textarea>
                <button type="submit">Ajouter la note</button>
            </form>
            <a href="?reset=1" class="reset-link">Réinitialiser les notes</a>
        </main>
    </div>

    <!-- DOM Clobbering Vulnerability -->
    <script>
        // Setup Icon Grid
        const icons = ["activity", "alert-circle", "alert-triangle", "archive", "arrow-right", "at-sign", "award", "bar-chart", "battery", "bell", "book", "bookmark", "box", "briefcase", "calendar", "camera", "check", "check-circle", "chevron-down", "clipboard", "clock", "cloud", "code", "coffee", "compass", "cpu", "credit-card", "crosshair", "database", "edit", "eye", "file", "file-text", "flag", "folder", "gift", "globe", "hash", "heart", "help-circle", "home", "image", "info", "key", "layers", "layout", "link", "lock", "mail", "map", "message-square", "monitor", "moon", "music", "navigation", "paperclip", "pie-chart", "play", "plus", "power", "printer", "radio", "refresh-cw", "save", "search", "send", "settings", "share-2", "shield", "shopping-cart", "smartphone", "smile", "speaker", "star", "sun", "tag", "target", "terminal", "thumbs-up", "trash-2", "trending-up", "truck", "tv", "type", "umbrella", "unlock", "upload", "user", "users", "video", "volume-2", "wifi", "zap"];
        const grid = document.getElementById('icon-grid');
        const hiddenInput = document.getElementById('selected-icon');
        icons.forEach(icon => {
            const div = document.createElement('div');
            div.className = 'icon-item' + (icon === 'message-square' ? ' selected' : '');
            div.innerHTML = `<i data-lucide="${icon}"></i>`;
            div.onclick = function () {
                document.querySelectorAll('.icon-item').forEach(el => el.classList.remove('selected'));
                div.classList.add('selected');
                hiddenInput.value = icon;
            };
            grid.appendChild(div);
        });
        lucide.createIcons();

        // Plugin de statistiques (chargement asynchrone)
        if (window.analyticsPluginUrl) {
            let pluginUrl = window.analyticsPluginUrl;

            console.log("Chargement du plugin depuis :", pluginUrl);
            let script = document.createElement("script");
            script.src = pluginUrl;
            document.body.appendChild(script);
        }

        // Initialisation des icônes Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        function sendUrlToParent() {
            window.parent.postMessage({
                type: "URL_CHANGE",
                url: window.location.href
            }, "*");
        }
        // envoi initial
        sendUrlToParent();
        // capture navigation classique
        window.addEventListener("load", sendUrlToParent);
    </script>
</body>

</html>