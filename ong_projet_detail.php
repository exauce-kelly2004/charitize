<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Projet - Charitize</title>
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

    $projet = null;
    $ong = null;

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("
            SELECT p.*, o.nom as ong_nom, o.email as ong_email, o.telephone as ong_telephone,
                   o.localisation as ong_localisation, o.domaine as ong_domaine
            FROM projet p
            LEFT JOIN ong o ON p.id_ong = o.id_ong
            WHERE p.id_projet = ?
        ");
        $stmt->execute([$id]);
        $projet = $stmt->fetch();

        if ($projet) {
            $ong = [
                'nom' => $projet['ong_nom'],
                'email' => $projet['ong_email'],
                'telephone' => $projet['ong_telephone'],
                'localisation' => $projet['ong_localisation'],
                'domaine' => $projet['ong_domaine']
            ];
        }
    }

    if (!$projet) {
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
                        <a class="nav-link" href="index.php#ong">ONG</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#projets">Projets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ong_login.php">Espace ONG</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Administration</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-project-diagram"></i> <?php echo sanitize($projet['titre_projet']); ?>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informations du Projet</h5>
                                <p><strong>Domaine:</strong> <?php echo sanitize($projet['domaine']); ?></p>
                                <p><strong>Statut:</strong>
                                    <span class="badge badge-<?php echo $projet['statut'] === 'En cours' ? 'success' : ($projet['statut'] === 'Terminé' ? 'primary' : 'secondary'); ?>">
                                        <?php echo $projet['statut']; ?>
                                    </span>
                                </p>
                                <?php if ($projet['budget']): ?>
                                    <p><strong>Budget:</strong> <?php echo number_format($projet['budget'], 0, ',', ' ') . ' FCFA'; ?></p>
                                <?php endif; ?>
                                <p><strong>Date de création:</strong> <?php echo date('d/m/Y', strtotime($projet['date_creation'])); ?></p>
                                <?php if ($projet['date_debut']): ?>
                                    <p><strong>Date de début:</strong> <?php echo date('d/m/Y', strtotime($projet['date_debut'])); ?></p>
                                <?php endif; ?>
                                <?php if ($projet['date_fin']): ?>
                                    <p><strong>Date de fin:</strong> <?php echo date('d/m/Y', strtotime($projet['date_fin'])); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <?php if ($projet['image_projet'] && file_exists($projet['image_projet'])): ?>
                                    <h5>Image du Projet</h5>
                                    <img src="<?php echo $projet['image_projet']; ?>" alt="Image du projet" class="img-fluid rounded mb-3" style="max-height: 300px;">
                                <?php endif; ?>
                                <h5>Description</h5>
                                <p><?php echo nl2br(sanitize($projet['description'])); ?></p>
                                <?php if ($projet['objectifs']): ?>
                                    <h5>Objectifs</h5>
                                    <p><?php echo nl2br(sanitize($projet['objectifs'])); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="fas fa-building"></i> Organisation Responsable
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6><?php echo sanitize($ong['nom']); ?></h6>
                        <p><strong>Domaine:</strong> <?php echo sanitize($ong['domaine']); ?></p>
                        <p><strong>Localisation:</strong> <?php echo sanitize($ong['localisation']); ?></p>
                        <p><strong>Email:</strong> <a href="mailto:<?php echo sanitize($ong['email']); ?>"><?php echo sanitize($ong['email']); ?></a></p>
                        <?php if ($ong['telephone']): ?>
                            <p><strong>Téléphone:</strong> <a href="tel:<?php echo sanitize($ong['telephone']); ?>"><?php echo sanitize($ong['telephone']); ?></a></p>
                        <?php endif; ?>
                        <a href="ong_detail.php?id=<?php echo $projet['id_ong']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Voir l'ONG
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>