<?php
session_start();
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panier — Gourmandise de Thaouas</title>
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
        <li><a href="panier.php" style="font-weight:bold; text-decoration: underline;">Panier</a></li>
      </ul>
    </nav>
  </div>
</header>

<main class="container">
  <h1>Votre panier</h1>
  <div id="cart-items"></div>
  <p id="empty-cart" class="hidden">Votre panier est vide.</p>
</main>

<script>
// === Charger le panier depuis la session ===
async function fetchCart() {
    const cartDiv = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');

    try {
        const resp = await fetch('get_cart.php');
        const cart = await resp.json();

        if (!cart || cart.length === 0) {
            emptyCart.style.display = 'block';
            cartDiv.innerHTML = '';
            return;
        }
        emptyCart.style.display = 'none';

        let html = '<table style="width:100%;border-collapse:collapse">';
        html += `<tr>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                 </tr>`;

        let total = 0;
        cart.forEach(item => {
            const price = parseFloat(item.price);       // convert string to float
            const quantity = parseInt(item.quantity);   // ensure quantity is number
            const subtotal = price * quantity;
            total += subtotal;

            html += `<tr>
                        <td><img src="../images/${item.image_url}" style="width:80px"></td>
                        <td>${item.name}</td>
                        <td>${price.toFixed(2)} €</td>
                        <td><input type="number" value="${quantity}" min="1" style="width:50px"
                                   onchange="updateCart('${item.product_id}', this.value)"></td>
                        <td>${subtotal.toFixed(2)} €</td>
                        <td><button onclick="removeCart('${item.product_id}')">Supprimer</button></td>
                     </tr>`;
        });

        html += `<tr>
                    <td colspan="4" style="text-align:right"><strong>Total :</strong></td>
                    <td colspan="2"><strong>${total.toFixed(2)} €</strong></td>
                 </tr>`;
        html += '</table>';

        cartDiv.innerHTML = html;

    } catch (e) {
        console.error(e);
        alert('Erreur lors du chargement du panier');
    }
}

// === Mettre à jour la quantité ===
async function updateCart(product_id, quantity) {
    try {
        const resp = await fetch('update_cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({product_id, quantity})
        });
        const data = await resp.json();
        if (data.success) fetchCart();
        else alert(data.error || 'Erreur');
    } catch(e) {
        alert('Erreur réseau');
    }
}

// === Supprimer un produit ===
async function removeCart(product_id) {
    try {
        const resp = await fetch('remove_front_cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({product_id})
        });
        const data = await resp.json();
        if (data.success) fetchCart();
        else alert(data.error || 'Erreur');
    } catch(e) {
        alert('Erreur réseau');
    }
}

// Charger le panier au démarrage
fetchCart();
</script>
</body>
</html>
