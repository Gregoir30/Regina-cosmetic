<?php
// Contact
require_once __DIR__ . '/../../includes/layout.php';

start_session();
$ancien = $_SESSION['contact_ancien'] ?? [];
unset($_SESSION['contact_ancien']);
$valeur = fn (string $cle, string $defaut = '') => e($ancien[$cle] ?? $defaut);
$nomDefaut = trim(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? ''));

layout_start('Contact', ['actif' => 'contact']);
page_header('Contactez-nous', 'Une question sur un produit ou une commande ? Nous vous rÃ©pondons rapidement.');
?>
<div class="row g-5">
    <div class="col-lg-7">
        <form action="<?= e(url('site/backend/messages.php')) ?>" method="post" class="card card-body needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" id="name" name="name" class="form-control" required maxlength="255" autocomplete="name" value="<?= $valeur('name', $nomDefaut) ?>">
                <div class="invalid-feedback">Indiquez votre nom.</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" required maxlength="255" autocomplete="email" value="<?= $valeur('email', $_SESSION['email'] ?? '') ?>">
                <div class="invalid-feedback">Indiquez une adresse email valide.</div>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea id="message" name="message" rows="6" class="form-control" required maxlength="5000"><?= $valeur('message') ?></textarea>
                <div class="invalid-feedback">Ã‰crivez votre message.</div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" data-loading-text="Envoiâ€¦"><i class="bi bi-send" aria-hidden="true"></i> Envoyer</button>
            </div>
        </form>
    </div>
    <div class="col-lg-5">
        <h2 class="h4">Nos coordonnÃ©es</h2>
        <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-geo-alt text-primary" aria-hidden="true"></i> <?= e(boutique('adresse')) ?></li>
            <li class="mb-2"><i class="bi bi-telephone text-primary" aria-hidden="true"></i> <a href="tel:<?= e(preg_replace('/\s+/', '', boutique('telephone'))) ?>"><?= e(boutique('telephone')) ?></a></li>
            <li class="mb-2"><i class="bi bi-envelope text-primary" aria-hidden="true"></i> <a href="mailto:<?= e(boutique('email')) ?>"><?= e(boutique('email')) ?></a></li>
        </ul>
        <a class="btn btn-outline-primary" href="<?= e(boutique('whatsapp')) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Nous Ã©crire sur WhatsApp</a>
    </div>
</div>
<?php layout_end();
