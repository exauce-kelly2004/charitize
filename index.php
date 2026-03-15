<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charitize - Plateforme des ONG de Cotonou</title>
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <!-- Custom responsive CSS -->
    <link rel="stylesheet" href="assets/css/responsive.css">
    <!-- Custom CSS pour couleurs noir, rouge, blanc -->
    <style>
        :root {
            --primary-red: #dc3545;
            --dark-black: #343a40;
            --light-white: #ffffff;
        }
        body {
            background-color: var(--light-white);
            color: var(--dark-black);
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
        .text-red {
            color: var(--primary-red) !important;
        }
        .bg-red {
            background-color: var(--primary-red) !important;
        }

        .hero-section {
            min-height: 50vh;
            display: flex;
            align-items: center;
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
                        <a class="nav-link" href="#ong">ONG</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projets">Projets</a>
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

    <!-- Hero Section -->
    <div class="bg-red text-white py-5 hero-section">
        <div class="container text-center">
            <h1 class="display-4">Plateforme des ONG de Cotonou</h1>
            <p class="lead">Rejoignez la communauté des Organisations Non Gouvernementales de Cotonou</p>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <a href="ong_register.php" class="btn btn-light btn-lg mr-3 mr-md-2">
                        <i class="fas fa-user-plus"></i> S'inscrire comme ONG
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="#ong" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-search"></i> Découvrir les ONG
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 text-center mb-4">
                <h2>Découvrez les ONG de Cotonou</h2>
                <p>Explorez les organisations validées par domaine d'intervention</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-search"></i> Rechercher des ONG</h3>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="search.php">
                            <div class="form-row">
                                <div class="col-md-8">
                                    <input type="text" name="q" class="form-control" placeholder="Nom, domaine ou localisation..." required>
                                </div>
                                <div class="col-md-4">
                                    <select name="domaine" class="form-control">
                                        <option value="">Tous les domaines</option>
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
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Comment ça marche ?</h3>
                    </div>
                    <div class="card-body">
                        <ol class="text-left">
                            <li>Inscrivez votre ONG</li>
                            <li>Attendez la validation</li>
                            <li>Gérez vos projets</li>
                            <li>Rencontrez d'autres ONG</li>
                        </ol>
                        <a href="ong_register.php" class="btn btn-primary btn-sm">Commencer</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section ONG -->
        <div id="ong" class="mt-5">
            <h2 class="text-center mb-4">Organisations Non Gouvernementales</h2>
            <div class="row">
                <?php
                // Récupérer quelques ONG validées
                $stmt = $pdo->query("SELECT * FROM ong WHERE statut = 'Validé' LIMIT 6");
                while ($ong = $stmt->fetch()) {
                    $logo_html = '';
                    if ($ong['logo_image'] && file_exists($ong['logo_image'])) {
                        $logo_html = '<img src="' . $ong['logo_image'] . '" alt="Logo ' . sanitize($ong['nom']) . '" class="card-img-top" style="height: 150px; object-fit: contain; background-color: #f8f9fa; padding: 10px;">';
                    } else {
                        $logo_html = '<div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 150px;"><i class="fas fa-building fa-3x text-muted"></i></div>';
                    }

                    echo '<div class="col-12 col-sm-6 col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            ' . $logo_html . '
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">' . sanitize($ong['nom']) . '</h5>
                                <p class="card-text text-muted"><strong>' . sanitize($ong['domaine']) . '</strong></p>
                                <p class="card-text flex-grow-1">' . substr(sanitize($ong['description']), 0, 100) . '...</p>
                                <p class="text-muted small mb-2"><i class="fas fa-map-marker-alt"></i> ' . sanitize($ong['localisation']) . '</p>
                                <a href="ong_detail.php?id=' . $ong['id_ong'] . '" class="btn btn-primary btn-sm mt-auto">Voir détails</a>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">
            <p>&copy; 2026 Charitize - Plateforme des ONG de Cotonou</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <!-- Mobile enhancements -->
    <script src="assets/js/mobile-enhancements.js"></script>
</body>
</html>