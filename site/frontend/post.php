<?php
// Administration : envoyer des posts aux clients et consulter les posts envoyÃ©s
require_once __DIR__ . '/../../includes/layout.php';
require_admin();

$clients = db()->query("SELECT id, CONCAT(prenom, ' ', nom) AS nom, email FROM utilisateurs ORDER BY prenom, nom")->fetchAll();
$posts = db()->query("SELECT p.id, p.titre, p.contenu, p.date_poste,
        COALESCE(CONCAT(a.prenom, ' ', a.nom), 'Administrateur supprimÃ©') AS expediteur,
        COALESCE(CONCAT(u.prenom, ' ', u.nom), 'Client supprimÃ©') AS destinataire
    FROM poste p
    LEFT JOIN administrateurs a ON a.id = p.id_administrateur
    LEFT JOIN utilisateurs u ON u.id = p.id_utilisateur
    ORDER BY p.date_poste DESC, p.id DESC
    LIMIT 100")->fetchAll();

start_session();
$ancien = $_SESSION['poste_ancien'] ?? [];
unset($_SESSION['poste_ancien']);

layout_start('Posts', ['variante' => 'admin', 'actif' => 'posts']);
page_header('Posts aux clients', 'Les messages envoyÃ©s apparaissent dans l\'espace Â« Mon compte Â» des destinataires.');
?>
<div class="row g-4">
    <div class="col-xl-5">
        <form action="<?= e(url('site/backend/envoyer_poste.php')) ?>" method="post" class="card card-body needs-validation" novalidate>
            <h2 class="h5">Nouveau post</h2>
            <?= csrf_field() ?>
            <fieldset class="mb-3">
                <legend class="form-label fs-6">Destinataires</legend>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="tous" name="tous" value="1"<?= !empty($ancien['tous']) ? ' checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="tous">Tous les clients (<?= count($clients) ?>)</label>
                </div>
                <label for="destinataires" class="form-label small">Ou choisir des clients (Ctrl/Cmd + clic pour en sÃ©lectionner plusieurs)</label>
                <select id="destinataires" name="destinataires[]" class="form-select" multiple size="6">
                    <?php foreach ($clients as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"<?= in_array((int) $c['id'], array_map('intval', $ancien['destinataires'] ?? []), true) ? ' selected' : '' ?>><?= e($c['nom']) ?> (<?= e($c['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </fieldset>
            <div class="mb-3">
                <label for="title" class="form-label">Titre</label>
                <input type="text" id="title" name="title" class="form-control" required maxlength="255" value="<?= e($ancien['title'] ?? '') ?>">
                <div class="invalid-feedback">Indiquez un titre.</div>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Message</label>
                <textarea id="content" name="content" rows="5" class="form-control" required><?= e($ancien['content'] ?? '') ?></textarea>
                <div class="invalid-feedback">Ã‰crivez le message.</div>
            </div>
            <div><button type="submit" class="btn btn-primary" data-loading-text="Envoiâ€¦"><i class="bi bi-send" aria-hidden="true"></i> Envoyer</button></div>
        </form>
    </div>
    <div class="col-xl-7">
        <div class="card card-body">
            <h2 class="h5">Posts envoyÃ©s</h2>
            <?php if ($posts): ?>
                <?php foreach ($posts as $p): ?>
                    <article class="border-top pt-3 mt-3 d-flex justify-content-between gap-3">
                        <div>
                            <h3 class="h6 mb-1"><?= e($p['titre']) ?></h3>
                            <p class="small text-body-secondary mb-2">Ã€ <?= e($p['destinataire']) ?>, le <?= e(date_fr($p['date_poste'])) ?> par <?= e($p['expediteur']) ?></p>
                            <p class="mb-0 small"><?= nl2br(e($p['contenu'])) ?></p>
                        </div>
                        <div class="flex-shrink-0"><?= bouton_supprimer('site/frontend/delete_post.php', (int) $p['id'], 'Supprimer ce post ? Le client ne le verra plus.', 'Supprimer le post') ?></div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <?= etat_vide('bi-megaphone', 'Aucun post envoyÃ© pour le moment.') ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php layout_end();
