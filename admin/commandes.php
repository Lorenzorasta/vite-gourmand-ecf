<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// 🔐 Sécurité : admin uniquement
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit;
}

// 🔄 Mise à jour du statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commande_id'], $_POST['statut'])) {
    $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->execute([$_POST['statut'], $_POST['commande_id']]);
}

// 📥 Récupérer toutes les commandes
$stmt = $pdo->query("
    SELECT 
        commandes.id,
        commandes.nb_personnes,
        commandes.prix_total,
        commandes.statut,
        commandes.date_commande,
        users.email,
        menus.titre AS menu_titre
    FROM commandes
    JOIN users ON users.id = commandes.user_id
    JOIN menus ON menus.id = commandes.menus_id
    ORDER BY commandes.date_commande DESC
");
$commandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Gestion des commandes</h1>

<?php if (empty($commandes)): ?>
    <p>Aucune commande.</p>
<?php else: ?>
    <?php foreach ($commandes as $commande): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
            <h3><?= htmlspecialchars($commande['menu_titre']) ?></h3>

            <p><strong>Client :</strong> <?= htmlspecialchars($commande['email']) ?></p>
            <p><strong>Personnes :</strong> <?= (int)$commande['nb_personnes'] ?></p>
            <p><strong>Prix total :</strong> <?= number_format($commande['prix_total'], 2, ',', ' ') ?> €</p>
            <p><strong>Date :</strong> <?= htmlspecialchars($commande['date_commande']) ?></p>

            <form method="POST">
                <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">

                <label>Statut :</label>
                <select name="statut">
                    <?php
                    $statuts = ['en attente', 'acceptée', 'en préparation', 'livrée'];
                    foreach ($statuts as $statut):
                    ?>
                        <option value="<?= $statut ?>" <?= $commande['statut'] === $statut ? 'selected' : '' ?>>
                            <?= ucfirst($statut) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Mettre à jour</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p>
    <a href="dashboard.php">← Retour au dashboard admin</a>
</p>

</body>
</html>
