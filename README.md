Vite & Gourmand est un site web développé dans le cadre de l’ECF du titre professionnel Développeur Web et Web Mobile.

Le site représente un traiteur situé à Bordeaux proposant des menus pour des événements privés ou professionnels.
Les utilisateurs peuvent consulter les menus, créer un compte, passer une commande, et suivre leurs commandes.
Un espace administrateur permet de gérer les commandes et les menus.

🛠️ Technologies utilisées
phpMyAdmin
HTML5 / CSS3 /PHP 8 /MySQL/ PDO/ phpMyAdmin/ Apache (XAMPP)


Structure du projet

projet/
│
├── admin/
│   ├── dashboard.php
│   ├── commandes.php
│   ├── menus.php
│   └── avis.php
│
├── api/
│   ├── get_menus.php
│   ├── create_commande.php
│   └── update_statut.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── pages/
│   ├── index.php
│   ├── menus.php
│   ├── menu_detail.php
│   ├── commander.php
│   ├── mes_commandes.php
│   └── contact.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   └── js/
│
├── config/
│   └── database.php
│
└── README.md


Base de données: MySQL:projet

 Tables principales:users  menus,commandes,commande_items,avis,contact_requests


Comptes de test
Administrateur

Email : admin@vitegourmand.fr

Mot de passe : admin123

Rôle : administrateur



Utilisateur
Email : user@test.fr

Mot de passe : user123

Rôle : utilisateur






Sécurité

Mots de passe hashés avec password_hash()

Vérification avec password_verify()

Accès aux pages protégées via sessions

Séparation des rôles utilisateur / administrateur

Requêtes SQL sécurisées avec requêtes préparées







🧑‍💻 Fonctionnalités
Côté utilisateur

Inscription / Connexion / Déconnexion

Consultation des menus

Détail d’un menu

Passage de commande

Consultation de ses commandes

Page de contact











Côté administrateur

Tableau de bord administrateur

Consultation de toutes les commandes

Mise à jour du statut des commandes

Gestion des menus

Consultation des avis clients







🚀 Installation du projet

Installer XAMPP

Démarrer Apache et MySQL

Copier le dossier projet dans :

C:\xampp\htdocs\







Créer la base de données projet via phpMyAdmin

Importer le script SQL (si fourni)

Configurer config/database.php

Accéder au site :

http://localhost/projet









🌐 Dépôt GitHub

Le projet est disponible sur GitHub à l’adresse suivante :

👉 https://github.com/Lorenzorasta/vite-gourmand




Auteur:THERA  BIJHON 
Année : 2026

