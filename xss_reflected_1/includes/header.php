<?php
// site/includes/header.php
// Site header with navigation, search, and user menu
?>
<header class="store-header">
    <a href="/xss_reflected_1/" class="store-brand">
        <img src="/xss_reflected_1/assets/images/logo.png" alt="ElectroShop Logo" style="max-height: 50px; width: auto;">
    </a>

    <?php if ($page !== 'login'): ?>
        <form method="GET" class="search-form">
            <input type="text" name="q" placeholder="Rechercher des produits..." class="search-input" value="<?= htmlspecialchars($_GET['q']??'') ?>">
            <button type="submit" class="search-btn">
                <i data-lucide="search"></i>
            </button>
        </form>
    <?php else: ?>
        <div style="flex: 1;"></div>
    <?php endif; ?>

    <div class="header-actions">
        <?php if ($isLoggedIn): ?>
            <div class="user-info">
                <i data-lucide="user" style="color: var(--primary);"></i>
                <span><?= htmlspecialchars($userEmail) ?></span>
                <a href="?logout=1" style="color: #ef4444; text-decoration: none; font-size: 0.85rem; margin-left: 0.5rem;">Déconnexion</a>
            </div>
        <?php else: ?>
            <a href="?page=login" class="action-item">
                <i data-lucide="user"></i> Compte
            </a>
        <?php endif; ?>

        <a href="#" class="action-item">
            <i data-lucide="shopping-cart"></i> Panier
            <span class="cart-badge">2</span>
        </a>
    </div>
</header>

<nav class="main-nav">
    <a href="#" class="nav-link active">Accueil</a>
    <a href="#" class="nav-link">Catégories <i data-lucide="chevron-down" style="width: 16px; height: 16px;"></i></a>
    <a href="#" class="nav-link">Nouveautés</a>
    <a href="#" class="nav-link">Promotions</a>
    <a href="#" class="nav-link">Assistance</a>
</nav>