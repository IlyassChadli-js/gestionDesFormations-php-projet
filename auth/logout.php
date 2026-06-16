<?php
session_start();
session_destroy();
header('Location: /Gestion_des_formations/auth/login.php');
exit;
