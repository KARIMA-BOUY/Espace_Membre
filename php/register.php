<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once '../config/connexion.php';

$erreurs = [];
$nom = '';
$prenom = '';
$email = '';
$formation_id = '';
$stmt = $pdo->query("SELECT * FROM formation ORDER BY name");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $formation_id = (int) ($_POST['formation_id'] ?? 0);

    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if ($prenom === '') {
        $erreurs[] = "Le prénom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Email invalide.";
    }
    if (strlen($password) < 6) {
        $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
    }
    if ($password !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }
    $stmt = $pdo->prepare("SELECT id FROM member WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        $erreurs[] = "Cet email existe déjà.";
    }

    $stmt = $pdo->prepare("SELECT id FROM formation WHERE id = ?");
    $stmt->execute([$formation_id]);

    if (!$stmt->fetch()) {
        $erreurs[] = "Veuillez choisir une formation valide.";
    }

    if (empty($erreurs)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO member (nom, prenom, email, password, formation_id)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $nom,
            $prenom,
            $email,
            $password_hash,
            $formation_id
        ]);
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<main class="container">
    <section class="card">

        <h1>Créer un compte</h1>

        <p>Remplissez le formulaire pour rejoindre notre espace membre.</p>
        <?php foreach ($erreurs as $erreur): ?>
            <p class="error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endforeach; ?>

        <form method="POST">

            <label>Nom</label>
            <input
                type="text"
                name="nom"
                value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Prénom</label>
            <input
                type="text"
                name="prenom"
                value="<?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label>Mot de passe</label>
            <input
                type="password"
                name="password"
                required
            >

            <label>Confirmer le mot de passe</label>
            <input
                type="password"
                name="confirmation"
                required
            >

            <label>Formation</label>
            <select name="formation_id" required>

                <option value="">Choisir une formation</option>

                <?php foreach ($formations as $f): ?>

                    <option
                        value="<?= (int) $f['id'] ?>"
                        <?= (string) $formation_id === (string) $f['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($f['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                S'inscrire
            </button>

        </form>

        <p>
            Vous avez déjà un compte ?
            <a href="login.php">Se connecter</a>
        </p>

    </section>
</main>

</body>
</html>
