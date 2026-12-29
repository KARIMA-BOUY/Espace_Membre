<?php
session_start();

// Vérifier si le membre est connecté
if (isset($_SESSION['membre_id'])) {
    header('Location: php/profil.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace Membre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<main class="container">
    <section class="card">

        <h1>Bienvenue dans notre Espace Membre</h1>

        <p>
            Gérez votre compte et consultez vos informations
            personnelles facilement.
        </p>

        <a href="php/login.php" class="link-button">
            Se connecter
        </a>

        <a href="php/register.php" class="link-button">
            Créer un compte
        </a>

    </section>
</main>

</body>
</html>
