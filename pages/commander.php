<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// 🔐 Sécurité : utilisateur connecté obligatoire
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier l'ID du menu
if (!isset($_GET['menu_id']) || !is_numeric($_GET['menu_id'])) {
    header('Location: menus.php');
    exit;
}

$menuId = (int) $_GET['menu_id'];

// Récupérer le menu
$stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ?");
$stmt->execute([$menuId]);
$menu = $stmt->fetch();

if (!$menu) {
    echo "Menu introuvable.";
    exit;
}

$error = null;
$success = null;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nbPersonnes = (int) ($_POST['nb_personnes'] ?? 0);

    if ($nbPersonnes < $menu['nb_personnes_min']) {
        $error = "Le nombre minimum de personnes est de " . $menu['nb_personnes_min'];
    } else {

        // Calcul du prix total
        $prixTotal = $menu['prix'] * $nbPersonnes;

        // Insertion de la commande
        $stmt = $pdo->prepare("
            INSERT INTO commandes (
                user_id,
                menus_id,
                nb_personnes,
                prix_total,
                statut
            ) VALUES (?, ?, ?, ?, 'en attente')
        ");

        $stmt->execute([
            $_SESSION['user_id'],
            $menuId,
            $nbPersonnes,
            $prixTotal
        ]);

        $success = "Commande enregistrée avec succès.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commander un menu</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Commander : <?= htmlspecialchars($menu['titre']) ?></h1>

<p><?= htmlspecialchars($menu['description']) ?></p>

<p>
    <strong>Prix par personne :</strong>
    <?= number_format($menu['prix'], 2, ',', ' ') ?> €
</p>

<p>
    <strong>Nombre minimum de personnes :</strong>
    <?= (int)$menu['nb_personnes_min'] ?>
</p>

<hr>

<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nombre de personnes</label><br>
    <input type="number"
           name="nb_personnes"
           min="<?= (int)$menu['nb_personnes_min'] ?>"
           required>
    <br><br>

    <button type="submit">Valider la commande</button>
</form>

<p>
    <a href="menus.php">← Retour aux menus</a>
</p>

</body>
</html>
