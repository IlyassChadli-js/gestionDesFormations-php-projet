<?php include_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formation App</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Your Custom Styles -->
    <link rel="stylesheet" href="/Gestion_des_formations/assets/css/styles.css?v=<?= time() ?>">
</head>
<body>
<header class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/Gestion_des_formations/">FormationApp</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
            <ul class="navbar-nav mb-2 mb-lg-0 gap-2">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/Gestion_des_formations/admin/dashboard.php">Tableau de bord</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/Gestion_des_formations/client/home.php">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link" href="/Gestion_des_formations/client/formations.php">Formations</a></li>
                        <li class="nav-item"><a class="nav-link" href="/Gestion_des_formations/client/inscriptions.php">Mes Inscriptions</a></li>
                        <li class="nav-item"><a class="nav-link" href="/Gestion_des_formations/client/calendar.php">Calendrier</a></li>
                        <li class="nav-item"><a class="nav-link" href="/Gestion_des_formations/client/contact.php">Contact</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-2">
                <?php if (is_logged_in()): ?>
                    <li class="nav-item d-flex align-items-center text-dark">
                        Bonjour <strong class="ms-2"><?= htmlspecialchars($_SESSION['user']['nom_utilisateur']) ?></strong>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-dark" href="/Gestion_des_formations/auth/logout.php">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/Gestion_des_formations/auth/login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Gestion_des_formations/auth/register.php">Créer un compte</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>

<main class="container my-3 flex-grow-1">