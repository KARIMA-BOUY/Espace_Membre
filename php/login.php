<?php
session_start();
require_once '../config/connexion.php';
$erreur = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare(
        "SELECT * FROM member WHERE email = ?"
    );
    $stmt->execute([$email]);
    $membre = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($membre && password_verify($password, $membre['password'])) {
        session_regenerate_id(true);
        $_SESSION['membre_id'] = $membre['id'];
        $stmt = $pdo->prepare(
            "INSERT INTO connexion (date_connexion, member_id)
             VALUES (NOW(), ?)"
        );
        $stmt->execute([$membre['id']]);
        header('Location: profil.php');
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <section class="card">
        <h1>Connexion</h1>
        <p>Bienvenue dans votre espace membre.</p>
        <?php if ($erreur !== ''): ?>
            <p class="error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <form method="POST">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Entrez votre email"
                required
            >
            <label>Mot de passe</label>
            <input
                type="password"
                name="password"
                placeholder="Entrez votre mot de passe"
                required
            >
            <button type="submit">
                Se connecter
            </button>
        </form>
        <p>
            Vous n'avez pas de compte ?
            <a href="register.php">Créer un compte</a>
        </p>
        <p>
            <a href="../index.php">Retour à l'accueil</a>
        </p>
    </section>
</main>
</body>
</html>
