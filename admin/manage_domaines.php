<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom'])) {
    $stmt = $pdo->prepare("INSERT INTO domaines (nom) VALUES (?)");
    $stmt->execute([$_POST['nom']]);
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM domaines WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

$domaines = $pdo->query("SELECT * FROM domaines")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Domaines</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom du domaine" required>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Nom</th><th>Action</th></tr>
    <?php foreach ($domaines as $d): ?>
    <tr>
        <td><?= $d['id'] ?></td>
        <td><?= htmlspecialchars($d['nom']) ?></td>
        <td><a href="?delete=<?= $d['id'] ?>" onclick="return confirm('Supprimer ?')">🗑</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>