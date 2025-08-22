// Fonction pour récupérer le panier depuis localStorage
function getCart() {
  const cart = localStorage.getItem('cart');
  return cart ? JSON.parse(cart) : [];
}

// Fonction pour sauvegarder le panier dans localStorage
function saveCart(cart) {
  localStorage.setItem('cart', JSON.stringify(cart));
}

// Ajout produit au panier
const addToCartBtn = document.getElementById('add-to-cart');

addToCartBtn.addEventListener('click', () => {
  // Exemple de produit (id, nom, prix)
  const product = {
    id: 'fraisier-001',
    name: 'Fraisier',
    price: 29.99,
    quantity: 1
  };

  let cart = getCart();

  // Vérifier si produit existe déjà dans le panier
  const existingProductIndex = cart.findIndex(item => item.id === product.id);

  if (existingProductIndex !== -1) {
    // Si déjà présent, augmenter la quantité
    cart[existingProductIndex].quantity += 1;
  } else {
    // Sinon, ajouter le produit
    cart.push(product);
  }

  // Sauvegarder panier mis à jour
  saveCart(cart);

  alert(`Produit "${product.name}" ajouté au panier !`);
});
