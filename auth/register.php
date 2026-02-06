<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $gsm = trim($_POST['gsm'] ?? '');
    $adresse = trim($_POST['adresse_postal'] ?? '');

    if (
        empty($nom) ||
        empty($prenom) ||
        empty($email) ||
        empty($password)
    ) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {

        // Vérifier si l'email existe déjà
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "Un compte avec cet email existe déjà.";
        } else {

            // Hash du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insertion utilisateur
            $stmt = $pdo->prepare("
                INSERT INTO users (
                    nom,
                    prenom,
                    email,
                    mot_de_passe,
                    role,
                    gsm,
                    adresse_postal,
                    actif
                ) VALUES (?, ?, ?, ?, 'utilisateur', ?, ?, 1)
            ");

            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $hashedPassword,
                $gsm,
                $adresse
            ]);

            $success = "Compte créé avec succès. Vous pouvez vous connecter.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Créer un compte</h2>

<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nom *</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Prénom *</label><br>
    <input type="text" name="prenom" required><br><br>

    <label>Email *</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe *</label><br>
    <input type="password" name="password" required><br><br>

    <label>GSM</label><br>
    <input type="text" name="gsm"><br><br>

    <label>Adresse postale</label><br>
    <textarea name="adresse_postal"></textarea><br><br>

    <button type="submit">Créer mon compte</button>
</form>

<p>
    <a href="login.php">Déjà un compte ? Se connecter</a>
</p>

</body>
</html>
