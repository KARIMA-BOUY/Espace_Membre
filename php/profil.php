<?php
session_start();
require_once '../config/connexion.php';
if (!isset($_SESSION['membre_id'])) {
    header('Location: login.php');
    exit;
}
$id = (int) $_SESSION['membre_id'];
$erreurs = [];
$stmt = $pdo->prepare(
    "SELECT m.*, f.name AS formation_name
     FROM member m
     INNER JOIN formation f ON m.formation_id = f.id
     WHERE m.id = ?"
);
$stmt->execute([$id]);
$membre = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$membre) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
$stmt = $pdo->query("SELECT * FROM formation ORDER BY name");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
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
    $stmt = $pdo->prepare(
        "SELECT id FROM member WHERE email = ? AND id != ?"
    );
    $stmt->execute([$email, $id]);

    if ($stmt->fetch()) {
        $erreurs[] = "Cet email est déjà utilisé.";
    }
    $stmt = $pdo->prepare(
        "SELECT id FROM formation WHERE id = ?"
    );
    $stmt->execute([$formation_id]);

    if (!$stmt->fetch()) {
        $erreurs[] = "Formation invalide.";
    }

    if (empty($erreurs)) {

        $stmt = $pdo->prepare(
            "UPDATE member
             SET nom = ?, prenom = ?, email = ?, formation_id = ?
             WHERE id = ?"
        );
        $stmt->execute([
            $nom,
            $prenom,
            $email,
            $formation_id,
            $id
        ]);

        $_SESSION['message'] = "Profil mis à jour.";

        header('Location: profil.php');
        exit;
    }
    $membre['nom'] = $nom;
    $membre['prenom'] = $prenom;
    $membre['email'] = $email;
    $membre['formation_id'] = $formation_id;
}
$stmt = $pdo->prepare(
    "SELECT MAX(date_connexion)
     FROM connexion
     WHERE member_id = ?"
);
$stmt->execute([$id]);
$derniere = $stmt->fetchColumn();
$stmt = $pdo->prepare(
    "SELECT date_connexion
     FROM connexion
     WHERE member_id = ?
     ORDER BY date_connexion DESC
     LIMIT 5"
);
$stmt->execute([$id]);
$historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <section class="card">

        <div class="top">
            <h1>Mon profil</h1>
            <a class="link-button" href="logout.php">
                Se déconnecter
            </a>
        </div>
        <?php if (!empty($_SESSION['message'])): ?>
            <p class="success">
                <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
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
                value="<?= htmlspecialchars($membre['nom'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <label>Prénom</label>
            <input
                type="text"
                name="prenom"
                value="<?= htmlspecialchars($membre['prenom'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($membre['email'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <label>Formation</label>
            <select name="formation_id" required>

                <?php foreach ($formations as $f): ?>
                    <option
                        value="<?= (int) $f['id'] ?>"
                        <?= (int) $membre['formation_id'] === (int) $f['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($f['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="modifier">
                Modifier
            </button>
        </form>
        <p>
            <strong>Dernière connexion :</strong>
            <?= $derniere
                ? htmlspecialchars($derniere, ENT_QUOTES, 'UTF-8')
                : 'Aucune connexion'
            ?>
        </p>
        <h2>Mes 5 dernières connexions</h2>
        <?php if (!empty($historique)): ?>
            <ul>
                <?php foreach ($historique as $c): ?>
                    <li>
                        <?= htmlspecialchars($c['date_connexion'], ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucun historique.</p>
        <?php endif; ?>
        <a class="danger-button" href="supprimer.php">
            Supprimer mon compte
        </a>
    </section>
</main>

</body>
</html>
