<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validation
    if (empty($nom) || empty($email) || empty($password) || empty($role)) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: admin_list.php");
        exit();
    }

    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id_admin FROM administrateur WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Cet email est déjà utilisé.";
        header("Location: admin_list.php");
        exit();
    }

    // Insérer le nouvel admin
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO administrateur (nom, email, password, role, date_creation) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt->execute([$nom, $email, $hashed_password, $role])) {
        $_SESSION['success'] = "Administrateur ajouté avec succès.";
    } else {
        $_SESSION['error'] = "Erreur lors de l'ajout de l'administrateur.";
    }

    header("Location: admin_list.php");
    exit();
} else {
    header("Location: admin_list.php");
    exit();
}
?>