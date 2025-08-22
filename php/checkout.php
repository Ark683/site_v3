<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Vous devez être connecté pour valider une commande.");
}

if (empty($_SESSION['cart'])) {
    die("Votre panier est vide.");
}

try {
    $pdo->beginTransaction();

    $userId = $_SESSION['user_id'];

    // Calcul du total
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($productIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($products as $product) {
        $total += $product['price'] * $_SESSION['cart'][$product['id']];
    }

    // Insérer commande
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([$userId, $total]);
    $orderId = $pdo->lastInsertId();

    // Insérer items
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $stmtItem->execute([$orderId, $product['id'], $qty, $product['price']]);
    }

    $pdo->commit();

    // Vider le panier
    $_SESSION['cart'] = [];

    echo "Commande validée avec succès !";

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur lors de la validation de la commande : " . $e->getMessage());
}
?>
