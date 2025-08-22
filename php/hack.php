<?php
require_once "config.php"; // connexion PDO dans $pdo

function genererMotDePasse($longueur = 12) {
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
    return substr(str_shuffle(str_repeat($caracteres, $longueur)), 0, $longueur);
}

while (true) {
    // Générer un mot de passe aléatoire
    $mot_de_passe = genererMotDePasse();
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Supprimer l’ancien admin pour ne garder qu’un seul (optionnel)
    $pdo->exec("DELETE FROM admins WHERE email='mdasvotre@66optrahf.com'");

    // Insérer le nouvel admin
    $stmt = $pdo->prepare("INSERT INTO admins (email, password_hash) VALUES (?, ?)");
    $stmt->execute(['mdasvotre@66optrahf.com', $mot_de_passe_hash]);

    // Afficher le mot de passe clair
    echo "=========================\n";
    echo "Nouvel admin généré !\n";
    echo "Email : admin@example.com\n";
    echo "Mot de passe (clair) : $mot_de_passe\n";
    echo "=========================\n\n";

    // Attendre 30 secondes avant de régénérer
    sleep(30);
}
?>
