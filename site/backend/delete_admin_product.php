<?php
// Administration : suppression d'un produit (POST + CSRF)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();
require_post();
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT nom, image_url FROM produits WHERE id = ?');
$stmt->execute([$id]);
$produit = $stmt->fetch();
if (!$produit) {
    redirect_with('site/backend/products.php', 'warning', 'Ce produit a dÃ©jÃ  Ã©tÃ© supprimÃ©.');
}

try {
    db()->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
    // Supprime l'image du produit (les lignes de commande gardent quantité et prix payé)
    $image = APP_ROOT . '/asset/img/produits/' . basename((string) $produit['image_url']);
    if ($produit['image_url'] && is_file($image)) {
        @unlink($image);
    }
    redirect_with('site/backend/products.php', 'success', 'Â« ' . $produit['nom'] . ' Â» a Ã©tÃ© supprimÃ©.');
} catch (PDOException $e) {
    log_error($e);
    redirect_with('site/backend/products.php', 'danger', "Le produit n'a pas pu Ãªtre supprimÃ©.");
}
