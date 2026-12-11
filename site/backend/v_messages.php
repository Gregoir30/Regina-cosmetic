<?php
// Administration : messages reÃ§us via le formulaire de contact
require_once __DIR__ . '/../../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $stmt = db()->prepare('DELETE FROM messages WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    redirect_with('site/backend/v_messages.php', 'success', 'Message supprimÃ©.');
}

$messages = db()->query('SELECT id, name, email, message, date_created FROM messages ORDER BY date_created DESC, id DESC')->fetchAll();

layout_start('Messages', ['variante' => 'admin', 'actif' => 'messages']);
page_header('Messages de contact', count($messages) . ' message' . (count($messages) > 1 ? 's' : ''));
?>
<?php if ($messages): ?>
    <div class="vstack gap-3">
    <?php foreach ($messages as $m): ?>
        <article class="card card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                <div>
                    <h2 class="h6 mb-0"><?= e($m['name']) ?></h2>
                    <a class="small" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: votre message Ã  ' . boutique('nom')) ?>"><?= e($m['email']) ?></a>
                </div>
                <div class="d-flex align-items-start gap-2">
                    <span class="small text-body-secondary"><?= e(date_fr($m['date_created'])) ?></span>
                    <a class="btn btn-sm btn-outline-primary" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: votre message Ã  ' . boutique('nom')) ?>" aria-label="RÃ©pondre Ã  <?= e($m['name']) ?>" title="RÃ©pondre"><i class="bi bi-reply" aria-hidden="true"></i></a>
                    <?= bouton_supprimer('site/backend/v_messages.php', (int) $m['id'], 'Supprimer ce message ?', 'Supprimer le message') ?>
                </div>
            </div>
            <p class="mb-0"><?= nl2br(e($m['message'])) ?></p>
        </article>
    <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card"><?= etat_vide('bi-envelope-open', 'Aucun message reÃ§u.') ?></div>
<?php endif; ?>
<?php layout_end();
