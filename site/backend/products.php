<?php
// Administration : liste des produits
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';
require_admin();

$q = trim((string) ($_GET['q'] ?? ''));
$produits = produits(null, $q);

layout_start('Produits', ['variante' => 'admin', 'actif' => 'produits']);
page_header('Produits', count($produits) . ' produit' . (count($produits) > 1 ? 's' : ''),
    '<a class="btn btn-primary" href="' . e(url('site/backend/edit_admin_product.php')) . '"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajouter un produit</a>');
?>
<form class="mb-3" role="search" method="get" style="max-width:420px">
    <label for="q" class="visually-hidden">Filtrer les produits</label>
    <div class="input-group">
        <input type="search" id="q" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Filtrer par nom, description, catÃ©gorie">
        <button class="btn btn-outline-secondary" type="submit" aria-label="Filtrer"><i class="bi bi-funnel" aria-hidden="true"></i></button>
    </div>
</form>
<div class="card">
    <?php if ($produits): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Produit</th>
                    <th scope="col">CatÃ©gorie</th>
                    <th scope="col" class="text-end">Prix</th>
                    <th scope="col" class="text-end">Stock</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produits as $p): $stock = (int) $p['stock']; ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="<?= e(produit_image($p['image_url'])) ?>" alt="" class="table-thumb">
                            <div><span class="fw-semibold"><?= e($p['nom']) ?></span><br><span class="small text-body-secondary">RÃ©f. <?= (int) $p['id'] ?></span></div>
                        </div>
                    </td>
                    <td><?= e($p['categorie'] ?? 'â€”') ?></td>
                    <td class="text-end text-nowrap"><?= e(prix($p['prix'])) ?></td>
                    <td class="text-end">
                        <span class="badge <?= $stock === 0 ? 'text-bg-danger' : ($stock < 10 ? 'text-bg-warning' : 'text-bg-light border') ?>"><?= $stock ?></span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('site/backend/view_product.php?id=' . (int) $p['id'])) ?>" title="Voir sur la boutique" aria-label="Voir <?= e($p['nom']) ?> sur la boutique" target="_blank" rel="noopener"><i class="bi bi-eye" aria-hidden="true"></i></a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('site/backend/edit_admin_product.php?id=' . (int) $p['id'])) ?>" title="Modifier" aria-label="Modifier <?= e($p['nom']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                        <?= bouton_supprimer('site/backend/delete_admin_product.php', (int) $p['id'], 'Supprimer dÃ©finitivement Â« ' . $p['nom'] . ' Â» ? Les commandes passÃ©es conservent leur historique.', 'Supprimer ' . $p['nom']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <?= etat_vide('bi-box-seam', $q !== '' ? 'Aucun produit ne correspond Ã  ce filtre.' : 'Aucun produit pour le moment.', '<a class="btn btn-primary" href="' . e(url('site/backend/edit_admin_product.php')) . '">Ajouter un produit</a>') ?>
    <?php endif; ?>
</div>
<?php layout_end();
