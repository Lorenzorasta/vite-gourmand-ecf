<?php
session_start();

// Sécurité : accès réservé à l'administrateur
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrateur</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Dashboard Administrateur</h1>

<p>Bienvenue <strong><?= htmlspecialchars($_SESSION['user_email']) ?></strong></p>

<nav>
    <ul>
        <li><a href="dashboard.php">Accueil admin</a></li>
        <li><a href="menus.php">Gérer les menus</a></li>
        <li><a href="commandes.php">Gérer les commandes</a></li>
        <li><a href="../auth/logout.php">Déconnexion</a></li>
    </ul>
</nav>

<p>✔ Connexion administrateur fonctionnelle.</p>

</body>
</html>
