<?php
session_start();
header('Content-Type: application/json');

$product_id = $_POST['product_id'] ?? '';

if ($product_id && isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Produit non trouvé']);
}
