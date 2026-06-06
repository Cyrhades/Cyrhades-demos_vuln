<?php
// site/pages/search.php
// Search results page - VULNERABLE TO XSS

if (!empty($query)) {
    echo '<div class="search-results-header">';
    echo '<h2 style="margin:0; font-size: 1.25rem;">Résultats de recherche pour : ' . $query . '</h2>';
    echo '<p style="margin-top: 0.5rem; color: #64748b;">0 produits trouvés</p>';
    echo '</div>';

    echo '<div style="text-align: center; padding: 4rem; color: #94a3b8;">';
    echo '<i data-lucide="search-x" style="width: 64px; height: 64px; margin-bottom: 1rem; opacity: 0.5;"></i>';
    echo '<p>Aucun produit ne correspond à votre recherche.</p>';
    echo '<a href="/xss_reflected_1/" style="color: #2563eb; text-decoration: none; margin-top: 1rem; display: inline-block;">Retour à la boutique</a>';
    echo '</div>';
}
