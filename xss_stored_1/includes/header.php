<?php
// site/includes/header.php
?>
<header class="cyber-header">
    <div class="logo">
        <i data-lucide="terminal"></i>
        <span>CyberBoard</span>
    </div>
    <div class="nav-links" style="display: flex; align-items: center; gap: 20px;">
        <a href="/xss_stored_1"><i data-lucide="message-square"></i> Discussions</a>
        <?php if ($isLoggedIn): ?>
            <div style="display: flex; align-items: center; gap: 10px; color: var(--accent-color);">
                <i data-lucide="user"></i>
                <span style="font-family: 'Share Tech Mono', monospace;"><?= htmlspecialchars($userName) ?></span>
            </div>
            <a href="?logout=1" style="color: var(--danger-color);"><i data-lucide="log-out"></i> Déconnexion</a>
        <?php else: ?>
            <a href="?page=login"><i data-lucide="log-in"></i> Connexion</a>
        <?php endif; ?>
    </div>  
</header>