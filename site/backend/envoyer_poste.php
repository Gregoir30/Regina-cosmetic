<?php
// Envoi d'un post par un administrateur à un ou plusieurs utilisateurs (appelé en AJAX par post.php)
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();
require_post();
csrf_check();

header('Content-Type: text/plain; charset=utf-8');

$titre = trim((string) ($_POST['title'] ?? ''));
$contenu = trim((string) ($_POST['content'] ?? ''));
$destinataires = json_decode((string) ($_POST['recipient'] ?? '[]'), true);

if ($titre === '' || $contenu === '' || !is_array($destinataires) || !$destinataires) {
    http_response_code(422);
    exit('Veuillez remplir tous les champs.');
}

// « all » = tous les utilisateurs ; sinon uniquement des identifiants existants
if (in_array('all', $destinataires, true)) {
    $ids = db()->query('SELECT id FROM utilisateurs')->fetchAll(PDO::FETCH_COLUMN);
} else {
    $ids = array_values(array_unique(array_filter(array_map('intval', $destinataires))));
    if ($ids) {
        $marqueurs = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare("SELECT id FROM utilisateurs WHERE id IN ($marqueurs)");
        $stmt->execute($ids);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

if (!$ids) {
    http_response_code(422);
    exit('Aucun destinataire valide.');
}

$pdo = db();
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO poste (titre, contenu, id_utilisateur, id_administrateur) VALUES (?, ?, ?, ?)');
    foreach ($ids as $id) {
        $stmt->execute([$titre, $contenu, $id, (int) $_SESSION['user_id']]);
    }
    $pdo->commit();
    echo count($ids) > 1 ? 'Poste envoyé à ' . count($ids) . ' utilisateurs.' : 'Poste envoyé.';
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo "Erreur lors de l'envoi : " . log_error($e);
}
