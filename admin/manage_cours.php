<?php
include('../config.php');
include('../includes/auth.php');
redirect_if_not_logged_in();
if (!is_admin()) die("Accès refusé.");

$sujets = $pdo->query("SELECT * FROM sujets")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom']) && !empty($_POST['id_sujet'])) {
    $stmt = $pdo->prepare("INSERT INTO cours (nom, id_sujet) VALUES (?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['id_sujet']]);
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM cours WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

$cours = $pdo->query("SELECT c.*, s.nom AS sujet FROM cours c JOIN sujets s ON c.id_sujet = s.id")->fetchAll();
include('../includes/header.php');
?>
<h2>Gestion des Cours</h2>
<form method="post">
    <input type="text" name="nom" placeholder="Nom du cours" required>
    <select name="id_sujet" required>
        <option value="">Choisir un sujet</option>
        <?php foreach ($sujets as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['nom'] ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Ajouter</button>
</form>
<table>
    <tr><th>ID</th><th>Cours</th><th>Sujet</th><th>Action</th></tr>
    <?php foreach ($cours as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nom']) ?></td>
        <td><?= htmlspecialchars($c['sujet']) ?></td>
        <td><a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Supprimer ?')">🗑</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include('../includes/footer.php'); ?>