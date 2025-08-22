<?php
session_start();
require_once "config.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
        // Vérifier si email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email déjà utilisé.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
            $stmt->execute([$email, $passwordHash]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['email'] = $email;
            header('Location: ../g.html'); // redirection
            exit;
        }
    } else {
        $error = "Email invalide ou mot de passe trop court (6 caractères minimum).";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="../g.css">
</head>
<body>
<h1>Inscription</h1>
<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post">
    <label>Email :</label><br>
    <input type="email" name="email" required /><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required minlength="6" /><br><br>

    <button type="submit">S'inscrire</button>
</form>
<p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
</body>
</html>
