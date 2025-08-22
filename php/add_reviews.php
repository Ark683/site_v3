<?php
session_start();
require_once "config.php"; // connexion PDO
header('Content-Type: application/json');

// Vérification utilisateur
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Vous devez être connecté pour laisser un avis.']);
    exit;
}

// Récupération des données
$product_id = intval($_POST['product_id'] ?? 0);
$rating = intval($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if ($product_id <= 0 || $rating <= 0 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'error' => 'Produit, note ou commentaire manquant.']);
    exit;
}

// Vérifier que le produit existe
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'error' => 'Produit introuvable.']);
    exit;
}

// Ajouter l’avis
try {
    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$product_id, $_SESSION['user_id'], $rating, $comment]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur serveur lors de l’ajout de l’avis.']);
}
