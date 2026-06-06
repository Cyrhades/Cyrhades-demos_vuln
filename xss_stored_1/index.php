<?php
// Support des iframes cross-domain : on accepte l'ID de session via l'URL
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}
// Initialisation de la session et de la base de données
session_start();

// WAF Middleware — applique les règles de filtrage configurées
require_once $_SERVER['DOCUMENT_ROOT'] . '/waf/waf_middleware.php';
// Désactiver le cache pour que l'iframe se mette bien à jour
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require_once __DIR__ . '/db/init.php';

if (isset($_GET['logout'])) {
    unset($_SESSION['xss_stored_1']);
    header('Location: ./');
    exit();
}

$isLoggedIn = (bool) ($_SESSION['xss_stored_1']['logged'] ?? false);
$userName = $_SESSION['xss_stored_1']['user'] ?? '';
$page = $_GET['page'] ?? 'thread';

if ($page === 'login') {
    if ($isLoggedIn) {
        header('Location: ./');
        exit();
    }
    if (sizeof($_POST)) {
        if (!empty($_POST['email']) && !empty($_POST['password'])) {
            if ($_POST['email'] === 'admin@cyberboard.local' && $_POST['password'] === 'cyberadmin') {
                $_SESSION['xss_stored_1'] = ['logged' => true, 'user' => 'Admin'];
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
} else {
    // Gestion de la suppression d'un message
    if (isset($_GET['delete_id']) && $userName === 'Admin') {
        $stmt = $db->prepare("DELETE FROM posts WHERE id = :id");
        $stmt->execute(['id' => $_GET['delete_id']]);
        header("Location: index.php?page=thread");
        exit;
    }

    // Gestion de l'ajout d'un message
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
        if (!$isLoggedIn) {
            die("Accès refusé : Vous devez être connecté.");
        }

        // Forcer l'auteur à être l'utilisateur connecté
        $author = $userName;
        $message = $_POST['message'];

        // FAILLE : Insertion directe sans aucun assainissement
        // Bien qu'on utilise des requêtes préparées (qui protègent de l'injection SQL),
        // on ne filtre pas les balises HTML, ce qui cause la faille XSS Stockée.
        $stmt = $db->prepare("INSERT INTO posts (author, message) VALUES (:author, :message)");
        $stmt->execute(['author' => $author, 'message' => $message]);

        // Redirection pour éviter de reposter lors d'un F5
        header("Location: index.php?page=thread");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberBoard - Hacker Forum</title>
    <link rel="icon" href="/xss_stored_1/assets/images/favicon.png" type="image/png">
    <link href="/xss_stored_1/assets/css/forum.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" type="text/javascript"></script>
    <script>window.__PHPSESSID = "<?= session_id() ?>";</script>
    <script src="/navigator/iframe_session.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="forum-container">
        <?php
        // Page routing
        if ($page === 'login' && !$isLoggedIn) {
            // Login page
            include __DIR__ . '/pages/login.php';
        } else {
            // Page par défaut du forum (Vulnérable)
            include __DIR__ . '/pages/thread.php';
        }
        ?>
    </div>

    <script>
        // Initialisation des icônes Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Notification à l'émulateur (WinBox parent)
        function sendUrlToParent() {
            if (window.parent !== window) {
                window.parent.postMessage({
                    type: "URL_CHANGE",
                    url: window.location.href
                }, "*");
            }
        }
        sendUrlToParent();
        window.addEventListener("load", sendUrlToParent);
    </script>
</body>

</html>