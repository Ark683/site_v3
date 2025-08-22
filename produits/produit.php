<?php
session_start();
require_once "../php/config.php"; // connexion PDO

// Récupérer l'id du produit depuis l'URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($product_id <= 0){
    die("Produit non trouvé.");
}

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    die("Produit introuvable.");
}

// Pour le titre lisible de la catégorie
$category_titles = [
    'patisserie' => 'Pâtissière',
    'traiteur' => 'Traiteur',
    'gourmandise-sucree' => 'Gourmandise sucrée',
    'gourmandise-salee' => 'Gourmandise salée'
];
$category_title = $category_titles[$product['category']] ?? $product['category'];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($product['name']) ?> — Gourmandise de Thaouas</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
<div class="container">
<a class="logo" href="../g.html">Gourmandise de Thaouas</a>
<nav>
<ul>
<li><a href="/categorie/categorie.php?category=patisserie">Patissière</a></li>
<li><a href="/categorie/categorie.php?category=Traiteur">Traiteur</a></li>
<li><a href="/categorie/categorie.php?category=gourmandise-sucree">Gourmandise sucrée</a></li>
<li><a href="/categorie/categorie.php?category=gourmandise-salee">Gourmandise salée</a></li>
<li><a href="../php/panier.php">Panier</a></li>
</ul>
</nav>
</div>
</header>

<main class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
<div>
<img src="../images/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;border-radius:var(--radius);box-shadow:var(--shadow);">
</div>
<div>
<h1><?= htmlspecialchars($product['name']) ?></h1>
<p><?= htmlspecialchars($product['description']) ?></p>
<p style="font-size:1.5rem;font-weight:bold;">Prix : <?= $product['price'] ?> €</p>
<p style="font-size:1.2rem;font-weight:bold;">Stock : <?= $product['stock'] ?></p>
<button id="add-to-cart" class="btn">Ajouter au panier</button>

<div style="margin-top:2rem;">
<h2>Laisser un avis</h2>
<form id="review-form" style="display:grid;gap:0.5rem;max-width:400px;">
<input type="hidden" name="product_id" value="<?= $product['id'] ?>">
<label for="rating">Note :</label>
<select name="rating" id="rating" required>
<option value="">-- Choisir --</option>
<option value="5">⭐⭐⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="2">⭐⭐</option>
<option value="1">⭐</option>
</select>
<label for="comment">Commentaire :</label>
<textarea name="comment" id="comment" required></textarea>
<button type="submit" class="btn">Envoyer</button>
</form>
</div>

<div style="margin-top:2rem;">
<h2>Avis clients</h2>
<ul id="reviews" style="list-style:none;padding:0;margin:0;display:grid;gap:1rem;">
<li>Chargement des avis...</li>
</ul>
</div>
</div>
</main>

<footer class="site-footer">
<div class="container">
<p>© <span id="year"></span> Gourmandise de Thaouas — Tous droits réservés</p>
</div>
</footer>

<script>
document.getElementById('year').textContent = new Date().getFullYear();

// --- Charger les avis ---
async function loadReviews(){
    const reviewsUl = document.getElementById('reviews');
    reviewsUl.innerHTML = '<li>Chargement des avis...</li>';
    try{
        const resp = await fetch('../php/get_reviews.php?product_id=<?= $product['id'] ?>');
        const reviews = await resp.json();
        if(reviews.length === 0){
            reviewsUl.innerHTML = '<li>Aucun avis pour le moment.</li>';
            return;
        }
        reviewsUl.innerHTML = '';
        reviews.forEach(r => {
            const li = document.createElement('li');
            li.innerHTML = `<strong>${r.user_name}</strong> (${r.rating}⭐) <br>${r.comment}`;
            reviewsUl.appendChild(li);
        });
    }catch(e){
        reviewsUl.innerHTML = '<li>Erreur lors du chargement des avis.</li>';
        console.error(e);
    }
}
loadReviews();

// --- Ajouter un avis ---
document.getElementById('review-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);

  try {
    const resp = await fetch('../php/add_reviews.php', { method: 'POST', body: formData });
    const data = await resp.json();

    if(data.success){
      alert('Avis ajouté !');
      e.target.reset();
      loadReviews();
    } else {
      alert(data.error || 'Erreur lors de l’ajout de l’avis.');
    }
  } catch(err){
    console.error(err);
    alert('Erreur réseau.');
  }
});

// --- Ajouter au panier ---
document.getElementById('add-to-cart').addEventListener('click', async () => {
    try{
        const resp = await fetch('../php/add_to_cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                product_id: <?= $product['id'] ?>,
                name: "<?= addslashes($product['name']) ?>",
                price: parseFloat(<?= $product['price'] ?>),
                image_url: "<?= addslashes($product['image_url']) ?>",
                quantity: 1
            })
        });
        const data = await resp.json();
        if(data.success) alert('Produit ajouté au panier !');
        else alert(data.error || 'Erreur lors de l’ajout.');
    }catch(e){
        console.error(e);
        alert('Erreur réseau.');
    }
});
</script>
</body>
</html>
