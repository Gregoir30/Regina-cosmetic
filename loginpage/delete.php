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
    redirect_with('loginpage/view.php', 'warning', 'Ce compte a dÃ©jÃ  Ã©tÃ© supprimÃ©.');
}

try {
    // ClÃ©s Ã©trangÃ¨res : posts et avis supprimÃ©s, commandes conservÃ©es (client vidÃ©)
    db()->prepare('DELETE FROM utilisateurs WHERE id = ?')->execute([$id]);
    redirect_with('loginpage/view.php', 'success', "Le compte de $nom a Ã©tÃ© supprimÃ©.");
} catch (PDOException $e) {
    log_error($e);
    redirect_with('loginpage/view.php', 'danger', "Le compte n'a pas pu Ãªtre supprimÃ©.");
}
