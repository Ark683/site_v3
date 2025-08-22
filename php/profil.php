<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$host = 'localhost';
$dbname = 'gourmandise';
$user = 'gourmandise';
$pass = 'machin';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les infos utilisateur
$stmt = $pdo->prepare('SELECT email, role, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer l'historique des commandes
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Profil - Gourmandise de Thaouas</title>
<link rel="stylesheet" href="../g.css" />
</head>
<body>
  <h1>Profil utilisateur</h1>
  <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
  <p><strong>Rôle :</strong> <?= htmlspecialchars($user['role']) ?></p>
  <p><strong>Inscrit depuis :</strong> <?= htmlspecialchars($user['created_at']) ?></p>

  <h2>Historique des commandes</h2>
  <?php if ($orders): ?>
    <ul>
      <?php foreach ($orders as $order): ?>
        <li>
          Commande #<?= $order['id'] ?> passée le <?= $order['order_date'] ?> — Statut : <?= $order['status'] ?> — Total : <?= number_format($order['total'], 2) ?> €
          <br>
          <a href="order_details.php?order_id=<?= $order['id'] ?>">Voir les détails</a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>Vous n'avez aucune commande pour le moment.</p>
  <?php endif; ?>

  <p><a href="logout.php">Se déconnecter</a></p>
</body>
</html>
