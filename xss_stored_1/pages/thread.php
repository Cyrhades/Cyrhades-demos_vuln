<?php
// Récupération des messages
$stmt = $db->query("SELECT * FROM posts ORDER BY date ASC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="forum-title">Thread: Vulnérabilités Web 2026</div>

<div class="thread-list">
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <div class="post-header">
                <div class="post-author <?= (strtolower($post['author']) === 'admin') ? 'author-admin' : '' ?>">
                    <i data-lucide="<?= (strtolower($post['author']) === 'admin') ? 'shield' : 'user' ?>"></i>
                    <?= htmlspecialchars($post['author']) ?>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div class="post-date"><?= htmlspecialchars($post['date']) ?></div>
                    <?php if ($userName === 'Admin'): ?>
                        <a href="?page=thread&delete_id=<?= $post['id'] ?>"
                            style="color: var(--danger-color); display: flex; align-items: center;" title="Supprimer le message"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
                            <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- FAILLE XSS STOCKÉE : Le message est affiché tel quel, sans htmlspecialchars() -->
            <div class="post-content"><?= $post['message'] ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="reply-section">
    <h3><i data-lucide="terminal-square"></i> Répondre au Thread</h3>
    <?php if ($isLoggedIn): ?>
        <form method="POST">
            <div class="form-group">
                <label for="message">Message :</label>
                <textarea id="message" name="message"
                    placeholder="Tapez votre message ici... (Les balises HTML sont acceptées !)" required></textarea>
            </div>
            <button type="submit" class="btn-submit">
                <i data-lucide="send"></i> Envoyer
            </button>
        </form>
    <?php else: ?>
        <div
            style="padding: 20px; background: rgba(0, 255, 0, 0.05); border: 1px dashed var(--accent-color); border-radius: 6px; text-align: center;">
            <p style="margin-bottom: 15px;">Vous devez être authentifié pour participer à cette discussion.</p>
            <a href="?page=login" class="btn-submit"
                style="display: inline-flex; width: auto; justify-content: center; text-decoration: none;">
                <i data-lucide="log-in"></i> Se connecter
            </a>
        </div>
    <?php endif; ?>
</div>