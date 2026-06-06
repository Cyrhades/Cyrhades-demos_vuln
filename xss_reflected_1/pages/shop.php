<?php
// site/pages/shop.php
// Main shop page with product grid
?>
<div class="hero">
    <div class="hero-content">
        <h1 class="hero-title">La meilleure technologie.<br><span>Pour tous.</span></h1>
        <p class="hero-text">Découvrez nos derniers produits<br>aux meilleurs prix.</p>
        <div class="hero-buttons">
            <a href="#" class="btn-primary">Acheter</a>
            <a href="#" class="btn-secondary">Voir les offres</a>
        </div>
    </div>
    <div class="hero-image-container">
        <img src="/xss_reflected_1/assets/images/slide.png" alt="Hero products" class="hero-image">
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">Meilleures catégories</h2>
    <a href="#" class="section-link">Tout voir</a>
</div>

<div class="products-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <img src="/xss_reflected_1/assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            <div class="product-info">
                <h3 class="product-title">
                    <?= htmlspecialchars($product['name']) ?>
                </h3>
                <div class="product-price">
                    <?= $product['price'] ?>
                </div>
                <a href="#" class="btn-buy">Ajouter au panier</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>