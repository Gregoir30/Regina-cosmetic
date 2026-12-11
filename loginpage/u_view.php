<?php
// Administration : fiche d'un client et ses commandes
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/commandes.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT id, nom, prenom, email, date_inscription FROM utilisateurs WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) {
    redirect_with(route('admin.clients'), 'danger', 'Client introuvable.');
}
$commandes = commandes_utilisateur($id);
$nom = $u['prenom'] . ' ' . $u['nom'];

layout_start($nom, ['variante' => 'admin', 'actif' => 'clients']);
?>
<nav aria-label="Fil d'Ariane"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(route('admin.clients')) ?>">Clients</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($nom) ?></li>
</ol></nav>
<?php page_header($nom, 'Client depuis le ' . date_fr($u['date_inscription'], false),
    '<a class="btn btn-outline-primary" href="' . e(route('admin.clients.modifier', ['id' => $id])) . '"><i class="bi bi-pencil" aria-hidden="true"></i> Modifier</a>'
    . bouton_supprimer(route('admin.clients.supprimer'), $id, 'Supprimer le compte de ' . $nom . ' ?', 'Supprimer', false)); ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-body">
            <h2 class="h5">Coordonnées</h2>
            <dl class="mb-0">
                <dt class="small text-body-secondary">Email</dt><dd class="text-break"><a href="mailto:<?= e($u['email']) ?>"><?= e($u['email']) ?></a></dd>
                <dt class="small text-body-secondary">Commandes</dt><dd><?= count($commandes) ?></dd>
                <dt class="small text-body-secondary">Total dépensé</dt><dd class="mb-0"><?= e(prix(array_sum(array_column($commandes, 'montant_total')))) ?></dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-body">
            <h2 class="h5">Commandes</h2>
            <?php if ($commandes): ?>
                <div class="table-responsive"><table class="table align-middle mb-0">
                    <thead><tr><th scope="col">N°</th><th scope="col">Date</th><th scope="col">Articles</th><th scope="col">Statut</th><th scope="col" class="text-end">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandes as $c): ?>
                        <tr><td><?= (int) $c['id'] ?></td><td class="text-nowrap"><?= e(date_fr($c['date_commande'])) ?></td><td class="small"><?= e($c['details'] ?? '') ?></td><td><?= statut_commande($c['statut']) ?></td><td class="text-end text-nowrap"><?= e(prix($c['montant_total'])) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <p class="text-body-secondary mb-0">Aucune commande.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php layout_end();
