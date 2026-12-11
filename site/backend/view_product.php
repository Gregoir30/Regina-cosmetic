<?php
// Fiche produit
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';

$produit = produit((int) ($_GET['id'] ?? 0));
if (!$produit) {
    http_response_code(404);
    layout_start('Produit introuvable', ['actif' => 'catalogue']);
    echo etat_vide('bi-search', "Ce produit n'existe pas ou n'est plus disponible.",
        '<a class="btn btn-primary" href="' . e(url('site/frontend/section2.php')) . '">Retour au catalogue</a>');
    layout_end();
    exit;
}
$stock = (int) $produit['stock'];

layout_start($produit['nom'], ['actif' => 'catalogue', 'description' => (string) $produit['description']]);
?>
<nav aria-label="Fil d'Ariane" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(url('site/frontend/section2.php')) ?>">Catalogue</a></li>
        <?php if ($produit['categorie']): ?>
            <li class="breadcrumb-item"><a href="<?= e(url('site/frontend/section2.php?categorie=' . (int) $produit['categorie_id'])) ?>"><?= e($produit['categorie']) ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active" aria-current="page"><?= e($produit['nom']) ?></li>
    </ol>
</nav>
<div class="row g-5">
    <div class="col-md-6">
        <img src="<?= e(produit_image($produit['image_url'])) ?>" alt="<?= e($produit['nom']) ?>" class="img-fluid rounded-4 w-100" style="aspect-ratio:4/3;object-fit:cover;background:var(--regina-rose)">
    </div>
    <div class="col-md-6">
        <h1 class="mb-2"><?= e($produit['nom']) ?></h1>
        <p class="price fs-3 mb-3"><?= e(prix($produit['prix'])) ?></p>
        <p class="mb-4"><?= nl2br(e($produit['description'])) ?></p>
        <?php if ($stock > 0): ?>
            <p class="text-success small"><i class="bi bi-check-circle" aria-hidden="true"></i> En stock<?= $stock < 10 ? ' : plus que ' . $stock . ' disponible' . ($stock > 1 ? 's' : '') : '' ?></p>
            <form action="<?= e(url('site/backend/panier.php')) ?>" method="post" class="d-flex gap-2 align-items-end" style="max-width:320px">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="ajouter">
                <input type="hidden" name="id_produit" value="<?= (int) $produit['id'] ?>">
                <input type="hidden" name="retour" value="site/backend/view_product.php?id=<?= (int) $produit['id'] ?>">
                <div>
                    <label for="quantite" class="form-label small">QuantitÃ©</label>
                    <input type="number" id="quantite" name="quantite" value="1" min="1" max="<?= min($stock, 99) ?>" class="form-control" style="width:6rem">
                </div>
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-bag-plus" aria-hidden="true"></i> Ajouter au panier</button>
            </form>
        <?php else: ?>
            <p class="text-body-secondary"><i class="bi bi-x-circle" aria-hidden="true"></i> Ce produit est actuellement en rupture de stock.</p>
        <?php endif; ?>
    </div>
</div>
<?php layout_end();
