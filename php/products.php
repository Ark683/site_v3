<?php
session_start();
require 'config.php';

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    header("Location: products.php");
    exit();
}

$produits = $pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Produits</title></head>
<body>
<h1>Nos Produits</h1>
<ul>
<?php foreach ($produits as $prod): ?>
    <li>
      <?=htmlspecialchars($prod['name'])?> - <?=number_format($prod['price'],2)?> €
      <a href="?add=<?=$prod['id']?>">Ajouter au panier</a>
    </li>
<?php endforeach; ?>
</ul>

<a href="panier.php">Voir le panier (<?=array_sum($_SESSION['panier'] ?? [])?>)</a>
</body>
</html>
