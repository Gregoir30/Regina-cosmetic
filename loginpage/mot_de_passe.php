<?php
// Changement du mot de passe du compte connectÃ© (client ou administrateur)
require_once __DIR__ . '/../includes/layout.php';
require_login();

const MDP_LONGUEUR_MIN = 8;

$estAdmin = is_admin();
$table = $estAdmin ? 'administrateurs' : 'utilisateurs'; // liste blanche, jamais une saisie
$userId = (int) $_SESSION['user_id'];
$retour = $estAdmin ? 'site/frontend/admin.php' : 'loginpage/mycount.php';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $actuel = (string) ($_POST['actuel'] ?? '');
    $nouveau = (string) ($_POST['nouveau'] ?? '');
    $confirmation = (string) ($_POST['confirmation'] ?? '');

    $stmt = db()->prepare("SELECT mot_de_passe FROM $table WHERE id = ?");
    $stmt->execute([$userId]);
    $hash = $stmt->fetchColumn();
    if ($hash === false) {
        redirect('loginpage/logout.php'); // compte supprimÃ© entre-temps
    }

    if (!password_verify($actuel, $hash)) {
        $erreurs['actuel'] = 'Le mot de passe actuel est incorrect.';
    }
    if (mb_strlen($nouveau) < MDP_LONGUEUR_MIN) {
        $erreurs['nouveau'] = 'Le nouveau mot de passe doit contenir au moins ' . MDP_LONGUEUR_MIN . ' caractÃ¨res.';
    } elseif ($nouveau === $actuel) {
        $erreurs['nouveau'] = "Le nouveau mot de passe doit Ãªtre diffÃ©rent de l'actuel.";
    }
    if ($confirmation !== $nouveau) {
        $erreurs['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
    }

    if (!$erreurs) {
        db()->prepare("UPDATE $table SET mot_de_passe = ? WHERE id = ?")
            ->execute([password_hash($nouveau, PASSWORD_DEFAULT), $userId]);
        session_regenerate_id(true);
        redirect_with($retour, 'success', 'Votre mot de passe a Ã©tÃ© modifiÃ©.');
    }
}

$invalide = fn (string $c) => isset($erreurs[$c]) ? ' is-invalid' : '';
$erreur = fn (string $c, string $defaut) => '<div class="invalid-feedback">' . e($erreurs[$c] ?? $defaut) . '</div>';

layout_start('Changer de mot de passe', $estAdmin ? ['variante' => 'admin'] : ['actif' => 'compte']);
?>
<nav aria-label="Fil d'Ariane"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url($retour)) ?>"><?= $estAdmin ? 'Tableau de bord' : 'Mon compte' ?></a></li>
    <li class="breadcrumb-item active" aria-current="page">Mot de passe</li>
</ol></nav>
<?php page_header('Changer de mot de passe'); ?>
<form method="post" class="card card-body needs-validation" novalidate style="max-width:520px">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="actuel" class="form-label">Mot de passe actuel</label>
        <input type="password" id="actuel" name="actuel" class="form-control<?= $invalide('actuel') ?>" required autocomplete="current-password" autofocus>
        <?= $erreur('actuel', 'Indiquez votre mot de passe actuel.') ?>
    </div>
    <div class="mb-3">
        <label for="nouveau" class="form-label">Nouveau mot de passe</label>
        <input type="password" id="nouveau" name="nouveau" class="form-control<?= $invalide('nouveau') ?>" required minlength="<?= MDP_LONGUEUR_MIN ?>" autocomplete="new-password" aria-describedby="aide-nouveau">
        <div id="aide-nouveau" class="form-text"><?= MDP_LONGUEUR_MIN ?> caractÃ¨res minimum. Une phrase de plusieurs mots est facile Ã  retenir et difficile Ã  deviner.</div>
        <?= $erreur('nouveau', 'Au moins ' . MDP_LONGUEUR_MIN . ' caractÃ¨res.') ?>
    </div>
    <div class="mb-4">
        <label for="confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" class="form-control<?= $invalide('confirmation') ?>" required minlength="<?= MDP_LONGUEUR_MIN ?>" autocomplete="new-password">
        <?= $erreur('confirmation', 'Confirmez le nouveau mot de passe.') ?>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" data-loading-text="Enregistrementâ€¦"><i class="bi bi-key" aria-hidden="true"></i> Changer le mot de passe</button>
        <a class="btn btn-outline-secondary" href="<?= e(url($retour)) ?>">Annuler</a>
    </div>
</form>
<?php layout_end();
