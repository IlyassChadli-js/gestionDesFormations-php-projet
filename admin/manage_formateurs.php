<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom'])) {
    $stmt = $pdo->prepare("INSERT INTO formateurs (nom) VALUES (?)");
    $stmt->execute([$_POST['nom']]);
}

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM formateurs WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

$formateurs = $pdo->query("SELECT * FROM formateurs")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Formateurs</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom du formateur" required>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Nom</th><th>Action</th></tr>
    <?php foreach ($formateurs as $f): ?>
    <tr>
        <td><?= $f['id'] ?></td>
        <td><?= htmlspecialchars($f['nom']) ?></td>
        <td><a href="?delete=<?= $f['id'] ?>" onclick="return confirm('Supprimer ?')">🗑</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>