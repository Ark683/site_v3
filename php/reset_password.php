<?php
$pdo = new PDO("mysql:host=localhost;dbname=gourmandise;charset=utf8mb4", "root", "");
$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $token = $_POST['token'] ?? '';

    if (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expire > NOW()");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expire = NULL WHERE id = ?");
            $stmt->execute([$hash, $user['id']]);
            $success = "Mot de passe modifié avec succès. Vous pouvez <a href='login.php'>vous connecter</a>.";
        } else {
            $error = "Lien invalide ou expiré.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation du mot de passe</title>
</head>
<body>
<h1>Réinitialiser le mot de passe</h1>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if (empty($success)): ?>
<form method="post">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <label>Nouveau mot de passe :</label>
    <input type="password" name="password" required>
    <button type="submit">Changer le mot de passe</button>
</form>
<?php endif; ?>
</body>
</html>
