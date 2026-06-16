<?php
include('../config.php');
include('../includes/auth.php');
include('../includes/header.php');

redirect_if_not_logged_in();

// Handle inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_date_formation'])) {
    if ($_SESSION['user']['role'] !== 'client') {
        die("Seuls les clients peuvent s'inscrire.");
    }

    $id_utilisateur = $_SESSION['user']['id'];
    $id_date_formation = $_POST['id_date_formation'];

    $check = $pdo->prepare("SELECT * FROM inscriptions WHERE id_utilisateur = ? AND id_date_formation = ?");
    $check->execute([$id_utilisateur, $id_date_formation]);

    if ($check->rowCount() > 0) {
        $message = "⚠️ Vous êtes déjà inscrit à cette formation.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO inscriptions (id_utilisateur, id_date_formation) VALUES (?, ?)");
        $stmt->execute([$id_utilisateur, $id_date_formation]);
        $message = "✅ Inscription réussie à la formation.";
    }
}

// Load filter data
$domaines = $pdo->query("SELECT * FROM domaines")->fetchAll(PDO::FETCH_ASSOC);
$sujets = $pdo->query("SELECT * FROM sujets")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Rechercher une formation</h2>

<form method="get" action="formations.php">
    <select name="domaine">
        <option value="">Choisir un domaine</option>
        <?php foreach ($domaines as $d): ?>
            <option value="<?= $d['id']; ?>" <?= isset($_GET['domaine']) && $_GET['domaine'] == $d['id'] ? 'selected' : '' ?>>
                <?= $d['nom']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="sujet">
        <option value="">Choisir un sujet</option>
        <?php foreach ($sujets as $s): ?>
            <option value="<?= $s['id']; ?>" <?= isset($_GET['sujet']) && $_GET['sujet'] == $s['id'] ? 'selected' : '' ?>>
                <?= $s['nom']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
</form>

<?php if (!empty($message)) echo "<p style='color:green;'>$message</p>"; ?>

<?php
$where = [];
$params = [];

if (!empty($_GET['domaine'])) {
    $where[] = "d.id = ?";
    $params[] = $_GET['domaine'];
}

if (!empty($_GET['sujet'])) {
    $where[] = "s.id = ?";
    $params[] = $_GET['sujet'];
}

$sql = "
    SELECT 
        df.id AS id_date_formation,
        f.id, c.nom AS cours, s.nom AS sujet, d.nom AS domaine, 
        v.nom AS ville, df.date, f.prix
    FROM formations f
    JOIN cours c ON f.id_cours = c.id
    JOIN sujets s ON c.id_sujet = s.id
    JOIN domaines d ON s.id_domaine = d.id
    JOIN villes v ON f.id_ville = v.id
    JOIN dates_formations df ON f.id = df.id_formation
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY df.date ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($formations) > 0): ?>
    <h3>Résultats :</h3>
    <table>
        <tr>
            <th>Cours</th>
            <th>Sujet</th>
            <th>Domaine</th>
            <th>Ville</th>
            <th>Date</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
        <?php foreach ($formations as $formation): ?>
        <tr>
            <td><?= htmlspecialchars($formation['cours']); ?></td>
            <td><?= htmlspecialchars($formation['sujet']); ?></td>
            <td><?= htmlspecialchars($formation['domaine']); ?></td>
            <td><?= htmlspecialchars($formation['ville']); ?></td>
            <td><?= htmlspecialchars($formation['date']); ?></td>
            <td><?= htmlspecialchars($formation['prix']); ?> DH</td>
            <td>
                <form method="post" style="margin:0;">
                    <input type="hidden" name="id_date_formation" value="<?= $formation['id_date_formation']; ?>">
                    <button type="submit">S'inscrire</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucune formation trouvée.</p>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>
