<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion ONG - Charitize</title>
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
        body {
            background: linear-gradient(135deg, var(--dark-black), var(--primary-red));
            min-height: 100vh;
        }
        .login-box {
            background: var(--light-white);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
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
            .login-box {
                margin: 1rem;
                width: auto;
            }
            .card-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .login-box {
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
        }
    </style>
</head>
<body class="hold-transition login-page">
    <?php
    session_start();
    require_once 'config.php';
    require_once 'ong_functions.php';

    if (isset($_POST['login'])) {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM ong WHERE email = ?");
        $stmt->execute([$email]);
        $ong = $stmt->fetch();

        if ($ong && password_verify($password, $ong['mot_de_passe'])) {
            if ($ong['statut'] === 'Rejeté') {
                $error = "Votre demande a été rejetée. Contactez un administrateur.";
            } else {
                $_SESSION['ong_id'] = $ong['id_ong'];
                $_SESSION['ong_nom'] = $ong['nom'];
                $_SESSION['ong_email'] = $ong['email'];
                $_SESSION['ong_statut'] = $ong['statut'];
                redirect('ong_dashboard.php');
            }
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
    ?>

    <div class="login-box">
        <div class="login-logo">
            <a href="index.php" class="text-dark">
                <i class="fas fa-hands-helping text-danger"></i> <b>Charitize</b> ONG
            </a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Connectez-vous avec votre email d'ONG</p>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email de l'ONG" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" name="login" class="btn btn-primary btn-block">
                                <i class="fas fa-sign-in-alt"></i> Se connecter
                            </button>
                        </div>
                    </div>
                </form>

                <p class="mt-3 mb-1">
                    <a href="ong_register.php">Pas encore inscrite ?</a>
                </p>
                <p class="mb-0">
                    <a href="index.php">Retour au site</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>