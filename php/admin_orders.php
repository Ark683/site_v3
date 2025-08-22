<?php
require 'admin_only.php';

$stmt = $pdo->query("SELECT o.*, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
$orders = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8" /><title>Admin - Commandes</title></head>
<body>
<h1>Gestion des commandes</h1>

<table border="1" cellpadding="5" cellspacing="0">
<tr><th>ID</th><th>Utilisateur</th><th>Date</th><th>Statut</th><th>Total</th></tr>
<?php foreach ($orders as $order): ?>
<tr>
    <td><?= $order['id'] ?></td>
    <td><?= htmlspecialchars($order['email']) ?></td>
    <td><?= $order['order_date'] ?></td>
    <td><?= $order['status'] ?></td>
    <td><?= number_format($order['total'], 2) ?> €</td>
</tr>
<?php endforeach; ?>
</table>

<a href="admin_products.php">Retour produits</a>
</body>
</html>
