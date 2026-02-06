<?php
session_start();
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact - Vite & Gourmand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Contactez-nous</h1>

<p>
Une question ? Un devis ?  
Remplissez le formulaire ci-dessous, nous vous répondrons rapidement.
</p>

<form method="post">
    <label>Nom</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Message</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <button type="submit">Envoyer</button>
</form>

</body>
</html>
