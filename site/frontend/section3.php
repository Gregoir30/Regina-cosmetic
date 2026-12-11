<?php
// Panier
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/panier.php';

$panier = panier_contenu();

layout_start('Mon panier', ['actif' => 'panier']);
page_header('Mon panier', $panier['articles'] ? $panier['articles'] . ' article' . ($panier['articles'] > 1 ? 's' : '') : '');

if (!$panier['lignes']) {
    echo etat_vide('bi-bag', 'Votre panier est vide.',
        '<a class="btn btn-primary" href="' . e(url('site/frontend/section2.php')) . '">DÃ©couvrir le catalogue</a>');
    layout_end();
    exit;
}
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Articles du panier</caption>
                    <thead>
                        <tr>
                            <th scope="col">Produit</th>
                            <th scope="col" class="text-end">Prix</th>
                            <th scope="col">QuantitÃ©</th>
                            <th scope="col" class="text-end">Sous-total</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($panier['lignes'] as $l): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= e(produit_image($l['image_url'])) ?>" alt="" class="table-thumb">
                                    <a class="text-reset fw-semibold" href="<?= e(url('site/backend/view_product.php?id=' . (int) $l['id'])) ?>"><?= e($l['nom']) ?></a>
                                </div>
                            </td>
                            <td class="text-end text-nowrap"><?= e(prix($l['prix'])) ?></td>
                            <td>
                                <form action="<?= e(url('site/backend/panier.php')) ?>" method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="modifier">
                                    <input type="hidden" name="id_produit" value="<?= (int) $l['id'] ?>">
                                    <label for="qte-<?= (int) $l['id'] ?>" class="visually-hidden">QuantitÃ© de <?= e($l['nom']) ?></label>
                                    <input type="number" id="qte-<?= (int) $l['id'] ?>" name="quantite" value="<?= (int) $l['quantite'] ?>" min="0" max="<?= PANIER_QTE_MAX ?>" class="form-control form-control-sm" style="width:4.5rem">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Mettre Ã  jour la quantitÃ©" aria-label="Mettre Ã  jour la quantitÃ© de <?= e($l['nom']) ?>"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap fw-semibold"><?= e(prix($l['sous_total'])) ?></td>
                            <td class="text-end">
                                <form action="<?= e(url('site/backend/panier.php')) ?>" method="post" data-confirm="Retirer Â« <?= e($l['nom']) ?> Â» du panier ?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id_produit" value="<?= (int) $l['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Retirer <?= e($l['nom']) ?> du panier" title="Retirer"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <a class="d-inline-block mt-3" href="<?= e(url('site/frontend/section2.php')) ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Continuer mes achats</a>
    </div>
    <div class="col-lg-4">
        <aside class="card" aria-labelledby="titre-recap">
            <div class="card-body">
                <h2 id="titre-recap" class="h4">RÃ©capitulatif</h2>
                <dl class="d-flex justify-content-between mb-1"><dt class="fw-normal">Articles</dt><dd class="mb-0"><?= (int) $panier['articles'] ?></dd></dl>
                <dl class="d-flex justify-content-between fs-5 border-top pt-2"><dt>Total</dt><dd class="mb-0 price"><?= e(prix($panier['total'])) ?></dd></dl>
                <?php if (is_logged_in()): ?>
                    <form action="<?= e(url('site/backend/commande.php')) ?>" method="post"
                          data-confirm="Confirmer la commande de <?= (int) $panier['articles'] ?> article(s) pour <?= e(prix($panier['total'])) ?> ?">
                        <?= csrf_field() ?>
                        <button type="submit" name="valider_commande" value="1" class="btn btn-primary w-100 btn-lg" data-loading-text="Envoiâ€¦">Passer la commande</button>
                    </form>
                    <p class="small text-body-secondary mt-2 mb-0">La livraison et le paiement sont confirmÃ©s avec vous sur WhatsApp.</p>
                <?php else: ?>
                    <a class="btn btn-primary w-100 btn-lg" href="<?= e(url('loginpage/login.php?retour=' . urlencode('site/frontend/section3.php'))) ?>">Se connecter pour commander</a>
                    <p class="small text-body-secondary mt-2 mb-0">Pas encore de compte ? <a href="<?= e(url('loginpage/register.php')) ?>">Inscrivez-vous</a> en une minute.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>
<?php layout_end();
