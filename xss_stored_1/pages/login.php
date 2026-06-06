<div class="reply-section" style="max-width: 500px; margin: 0 auto;">
    <h3><i data-lucide="shield-alert"></i> Authentification</h3>
    <?php if (isset($loginError)): ?>
        <div
            style="padding: 10px; margin-bottom: 20px; background: rgba(248, 81, 73, 0.1); border: 1px solid var(--danger-color); border-radius: 6px; color: var(--danger-color); text-align: center;">
            <?= htmlspecialchars($loginError) ?>
        </div>
    <?php endif; ?>

    <details
        style="margin-bottom: 20px; padding: 10px; background: var(--header-bg); border: 1px dashed var(--border-color); border-radius: 6px; font-size: 13px; color: #8b949e; cursor: pointer;">
        <summary style="font-weight: 600; outline: none;">Identifiants de test</summary>
        <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 10px;">
            <div>
                <strong>Email :</strong> admin@cyberboard.local<br>
                <strong>Mot de passe :</strong> cyberadmin
            </div>
            <button type="button"
                onclick="document.querySelector('input[name=\'email\']').value='admin@cyberboard.local'; document.querySelector('input[name=\'password\']').value='cyberadmin';"
                style="padding: 0.25rem 0.5rem; background: #2563eb; color: white; border: none; border-radius: 0.25rem; cursor: pointer; align-self: flex-start; font-size: 0.8rem;">Remplir
                les champs</button>
        </div>
    </details>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="hacker@cyberboard.local" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-submit" style="width: 100%; justify-content: center;">
            <i data-lucide="log-in"></i> Connexion
        </button>
    </form>
</div>