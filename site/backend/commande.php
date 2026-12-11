<?php
// Validation de la commande (POST depuis le panier)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/commandes.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('site/frontend/section3.php');
}
csrf_check();

if (empty($_SESSION['panier'])) {
    redirect_with('site/frontend/section3.php', 'warning', 'Votre panier est vide.');
}

try {
    $id = creer_commande((int) $_SESSION['user_id'], $_SESSION['panier']);
    unset($_SESSION['panier']);
    redirect_with('loginpage/mycount.php?commande=' . $id, 'success',
        "Merci ! Votre commande nÂ° $id est enregistrÃ©e. Finalisez la livraison sur WhatsApp.");
} catch (Throwable $e) {
    log_error($e);
    redirect_with('site/frontend/section3.php', 'danger', "La commande n'a pas pu Ãªtre enregistrÃ©e. Veuillez rÃ©essayer.");
}
