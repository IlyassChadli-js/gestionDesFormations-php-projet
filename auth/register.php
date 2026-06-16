<?php
include('../config.php');
include('../includes/auth.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['nom_utilisateur'];
    $email = $_POST['email'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom_utilisateur, email, mot_de_passe, role) VALUES (?, ?, ?, 'client')");
    try {
        $stmt->execute([$username, $email, $mot_de_passe]);
        header("Location: /Gestion_des_formations/auth/login.php");
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de l'inscription : peut-être un email déjà utilisé.";
    }
}
?>

<?php include('../includes/header.php'); ?>
<h2>Créer un compte</h2>
<form method="post">
    <input type="text" name="nom_utilisateur" placeholder="Nom d'utilisateur" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
    <button type="submit">S'inscrire</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<?php include('../includes/footer.php'); ?>
