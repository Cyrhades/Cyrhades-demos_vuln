<?php
// Support des iframes cross-domain : on accepte l'ID de session via l'URL
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}
session_start();

// WAF Middleware — applique les règles de filtrage configurées
require_once $_SERVER['DOCUMENT_ROOT'] . '/waf/waf_middleware.php';
if (isset($_GET['logout'])) {
    unset($_SESSION['xss_reflected_2']);
    header('Location: ./');
    exit();
}

$isLoggedIn = (bool) ($_SESSION['xss_reflected_2']['logged'] ?? false);
$userEmail = $_SESSION['xss_reflected_2']['user'] ?? '';
$page = $_GET['page'] ?? 'shop';
if ($page === 'login') {
    if ($isLoggedIn) {
        header('Location: ./');
        exit();
    }
    if (sizeof($_POST)) {
        if (!empty($_POST['email']) && !empty($_POST['email'])) {
            if ($_POST['email'] === 'admin@neonarcade.local' && $_POST['password'] === 'neonarcade') {
                $_SESSION['xss_reflected_2'] = ['logged' => true, 'user' => 'Admin'];
                session_write_close();
                $qs = isset($_GET['PHPSESSID']) ? '?PHPSESSID=' . $_GET['PHPSESSID'] : '';
                header('location:./' . $qs);
                exit();
            } else {
                $loginError = "Erreur d'identification";
            }
        } else {
            $loginError = 'Tous les champs sont obligatoires';
        }
    }
}
// Mock Articles Data
$articles = [
    ['id' => 1, 'name' => 'Neon Heist', 'price' => 'Guide Complet', 'image' => 'picture_1.png'],
    ['id' => 2, 'name' => 'Pixel Quest Valley', 'price' => 'Astuce', 'image' => 'picture_2.png'],
    ['id' => 3, 'name' => 'Maze Phantom', 'price' => 'Solution', 'image' => 'picture_3.png'],
    ['id' => 4, 'name' => 'Star Blaster X', 'price' => 'Tutoriel', 'image' => 'picture_4.png'],
    ['id' => 5, 'name' => 'Puzzle Power', 'price' => 'Guide Complet', 'image' => 'picture_5.png'],
    ['id' => 6, 'name' => 'Kingdom Frontier', 'price' => 'Solution', 'image' => 'picture_6.png'],
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEON⚡ARCADE</title>
    <link rel="icon" href="/xss_reflected_2/assets/images/favicon.png" type="image/png">
    <link href="/xss_reflected_2/assets/css/style.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" type="text/javascript"></script>
    <script>window.__PHPSESSID = "<?= session_id() ?>";</script>
    <script src="/navigator/iframe_session.js"></script>
</head>

<body>
    <div class="store-container">
        <?php include __DIR__ . '/includes/header.php'; ?>

        <?php
        // Page routing
        if ($page === 'login' && !$isLoggedIn) {
            // Login page
            include __DIR__ . '/pages/login.php';
        } else if (!empty($query)) {
            // Search results page (VULNERABLE)
            include __DIR__ . '/pages/search.php';
        } else {
            // Shop page (default)
            include __DIR__ . '/pages/shop.php';
        }
        ?>
    </div>
    <script>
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