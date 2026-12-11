<?php
// Accueil de la boutique (accessible sans connexion)
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/catalogue.php';

$nouveautes = produits(null, '', 8);
$categories = categories();

layout_start('Accueil', ['actif' => 'accueil']);
?>
<section class="hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <p class="text-uppercase small fw-semibold mb-2" style="letter-spacing:.12em">BeautÃ© &amp; bien-Ãªtre</p>
            <h1 class="mb-3">Bienvenue chez <?= e(boutique('nom')) ?></h1>
            <p class="lead mb-4">Soins du visage et du corps, maquillage, parfums : une sÃ©lection de produits de qualitÃ© pour sublimer votre beautÃ© naturelle.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('site/frontend/section2.php')) ?>" class="btn btn-primary btn-lg">DÃ©couvrir le catalogue</a>
                <?php if (!is_logged_in()): ?>
                    <a href="<?= e(url('loginpage/register.php')) ?>" class="btn btn-outline-primary btn-lg">CrÃ©er un compte</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <img src="<?= e(url('asset/img/logo.jpg')) ?>" alt="Logo <?= e(boutique('nom')) ?>" class="hero-logo" width="270" height="270">
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="titre-atouts">
    <h2 id="titre-atouts" class="visually-hidden">Nos engagements</h2>
    <div class="row g-3">
        <div class="col-md-4"><div class="atout"><i class="bi bi-stars" aria-hidden="true"></i><h3 class="h5 mt-2">Produits sÃ©lectionnÃ©s</h3><p class="mb-0 small">Des marques choisies pour leur qualitÃ© et leur tolÃ©rance.</p></div></div>
        <div class="col-md-4"><div class="atout"><i class="bi bi-truck" aria-hidden="true"></i><h3 class="h5 mt-2">Livraison Ã  LomÃ©</h3><p class="mb-0 small">Commande confirmÃ©e avec vous sur WhatsApp, livrÃ©e rapidement.</p></div></div>
        <div class="col-md-4"><div class="atout"><i class="bi bi-chat-heart" aria-hidden="true"></i><h3 class="h5 mt-2">Conseils personnalisÃ©s</h3><p class="mb-0 small">Une question sur un produit ? <a href="<?= e(url('site/frontend/section5.php')) ?>">Ã‰crivez-nous</a>.</p></div></div>
    </div>
</section>

<?php if ($categories): ?>
<section class="mb-5" aria-labelledby="titre-categories">
    <h2 id="titre-categories" class="h3 mb-3">Nos univers</h2>
    <div class="category-pills d-flex flex-wrap gap-2">
        <?php foreach ($categories as $c): ?>
            <a class="btn btn-outline-primary" href="<?= e(url('site/frontend/section2.php?categorie=' . (int) $c['id'])) ?>"><?= e($c['nom']) ?></a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section aria-labelledby="titre-selection">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 id="titre-selection" class="h3 mb-0">Notre sÃ©lection</h2>
        <a href="<?= e(url('site/frontend/section2.php')) ?>">Tout voir <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
    <?php if ($nouveautes): ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($nouveautes as $p) { echo carte_produit($p, 'site/frontend/index.php'); } ?>
        </div>
    <?php else: ?>
        <?= etat_vide('bi-box-seam', 'Le catalogue est en cours de prÃ©paration.') ?>
    <?php endif; ?>
</section>
<?php layout_end();
