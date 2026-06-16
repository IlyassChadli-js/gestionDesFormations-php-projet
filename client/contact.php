<?php include('../includes/header.php'); ?>

<h2>Contactez-nous</h2>
<form method="post" action="send_contact.php">
    <input type="text" name="name" placeholder="Votre nom" required><br>
    <input type="email" name="email" placeholder="Votre email" required><br>
    <textarea name="message" placeholder="Votre message" required></textarea><br>
    <button type="submit">Envoyer</button>
</form>

<?php include('../includes/footer.php'); ?>
