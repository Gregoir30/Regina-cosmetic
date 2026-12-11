<?php
// Connexion (clients et administrateurs)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
start_session();

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_check();

    $email = trim((string) ($_POST['email'] ?? ''));
    $mot_de_passe = (string) ($_POST['mot_de_passe'] ?? '');

    try {
        // Rechercher l'email dans les deux tables (utilisateurs et administrateurs)
        $sql = "
            SELECT id, nom, prenom, mot_de_passe, role_id, 'utilisateur' AS type FROM utilisateurs WHERE email = :email1
            UNION
            SELECT id, nom, prenom, mot_de_passe, role_id, 'administrateur' AS type FROM administrateurs WHERE email = :email2
        ";
        $stmt = db()->prepare($sql);
        $stmt->execute([':email1' => $email, ':email2' => $email]);

        $connecte = false;
        foreach ($stmt->fetchAll() as $row) {
            if (password_verify($mot_de_passe, $row['mot_de_passe'])) {
                // Régénérer l'ID de session pour éviter la fixation de session
                session_regenerate_id(true);

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email'] = $email;
                $_SESSION['nom'] = $row['nom'];
                $_SESSION['prenom'] = $row['prenom'];
                $_SESSION['role_id'] = $row['role_id'];
                $_SESSION['user_type'] = $row['type']; // 'utilisateur' ou 'administrateur'

                $connecte = true;
                break;
            }
        }

        if ($connecte) {
            redirect($_SESSION['user_type'] === 'administrateur'
                ? 'site/frontend/admin.php'
                : 'site/frontend/index.php');
        }
        $error_message = "Email ou Mot de passe incorrect.";
    } catch (PDOException $e) {
        error_log('[Regina] login : ' . $e->getMessage());
        $error_message = "Erreur de connexion à la base de données.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2>Connexion</h2>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email :</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <button type="button" class="btn btn-secondary mt-3" onclick="window.location.href='register.php'">S'inscrire</button>
    </div>
</body>
</html>
