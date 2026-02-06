<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des menus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Gestion des menus</h1>

<p>
    Cette page est destinée à la gestion des menus
    (ajout, modification, suppression).
</p>

<p>
    Fonctionnalité non implémentée dans cette version du projet.
</p>

</body>
</html>
