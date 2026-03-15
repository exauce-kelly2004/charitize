<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord ONG - Charitize</title>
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
            .small-box h3 {
                font-size: 1.5rem;
            }
            .small-box p {
                font-size: 0.9rem;
            }
            .card-title {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .col-lg-4 {
                margin-bottom: 1rem;
            }
            .small-box {
                margin-bottom: 1rem;
            }
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        .sidebar-toggle {
            cursor: pointer;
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
    $ong_statut = $ong['statut'];

    // Statistiques des projets
    $total_projets = $pdo->query("SELECT COUNT(*) FROM projet WHERE id_ong = $ong_id")->fetchColumn();
    $projets_en_cours = $pdo->query("SELECT COUNT(*) FROM projet WHERE id_ong = $ong_id AND statut = 'En cours'")->fetchColumn();
    $projets_termines = $pdo->query("SELECT COUNT(*) FROM projet WHERE id_ong = $ong_id AND statut = 'Terminé'")->fetchColumn();

    // Récupérer les projets récents
    $stmt_projets = $pdo->prepare("SELECT * FROM projet WHERE id_ong = ? ORDER BY date_creation DESC LIMIT 5");
    $stmt_projets->execute([$ong_id]);
    $projets = $stmt_projets->fetchAll();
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
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="info">
                        <a href="#" class="d-block"><?php echo sanitize($ong['nom']); ?></a>
                        <small class="text-muted"><?php echo sanitize($ong['domaine']); ?></small>
                    </div>
                </div>
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column">
                        <li class="nav-item">
                            <a href="ong_dashboard.php" class="nav-link active">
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
                            <h1 class="m-0">Tableau de bord</h1>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <?php if ($ong_statut !== 'Validé'): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i>
                            Votre organisation est actuellement <strong><?php echo $ong_statut; ?></strong>. Certaines actions peuvent être limitées tant que votre statut n'est pas validé.
                        </div>
                    <?php endif; ?>

                    <!-- Statistiques -->
                    <div class="row">
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><?php echo $total_projets; ?></h3>
                                    <p>Total Projets</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><?php echo $projets_en_cours; ?></h3>
                                    <p>Projets en cours</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?php echo $projets_termines; ?></h3>
                                    <p>Projets terminés</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Projets récents -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Mes Projets Récents</h3>
                                    <div class="card-tools">
                                        <?php if ($ong_statut === 'Validé'): ?>
                                            <a href="ong_projet_add.php" class="btn btn-primary btn-sm">
                                                <i class="fas fa-plus"></i> Nouveau Projet
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="fas fa-plus"></i> Nouveau Projet
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($projets)): ?>
                                        <p class="text-muted">Aucun projet pour le moment.</p>
                                        <a href="ong_projet_add.php" class="btn btn-primary">Créer votre premier projet</a>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Titre</th>
                                                        <th>Domaine</th>
                                                        <th>Statut</th>
                                                        <th>Date début</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($projets as $projet): ?>
                                                        <tr>
                                                            <td><?php echo sanitize($projet['titre_projet']); ?></td>
                                                            <td><?php echo sanitize($projet['domaine']); ?></td>
                                                            <td>
                                                                <span class="badge badge-<?php echo $projet['statut'] === 'En cours' ? 'success' : ($projet['statut'] === 'Terminé' ? 'primary' : 'secondary'); ?>">
                                                                    <?php echo $projet['statut']; ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo $projet['date_debut'] ? date('d/m/Y', strtotime($projet['date_debut'])) : '-'; ?></td>
                                                            <td>
                                                                <a href="ong_projet_edit.php?id=<?php echo $projet['id_projet']; ?>" class="btn btn-sm btn-info">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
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
    <!-- Mobile enhancements -->
    <script src="assets/js/mobile-enhancements.js"></script>
</body>
</html>