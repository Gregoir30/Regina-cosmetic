<?php
// Actions sur le panier : ajouter, modifier la quantité, supprimer (POST + CSRF)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/panier.php';
start_session();
require_post();
csrf_check();

$action = (string) ($_POST['action'] ?? '');
$idProduit = (int) ($_POST['id_produit'] ?? 0);
$quantite = (int) ($_POST['quantite'] ?? 1);
$retour = chemin_retour($_POST['retour'] ?? null, 'site/frontend/section3.php');

switch ($action) {
    case 'ajouter':
        if (panier_ajouter($idProduit, max(1, $quantite))) {
            redirect_with($retour, 'success', 'Produit ajouté au panier.');
        }
        redirect_with($retour, 'danger', "Ce produit n'existe plus.");
        break;
    case 'modifier':
        panier_modifier($idProduit, $quantite);
        redirect_with('site/frontend/section3.php', 'success', $quantite > 0 ? 'Quantité mise à jour.' : 'Produit retiré du panier.');
        break;
    case 'supprimer':
        panier_supprimer($idProduit);
        redirect_with('site/frontend/section3.php', 'success', 'Produit retiré du panier.');
        break;
    default:
        http_response_code(400);
        exit('Action inconnue.');
}
