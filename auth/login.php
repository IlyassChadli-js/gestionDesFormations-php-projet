<?php
// ✅ Use __DIR__ to always get correct paths
include(__DIR__ . '/../config.php');
include(__DIR__ . '/../includes/auth.php');

// If user is already logged in, redirect
if (is_logged_in()) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: /Gestion_des_formations/admin/dashboard.php');
    } else {
        header('Location: /Gestion_des_formations/client/home.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user;
        // Redirect based on user role
        if ($user['role'] === 'admin') {
            header('Location: /Gestion_des_formations/admin/dashboard.php');
        } else {
            header('Location: /Gestion_des_formations/client/home.php');
        }
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<?php include(__DIR__ . '/../includes/header.php'); ?>
<h2>Connexion</h2>
<form method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
    <button type="submit">Se connecter</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
