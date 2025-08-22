<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: logins.php");
    exit;
}
require_once "config.php";

// Récupérer tous les produits
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer tous les avis
$reviews = $pdo->query("
    SELECT r.*, u.email as user_email, p.name as product_name 
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    ORDER BY r.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f4f6f9;
        color: #333;
    }
    header {
        background: #2c3e50;
        color: white;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    header h1 {
        margin: 0;
        font-size: 24px;
    }
    header a {
        color: white;
        text-decoration: none;
        background: #e74c3c;
        padding: 8px 12px;
        border-radius: 5px;
        font-size: 14px;
    }
    main {
        padding: 20px 40px;
    }
    h2 {
        margin-top: 40px;
        font-size: 20px;
        color: #2c3e50;
    }
    a.btn {
        display: inline-block;
        margin: 10px 0;
        padding: 8px 15px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background: #34495e;
        color: white;
    }
    tr:hover {
        background: #f1f1f1;
    }
    .actions a {
        margin-right: 10px;
        text-decoration: none;
        color: #2980b9;
        font-weight: bold;
    }
    .actions a.delete {
        color: #e74c3c;
    }
</style>
</head>
<body>
<header>
    <h1>Dashboard Admin</h1>
    <a href="logouts.php">Se déconnecter</a>
</header>

<main>
    <h2>Produits</h2>
    <a href="add_product.php" class="btn">➕ Ajouter un produit</a>
    <table>
        <tr>
            <th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= $p['price'] ?> €</td>
            <td><?= $p['stock'] ?></td>
            <td class="actions">
                <a href="admin_edit_product.php?id=<?= $p['id'] ?>">✏️ Modifier</a>
                <a href="admin_delete_product.php?id=<?= $p['id'] ?>" class="delete" onclick="return confirm('Supprimer ?')">🗑️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Avis</h2>
    <table>
        <tr>
            <th>ID</th><th>Produit</th><th>Utilisateur</th><th>Note</th><th>Commentaire</th><th>Actions</th>
        </tr>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['product_name']) ?></td>
            <td><?= htmlspecialchars($r['user_email']) ?></td>
            <td><?= $r['rating'] ?>/5</td>
            <td><?= htmlspecialchars($r['comment']) ?></td>
            <td class="actions">
                <a href="admin_delete_review.php?id=<?= $r['id'] ?>" class="delete" onclick="return confirm('Supprimer ?')">🗑️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
