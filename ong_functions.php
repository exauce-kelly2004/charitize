<?php
// Fonction pour vérifier si une ONG est connectée
function isOngLoggedIn() {
    return isset($_SESSION['ong_id']);
}

// Fonction pour rediriger les ONG non connectées
function requireOngLogin() {
    if (!isOngLoggedIn()) {
        header("Location: ong_login.php");
        exit();
    }
}
?>