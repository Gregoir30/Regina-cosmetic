<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/commandes.php';
require_once __DIR__ . '/../includes/layout.php';
// Page réservée aux utilisateurs connectés
require_login();

$userId = (int) $_SESSION['user_id'];
$estAdmin = is_admin();

// Informations du compte connecté (table selon le type de compte)
$table = $estAdmin ? 'administrateurs' : 'utilisateurs';
$stmt = db()->prepare("SELECT id, nom, prenom, email, date_inscription FROM $table WHERE id = ?");
$stmt->execute([$userId]);
$utilisateur = $stmt->fetch();
if (!$utilisateur) {
    // Compte supprimé entre-temps : on ferme la session
    redirect('loginpage/logout.php');
}

// Historique des commandes et posts reçus (comptes clients uniquement)
$commandes = $estAdmin ? [] : commandes_utilisateur($userId);
$posts = [];
if (!$estAdmin) {
    $stmt = db()->prepare("SELECT p.titre, p.contenu, p.date_poste,
            CONCAT(a.prenom, ' ', a.nom) AS expediteur
        FROM poste p
        LEFT JOIN administrateurs a ON a.id = p.id_administrateur
        WHERE p.id_utilisateur = ?
        ORDER BY p.date_poste DESC");
    $stmt->execute([$userId]);
    $posts = $stmt->fetchAll();
}
$commandeRecente = (int) ($_GET['commande'] ?? 0);

layout_start('Mon compte', ['actif' => 'compte']);
page_header('Bonjour ' . $utilisateur['prenom'], 'Membre depuis le ' . date_fr($utilisateur['date_inscription'], false),
    '<a class="btn btn-outline-secondary" href="' . e(url('loginpage/mot_de_passe.php')) . '"><i class="bi bi-key" aria-hidden="true"></i> Changer de mot de passe</a> '
    . '<a class="btn btn-outline-secondary" href="' . e(url('loginpage/logout.php')) . '"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Se déconnecter</a>');
?>
<?php if ($commandeRecente): ?>
    <div class="card border-success mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h5 mb-1"><i class="bi bi-bag-check text-success" aria-hidden="true"></i> Commande n° <?= $commandeRecente ?> enregistrée</h2>
                <p class="mb-0 small">Envoyez-nous votre numéro de commande sur WhatsApp pour convenir de la livraison et du paiement.</p>
            </div>
            <a class="btn btn-success" href="<?= e(boutique('whatsapp')) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Finaliser sur WhatsApp</a>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <section class="card h-100" aria-labelledby="titre-infos">
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="bi bi-person-circle display-4 text-primary" aria-hidden="true"></i>
                </div>
                <h2 id="titre-infos" class="h5">Mes informations</h2>
                <dl class="mb-0">
                    <dt class="small text-body-secondary">Nom</dt><dd><?= e($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></dd>
                    <dt class="small text-body-secondary">Email</dt><dd class="text-break"><?= e($utilisateur['email']) ?></dd>
                    <dt class="small text-body-secondary">Type de compte</dt><dd class="mb-0"><?= $estAdmin ? 'Administrateur' : 'Client' ?></dd>
                </dl>
            </div>
        </section>
    </div>
    <div class="col-lg-8">
        <?php if ($estAdmin): ?>
            <section class="card">
                <div class="card-body">
                    <h2 class="h5">Administration</h2>
                    <p>Les commandes et les clients se gèrent depuis le tableau de bord.</p>
                    <a class="btn btn-primary" href="<?= e(url('site/frontend/admin.php')) ?>">Ouvrir le tableau de bord</a>
                </div>
            </section>
        <?php else: ?>
            <section class="card mb-4" aria-labelledby="titre-commandes">
                <div class="card-body">
                    <h2 id="titre-commandes" class="h5">Mes commandes</h2>
                    <?php if ($commandes): ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th scope="col">N°</th><th scope="col">Date</th><th scope="col">Articles</th><th scope="col">Statut</th><th scope="col" class="text-end">Total</th></tr></thead>
                                <tbody>
                                <?php foreach ($commandes as $c): ?>
                                    <tr<?= (int) $c['id'] === $commandeRecente ? ' class="table-success"' : '' ?>>
                                        <td><?= (int) $c['id'] ?></td>
                                        <td class="text-nowrap"><?= e(date_fr($c['date_commande'])) ?></td>
                                        <td class="small"><?= e($c['details'] ?? '') ?></td>
                                        <td><?= statut_commande($c['statut']) ?></td>
                                        <td class="text-end text-nowrap fw-semibold"><?= e(prix($c['montant_total'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <?= etat_vide('bi-receipt', "Vous n'avez pas encore passé de commande.", '<a class="btn btn-primary" href="' . e(url('site/frontend/section2.php')) . '">Découvrir le catalogue</a>') ?>
                    <?php endif; ?>
                </div>
            </section>
            <section class="card" aria-labelledby="titre-posts">
                <div class="card-body">
                    <h2 id="titre-posts" class="h5">Mes messages de la boutique</h2>
                    <?php if ($posts): ?>
                        <?php foreach ($posts as $post): ?>
                            <article class="border-top pt-3 mt-3">
                                <h3 class="h6 mb-1"><?= e($post['titre']) ?></h3>
                                <p class="small text-body-secondary mb-2">De <?= e($post['expediteur'] ?? 'la boutique') ?>, le <?= e(date_fr($post['date_poste'])) ?></p>
                                <p class="mb-0"><?= nl2br(e($post['contenu'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-body-secondary mb-0">Aucun message pour le moment.</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>
<?php layout_end();
