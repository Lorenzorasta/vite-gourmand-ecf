<?php
// api/ajouter_commande.php

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

try {
    $pdo = new PDO('mysql:host=localhost;dbname=vite_gourmand;charset=utf8', 'root', '');

    // Vérification des données obligatoires
    if (
        !isset($data['user_id']) || 
        !isset($data['menu_id']) || 
        !isset($data['nb_personnes']) || 
        !isset($data['prix_total']) ||
        !isset($data['adresse']) ||
        !isset($data['mode_livraison'])
    ) {
        throw new Exception('Données incomplètes');
    }

    // Préparer la requête d'insertion dans la table commandes
    $stmt = $pdo->prepare("
        INSERT INTO commandes (user_id, menu_id, nb_personnes, prix_total, statut, adresse_livraison, mode_livraison)
        VALUES (:user_id, :menu_id, :nb_personnes, :prix_total, 'en attente', :adresse, :mode_livraison)
    ");

    $stmt->execute([
        ':user_id' => $data['user_id'],
        ':menu_id' => $data['menu_id'],
        ':nb_personnes' => $data['nb_personnes'],
        ':prix_total' => $data['prix_total'],
        ':adresse' => $data['adresse'],
        ':mode_livraison' => $data['mode_livraison']
    ]);

    $lastId = $pdo->lastInsertId();

    echo json_encode(['status' => 'success', 'commande_id' => $lastId]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>