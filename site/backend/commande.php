<?php
// Validation de la commande (POST depuis le panier)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/commandes.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route('panier'));
}
csrf_check();

if (empty($_SESSION['panier'])) {
    redirect_with(route('panier'), 'warning', 'Votre panier est vide.');
}

try {
    $id = creer_commande((int) $_SESSION['user_id'], $_SESSION['panier']);
    unset($_SESSION['panier']);
    redirect_with(route('compte', ['commande' => $id]), 'success',
        "Merci ! Votre commande n° $id est enregistrée. Finalisez la livraison sur WhatsApp.");
} catch (Throwable $e) {
    log_error($e);
    redirect_with(route('panier'), 'danger', "La commande n'a pas pu être enregistrée. Veuillez réessayer.");
}
