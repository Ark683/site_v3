<?php
require 'admin_only.php';

// Ajouter un produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $image_url = $_POST['image_url'] ?? '';

    if ($name && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $stock, $image_url]);
        header('Location: admin_products.php');
        exit;
    } else {
        $error = "Nom et prix valides requis.";
    }
}

// Supprimer produit
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_products.php');
    exit;
}

// Liste produits
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8" /><title>Admin - Produits</title></head>
<body>
<h1>Gestion des produits</h1>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<h2>Ajouter un produit</h2>
<form method="post">
    Nom: <input type="text" name="name" required /><br />
    Description: <textarea name="description"></textarea><br />
    Prix: <input type="number" step="0.01" name="price" required /><br />
    Stock: <input type="number" name="stock" value="0" /><br />
    URL image: <input type="text" name="image_url" /><br />
    <button type="submit" name="add_product">Ajouter</button>
</form>

<h2>Liste des produits</h2>
<table border="1" cellpadding="5" cellspacing="0">
<tr><th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
<?php foreach ($products as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= number_format($p['price'],2) ?> €</td>
    <td><?= $p['stock'] ?></td>
    <td><a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a></td>
</tr>
<?php endforeach; ?>
</table>

<a href="admin_orders.php">Voir commandes</a> | <a href="products.php">Retour site</a>
</body>
</html>
