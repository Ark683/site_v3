<?php
session_start();
header('Content-Type: application/json');

// Récupération des données envoyées
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['product_id'], $data['quantity'], $data['name'], $data['price'], $data['image_url'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

$product_id = intval($data['product_id']);
$quantity = max(1, intval($data['quantity']));
$name = $data['name'];
$price = floatval($data['price']);
$image_url = $data['image_url'];

// Initialiser le panier
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajouter ou mettre à jour le produit dans le panier
$cart =& $_SESSION['cart'];

if (isset($cart[$product_id])) {
    $cart[$product_id]['quantity'] += $quantity;
} else {
    $cart[$product_id] = [
        'product_id' => $product_id,
        'name' => $name,
        'price' => $price,
        'image_url' => $image_url,
        'quantity' => $quantity
    ];
}

echo json_encode(['success' => true, 'message' => 'Produit ajouté au panier']);
?>
