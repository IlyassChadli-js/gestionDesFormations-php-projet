<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

// Add new country
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom'])) {
    $stmt = $pdo->prepare("INSERT INTO pays (nom) VALUES (?)");
    $stmt->execute([$_POST['nom']]);
}

// Delete country
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pays WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

// Get all countries
$pays = $pdo->query("SELECT * FROM pays ORDER BY nom")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Pays</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom du pays" required>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Nom</th><th>Action</th></tr>
    <?php foreach ($pays as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td><a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ?')">🗑 Supprimer</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>