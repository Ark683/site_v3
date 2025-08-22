<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>pastel — Gourmandise de Thaouas</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
<div class="container">
<a class="logo" href="../g.html">Gourmandise de Thaouas</a>
<nav>
<ul>
<li><a href="../categorie/categorie.php?cat=patisserie">Pâtissière</a></li>
<li><a href="../categorie/categorie.php?cat=traiteur">Traiteur</a></li>
<li><a href="../categorie/categorie.php?cat=gourmandise-sucree">Gourmandise sucrée</a></li>
<li><a href="../categorie/categorie.php?cat=gourmandise-salee">Gourmandise salée</a></li>
<li><a href="../php/panier.php">Panier</a></li>
</ul>
</nav>
</div>
</header>

<main class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
<div>
<img src="../images/68a884604108a_pastel au thon.jpg" alt="pastel" style="width:100%;border-radius:var(--radius);box-shadow:var(--shadow);">
</div>
<div>
<h1>pastel</h1>
<p>pastel du thon</p>
<p style="font-size:1.5rem;font-weight:bold;">Prix : 3 €</p>
<p style="font-size:1.2rem;font-weight:bold;">Stock : 20</p>
<button id="add-to-cart" class="btn">Ajouter au panier</button>
<div style="margin-top:2rem;">
<h2>Laisser un avis</h2>
<form id="review-form" style="display:grid;gap:0.5rem;max-width:400px;">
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
<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>
</html>