<?php
// Administration : ajout (sans id) ou modification (?id=) d'un produit
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';
require_admin();

const IMAGE_TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo
const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$produit = $id ? produit($id) : null;
if ($id && !$produit) {
    redirect_with('site/backend/products.php', 'danger', 'Produit introuvable.');
}
$categories = categories();

$valeurs = [
    'nom'          => $produit['nom'] ?? '',
    'description'  => $produit['description'] ?? '',
    'prix'         => $produit['prix'] ?? '',
    'categorie_id' => $produit['categorie_id'] ?? '',
    'stock'        => $produit['stock'] ?? 0,
    'image_url'    => $produit['image_url'] ?? '',
];
$erreurs = [];

/**
 * Enregistre l'image envoyÃ©e dans asset/img/produits/ et renvoie son nom de
 * fichier, ou null s'il n'y a pas de fichier. Ajoute un message Ã  $erreurs
 * si le fichier est refusÃ©.
 */
function enregistrer_image(array &$erreurs): ?string
{
    $f = $_FILES['image'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > IMAGE_TAILLE_MAX) {
        $erreurs['image'] = "L'image doit faire moins de 2 Mo.";
        return null;
    }
    // Type rÃ©el du fichier (et non l'extension annoncÃ©e par le navigateur)
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset(IMAGE_TYPES[$type]) || @getimagesize($f['tmp_name']) === false) {
        $erreurs['image'] = 'Formats acceptÃ©s : JPEG, PNG ou WebP.';
        return null;
    }
    $nom = bin2hex(random_bytes(12)) . '.' . IMAGE_TYPES[$type];
    if (!move_uploaded_file($f['tmp_name'], APP_ROOT . '/asset/img/produits/' . $nom)) {
        $erreurs['image'] = "L'image n'a pas pu Ãªtre enregistrÃ©e.";
        return null;
    }
    return $nom;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $valeurs['nom'] = trim((string) ($_POST['nom'] ?? ''));
    $valeurs['description'] = trim((string) ($_POST['description'] ?? ''));
    $valeurs['prix'] = str_replace(',', '.', trim((string) ($_POST['prix'] ?? '')));
    $valeurs['categorie_id'] = (int) ($_POST['categorie_id'] ?? 0);
    $valeurs['stock'] = trim((string) ($_POST['stock'] ?? ''));

    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est requis.';
    }
    if (!is_numeric($valeurs['prix']) || (float) $valeurs['prix'] < 0) {
        $erreurs['prix'] = 'Indiquez un prix positif (ex. 12,50).';
    }
    if (!in_array($valeurs['categorie_id'], array_map('intval', array_column($categories, 'id')), true)) {
        $erreurs['categorie_id'] = 'Choisissez une catÃ©gorie.';
    }
    if (!ctype_digit((string) $valeurs['stock'])) {
        $erreurs['stock'] = 'Le stock doit Ãªtre un nombre entier positif ou nul.';
    }

    if (!$erreurs) {
        $image = enregistrer_image($erreurs);
        if ($image !== null) {
            $valeurs['image_url'] = $image;
        }
    }

    if (!$erreurs) {
        $donnees = [
            $valeurs['nom'], $valeurs['description'], round((float) $valeurs['prix'], 2),
            $valeurs['categorie_id'], $valeurs['image_url'] ?: null, (int) $valeurs['stock'],
        ];
        if ($produit) {
            db()->prepare('UPDATE produits SET nom = ?, description = ?, prix = ?, categorie_id = ?, image_url = ?, stock = ? WHERE id = ?')
                ->execute([...$donnees, $id]);
            redirect_with('site/backend/products.php', 'success', 'Â« ' . $valeurs['nom'] . ' Â» a Ã©tÃ© mis Ã  jour.');
        }
        db()->prepare('INSERT INTO produits (nom, description, prix, categorie_id, image_url, stock) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute($donnees);
        redirect_with('site/backend/products.php', 'success', 'Â« ' . $valeurs['nom'] . ' Â» a Ã©tÃ© ajoutÃ© au catalogue.');
    }
}

/** Classes et message d'erreur d'un champ. */
$invalide = fn (string $champ) => isset($erreurs[$champ]) ? ' is-invalid' : '';
$erreur = fn (string $champ) => isset($erreurs[$champ]) ? '<div class="invalid-feedback">' . e($erreurs[$champ]) . '</div>' : '';

$titre = $produit ? 'Modifier le produit' : 'Ajouter un produit';
layout_start($titre, ['variante' => 'admin', 'actif' => 'produits']);
?>
<nav aria-label="Fil d'Ariane"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('site/backend/products.php')) ?>">Produits</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($produit ? $produit['nom'] : 'Nouveau produit') ?></li>
</ol></nav>
<?php page_header($titre); ?>
<?php if ($erreurs): ?>
    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i> Le formulaire contient des erreurs : corrigez les champs signalÃ©s.</div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card card-body needs-validation" novalidate style="max-width:860px">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="row g-4">
        <div class="col-md-8">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du produit</label>
                <input type="text" id="nom" name="nom" class="form-control<?= $invalide('nom') ?>" required maxlength="255" value="<?= e($valeurs['nom']) ?>">
                <?= $erreur('nom') ?: '<div class="invalid-feedback">Le nom est requis.</div>' ?>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="5" class="form-control"><?= e($valeurs['description']) ?></textarea>
            </div>
            <div class="row g-3">
                <div class="col-sm-4">
                    <label for="prix" class="form-label">Prix (<?= e(boutique('devise')) ?>)</label>
                    <input type="text" inputmode="decimal" id="prix" name="prix" class="form-control<?= $invalide('prix') ?>" required pattern="\d+([.,]\d{1,2})?" value="<?= e($valeurs['prix']) ?>">
                    <?= $erreur('prix') ?: '<div class="invalid-feedback">Prix invalide (ex. 12,50).</div>' ?>
                </div>
                <div class="col-sm-4">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" id="stock" name="stock" min="0" step="1" class="form-control<?= $invalide('stock') ?>" required value="<?= e($valeurs['stock']) ?>">
                    <?= $erreur('stock') ?: '<div class="invalid-feedback">Stock invalide.</div>' ?>
                </div>
                <div class="col-sm-4">
                    <label for="categorie_id" class="form-label">CatÃ©gorie</label>
                    <select id="categorie_id" name="categorie_id" class="form-select<?= $invalide('categorie_id') ?>" required>
                        <option value="">Choisirâ€¦</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"<?= (int) $c['id'] === (int) $valeurs['categorie_id'] ? ' selected' : '' ?>><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $erreur('categorie_id') ?: '<div class="invalid-feedback">Choisissez une catÃ©gorie.</div>' ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <p class="form-label mb-2">Image</p>
            <img src="<?= e(produit_image($valeurs['image_url'])) ?>" alt="Image actuelle du produit" class="img-fluid rounded-3 mb-2 w-100" style="aspect-ratio:4/3;object-fit:cover;background:var(--regina-rose)">
            <label for="image" class="form-label small"><?= $valeurs['image_url'] ? "Remplacer l'image" : 'Ajouter une image' ?></label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm<?= $invalide('image') ?>" aria-describedby="aide-image">
            <?= $erreur('image') ?>
            <div id="aide-image" class="form-text">JPEG, PNG ou WebP, 2 Mo maximum.</div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary" data-loading-text="Enregistrementâ€¦"><i class="bi bi-check-lg" aria-hidden="true"></i> Enregistrer</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('site/backend/products.php')) ?>">Annuler</a>
    </div>
</form>
<?php layout_end();
