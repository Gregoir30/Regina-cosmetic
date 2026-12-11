<?php
// Administration : liste des clients
require_once __DIR__ . '/../includes/layout.php';
require_admin();

$q = trim((string) ($_GET['q'] ?? ''));
$sql = "SELECT u.id, u.nom, u.prenom, u.email, u.date_inscription,
        COUNT(c.id) AS nb_commandes, COALESCE(SUM(c.montant_total), 0) AS total
    FROM utilisateurs u
    LEFT JOIN commandes c ON c.utilisateur_id = u.id"
    . ($q !== '' ? ' WHERE u.nom LIKE :q1 OR u.prenom LIKE :q2 OR u.email LIKE :q3' : '') . "
    GROUP BY u.id, u.nom, u.prenom, u.email, u.date_inscription
    ORDER BY u.date_inscription DESC";
$stmt = db()->prepare($sql);
$like = '%' . addcslashes($q, '%_\\') . '%';
$stmt->execute($q !== '' ? [':q1' => $like, ':q2' => $like, ':q3' => $like] : []);
$clients = $stmt->fetchAll();

layout_start('Clients', ['variante' => 'admin', 'actif' => 'clients']);
page_header('Clients', count($clients) . ' client' . (count($clients) > 1 ? 's' : ''));
?>
<form class="mb-3" role="search" method="get" style="max-width:420px">
    <label for="q" class="visually-hidden">Rechercher un client</label>
    <div class="input-group">
        <input type="search" id="q" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Nom, prénom ou email">
        <button class="btn btn-outline-secondary" type="submit" aria-label="Rechercher"><i class="bi bi-search" aria-hidden="true"></i></button>
    </div>
</form>
<div class="card">
<?php if ($clients): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th scope="col">Client</th><th scope="col">Email</th><th scope="col">Inscription</th><th scope="col" class="text-end">Commandes</th><th scope="col" class="text-end">Total</th><th scope="col" class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($clients as $u): $nom = $u['prenom'] . ' ' . $u['nom']; ?>
                <tr>
                    <td class="fw-semibold"><?= e($nom) ?></td>
                    <td><a href="mailto:<?= e($u['email']) ?>"><?= e($u['email']) ?></a></td>
                    <td class="text-nowrap"><?= e(date_fr($u['date_inscription'], false)) ?></td>
                    <td class="text-end"><?= (int) $u['nb_commandes'] ?></td>
                    <td class="text-end text-nowrap"><?= e(prix($u['total'])) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(route('admin.clients.voir', ['id' => (int) $u['id']])) ?>" title="Détails" aria-label="Détails de <?= e($nom) ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(route('admin.clients.modifier', ['id' => (int) $u['id']])) ?>" title="Modifier" aria-label="Modifier <?= e($nom) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                        <?= bouton_supprimer(route('admin.clients.supprimer'), (int) $u['id'], 'Supprimer le compte de ' . $nom . ' ? Ses messages seront supprimés ; ses commandes restent dans l\'historique.', 'Supprimer ' . $nom) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <?= etat_vide('bi-people', $q !== '' ? 'Aucun client ne correspond à cette recherche.' : 'Aucun client inscrit pour le moment.') ?>
<?php endif; ?>
</div>
<?php layout_end();
