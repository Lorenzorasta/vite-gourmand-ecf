<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// 🔐 Sécurité : utilisateur connecté obligatoire
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Récupérer les commandes de l'utilisateur
$stmt = $pdo->prepare("
    SELECT 
        commandes.id,
        commandes.nb_personnes,
        commandes.prix_total,
        commandes.statut,
        commandes.date_commande,
        menus.titre AS menu_titre
    FROM commandes
    JOIN menus ON menus.id = commandes.menus_id
    WHERE commandes.user_id = ?
    ORDER BY commandes.date_commande DESC
");
$stmt->execute([$userId]);
$commandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes commandes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Mes commandes</h1>

<?php if (empty($commandes)): ?>
    <p>Vous n’avez encore passé aucune commande.</p>
<?php else: ?>
    <?php foreach ($commandes as $commande): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3><?= htmlspecialchars($commande['menu_titre']) ?></h3>

            <p><strong>Nombre de personnes :</strong> <?= (int)$commande['nb_personnes'] ?></p>
            <p><strong>Prix total :</strong> <?= number_format($commande['prix_total'], 2, ',', ' ') ?> €</p>
            <p><strong>Statut :</strong> <?= htmlspecialchars($commande['statut']) ?></p>
            <p><strong>Date :</strong> <?= htmlspecialchars($commande['date_commande']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p>
    <a href="menus.php">← Retour aux menus</a>
</p>

</body>
</html>
