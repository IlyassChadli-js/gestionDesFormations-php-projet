<?php
include('../config.php');
include('../includes/auth.php');
include('../includes/header.php');

redirect_if_not_logged_in();

// 🔒 Ensure only clients can view this page
if ($_SESSION['user']['role'] !== 'client') {
    echo "Page réservée aux clients.";
    include('../includes/footer.php');
    exit;
}

$id_utilisateur = $_SESSION['user']['id'];

// 📦 Fetch inscriptions for this user
$stmt = $pdo->prepare("
    SELECT c.nom AS cours, s.nom AS sujet, d.nom AS domaine, v.nom AS ville, f.prix, df.date
    FROM inscriptions i
    JOIN dates_formations df ON i.id_date_formation = df.id
    JOIN formations f ON df.id_formation = f.id
    JOIN cours c ON f.id_cours = c.id
    JOIN sujets s ON c.id_sujet = s.id
    JOIN domaines d ON s.id_domaine = d.id
    JOIN villes v ON f.id_ville = v.id
    WHERE i.id_utilisateur = ?
    ORDER BY df.date ASC
");
$stmt->execute([$id_utilisateur]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Mes Inscriptions</h2>

<?php if (count($inscriptions) > 0): ?>
    <table>
        <tr>
            <th>Cours</th>
            <th>Sujet</th>
            <th>Domaine</th>
            <th>Ville</th>
            <th>Date</th>
            <th>Prix</th>
        </tr>
        <?php foreach ($inscriptions as $i): ?>
        <tr>
            <td><?= htmlspecialchars($i['cours']); ?></td>
            <td><?= htmlspecialchars($i['sujet']); ?></td>
            <td><?= htmlspecialchars($i['domaine']); ?></td>
            <td><?= htmlspecialchars($i['ville']); ?></td>
            <td><?= htmlspecialchars($i['date']); ?></td>
            <td><?= htmlspecialchars($i['prix']); ?> DH</td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Vous n'avez encore inscrit à aucune formation.</p>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>
