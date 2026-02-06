<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM menus ORDER BY id DESC");
$menus = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos menus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Nos menus</h1>

<?php if (empty($menus)): ?>
    <p>Aucun menu disponible.</p>
<?php else: ?>
    <?php foreach ($menus as $menu): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h2><?= htmlspecialchars($menu['titre']) ?></h2>
            <p><?= htmlspecialchars($menu['description']) ?></p>

            <a href="menu_detail.php?id=<?= $menu['id'] ?>">
                Voir le détail
            </a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
