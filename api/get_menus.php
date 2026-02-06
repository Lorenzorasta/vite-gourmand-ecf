<?php
require_once __DIR__ . '/../database.php';
header('Content-Type: application/json; charset=utf-8');

$theme = trim($_GET['theme'] ?? '');
$regime = trim($_GET['regime'] ?? '');

$sql = "SELECT id, nom, description, prix, stock FROM menus WHERE 1=1";
$params = [];

if ($theme !== '') {
  $sql .= " AND theme = ?";
  $params[] = $theme;
}
if ($regime !== '') {
  $sql .= " AND regime = ?";
  $params[] = $regime;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$menus = $stmt->fetchAll();

echo json_encode(['success' => true, 'menus' => $menus]);
