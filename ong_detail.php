<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails ONG - Charitize</title>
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
        .navbar-dark {
            background-color: var(--dark-black) !important;
        }
        .btn-primary {
            background-color: var(--primary-red);
            border-color: var(--primary-red);
        }
        .btn-primary:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .card-header {
            background-color: var(--dark-black);
            color: var(--light-white);
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .card-img-top {
                height: 120px !important;
            }
            .card-title {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .col-md-8 {
                padding-bottom: 2rem;
            }
            .col-md-4 {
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

        .card-img-top {
            transition: transform 0.3s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
    <?php
    session_start();
    require_once 'config.php';

    $ong = null;
    $projets = [];

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM ong WHERE id_ong = ? AND statut = 'Validé'");
        $stmt->execute([$id]);
        $ong = $stmt->fetch();

        if ($ong) {
            $stmt_projets = $pdo->prepare("SELECT * FROM projet WHERE id_ong = ? ORDER BY date_creation DESC");
            $stmt_projets->execute([$id]);
            $projets = $stmt_projets->fetchAll();
        }
    }

    if (!$ong) {
        header("Location: index.php");
        exit();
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
                        <a class="nav-link" href="ong_register.php">S'inscrire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Administration</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-building"></i> <?php echo sanitize($ong['nom']); ?></h3>
                    </div>
                    <div class="card-body">
                        <?php if ($ong['logo_image']): ?>
                            <img src="<?php echo sanitize($ong['logo_image']); ?>" alt="Logo" class="img-fluid mb-3" style="max-width: 200px;">
                        <?php endif; ?>

                        <h5>Description</h5>
                        <p><?php echo nl2br(sanitize($ong['description'])); ?></p>

                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informations</h5>
                                <p><strong>Nom officiel:</strong> <?php echo sanitize($ong['nom_officiel']); ?></p>
                                <p><strong>Domaine:</strong> <?php echo sanitize($ong['domaine']); ?></p>
                                <p><strong>Localisation:</strong> <?php echo sanitize($ong['localisation']); ?></p>
                                <p><strong>Responsable:</strong> <?php echo sanitize($ong['responsable']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Contact</h5>
                                <p><strong>Téléphone:</strong> <?php echo sanitize($ong['telephone']); ?></p>
                                <p><strong>Email:</strong> <a href="mailto:<?php echo sanitize($ong['email']); ?>"><?php echo sanitize($ong['email']); ?></a></p>
                                <p><strong>Adresse:</strong> <?php echo nl2br(sanitize($ong['adresse'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-project-diagram"></i> Projets (<?php echo count($projets); ?>)</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($projets)): ?>
                            <p class="text-muted">Aucun projet pour le moment.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($projets as $projet): ?>
                                    <li class="list-group-item">
                                        <strong><?php echo sanitize($projet['titre_projet']); ?></strong><br>
                                        <small class="text-muted"><?php echo sanitize($projet['statut']); ?> - <?php echo sanitize($projet['zone_intervention']); ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>