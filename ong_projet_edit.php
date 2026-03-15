<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer Projet - Charitize ONG</title>
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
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
            .row .col-md-6 {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        .current-image {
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
    $projet = null;
    $success = false;
    $error = '';

    if (isset($_GET['id'])) {
        $projet_id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM projet WHERE id_projet = ? AND id_ong = ?");
        $stmt->execute([$projet_id, $ong_id]);
        $projet = $stmt->fetch();
    }

    if (!$projet) {
        header('Location: ong_projets.php');
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération et validation des données
        $titre_projet = sanitize($_POST['titre_projet']);
        $description = sanitize($_POST['description']);
        $domaine = sanitize($_POST['domaine']);
        $zone_intervention = sanitize($_POST['zone_intervention']);
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $budget = (float)$_POST['budget'];
        $statut = sanitize($_POST['statut']);

        // Gestion de l'upload d'image
        $image_projet = $projet['image_projet']; // Garder l'ancienne image par défaut
        if (isset($_FILES['image_projet']) && $_FILES['image_projet']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/projets/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['image_projet']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_extension, $allowed_extensions)) {
                if ($_FILES['image_projet']['size'] <= 2 * 1024 * 1024) { // 2MB max
                    // Supprimer l'ancienne image si elle existe
                    if ($projet['image_projet'] && file_exists($projet['image_projet'])) {
                        unlink($projet['image_projet']);
                    }

                    $new_filename = uniqid('projet_') . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;

                    if (move_uploaded_file($_FILES['image_projet']['tmp_name'], $upload_path)) {
                        $image_projet = $upload_path;
                    } else {
                        $error = "Erreur lors de l'upload de l'image.";
                    }
                } else {
                    $error = "L'image est trop volumineuse (max 2MB).";
                }
            } else {
                $error = "Format d'image non supporté (JPG, PNG, GIF uniquement).";
            }
        }

        // Validation basique
        if (empty($titre_projet) || empty($description) || empty($domaine)) {
            $error = "Veuillez remplir tous les champs obligatoires.";
        } elseif ($date_debut && $date_fin && strtotime($date_debut) > strtotime($date_fin)) {
            $error = "La date de début ne peut pas être après la date de fin.";
        } elseif (!$error) {
            // Mise à jour
            $stmt = $pdo->prepare("UPDATE projet SET titre_projet = ?, description = ?, domaine = ?, zone_intervention = ?, date_debut = ?, date_fin = ?, budget = ?, statut = ?, image_projet = ? WHERE id_projet = ? AND id_ong = ?");
            if ($stmt->execute([$titre_projet, $description, $domaine, $zone_intervention, $date_debut ?: null, $date_fin ?: null, $budget ?: null, $statut, $image_projet, $projet_id, $ong_id])) {
                $success = true;
                // Recharger les données du projet
                $stmt = $pdo->prepare("SELECT * FROM projet WHERE id_projet = ? AND id_ong = ?");
                $stmt->execute([$projet_id, $ong_id]);
                $projet = $stmt->fetch();
            } else {
                $error = "Erreur lors de la mise à jour du projet. Veuillez réessayer.";
            }
        }
    }
    ?>

    <div class="wrapper">
        <!-- Navbar -->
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

        <!-- Sidebar -->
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
                            <a href="ong_profil.php" class="nav-link">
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

        <!-- Content -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Éditer le Projet</h1>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <?php if ($success): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check"></i> Projet mis à jour avec succès !
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Informations du Projet</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="titre_projet">Titre du projet *</label>
                                                    <input type="text" name="titre_projet" id="titre_projet" class="form-control" required value="<?php echo sanitize($projet['titre_projet']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="domaine">Domaine *</label>
                                                    <select name="domaine" id="domaine" class="form-control" required>
                                                        <option value="">Sélectionnez un domaine</option>
                                                        <option value="Santé" <?php echo ($projet['domaine'] === 'Santé') ? 'selected' : ''; ?>>Santé</option>
                                                        <option value="Éducation" <?php echo ($projet['domaine'] === 'Éducation') ? 'selected' : ''; ?>>Éducation</option>
                                                        <option value="Environnement" <?php echo ($projet['domaine'] === 'Environnement') ? 'selected' : ''; ?>>Environnement</option>
                                                        <option value="Droits de l'homme" <?php echo ($projet['domaine'] === 'Droits de l\'homme') ? 'selected' : ''; ?>>Droits de l'homme</option>
                                                        <option value="Développement économique" <?php echo ($projet['domaine'] === 'Développement économique') ? 'selected' : ''; ?>>Développement économique</option>
                                                        <option value="Culture" <?php echo ($projet['domaine'] === 'Culture') ? 'selected' : ''; ?>>Culture</option>
                                                        <option value="Sport" <?php echo ($projet['domaine'] === 'Sport') ? 'selected' : ''; ?>>Sport</option>
                                                        <option value="Autre" <?php echo ($projet['domaine'] === 'Autre') ? 'selected' : ''; ?>>Autre</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="zone_intervention">Zone d'intervention</label>
                                                    <input type="text" name="zone_intervention" id="zone_intervention" class="form-control" value="<?php echo sanitize($projet['zone_intervention']); ?>" placeholder="Quartier ou zone de Cotonou">
                                                </div>
                                                <div class="form-group">
                                                    <label for="budget">Budget (FCFA)</label>
                                                    <input type="number" name="budget" id="budget" class="form-control" min="0" step="0.01" value="<?php echo $projet['budget']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="date_debut">Date de début</label>
                                                    <input type="date" name="date_debut" id="date_debut" class="form-control" value="<?php echo $projet['date_debut']; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="date_fin">Date de fin prévue</label>
                                                    <input type="date" name="date_fin" id="date_fin" class="form-control" value="<?php echo $projet['date_fin']; ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="statut">Statut</label>
                                                    <select name="statut" id="statut" class="form-control">
                                                        <option value="En préparation" <?php echo ($projet['statut'] === 'En préparation') ? 'selected' : ''; ?>>En préparation</option>
                                                        <option value="En cours" <?php echo ($projet['statut'] === 'En cours') ? 'selected' : ''; ?>>En cours</option>
                                                        <option value="Terminé" <?php echo ($projet['statut'] === 'Terminé') ? 'selected' : ''; ?>>Terminé</option>
                                                        <option value="Annulé" <?php echo ($projet['statut'] === 'Annulé') ? 'selected' : ''; ?>>Annulé</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="image_projet">Image du projet</label>
                                                    <input type="file" name="image_projet" id="image_projet" class="form-control" accept="image/*">
                                                    <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF. Taille maximale : 2MB</small>
                                                    <?php if ($projet['image_projet'] && file_exists($projet['image_projet'])): ?>
                                                        <div class="mt-2">
                                                            <img src="<?php echo $projet['image_projet']; ?>" alt="Image actuelle" class="img-thumbnail" style="max-height: 100px;">
                                                            <p class="text-muted small">Image actuelle - Laissez vide pour garder la même</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description du projet *</label>
                                            <textarea name="description" id="description" class="form-control" rows="5" required placeholder="Décrivez votre projet en détail..."><?php echo sanitize($projet['description']); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Mettre à jour le projet
                                            </button>
                                            <a href="ong_projets.php" class="btn btn-secondary ml-2">
                                                <i class="fas fa-arrow-left"></i> Retour à mes projets
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>