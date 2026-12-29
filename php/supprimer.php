<?php
session_start();
require_once '../config/connexion.php';
if (!isset($_SESSION['membre_id'])) {
    header('Location: login.php');
    exit;
}

$id = (int) $_SESSION['membre_id'];
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "DELETE FROM connexion WHERE member_id = ?"
        );
        $stmt->execute([$id]);
        $stmt = $pdo->prepare(
            "DELETE FROM member WHERE id = ?"
        );
        $stmt->execute([$id]);
        $pdo->commit();
        session_unset();
        session_destroy();
        header('Location: register.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $erreur = "Erreur lors de la suppression du compte.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer mon compte</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<main class="container">
    <section class="card">
        <h1>Supprimer mon compte</h1>
        <p>
            Êtes-vous sûr de vouloir supprimer votre compte ?
            Cette action est définitive.
        </p>
        <?php if ($erreur !== ''): ?>
            <p class="error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <form method="POST">
            <button type="submit" name="confirmer" class="danger-button">
                Oui, supprimer mon compte
            </button>
        </form>
        <a href="profil.php" class="link-button">
            Annuler
        </a>
    </section>
</main>
</body>
</html>
