<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Charitize ONG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-red: #dc3545;
            --dark-black: #343a40;
            --light-white: #ffffff;
        }
        .main-sidebar {
            background-color: var(--dark-black) !important;
        }
        .brand-link {
            background-color: var(--primary-red) !important;
        }
        .btn-primary {
            background-color: var(--primary-red);
            border-color: var(--primary-red);
        }
        .btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .content-wrapper {
                margin-left: 0;
            }
            .main-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .main-sidebar.show {
                transform: translateX(0);
            }
            .form-group {
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {
            .col-md-6 {
                margin-bottom: 1rem;
            }
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .card-body {
                padding: 1rem;
            }
        }

        .current-logo {
            max-width: 200px;
            max-height: 150px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <?php
    session_start();
    require_once 'config.php';
    require_once 'ong_functions.php';

    requireOngLogin();

    $ong_id = $_SESSION['ong_id'];

    // Récupérer les infos de l'ONG
    $stmt = $pdo->prepare("SELECT * FROM ong WHERE id_ong = ?");
    $stmt->execute([$ong_id]);
    $ong = $stmt->fetch();

    $success = false;
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = sanitize($_POST['nom']);
        $nom_officiel = sanitize($_POST['nom_officiel']);
        $adresse = sanitize($_POST['adresse']);
        $localisation = sanitize($_POST['localisation']);
        $telephone = sanitize($_POST['telephone']);
        $domaine = sanitize($_POST['domaine']);
        $responsable = sanitize($_POST['responsable']);
        $description = sanitize($_POST['description']);

        // Gestion de l'upload du logo
        $logoPath = $ong['logo_image'];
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

        if (empty($error)) {
            $stmt = $pdo->prepare("UPDATE ong SET nom = ?, nom_officiel = ?, adresse = ?, localisation = ?, telephone = ?, domaine = ?, responsable = ?, description = ?, logo_image = ? WHERE id_ong = ?");
            if ($stmt->execute([$nom, $nom_officiel, $adresse, $localisation, $telephone, $domaine, $responsable, $description, $logoPath, $ong_id])) {
                $success = true;
                // Recharger les données
                $stmt = $pdo->prepare("SELECT * FROM ong WHERE id_ong = ?");
                $stmt->execute([$ong_id]);
                $ong = $stmt->fetch();
            } else {
                $error = "Erreur lors de la mise à jour.";
            }
        }
    }
    ?>

    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="ong_logout.php">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="ong_dashboard.php" class="brand-link">
                <span class="brand-text font-weight-light">Charitize ONG</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column">
                        <li class="nav-item">
                            <a href="ong_dashboard.php" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Tableau de bord</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="ong_profil.php" class="nav-link active">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Mon Profil</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="ong_projets.php" class="nav-link">
                                <i class="nav-icon fas fa-project-diagram"></i>
                                <p>Mes Projets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="ong_projet_add.php" class="nav-link">
                                <i class="nav-icon fas fa-plus"></i>
                                <p>Ajouter Projet</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Mon Profil</h1>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check"></i> Profil mis à jour avec succès !
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Informations de l'ONG</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nom">Nom de l'ONG *</label>
                                            <input type="text" name="nom" id="nom" class="form-control" value="<?php echo sanitize($ong['nom']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nom_officiel">Nom officiel</label>
                                            <input type="text" name="nom_officiel" id="nom_officiel" class="form-control" value="<?php echo sanitize($ong['nom_officiel']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" name="email" id="email" class="form-control" value="<?php echo sanitize($ong['email']); ?>" readonly>
                                            <small class="form-text text-muted">L'email ne peut pas être modifié.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="telephone">Téléphone</label>
                                            <input type="text" name="telephone" id="telephone" class="form-control" value="<?php echo sanitize($ong['telephone']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="localisation">Localisation (Cotonou)</label>
                                            <input type="text" name="localisation" id="localisation" class="form-control" value="<?php echo sanitize($ong['localisation']); ?>" placeholder="Ex: Akpakpa, Fidjrossè...">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="domaine">Domaine d'intervention</label>
                                            <select name="domaine" id="domaine" class="form-control">
                                                <option value="">Sélectionnez un domaine</option>
                                                <option value="Santé" <?php echo ($ong['domaine'] === 'Santé') ? 'selected' : ''; ?>>Santé</option>
                                                <option value="Éducation" <?php echo ($ong['domaine'] === 'Éducation') ? 'selected' : ''; ?>>Éducation</option>
                                                <option value="Environnement" <?php echo ($ong['domaine'] === 'Environnement') ? 'selected' : ''; ?>>Environnement</option>
                                                <option value="Droits de l'homme" <?php echo ($ong['domaine'] === 'Droits de l\'homme') ? 'selected' : ''; ?>>Droits de l'homme</option>
                                                <option value="Développement économique" <?php echo ($ong['domaine'] === 'Développement économique') ? 'selected' : ''; ?>>Développement économique</option>
                                                <option value="Culture" <?php echo ($ong['domaine'] === 'Culture') ? 'selected' : ''; ?>>Culture</option>
                                                <option value="Sport" <?php echo ($ong['domaine'] === 'Sport') ? 'selected' : ''; ?>>Sport</option>
                                                <option value="Autre" <?php echo ($ong['domaine'] === 'Autre') ? 'selected' : ''; ?>>Autre</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="responsable">Responsable</label>
                                            <input type="text" name="responsable" id="responsable" class="form-control" value="<?php echo sanitize($ong['responsable']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="logo">Logo de l'ONG</label>
                                            <?php if ($ong['logo_image']): ?>
                                                <div class="mb-2">
                                                    <img src="<?php echo sanitize($ong['logo_image']); ?>" alt="Logo actuel" class="img-thumbnail" style="max-width: 150px;">
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                                            <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF. Taille max : 2MB. Laissez vide pour garder le logo actuel.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="adresse">Adresse</label>
                                            <textarea name="adresse" id="adresse" class="form-control" rows="3"><?php echo sanitize($ong['adresse']); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="4" placeholder="Présentez votre ONG et ses objectifs..."><?php echo sanitize($ong['description']); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Mettre à jour le profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>