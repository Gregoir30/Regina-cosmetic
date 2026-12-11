<?php
// Administration : suppression d'un compte client (POST + CSRF)
require_once __DIR__ . '/../includes/flash.php';
require_once __DIR__ . '/../includes/db.php';
require_admin();
require_post();
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare("SELECT CONCAT(prenom, ' ', nom) FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$nom = $stmt->fetchColumn();
if ($nom === false) {
    redirect_with(route('admin.clients'), 'warning', 'Ce compte a déjà été supprimé.');
}

try {
    // Clés étrangères : posts et avis supprimés, commandes conservées (client vidé)
    db()->prepare('DELETE FROM utilisateurs WHERE id = ?')->execute([$id]);
    redirect_with(route('admin.clients'), 'success', "Le compte de $nom a été supprimé.");
} catch (PDOException $e) {
    log_error($e);
    redirect_with(route('admin.clients'), 'danger', "Le compte n'a pas pu être supprimé.");
}
