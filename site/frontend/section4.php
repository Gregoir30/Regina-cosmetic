<?php
// Recherche de produits (?q=...)
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';

$q = trim((string) ($_GET['q'] ?? ''));
$resultats = $q !== '' ? produits(null, $q) : [];

layout_start($q !== '' ? 'Recherche : ' . $q : 'Recherche', ['actif' => 'recherche']);
page_header('Recherche', $q !== '' ? count($resultats) . ' rÃ©sultat' . (count($resultats) > 1 ? 's' : '') . ' pour Â« ' . $q . ' Â»' : '');
?>
<form class="mb-4" role="search" method="get" action="<?= e(url('site/frontend/section4.php')) ?>" style="max-width:560px">
    <label for="q" class="form-label">Nom, description ou catÃ©gorie</label>
    <div class="input-group">
        <input type="search" id="q" name="q" class="form-control form-control-lg" value="<?= e($q) ?>" placeholder="ex. crÃ¨me, parfum, vernisâ€¦" autofocus>
        <button class="btn btn-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Rechercher</button>
    </div>
</form>
<?php if ($q === ''): ?>
    <?= etat_vide('bi-search', 'Saisissez un mot-clÃ© pour trouver un produit.') ?>
<?php elseif (!$resultats): ?>
    <?= etat_vide('bi-emoji-frown', 'Aucun produit ne correspond Ã  votre recherche.', '<a class="btn btn-primary" href="' . e(url('site/frontend/section2.php')) . '">Parcourir le catalogue</a>') ?>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php foreach ($resultats as $p) { echo carte_produit($p, 'site/frontend/section4.php?q=' . rawurlencode($q)); } ?>
    </div>
<?php endif; ?>
<?php layout_end();
