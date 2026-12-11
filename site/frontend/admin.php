<?php
// Administration : tableau de bord
require_once __DIR__ . '/../../includes/layout.php';
require_admin();

$stats = db()->query("SELECT
        (SELECT COUNT(*) FROM produits) AS produits,
        (SELECT COUNT(*) FROM produits WHERE stock < 10) AS stock_bas,
        (SELECT COUNT(*) FROM utilisateurs) AS clients,
        (SELECT COUNT(*) FROM commandes) AS commandes,
        (SELECT COUNT(*) FROM commandes WHERE statut = 'en attente') AS en_attente,
        (SELECT COALESCE(SUM(montant_total), 0) FROM commandes WHERE statut <> 'annulee') AS chiffre,
        (SELECT COUNT(*) FROM messages) AS messages")->fetch();

$dernieres = db()->query("SELECT c.id, c.date_commande, c.montant_total, c.statut,
        COALESCE(CONCAT(u.prenom, ' ', u.nom), 'Client supprimÃ©') AS client
    FROM commandes c LEFT JOIN utilisateurs u ON u.id = c.utilisateur_id
    ORDER BY c.date_commande DESC, c.id DESC LIMIT 5")->fetchAll();
$stockBas = db()->query('SELECT id, nom, stock FROM produits WHERE stock < 10 ORDER BY stock, nom LIMIT 5')->fetchAll();

$tuiles = [
    ['bi-cash-coin', 'Chiffre d\'affaires', prix($stats['chiffre']), 'site/backend/v_commande.php', 'hors commandes annulÃ©es'],
    ['bi-receipt', 'Commandes', (string) $stats['commandes'], 'site/backend/v_commande.php?statut=' . rawurlencode('en attente'), $stats['en_attente'] . ' en attente'],
    ['bi-people', 'Clients', (string) $stats['clients'], 'loginpage/view.php', 'comptes inscrits'],
    ['bi-box-seam', 'Produits', (string) $stats['produits'], 'site/backend/products.php', $stats['stock_bas'] . ' en stock bas'],
];

layout_start('Tableau de bord', ['variante' => 'admin', 'actif' => 'dashboard']);
page_header('Tableau de bord', 'Bonjour ' . ($_SESSION['prenom'] ?? '') . ', voici l\'activitÃ© de la boutique.',
    '<a class="btn btn-primary" href="' . e(url('site/backend/edit_admin_product.php')) . '"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nouveau produit</a>');
?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <?php foreach ($tuiles as [$icone, $libelle, $valeur, $lien, $detail]): ?>
        <div class="col">
            <a class="card stat-card shadow-sm h-100 text-reset text-decoration-none" href="<?= e(url($lien)) ?>">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi <?= $icone ?>" aria-hidden="true"></i></span>
                    <div>
                        <p class="small text-body-secondary mb-1"><?= e($libelle) ?></p>
                        <p class="stat-value mb-0"><?= e($valeur) ?></p>
                        <p class="small text-body-secondary mb-0"><?= e($detail) ?></p>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <section class="card h-100" aria-labelledby="titre-dernieres">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 id="titre-dernieres" class="h5 mb-0">DerniÃ¨res commandes</h2>
                    <a href="<?= e(url('site/backend/v_commande.php')) ?>" class="small">Toutes les commandes</a>
                </div>
                <?php if ($dernieres): ?>
                    <div class="table-responsive"><table class="table align-middle mb-0">
                        <thead><tr><th scope="col">NÂ°</th><th scope="col">Client</th><th scope="col">Date</th><th scope="col">Statut</th><th scope="col" class="text-end">Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($dernieres as $c): ?>
                            <tr><td><?= (int) $c['id'] ?></td><td><?= e($c['client']) ?></td><td class="text-nowrap"><?= e(date_fr($c['date_commande'])) ?></td><td><?= statut_commande($c['statut']) ?></td><td class="text-end text-nowrap"><?= e(prix($c['montant_total'])) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table></div>
                <?php else: ?>
                    <?= etat_vide('bi-receipt', 'Aucune commande pour le moment.') ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card mb-4" aria-labelledby="titre-stock">
            <div class="card-body">
                <h2 id="titre-stock" class="h5">Stock bas</h2>
                <?php if ($stockBas): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($stockBas as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <a href="<?= e(url('site/backend/edit_admin_product.php?id=' . (int) $p['id'])) ?>"><?= e($p['nom']) ?></a>
                                <span class="badge <?= (int) $p['stock'] === 0 ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= (int) $p['stock'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-body-secondary mb-0">Tous les produits sont bien approvisionnÃ©s.</p>
                <?php endif; ?>
            </div>
        </section>
        <section class="card" aria-labelledby="titre-messages">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h2 id="titre-messages" class="h5 mb-1">Messages</h2>
                    <p class="mb-0 small text-body-secondary"><?= (int) $stats['messages'] ?> message(s) de contact</p>
                </div>
                <a class="btn btn-outline-primary btn-sm" href="<?= e(url('site/backend/v_messages.php')) ?>">Consulter</a>
            </div>
        </section>
    </div>
</div>
<?php layout_end();
