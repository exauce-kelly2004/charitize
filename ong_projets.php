<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets - Charitize ONG</title>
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
            .card-img-top {
                height: 150px !important;
            }
        }

        @media (max-width: 576px) {
            .col-md-6 {
                margin-bottom: 1rem;
            }
            .card-body {
                padding: 1rem;
            }
            .card-title {
                font-size: 1.1rem;
            }
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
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

    // Récupérer les projets de l'ONG
    $stmt = $pdo->prepare("SELECT * FROM projet WHERE id_ong = ? ORDER BY date_creation DESC");
    $stmt->execute([$ong_id]);
    $projets = $stmt->fetchAll();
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
                            <a href="ong_profil.php" class="nav-link">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Mon Profil</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="ong_projets.php" class="nav-link active">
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
                            <h1 class="m-0">Mes Projets</h1>
                        </div>
                        <div class="col-sm-6">
                            <a href="ong_projet_add.php" class="btn btn-primary float-right">
                                <i class="fas fa-plus"></i> Nouveau Projet
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <?php if (empty($projets)): ?>
                        <div class="card">
                            <div class="card-body text-center">
                                <p class="text-muted">Vous n'avez encore aucun projet.</p>
                                <a href="ong_projet_add.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Créer votre premier projet
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($projets as $projet): ?>
                                <div class="col-12 col-sm-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <?php if ($projet['image_projet'] && file_exists($projet['image_projet'])): ?>
                                            <img src="<?php echo $projet['image_projet']; ?>" alt="Image du projet" class="card-img-top">
                                        <?php endif; ?>
                                        <div class="card-header">
                                            <h5 class="card-title"><?php echo sanitize($projet['titre_projet']); ?></h5>
                                            <div class="card-tools">
                                                <a href="ong_projet_edit.php?id=<?php echo $projet['id_projet']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body d-flex flex-column">
                                            <p class="flex-grow-1"><?php echo substr(sanitize($projet['description']), 0, 150) . '...'; ?></p>
                                            <div class="row">
                                                <div class="col-6">
                                                    <strong>Domaine:</strong> <?php echo sanitize($projet['domaine']); ?><br>
                                                    <strong>Zone:</strong> <?php echo sanitize($projet['zone_intervention']); ?>
                                                </div>
                                                <div class="col-6">
                                                    <strong>Statut:</strong>
                                                    <span class="badge badge-<?php echo $projet['statut'] === 'En cours' ? 'success' : ($projet['statut'] === 'Terminé' ? 'primary' : 'secondary'); ?>">
                                                        <?php echo $projet['statut']; ?>
                                                    </span><br>
                                                    <strong>Budget:</strong> <?php echo $projet['budget'] ? number_format($projet['budget'], 0, ',', ' ') . ' FCFA' : '-'; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>