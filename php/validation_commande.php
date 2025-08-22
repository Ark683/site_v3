<?php
session_start();
require 'config.php';

// Vérifier utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Vérifier panier non vide
if (empty($_SESSION['panier'])) {
    die('Votre panier est vide. <a href="products.php">Retour aux produits</a>');
}

// Récupérer l'id user
$user_id = $_SESSION['user_id'];

// Démarrer transaction
$pdo->beginTransaction();

try {
    // Calculer total
    $ids = array_keys($_SESSION['panier']);
    $in  = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($produits as $p) {
        $total += $p['price'] * $_SESSION['panier'][$p['id']];
    }

    // Insérer commande
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([$user_id, $total]);
    $order_id = $pdo->lastInsertId();

    // Insérer items commande
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($produits as $p) {
        $qty = $_SESSION['panier'][$p['id']];
        $stmtItem->execute([$order_id, $p['id'], $qty, $p['price']]);
    }

    // Valider transaction
    $pdo->commit();

    // Vider panier
    unset($_SESSION['panier']);

    echo "Commande validée avec succès ! <a href='products.php'>Retour aux produits</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur lors de la validation de la commande : " . $e->getMessage());
}
?>
