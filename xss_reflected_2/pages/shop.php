<?php
// site/pages/shop.php
// Main shop page with product grid
?>
<div class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Toutes les soluces.<br><span>Pour vos jeux rétro.</span></h1>
        <p class="hero-text">Découvrez nos derniers guides<br>pour terminer vos jeux 80s.</p>
        <div class="hero-buttons">
            <a href="#" class="btn-primary">Lire les astuces</a>
            <a href="#" class="btn-secondary">Voir les guides</a>
        </div>
    </div>
    <div class="hero-image-container">
        <img src="/xss_reflected_2/assets/images/slide.png" alt="Hero retro" class="hero-image">
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">Derniers Articles</h2>
    <a href="#" class="section-link">Tout voir</a>
</div>

<div class="products-grid">
    <?php foreach ($articles as $article): ?>
        <div class="product-card">
            <div class="product-image">
                <img src="/xss_reflected_2/assets/images/<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['name']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            <div class="product-info">
                <h3 class="product-title">
                    <?= htmlspecialchars($article['name']) ?>
                </h3>
                <div class="product-price" style="color: var(--primary);">
                    <?= $article['price'] ?>
                </div>
                <a href="#" class="btn-buy">Lire l'article</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>