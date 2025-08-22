<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: logins.php");
    exit;
}
require_once "config.php";

$message = "";

// --- Supprimer une catégorie ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $message = "🗑 Catégorie supprimée avec succès.";
}

// --- Ajouter ou modifier une catégorie ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);

    if ($name) {
        if ($id) {
            // Modifier
            $stmt = $pdo->prepare("UPDATE categories SET name=? WHERE id=?");
            $stmt->execute([$name, $id]);
            $message = "✏️ Catégorie modifiée avec succès.";
        } else {
            // Ajouter
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $message = "✅ Catégorie ajoutée avec succès.";
        }
    } else {
        $message = "⚠️ Veuillez saisir un nom de catégorie.";
    }
}

// --- Récupérer toutes les catégories ---
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- Pré-remplir formulaire si modification ---
$edit_category = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Catégories</title>
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f4f6f9; }
header { background:#2c3e50; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:22px; }
header a { color:white; text-decoration:none; background:#3498db; padding:8px 12px; border-radius:5px; font-size:14px; }
main { padding:30px; }
h2 { margin-bottom:20px; color:#2c3e50; }
form { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); max-width:500px; margin-bottom:30px; }
label { display:block; margin-top:10px; font-weight:bold; }
input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
button { margin-top:20px; background:#27ae60; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; }
button:hover { background:#219150; }
.message { margin-bottom:15px; padding:10px; border-radius:5px; }
.success { background:#dff0d8; color:#3c763d; }
.error { background:#f2dede; color:#a94442; }
table { width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#3498db; color:white; }
tr:hover { background:#f1f1f1; }
.actions a { margin-right:10px; text-decoration:none; padding:5px 8px; border-radius:4px; font-size:13px; }
.edit { background:#f39c12; color:white; }
.delete { background:#e74c3c; color:white; }
</style>
</head>
<body>
<header>
    <h1>Gestion Catégories</h1>
    <a href="dashboard.php">⬅ Retour Dashboard</a>
</header>
<main>
    <?php if ($message): ?>
        <p class="message <?= strpos($message, '✅') !== false || strpos($message, '✏️') !== false || strpos($message, '🗑') !== false ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <h2><?= $edit_category ? "Modifier la catégorie" : "Ajouter une catégorie" ?></h2>
    <form method="post">
        <?php if ($edit_category): ?>
            <input type="hidden" name="id" value="<?= $edit_category['id'] ?>">
        <?php endif; ?>
        <label>Nom de la catégorie *</label>
        <input type="text" name="name" value="<?= $edit_category['name'] ?? '' ?>" required>
        <button type="submit"><?= $edit_category ? "✏️ Modifier" : "✅ Ajouter" ?></button>
    </form>

    <h2>Catégories existantes</h2>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Actions</th></tr>
        <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td class="actions">
                <a href="admin_categories.php?edit=<?= $c['id'] ?>" class="edit">✏️ Modifier</a>
                <a href="admin_categories.php?delete=<?= $c['id'] ?>" class="delete" onclick="return confirm('Supprimer cette catégorie ?')">🗑 Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
