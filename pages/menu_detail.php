<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Vérifier l'ID du menu
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: menus.php');
    exit;
}

$menuId = (int) $_GET['id'];

// Récupération du menu
$stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ?");
$stmt->execute([$menuId]);
$menu = $stmt->fetch();

if (!$menu) {
    echo "Menu introuvable.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($menu['titre']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <a href="menus.php">← Retour aux menus</a>
</header>

<h1><?= htmlspecialchars($menu['titre']) ?></h1>

<p><?= nl2br(htmlspecialchars($menu['description'])) ?></p>

<ul>
    <li><strong>Thème :</strong> <?= htmlspecialchars($menu['theme'] ?? '—') ?></li>
    <li><strong>Régime :</strong> <?= htmlspecialchars($menu['regime'] ?? '—') ?></li>
    <li><strong>Nombre minimum de personnes :</strong> <?= (int)$menu['nb_personnes_min'] ?></li>
    <li><strong>Prix :</strong> <?= number_format($menu['prix'], 2, ',', ' ') ?> €</li>
</ul>

<hr>

<!-- Conditions bien visibles -->
<h3>Conditions</h3>
<p><?= nl2br(htmlspecialchars($menu['conditions'] ?? 'Aucune condition particulière')) ?></p>

<hr>

<!-- Bouton commander -->
<?php if (isset($_SESSION['user_id'])): ?>
    <a href="commander.php?menu_id=<?= $menu['id'] ?>">
        <button>Commander ce menu</button>
    </a>
<?php else: ?>
    <p>
        <strong>⚠️ Vous devez être connecté pour commander.</strong><br>
        <a href="../auth/login.php">Se connecter</a> ou
        <a href="../auth/register.php">Créer un compte</a>
    </p>
<?php endif; ?>

</body>
</html>
