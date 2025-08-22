<?php
require_once "../php/config.php"; // connexion PDO

$category = $_GET['category'] ?? 'traiteur'; // catégorie par défaut
$category_titles = [
    'patisserie' => 'Pâtisserie',
    'traiteur' => 'Traiteur',
    'gourmandise-sucree' => 'Gourmandise sucrée',
    'gourmandise-salee' => 'Gourmandise salée'
];
$title = $category_titles[$category] ?? 'Traiteur';

// Récupérer les produits de la catégorie
$stmt = $pdo->prepare("SELECT * FROM products WHERE category=? ORDER BY id DESC");
$stmt->execute([$category]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> — Gourmandise de Thaouas</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="container">
    <a class="logo" href="../g.html">Gourmandise de Thaouas</a>
    <nav>
      <ul>
        <li><a href="categorie.php?category=patisserie" class="<?= $category==='patisserie'?'active':'' ?>">Pâtisserie</a></li>
        <li><a href="categorie.php?category=traiteur" class="<?= $category==='traiteur'?'active':'' ?>">Traiteur</a></li>
        <li><a href="categorie.php?category=gourmandise-sucree" class="<?= $category==='gourmandise-sucree'?'active':'' ?>">Gourmandise sucrée</a></li>
        <li><a href="categorie.php?category=gourmandise-salee" class="<?= $category==='gourmandise-salee'?'active':'' ?>">Gourmandise salée</a></li>
      </ul>
    </nav>
  </div>
</header>

<main class="container">
  <h1 class="category-title"><?= htmlspecialchars($title) ?></h1>

  <?php if (empty($products)): ?>
      <p>Aucun produit dans cette catégorie pour le moment.</p>
  <?php else: ?>
    <div class="card-grid">
      <?php foreach ($products as $p): ?>
        <article class="card">
          <a href="../produits/produit.php?id=<?= $p['id'] ?>" style="text-decoration:none; color:inherit;">
            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p><?= htmlspecialchars($p['description']) ?></p>
            <p class="price"><?= $p['price'] ?> €</p>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<footer class="site-footer">
  <div class="container">
    <p>© <span id="year"></span> Gourmandise de Thaouas — Tous droits réservés</p>
  </div>
</footer>

<script>
document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>
</html>
