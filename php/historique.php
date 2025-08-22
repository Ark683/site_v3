<?php
session_start();
require 'config.php';

// Vérifier utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les commandes de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Historique des commandes</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
    <h1>Votre historique de commandes</h1>
    <nav>
        <a href="products.php">Produits</a> |
        <a href="panier.php">Panier</a> |
        <a href="profil.php">Profil</a> |
        <a href="logout.php">Déconnexion</a>
    </nav>
</header>

<main>
<?php if (empty($orders)): ?>
    <p>Vous n'avez passé aucune commande pour le moment.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <section class="order">
            <h2>Commande #<?= htmlspecialchars($order['id']) ?> — <?= htmlspecialchars($order['order_date']) ?> — Statut : <?= htmlspecialchars($order['status']) ?></h2>
            <p>Total : <?= number_format($order['total'], 2, ',', ' ') ?> €</p>
            <h3>Articles :</h3>
            <ul>
            <?php
            // Récupérer les items de la commande
            $stmtItems = $pdo->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $stmtItems->execute([$order['id']]);
            $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
            foreach ($items as $item): ?>
                <li><?= htmlspecialchars($item['name']) ?> — Quantité : <?= $item['quantity'] ?> — Prix unitaire : <?= number_format($item['price'], 2, ',', ' ') ?> €</li>
            <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
</main>
</body>
</html>
