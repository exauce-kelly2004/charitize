<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription ONG - Charitize</title>
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom responsive CSS (includes Poppins font) -->
    <link rel="stylesheet" href="assets/css/responsive.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-red: #dc3545;
            --dark-black: #343a40;
            --light-white: #ffffff;
        }
        body {
            background: linear-gradient(135deg, var(--light-white), #f8f9fa);
        }
        .register-box {
            background: var(--light-white);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: var(--primary-red);
            border-color: var(--primary-red);
        }
        .btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .navbar-dark {
            background-color: var(--dark-black) !important;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .register-box {
                margin: 1rem;
                width: auto;
            }
            .card-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .register-box {
                margin: 0.5rem;
                box-shadow: none;
                border-radius: 0;
            }
            .card-body {
                padding: 1rem;
            }
            .form-group {
                margin-bottom: 1rem;
            }
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
    <?php
    session_start();
    require_once 'config.php';

    $success = false;
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération et validation des données
        $nom = sanitize($_POST['nom']);
        $nom_officiel = sanitize($_POST['nom_officiel']);
        $adresse = sanitize($_POST['adresse']);
        $localisation = sanitize($_POST['localisation']);
        $telephone = sanitize($_POST['telephone']);
        $email = sanitize($_POST['email']);
        $domaine = sanitize($_POST['domaine']);
        $responsable = sanitize($_POST['responsable']);
        $description = sanitize($_POST['description']);
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Gestion de l'upload du logo
        $logoPath = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/logos/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = uniqid() . '_' . basename($_FILES['logo']['name']);
            $targetFile = $uploadDir . $fileName;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileType, $allowedTypes) && $_FILES['logo']['size'] <= 2 * 1024 * 1024) {
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
                    $logoPath = $targetFile;
                } else {
                    $error = "Erreur lors de l'upload du logo.";
                }
            } else {
                $error = "Format de fichier non supporté ou taille trop grande (max 2MB).";
            }
        }

        // Gestion de l'upload de la photo du responsable
        $responsablePhotoPath = '';
        if (isset($_FILES['responsable_photo']) && $_FILES['responsable_photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/responsables/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = uniqid() . '_' . basename($_FILES['responsable_photo']['name']);
            $targetFile = $uploadDir . $fileName;
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileType, $allowedTypes) && $_FILES['responsable_photo']['size'] <= 2 * 1024 * 1024) {
                if (move_uploaded_file($_FILES['responsable_photo']['tmp_name'], $targetFile)) {
                    $responsablePhotoPath = $targetFile;
                } else {
                    $error = "Erreur lors de l'upload de la photo du responsable.";
                }
            } else {
                $error = "Format de fichier non supporté ou taille trop grande pour la photo du responsable (max 2MB).";
            }
        }

        // Validation basique
        if (empty($nom) || empty($email) || empty($domaine) || empty($password) || empty($confirmPassword)) {
            $error = "Veuillez remplir tous les champs obligatoires.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Adresse email invalide.";
        } elseif ($password !== $confirmPassword) {
            $error = "Les mots de passe ne correspondent pas.";
        } else {
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id_ong FROM ong WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Cette adresse email est déjà utilisée.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insertion
                $stmt = $pdo->prepare("INSERT INTO ong (nom, nom_officiel, adresse, localisation, telephone, email, mot_de_passe, domaine, responsable, description, logo_image, responsable_photo, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'En attente')");
                if ($stmt->execute([$nom, $nom_officiel, $adresse, $localisation, $telephone, $email, $hashedPassword, $domaine, $responsable, $description, $logoPath, $responsablePhotoPath])) {
                    // Connexion automatique après inscription
                    $ong_id = $pdo->lastInsertId();
                    $_SESSION['ong_id'] = $ong_id;
                    $_SESSION['ong_nom'] = $nom;
                    $_SESSION['ong_email'] = $email;
                    $_SESSION['ong_statut'] = 'En attente';

                    redirect('ong_dashboard.php');
                } else {
                    $error = "Erreur lors de l'inscription. Veuillez réessayer.";
                }
            }
        }
    }
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hands-helping text-red"></i> Charitize
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search.php">Rechercher</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ong_register.php">S'inscrire</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <?php if ($success): ?>
                    <div class="alert alert-success text-center">
                        <h4><i class="fas fa-check-circle"></i> Inscription réussie !</h4>
                        <p>Votre demande d'inscription a été envoyée. Elle sera examinée par nos administrateurs dans les plus brefs délais.</p>
                        <p>Une fois validée, vous pourrez accéder à votre espace ONG pour gérer vos projets.</p>
                        <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title"><i class="fas fa-user-plus"></i> Inscription d'une ONG</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nom">Nom de l'ONG *</label>
                                            <input type="text" name="nom" id="nom" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nom_officiel">Nom officiel</label>
                                            <input type="text" name="nom_officiel" id="nom_officiel" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email *</label>
                                            <input type="email" name="email" id="email" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="password">Mot de passe *</label>
                                            <input type="password" name="password" id="password" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="confirm_password">Confirmer le mot de passe *</label>
                                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="telephone">Téléphone</label>
                                            <input type="text" name="telephone" id="telephone" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="localisation">Localisation (Cotonou)</label>
                                            <input type="text" name="localisation" id="localisation" class="form-control" placeholder="Ex: Akpakpa, Fidjrossè...">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="domaine">Domaine d'intervention *</label>
                                            <select name="domaine" id="domaine" class="form-control" required>
                                                <option value="">Sélectionnez un domaine</option>
                                                <option value="Santé">Santé</option>
                                                <option value="Éducation">Éducation</option>
                                                <option value="Environnement">Environnement</option>
                                                <option value="Droits de l'homme">Droits de l'homme</option>
                                                <option value="Développement économique">Développement économique</option>
                                                <option value="Culture">Culture</option>
                                                <option value="Sport">Sport</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="responsable">Responsable</label>
                                            <input type="text" name="responsable" id="responsable" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="responsable_photo">Photo du responsable</label>
                                            <input type="file" name="responsable_photo" id="responsable_photo" class="form-control" accept="image/*">
                                            <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF. Taille max : 2MB.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="adresse">Adresse</label>
                                            <textarea name="adresse" id="adresse" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="logo">Logo de l'ONG</label>
                                            <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                                            <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF. Taille max : 2MB.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane"></i> Soumettre l'inscription
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>