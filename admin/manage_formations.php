<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé");

// Logic for creating a formation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cours_id = $_POST['cours_id'];
    $ville_id = $_POST['ville_id'];
    $formateur_id = $_POST['formateur_id'];
    $prix = $_POST['prix'];
    $date = $_POST['date'];

    $stmt = $pdo->prepare("INSERT INTO formations (id_cours, id_ville, id_formateur, prix) VALUES (?, ?, ?, ?)");
    $stmt->execute([$cours_id, $ville_id, $formateur_id, $prix]);

    $formation_id = $pdo->lastInsertId();
    $stmt = $pdo->prepare("INSERT INTO dates_formations (id_formation, date) VALUES (?, ?)");
    $stmt->execute([$formation_id, $date]);

    $success = "✅ Formation créée avec succès.";
}

$courses = $pdo->query("SELECT * FROM cours ORDER BY nom")->fetchAll();
$cities = $pdo->query("SELECT * FROM villes ORDER BY nom")->fetchAll();
$formateurs = $pdo->query("SELECT * FROM formateurs ORDER BY nom")->fetchAll();

include('../includes/header.php');
?>

<h2>Gestion des Formations</h2>

<?php if (!empty($success)) echo "<p style='color:green;text-align:center;'>$success</p>"; ?>

<form method="post">
    <select name="cours_id" required>
        <option value="">Choisir un cours</option>
        <?php foreach ($courses as $course): ?>
            <option value="<?= $course['id']; ?>"><?= htmlspecialchars($course['nom']); ?></option>
        <?php endforeach; ?>
    </select>

    <select name="ville_id" required>
        <option value="">Choisir une ville</option>
        <?php foreach ($cities as $city): ?>
            <option value="<?= $city['id']; ?>"><?= htmlspecialchars($city['nom']); ?></option>
        <?php endforeach; ?>
    </select>

    <select name="formateur_id" required>
        <option value="">Choisir un formateur</option>
        <?php foreach ($formateurs as $formateur): ?>
            <option value="<?= $formateur['id']; ?>"><?= htmlspecialchars($formateur['nom']); ?></option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="prix" placeholder="Prix" required>
    <input type="date" name="date" required>

    <button type="submit">Créer la formation</button>
</form>

<?php include('../includes/footer.php'); ?>
