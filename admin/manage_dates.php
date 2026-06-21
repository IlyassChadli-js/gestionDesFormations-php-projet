<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé");

// Logic for deleting a date
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM dates_formations WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_dates.php');
    exit;
}

// Logic for adding a new date
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formation_id = $_POST['formation_id'];
    $date = $_POST['date'];

    $stmt = $pdo->prepare("INSERT INTO dates_formations (id_formation, date) VALUES (?, ?)");
    $stmt->execute([$formation_id, $date]);

    $success = "✅ Date ajoutée avec succès.";
}

// Fetch all formations for the select dropdown
$formations = $pdo->query("SELECT f.id, c.nom AS cours, v.nom AS ville 
                           FROM formations f
                           JOIN cours c ON f.id_cours = c.id
                           JOIN villes v ON f.id_ville = v.id
                           ORDER BY c.nom, v.nom")->fetchAll();

// Fetch all dates for the list
$dates = $pdo->query("SELECT df.id, df.date, c.nom AS cours, v.nom AS ville 
                      FROM dates_formations df
                      JOIN formations f ON df.id_formation = f.id
                      JOIN cours c ON f.id_cours = c.id
                      JOIN villes v ON f.id_ville = v.id
                      ORDER BY df.date DESC")->fetchAll();

include('../includes/header.php');
?>

<main class="container my-4">
    <h2>Gestion des Dates</h2>

    <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Ajouter une nouvelle date de session</h5>
            <form method="post" class="row g-3 align-items-center">
                <div class="col-md-6">
                    <select name="formation_id" class="form-select" required>
                        <option value="">Sélectionner une formation</option>
                        <?php foreach ($formations as $f): ?>
                            <option value="<?= $f['id']; ?>"><?= htmlspecialchars($f['cours'] . ' - ' . $f['ville']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Cours</th>
                <th>Ville</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dates as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['cours']); ?></td>
                <td><?= htmlspecialchars($d['ville']); ?></td>
                <td><?= htmlspecialchars($d['date']); ?></td>
                <td>
                    <a href="?delete=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette date ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($dates)): ?>
            <tr>
                <td colspan="4" class="text-center">Aucune date planifiée.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include('../includes/footer.php'); ?>
