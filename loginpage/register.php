<?php
// Inscription d'un client
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
start_session();

$errors = [];
$old = ['nom' => '', 'prenom' => '', 'email' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_check();

    $old['nom'] = trim((string) ($_POST['nom'] ?? ''));
    $old['prenom'] = trim((string) ($_POST['prenom'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $mot_de_passe = (string) ($_POST['mot_de_passe'] ?? '');

    // Validation des données
    if ($old['nom'] === '' || $old['prenom'] === '') {
        $errors[] = "Le nom et le prénom sont requis.";
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide.";
    }
    if (strlen($mot_de_passe) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (!$errors) {
        // L'email ne doit pas déjà être utilisé (client ou administrateur)
        $stmt = db()->prepare('SELECT 1 FROM utilisateurs WHERE email = ? UNION SELECT 1 FROM administrateurs WHERE email = ?');
        $stmt->execute([$old['email'], $old['email']]);
        if ($stmt->fetchColumn()) {
            $errors[] = "Un compte existe déjà avec cette adresse email.";
        }
    }

    if (!$errors) {
        $role_id = 1; // Rôle par défaut : utilisateur
        $stmt = db()->prepare('INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $old['nom'],
            $old['prenom'],
            $old['email'],
            password_hash($mot_de_passe, PASSWORD_DEFAULT),
            $role_id,
        ]);

        // Connexion automatique après l'inscription
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) db()->lastInsertId();
        $_SESSION['email'] = $old['email'];
        $_SESSION['nom'] = $old['nom'];
        $_SESSION['prenom'] = $old['prenom'];
        $_SESSION['role_id'] = $role_id;
        $_SESSION['user_type'] = 'utilisateur';

        redirect('site/frontend/index.php');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Inscription</title>
</head>
<body>
    <div class="container mt-5">
        <h2>Inscription</h2>
        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom :</label>
                <input type="text" id="nom" name="nom" class="form-control" value="<?= e($old['nom']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom :</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="<?= e($old['prenom']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email :</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" minlength="8" autocomplete="new-password" required>
            </div>
            <button type="submit" name="register" class="btn btn-primary">S'inscrire</button>
        </form>
        <button type="button" class="btn btn-secondary mt-3" onclick="window.location.href='login.php'">Se connecter</button>
    </div>
</body>
</html>
