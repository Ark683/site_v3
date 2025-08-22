<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: logins.php");
    exit;
}

$message = "";

// --- Ajouter ou modifier ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);

    $valid_categories = ['patisserie','traiteur','gourmandise-sucree','gourmandise-salee'];
    if(!in_array($category,$valid_categories)){
        $message = "Catégorie invalide.";
    }

    // Gestion image
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $upload_dir = __DIR__ . '/../images/';
        $tmp_name = $_FILES['image']['tmp_name'];
        $img_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $img_name;
        move_uploaded_file($tmp_name, $target_file);
    }

    if($id){ // modifier
        if(isset($img_name)){
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image_url=?, category=?, stock=? WHERE id=?");
            $stmt->execute([$name,$description,$price,$img_name,$category,$stock,$id]);
        } else {
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, stock=? WHERE id=?");
            $stmt->execute([$name,$description,$price,$category,$stock,$id]);
        }
        $message = "Produit modifié avec succès !";
    } else { // ajouter
        $img_name = $img_name ?? "placeholder.png";
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image_url, category, stock) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name,$description,$price,$img_name,$category,$stock]);
        $id = $pdo->lastInsertId();
        $message = "Produit ajouté avec succès !";
    }

    // --- Générer le fichier produit ---
    $slug = strtolower(str_replace(' ', '-', $name));
    $file_path = __DIR__ . '/../produits/' . $slug . '.php';
    $product_template = <<<HTML
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{$name} — Gourmandise de Thaouas</title>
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
<img src="../images/{$img_name}" alt="{$name}" style="width:100%;border-radius:var(--radius);box-shadow:var(--shadow);">
</div>
<div>
<h1>{$name}</h1>
<p>{$description}</p>
<p style="font-size:1.5rem;font-weight:bold;">Prix : {$price} €</p>
<p style="font-size:1.2rem;font-weight:bold;">Stock : {$stock}</p>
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
HTML;

    file_put_contents($file_path, $product_template);
}

// --- Supprimer un produit ---
if(isset($_GET['delete'])){
    $del_id = intval($_GET['delete']);
    $stmt = $pdo->prepare("SELECT name FROM products WHERE id=?");
    $stmt->execute([$del_id]);
    $p = $stmt->fetch();
    if($p){
        $slug = strtolower(str_replace(' ', '-', $p['name']));
        $file_path = __DIR__ . '/../produits/' . $slug . '.php';
        if(file_exists($file_path)) unlink($file_path);
    }
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$del_id]);
    $message = "Produit supprimé avec succès !";
}

// --- Récupérer tous les produits ---
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gérer Produits — Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Dashboard Admin - Produits</h1>
<p><a href="dashboard.php">Retour Dashboard</a></p>

<?php if($message): ?><p style="color:green;"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<h2>Ajouter / Modifier un produit</h2>
<form method="post" enctype="multipart/form-data" style="display:grid;gap:1rem;max-width:500px;">
<input type="hidden" name="id" value="">
<label>Nom :</label>
<input type="text" name="name" required>
<label>Description :</label>
<textarea name="description"></textarea>
<label>Prix :</label>
<input type="number" step="0.01" name="price" required>
<label>Stock :</label>
<input type="number" name="stock" value="0" required>
<label>Catégorie :</label>
<select name="category" required>
<option value="patisserie">Pâtissière</option>
<option value="traiteur">Traiteur</option>
<option value="gourmandise-sucree">Gourmandise sucrée</option>
<option value="gourmandise-salee">Gourmandise salée</option>
</select>
<label>Image :</label>
<input type="file" name="image" accept="image/*">
<button type="submit">Ajouter / Modifier</button>
</form>

<h2>Produits existants</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Catégorie</th><th>Image</th><th>Actions</th></tr>
<?php foreach($products as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= $p['price'] ?> €</td>
<td><?= $p['stock'] ?></td>
<td><?= htmlspecialchars($p['category']) ?></td>
<td><img src="../images/<?= $p['image_url'] ?>" width="50"></td>
<td>
<a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
<button onclick="fillForm(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>','<?= addslashes($p['description']) ?>',<?= $p['price'] ?>,<?= $p['stock'] ?>,'<?= $p['category'] ?>')">Modifier</button>
</td>
</tr>
<?php endforeach; ?>
</table>

<script>
function fillForm(id,name,desc,price,stock,cat){
    const f = document.querySelector('form');
    f.id.value = id;
    f.name.value = name;
    f.description.value = desc;
    f.price.value = price;
    f.stock.value = stock;
    f.category.value = cat;
}
</script>
</body>
</html>
