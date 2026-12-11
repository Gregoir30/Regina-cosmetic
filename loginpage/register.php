<?php
// Inscription d'un client
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/panier.php';
start_session();

$retour = chemin_retour($_POST['retour'] ?? $_GET['retour'] ?? null, 'site/frontend/index.php');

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

        redirect_with($retour, 'success', 'Bienvenue ' . $old['prenom'] . ' ! Votre compte est créé.');
    }
}

layout_start('Inscription', ['variante' => 'auth']);
?>
<h1 class="h3 text-center mb-4">Créer un compte</h1>
<?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i> <?= e($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<form method="post" action="" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="retour" value="<?= e($retour) ?>">
    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required maxlength="100" autocomplete="given-name" value="<?= e($old['prenom']) ?>">
            <div class="invalid-feedback">Indiquez votre prénom.</div>
        </div>
        <div class="col-sm-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" required maxlength="100" autocomplete="family-name" value="<?= e($old['nom']) ?>">
            <div class="invalid-feedback">Indiquez votre nom.</div>
        </div>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" id="email" name="email" class="form-control" required maxlength="255" autocomplete="email" value="<?= e($old['email']) ?>">
        <div class="invalid-feedback">Indiquez une adresse email valide.</div>
    </div>
    <div class="mb-4">
        <label for="mot_de_passe" class="form-label">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required minlength="8" autocomplete="new-password" aria-describedby="aide-mdp">
        <div id="aide-mdp" class="form-text">8 caractères minimum.</div>
        <div class="invalid-feedback">Le mot de passe doit contenir au moins 8 caractères.</div>
    </div>
    <button type="submit" class="btn btn-primary w-100" data-loading-text="Création…">Créer mon compte</button>
</form>
<p class="text-center small mt-4 mb-0">Déjà inscrit(e) ? <a href="<?= e(url('loginpage/login.php')) ?>">Se connecter</a></p>
<?php layout_end();
