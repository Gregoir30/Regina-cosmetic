<?php
// Administration : commandes (liste, filtre par statut, changement de statut)
require_once __DIR__ . '/../../includes/layout.php';
require_admin();

const STATUTS = ['en attente', 'traitee', 'expediee', 'livree', 'annulee'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0);
    $statut = (string) ($_POST['statut'] ?? '');
    if (!in_array($statut, STATUTS, true)) {
        redirect_with('site/backend/v_commande.php', 'danger', 'Statut inconnu.');
    }
    db()->prepare('UPDATE commandes SET statut = ? WHERE id = ?')->execute([$statut, $id]);
    redirect_with('site/backend/v_commande.php' . (isset($_GET['statut']) ? '?statut=' . rawurlencode((string) $_GET['statut']) : ''),
        'success', "Commande nÂ° $id : statut mis Ã  jour.");
}

$filtre = in_array($_GET['statut'] ?? '', STATUTS, true) ? $_GET['statut'] : '';
$sql = "SELECT c.id, c.date_commande, c.montant_total, c.statut, u.email,
        COALESCE(CONCAT(u.prenom, ' ', u.nom), 'Client supprimÃ©') AS client,
        GROUP_CONCAT(CONCAT(d.quantite, ' Ã— ', COALESCE(p.nom, 'produit supprimÃ©')) ORDER BY d.id SEPARATOR ', ') AS articles
    FROM commandes c
    LEFT JOIN utilisateurs u ON u.id = c.utilisateur_id
    LEFT JOIN details_commande d ON d.commande_id = c.id
    LEFT JOIN produits p ON p.id = d.produit_id"
    . ($filtre ? ' WHERE c.statut = :statut' : '') . "
    GROUP BY c.id, c.date_commande, c.montant_total, c.statut, u.email, u.prenom, u.nom
    ORDER BY c.date_commande DESC, c.id DESC";
$stmt = db()->prepare($sql);
$stmt->execute($filtre ? [':statut' => $filtre] : []);
$commandes = $stmt->fetchAll();
$libelles = ['en attente' => 'En attente', 'traitee' => 'TraitÃ©e', 'expediee' => 'ExpÃ©diÃ©e', 'livree' => 'LivrÃ©e', 'annulee' => 'AnnulÃ©e'];

layout_start('Commandes', ['variante' => 'admin', 'actif' => 'commandes']);
page_header('Commandes', count($commandes) . ' commande' . (count($commandes) > 1 ? 's' : '') . ($filtre ? ' Â« ' . $libelles[$filtre] . ' Â»' : ''));
?>
<nav class="category-pills d-flex flex-wrap gap-2 mb-3" aria-label="Filtrer par statut">
    <a class="btn btn-sm <?= $filtre ? 'btn-outline-primary' : 'btn-primary' ?>" href="<?= e(url('site/backend/v_commande.php')) ?>">Toutes</a>
    <?php foreach ($libelles as $cle => $libelle): ?>
        <a class="btn btn-sm <?= $filtre === $cle ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('site/backend/v_commande.php?statut=' . rawurlencode($cle))) ?>"><?= e($libelle) ?></a>
    <?php endforeach; ?>
</nav>
<div class="card">
<?php if ($commandes): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th scope="col">NÂ°</th><th scope="col">Date</th><th scope="col">Client</th><th scope="col">Articles</th><th scope="col" class="text-end">Total</th><th scope="col">Statut</th></tr></thead>
            <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td class="fw-semibold"><?= (int) $c['id'] ?></td>
                    <td class="text-nowrap"><?= e(date_fr($c['date_commande'])) ?></td>
                    <td><?= e($c['client']) ?><?php if ($c['email']): ?><br><a class="small" href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a><?php endif; ?></td>
                    <td class="small"><?= e($c['articles'] ?? '') ?></td>
                    <td class="text-end text-nowrap fw-semibold"><?= e(prix($c['montant_total'])) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-1 align-items-center">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <label for="statut-<?= (int) $c['id'] ?>" class="visually-hidden">Statut de la commande <?= (int) $c['id'] ?></label>
                            <select id="statut-<?= (int) $c['id'] ?>" name="statut" class="form-select form-select-sm" style="min-width:9rem">
                                <?php foreach ($libelles as $cle => $libelle): ?>
                                    <option value="<?= e($cle) ?>"<?= $c['statut'] === $cle ? ' selected' : '' ?>><?= e($libelle) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary" aria-label="Enregistrer le statut de la commande <?= (int) $c['id'] ?>" title="Enregistrer"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <?= etat_vide('bi-receipt', 'Aucune commande' . ($filtre ? ' avec ce statut.' : ' pour le moment.')) ?>
<?php endif; ?>
</div>
<?php layout_end();
