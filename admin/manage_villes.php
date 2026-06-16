<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom']) && !empty($_POST['id_pays'])) {
    $stmt = $pdo->prepare("INSERT INTO villes (nom, id_pays) VALUES (?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['id_pays']]);
}

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM villes WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

// Data
$pays = $pdo->query("SELECT * FROM pays")->fetchAll();
$villes = $pdo->query("SELECT v.*, p.nom AS pays FROM villes v JOIN pays p ON v.id_pays = p.id")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Villes</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom de la ville" required>
    <select name="id_pays" required>
        <option value="">Choisir un pays</option>
        <?php foreach ($pays as $p): ?>
            <option value="<?= $p['id'] ?>"><?= $p['nom'] ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Ville</th><th>Pays</th><th>Action</th></tr>
    <?php foreach ($villes as $v): ?>
    <tr>
        <td><?= $v['id'] ?></td>
        <td><?= htmlspecialchars($v['nom']) ?></td>
        <td><?= htmlspecialchars($v['pays']) ?></td>
        <td><a href="?delete=<?= $v['id'] ?>" onclick="return confirm('Supprimer ?')">🗑</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>