<?php
// db/init.php
$dbDir = __DIR__;
$dbPath = $dbDir . '/forum.sqlite';

try {
    // Crée le dossier s'il n'existe pas (par sécurité)
    if (!file_exists($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $dbExists = file_exists($dbPath);
    
    // Connexion à SQLite (créera le fichier si inexistant)
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Initialisation si la BDD est nouvelle
    if (!$dbExists) {
        $db->exec("
            CREATE TABLE IF NOT EXISTS posts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                author TEXT NOT NULL,
                message TEXT NOT NULL,
                date DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Insertion de messages par défaut pour simuler de l'activité
        $db->exec("
            INSERT INTO posts (author, message, date) 
            VALUES ('Admin', 'Bienvenue sur CyberBoard ! Rappel : pas de scripts malveillants ici.', datetime('now', '-2 days'))
        ");
        $db->exec("
            INSERT INTO posts (author, message, date) 
            VALUES ('xX_H4ck3r_Xx', 'J''ai trouvé une nouvelle vuln sur le serveur de test. Je la posterai plus tard.', datetime('now', '-1 days'))
        ");
    }
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage() . "<br>Vérifiez les permissions en écriture sur le dossier " . $dbDir);
}
?>
