<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - Charitize</title>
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
    </style>
</head>
<body class="hold-transition layout-top-nav">
    <?php
    session_start();
    require_once 'config.php';

    $results = [];
    $query = '';
    $domaine_filter = '';

    if (isset($_GET['q'])) {
        $query = sanitize($_GET['q']);
        $domaine_filter = sanitize($_GET['domaine'] ?? '');

        $sql = "SELECT * FROM ong WHERE statut = 'Validé'";
        $params = [];

        if (!empty($query)) {
            $sql .= " AND (nom LIKE ? OR domaine LIKE ? OR localisation LIKE ? OR description LIKE ?)";
            $searchTerm = '%' . $query . '%';
            $params = array_fill(0, 4, $searchTerm);
        }

        if (!empty($domaine_filter)) {
            $sql .= " AND domaine = ?";
            $params[] = $domaine_filter;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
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
                        <a class="nav-link active" href="search.php">Rechercher</a>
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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-search"></i> Résultats de recherche</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($query): ?>
                            <p>Résultats pour "<strong><?php echo $query; ?></strong>"<?php if ($domaine_filter): ?> dans le domaine "<strong><?php echo $domaine_filter; ?></strong>"<?php endif; ?></p>
                        <?php endif; ?>

                        <?php if (empty($results)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Aucun résultat trouvé.
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($results as $ong): ?>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo sanitize($ong['nom']); ?></h5>
                                                <p class="card-text"><?php echo substr(sanitize($ong['description']), 0, 150) . '...'; ?></p>
                                                <p class="text-muted">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo sanitize($ong['localisation']); ?><br>
                                                    <i class="fas fa-tag"></i> <?php echo sanitize($ong['domaine']); ?>
                                                </p>
                                                <a href="ong_detail.php?id=<?php echo $ong['id_ong']; ?>" class="btn btn-primary">Voir détails</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à l'accueil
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