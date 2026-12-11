<?php
// Connexion (clients et administrateurs)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/panier.php';
start_session();

// Page où revenir après connexion (ex. le panier)
$retour = chemin_retour($_POST['retour'] ?? $_GET['retour'] ?? null, '');
$email = '';

// Déjà connecté : inutile d'afficher le formulaire
if (is_logged_in() && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(is_admin() ? 'site/frontend/admin.php' : 'site/frontend/index.php');
}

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
            flash('success', 'Bonjour ' . $_SESSION['prenom'] . ', vous êtes connecté(e).');
            if ($retour !== '') {
                redirect($retour);
            }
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

layout_start('Connexion', ['variante' => 'auth']);
?>
<h1 class="h3 text-center mb-4">Connexion</h1>
<?php if (isset($error_message)): ?>
    <div class="alert alert-danger d-flex gap-2" role="alert"><i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i><div><?= e($error_message) ?></div></div>
<?php endif; ?>
<form method="post" action="" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="retour" value="<?= e($retour) ?>">
    <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" id="email" name="email" class="form-control" required autocomplete="email" autofocus value="<?= e($email) ?>">
        <div class="invalid-feedback">Indiquez votre adresse email.</div>
    </div>
    <div class="mb-4">
        <label for="mot_de_passe" class="form-label">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required autocomplete="current-password">
        <div class="invalid-feedback">Indiquez votre mot de passe.</div>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading-text="Connexion…">Se connecter</button>
</form>
<p class="text-center small mt-4 mb-0">Pas encore de compte ?
    <a href="<?= e(url('loginpage/register.php' . ($retour !== '' ? '?retour=' . rawurlencode($retour) : ''))) ?>">Créer un compte</a></p>
<?php layout_end();
