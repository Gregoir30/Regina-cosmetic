<?php
// Assurez-vous que session_start() est appelé avant tout autre contenu
session_start();

// Vérifier si l'ID du produit est défini dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du produit manquant.");
}

$idProduit = $_GET['id'];

// Vérifier si le produit existe dans le panier
if (!isset($_SESSION['panier'][$idProduit])) {
    die("Produit introuvable dans le panier.");
}

// Supprimer le produit du panier
unset($_SESSION['panier'][$idProduit]);

// Rediriger vers la page du panier ou une autre page après la suppression
header("Location: ../frontend/section3.php");
exit;
