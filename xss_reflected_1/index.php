<?php
// Support des iframes cross-domain : on accepte l'ID de session via l'URL
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}
session_start();

// WAF Middleware — applique les règles de filtrage configurées
require_once $_SERVER['DOCUMENT_ROOT'] . '/waf/waf_middleware.php';

if (isset($_GET['logout'])) {
    unset($_SESSION['xss_reflected_1']);
    header('Location: ./');
    exit();
}

$isLoggedIn = (bool) ($_SESSION['xss_reflected_1']['logged'] ?? false);
$userEmail = $_SESSION['xss_reflected_1']['user'] ?? '';

$page = $_GET['page'] ?? 'shop';
if ($page === 'login') {
    if ($isLoggedIn) {
        header('Location: ./');
        exit();
    }
    if (sizeof($_POST)) {
        if (!empty($_POST['email']) && !empty($_POST['email'])) {
            if ($_POST['email'] === 'admin@shopshop.local' && $_POST['password'] === 'shopshop') {
                $_SESSION['xss_reflected_1'] = ['logged' => true, 'user' => 'Admin'];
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
// Get search query from URL
$query = $_GET['q'] ?? '';

// Mock Product Data
$products = [
    ['id' => 1, 'name' => 'Smartphone Pro X', 'price' => '999 €', 'image' => 'smartphone.jpg'],
    ['id' => 2, 'name' => 'Laptop UltraSlim', 'price' => '1299 €', 'image' => 'laptop.jpg'],
    ['id' => 3, 'name' => 'Casque NoiseCancel', 'price' => '249 €', 'image' => 'casque.jpg'],
    ['id' => 4, 'name' => 'Montre Connectée', 'price' => '199 €', 'image' => 'montre.jpg'],
    ['id' => 5, 'name' => 'Tablette Graphique', 'price' => '349 €', 'image' => 'tablette.jpg'],
    ['id' => 6, 'name' => 'Enceinte Bluetooth', 'price' => '89 €', 'image' => 'enceinte.jpg'],
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroShop</title>
    <link rel="icon" href="/xss_reflected_1/assets/images/favicon.png" type="image/png">
    <link href="/xss_reflected_1/assets/css/style.css" rel="stylesheet">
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