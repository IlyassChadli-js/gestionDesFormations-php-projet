<?php
include('../config.php');
include('../includes/header.php');

$stmt = $pdo->query("SELECT f.id, c.nom AS cours, v.nom AS ville, df.date 
                     FROM formations f
                     JOIN cours c ON f.id_cours = c.id
                     JOIN villes v ON f.id_ville = v.id
                     JOIN dates_formations df ON df.id_formation = f.id
                     WHERE df.date >= CURDATE()
                     ORDER BY df.date ASC");

$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Calendrier des formations</h2>
<table>
    <thead>
        <tr>
            <th>Cours</th>
            <th>Ville</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($formations as $formation): ?>
        <tr>
            <td><?= htmlspecialchars($formation['cours']); ?></td>
            <td><?= htmlspecialchars($formation['ville']); ?></td>
            <td><?= htmlspecialchars($formation['date']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include('../includes/footer.php'); ?>
