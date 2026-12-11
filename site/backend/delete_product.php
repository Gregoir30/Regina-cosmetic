<?php
require_once __DIR__ . '/../../includes/security.php';
start_session();
require_post();
csrf_check();

// Vérifier si l'ID du produit est fourni
if (!isset($_POST['id']) || $_POST['id'] === '') {
    die("ID du produit manquant.");
}

$idProduit = $_POST['id'];

// Vérifier si le produit existe dans le panier
if (!isset($_SESSION['panier'][$idProduit])) {
    die("Produit introuvable dans le panier.");
}

// Supprimer le produit du panier
unset($_SESSION['panier'][$idProduit]);

// Rediriger vers la page du panier ou une autre page après la suppression
header("Location: ../frontend/section3.php");
exit;
