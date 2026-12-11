<?php
// Catalogue : tous les produits, filtrables par catÃ©gorie
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';

$categories = categories();
$categorieId = (int) ($_GET['categorie'] ?? 0);
$categorieNom = '';
foreach ($categories as $c) {
    if ((int) $c['id'] === $categorieId) {
        $categorieNom = $c['nom'];
    }
}
if ($categorieNom === '') {
    $categorieId = 0;
}
$produits = produits($categorieId ?: null);
$retour = 'site/frontend/section2.php' . ($categorieId ? '?categorie=' . $categorieId : '');

layout_start($categorieNom ?: 'Catalogue', ['actif' => 'catalogue']);
page_header($categorieNom ?: 'Catalogue', count($produits) . ' produit' . (count($produits) > 1 ? 's' : ''));
?>
<nav class="category-pills d-flex flex-wrap gap-2 mb-4" aria-label="CatÃ©gories">
    <a class="btn btn-sm <?= $categorieId ? 'btn-outline-primary' : 'btn-primary' ?>" href="<?= e(url('site/frontend/section2.php')) ?>"<?= $categorieId ? '' : ' aria-current="page"' ?>>Tout</a>
    <?php foreach ($categories as $c): $actif = (int) $c['id'] === $categorieId; ?>
        <a class="btn btn-sm <?= $actif ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('site/frontend/section2.php?categorie=' . (int) $c['id'])) ?>"<?= $actif ? ' aria-current="page"' : '' ?>><?= e($c['nom']) ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($produits): ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php foreach ($produits as $p) { echo carte_produit($p, $retour); } ?>
    </div>
<?php else: ?>
    <?= etat_vide('bi-box-seam', 'Aucun produit dans cette catÃ©gorie pour le moment.', '<a class="btn btn-primary" href="' . e(url('site/frontend/section2.php')) . '">Voir tout le catalogue</a>') ?>
<?php endif; ?>
<?php layout_end();
