<div class="login-container">
    <h2>Connexion</h2>
    <?php if (isset($loginError)): ?>
        <div
            style="padding: 0.75rem; margin-bottom: 1rem; background: #fee2e2; border: 1px solid #ef4444; border-radius: 0.375rem; color: #991b1b; text-align: center;">
            <?= htmlspecialchars($loginError) ?>
        </div>
    <?php endif; ?>

    <details
        style="margin-bottom: 1rem; padding: 0.5rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 0.375rem; font-size: 0.85rem; color: #475569; cursor: pointer;">
        <summary style="font-weight: bold; outline: none;">Afficher les identifiants de test</summary>
        <div style="margin-top: 0.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
            <div>
                <strong>Email :</strong> admin@neonarcade.local<br>
                <strong>Mot de passe :</strong> neonarcade
            </div>
            <button type="button"
                onclick="document.querySelector('input[name=\'email\']').value='admin@neonarcade.local'; document.querySelector('input[name=\'password\']').value='neonarcade';"
                style="padding: 0.25rem 0.5rem; background: #2563eb; color: white; border: none; border-radius: 0.25rem; cursor: pointer; align-self: flex-start; font-size: 0.8rem;">Remplir
                les champs</button>
        </div>
    </details>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="votre@email.com" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn-login">Se connecter</button>
    </form>
    <p style="text-align: center; margin-top: 1.5rem; color: #64748b; font-size: 0.9rem;">
        <a href="/xss_reflected_2/" style="color: var(--primary); text-decoration: none;">Retour à l'accueil</a>
    </p>
</div>