<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";
    } else {
        // Connexion à ta BDD
        $pdo = new PDO("mysql:host=localhost;dbname=gourmandise;charset=utf8mb4", "root", "");
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Générer un token unique
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = ?");
            $stmt->execute([$token, $email]);

            // Lien de réinitialisation
            $resetLink = "http://localhost/reset_password.php?token=$token";

            // Envoi email
            require __DIR__ . '/vendor/autoload.php';
            $mail = new PHPMailer\PHPMailer\PHPMailer();

            try {
                // Config SMTP Gmail
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'achgur755@gmail.com';
                $mail->Password = 'TON_MOT_DE_PASSE_APP';
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('achgur755@gmail.com', 'Gourmandise de Thaouas');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Réinitialisation de votre mot de passe';
                $mail->Body = "Bonjour,<br><br>Cliquez sur le lien pour réinitialiser votre mot de passe : <a href='$resetLink'>$resetLink</a><br><br>Ce lien expirera dans 1 heure.";

                if ($mail->send()) {
                    $success = "Un lien de réinitialisation a été envoyé à votre adresse email.";
                } else {
                    $error = "Erreur lors de l'envoi de l'email.";
                }
            } catch (Exception $e) {
                $error = "Erreur Mailer : {$mail->ErrorInfo}";
            }
        } else {
            $error = "Aucun compte trouvé avec cet email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
</head>
<body>
<h1>Mot de passe oublié</h1>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
<form method="post">
    <label>Email :</label>
    <input type="email" name="email" required>
    <button type="submit">Envoyer</button>
</form>
</body>
</html>
