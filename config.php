<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'charitize_v2'); // Remplacez par le nom de votre base de données
define('DB_USER', 'root'); // Utilisateur par défaut XAMPP
define('DB_PASS', ''); // Mot de passe vide par défaut

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Assure la présence de la colonne pour la photo du responsable (migration automatique mineure)
    $columnCheck = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'ong' AND COLUMN_NAME = 'responsable_photo'");
    $columnCheck->execute([DB_NAME]);
    if ($columnCheck->fetchColumn() == 0) {
        $pdo->exec("ALTER TABLE ong ADD COLUMN responsable_photo VARCHAR(255) NULL");
    }
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Fonction pour nettoyer les entrées
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Fonction pour vérifier si l'utilisateur est connecté (admin)
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Fonction pour rediriger
function redirect($url) {
    header("Location: $url");
    exit();
}
?>