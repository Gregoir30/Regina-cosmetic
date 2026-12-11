<?php
// Traitement du formulaire de contact (section5.php)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/db.php';
start_session();
require_post();
csrf_check();

$donnees = [
    'name'    => trim((string) ($_POST['name'] ?? '')),
    'email'   => trim((string) ($_POST['email'] ?? '')),
    'message' => trim((string) ($_POST['message'] ?? '')),
];

if ($donnees['name'] === '' || $donnees['message'] === '' || !filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
    $_SESSION['contact_ancien'] = $donnees; // conserve la saisie
    redirect_with('site/frontend/section5.php', 'danger', 'Merci de renseigner votre nom, une adresse email valide et votre message.');
}

try {
    db()->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)')
        ->execute([$donnees['name'], $donnees['email'], $donnees['message']]);
    redirect_with('site/frontend/section5.php', 'success', 'Votre message a bien Ã©tÃ© envoyÃ©. Nous vous rÃ©pondrons rapidement.');
} catch (PDOException $e) {
    log_error($e);
    $_SESSION['contact_ancien'] = $donnees;
    redirect_with('site/frontend/section5.php', 'danger', "Le message n'a pas pu Ãªtre envoyÃ©. Veuillez rÃ©essayer.");
}
