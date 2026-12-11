<?php
// Administration : modification d'un client
require_once __DIR__ . '/../includes/layout.php';
require_admin();

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT id, nom, prenom, email FROM utilisateurs WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) {
    redirect_with(route('admin.clients'), 'danger', 'Client introuvable.');
}
$valeurs = $u;
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['nom', 'prenom', 'email'] as $champ) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }
    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est requis.';
    }
    if ($valeurs['prenom'] === '') {
        $erreurs['prenom'] = 'Le prénom est requis.';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Adresse email invalide.';
    } else {
        $stmt = db()->prepare('SELECT 1 FROM utilisateurs WHERE email = ? AND id <> ? UNION SELECT 1 FROM administrateurs WHERE email = ?');
        $stmt->execute([$valeurs['email'], $id, $valeurs['email']]);
        if ($stmt->fetchColumn()) {
            $erreurs['email'] = 'Cette adresse est déjà utilisée par un autre compte.';
        }
    }
    if (!$erreurs) {
        db()->prepare('UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ?')
            ->execute([$valeurs['nom'], $valeurs['prenom'], $valeurs['email'], $id]);
        redirect_with(route('admin.clients.voir', ['id' => $id]), 'success', 'Les informations du client ont été mises à jour.');
    }
}

$invalide = fn (string $c) => isset($erreurs[$c]) ? ' is-invalid' : '';
$erreur = fn (string $c, string $defaut) => '<div class="invalid-feedback">' . e($erreurs[$c] ?? $defaut) . '</div>';
$nom = $u['prenom'] . ' ' . $u['nom'];

layout_start('Modifier ' . $nom, ['variante' => 'admin', 'actif' => 'clients']);
?>
<nav aria-label="Fil d'Ariane"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(route('admin.clients')) ?>">Clients</a></li>
    <li class="breadcrumb-item"><a href="<?= e(route('admin.clients.voir', ['id' => $id])) ?>"><?= e($nom) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page">Modifier</li>
</ol></nav>
<?php page_header('Modifier le client'); ?>
<form method="post" class="card card-body needs-validation" novalidate style="max-width:560px">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control<?= $invalide('prenom') ?>" required maxlength="100" value="<?= e($valeurs['prenom']) ?>">
            <?= $erreur('prenom', 'Le prénom est requis.') ?>
        </div>
        <div class="col-sm-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control<?= $invalide('nom') ?>" required maxlength="100" value="<?= e($valeurs['nom']) ?>">
            <?= $erreur('nom', 'Le nom est requis.') ?>
        </div>
    </div>
    <div class="mb-4">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" id="email" name="email" class="form-control<?= $invalide('email') ?>" required maxlength="255" value="<?= e($valeurs['email']) ?>">
        <?= $erreur('email', 'Adresse email invalide.') ?>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Enregistrer</button>
        <a class="btn btn-outline-secondary" href="<?= e(route('admin.clients.voir', ['id' => $id])) ?>">Annuler</a>
    </div>
</form>
<?php layout_end();
