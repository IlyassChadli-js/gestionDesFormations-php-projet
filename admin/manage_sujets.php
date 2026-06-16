<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

$domaines = $pdo->query("SELECT * FROM domaines")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom']) && !empty($_POST['id_domaine'])) {
    $stmt = $pdo->prepare("INSERT INTO sujets (nom, id_domaine) VALUES (?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['id_domaine']]);
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM sujets WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

$sujets = $pdo->query("SELECT s.*, d.nom AS domaine FROM sujets s JOIN domaines d ON s.id_domaine = d.id")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Sujets</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom du sujet" required>
    <select name="id_domaine" required>
        <option value="">Choisir un domaine</option>
        <?php foreach ($domaines as $d): ?>
            <option value="<?= $d['id'] ?>"><?= $d['nom'] ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Sujet</th><th>Domaine</th><th>Action</th></tr>
    <?php foreach ($sujets as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['nom']) ?></td>
        <td><?= htmlspecialchars($s['domaine']) ?></td>
        <td><a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Supprimer ?')">🗑</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>