<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 🔹 Vérifier si c'est un admin
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Stocker infos admin
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['email'] = $admin['email'];
        $_SESSION['role'] = $admin['role'];

        header("Location: dashboard.php");
        exit;
    }

    // 🔹 Vérifier si c'est un utilisateur normal
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Stocker infos utilisateur
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            // Cas où tu aurais des "admins" dans users aussi
            header("Location: dashboard.php");
        } else {
            header("Location: ../g.html"); // page d'accueil client
        }
        exit;
    }

    $message = "Email ou mot de passe incorrect.";
}
?>

<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Connexion</title>
<link rel="stylesheet" href="../g.css">
</head>
<body>
<h2>Connexion</h2>

<?php if ($message): ?>
<p style="color:red"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="register.php">Inscription</a></p>
</body>
</html>
