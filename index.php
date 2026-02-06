<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vite & Gourmand – Traiteur à Bordeaux</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <h1 class="logo">Vite & Gourmand</h1>
    <nav>
        <ul>
            <li><a href="index.php" class="active">Accueil</a></li>
            <li><a href="pages/menus.php">Menus</a></li>
            <li><a href="pages/contact.php">Contact</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="pages/mes_commandes.php">Mes commandes</a></li>
                <li><a href="auth/logout.php">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="auth/login.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>

    <!-- HERO -->
    <section id="hero">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h2>L’art culinaire depuis 25 ans</h2>
            <p>
                Installés au cœur de Bordeaux, Julie et José mettent leur passion
                au service de vos événements. Réceptions privées, repas de fêtes
                ou événements professionnels, nous créons des menus gourmands
                et sur-mesure.
            </p>
            <a href="pages/menus.php" class="btn-cta">Découvrir nos menus</a>
        </div>
    </section>

    <!-- PRESENTATION -->
    <section class="presentation">
        <h2>Notre savoir-faire</h2>

        <div class="expertise-grid">
            <div class="expertise-card">
                <h3>25 ans d’expérience</h3>
                <p>
                    Un quart de siècle d’expertise gastronomique au service
                    des particuliers et des professionnels.
                </p>
            </div>

            <div class="expertise-card">
                <h3>Qualité artisanale</h3>
                <p>
                    Des produits frais, des recettes maison et une exigence
                    constante de qualité.
                </p>
            </div>

            <div class="expertise-card">
                <h3>Menus sur-mesure</h3>
                <p>
                    Des menus adaptés à tous les régimes : classique,
                    végétarien ou vegan.
                </p>
            </div>
        </div>
    </section>

    <!-- AVIS CLIENTS -->
    <section id="reviews">
        <h2>Ce que nos clients disent</h2>

        <div class="review-card">
            <p class="rating">⭐⭐⭐⭐⭐</p>
            <p>
                “Un service impeccable pour notre repas de Noël.
                Julie et José sont de vrais professionnels.”
            </p>
            <p class="author">— Marie B.</p>
        </div>
    </section>

</main>

<footer class="site-footer">
    <p><strong>Horaires :</strong> Lundi – Dimanche</p>
    <p>
        <a href="#">Mentions légales</a> |
        <a href="#">Conditions générales de vente</a>
    </p>
</footer>

</body>
</html>
