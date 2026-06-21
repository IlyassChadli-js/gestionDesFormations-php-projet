<?php
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé");

// ✅ Fix: Add database connection
include('../config.php');

include('../includes/header.php');

// fetch counts
$counts = [
    'pays' => $pdo->query("SELECT COUNT(*) FROM pays")->fetchColumn(),
    'villes' => $pdo->query("SELECT COUNT(*) FROM villes")->fetchColumn(),
    'formateurs' => $pdo->query("SELECT COUNT(*) FROM formateurs")->fetchColumn(),
    'domaines' => $pdo->query("SELECT COUNT(*) FROM domaines")->fetchColumn(),
    'sujets' => $pdo->query("SELECT COUNT(*) FROM sujets")->fetchColumn(),
    'cours' => $pdo->query("SELECT COUNT(*) FROM cours")->fetchColumn(),
    'formations' => $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn(),
    'dates' => $pdo->query("SELECT COUNT(*) FROM dates_formations")->fetchColumn(),
];
?>

<main class="container">
<h2>Tableau de bord Administrateur</h2>

<div class="d-flex flex-wrap gap-3 justify-content-center my-4">
  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Pays</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['pays'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Villes</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['villes'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Formateurs</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['formateurs'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Domaines</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['domaines'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Sujets</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['sujets'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Cours</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['cours'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Formations</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['formations'] ?></p>
  </div>

  <div class="p-4 bg-white shadow rounded text-center flex-fill" style="min-width: 150px; max-width: 200px;">
    <h5 class="mb-2 text-secondary">Total Dates</h5>
    <p class="fs-4 fw-bold text-primary"><?= $counts['dates'] ?></p>
  </div>
</div>


<ul>
    <li><a href="manage_pays.php">Gestion des Pays</a></li>
    <li><a href="manage_villes.php">Gestion des Villes</a></li>
    <li><a href="manage_formateurs.php">Gestion des Formateurs</a></li>
    <li><a href="manage_domaines.php">Gestion des Domaines</a></li>
    <li><a href="manage_sujets.php">Gestion des Sujets</a></li>
    <li><a href="manage_cours.php">Gestion des Cours</a></li>
    <li><a href="manage_formations.php">Gestion des Formations</a></li>
    <li><a href="manage_dates.php">Gestion des Dates</a></li>
</ul>
</main>
<?php include('../includes/footer.php'); ?>
