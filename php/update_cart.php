<?php
session_start();
header('Content-Type: application/json');

$product_id = intval($_POST['product_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if ($product_id && isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Produit non trouvé']);
}
