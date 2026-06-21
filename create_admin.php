<?php
require 'config.php';

$nom = 'admin20';
$email = 'ilyass_admin20@mail.com';
$password = 'test1234'; // this is the real password
$role = 'admin';

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO utilisateurs (nom_utilisateur, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
$stmt->execute([$nom, $email, $hashed, $role]);

echo "✅ Admin créé avec succès.";
