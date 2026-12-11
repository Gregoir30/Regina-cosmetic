<?php
// Administration : envoi d'un post Ã  un ou plusieurs clients (POST + CSRF)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();
require_post();
csrf_check();

$titre = trim((string) ($_POST['title'] ?? ''));
$contenu = trim((string) ($_POST['content'] ?? ''));
$tous = !empty($_POST['tous']);
$choisis = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['destinataires'] ?? [])))));

$retourErreur = function (string $message) use ($titre, $contenu, $tous, $choisis): void {
    $_SESSION['poste_ancien'] = ['title' => $titre, 'content' => $contenu, 'tous' => $tous, 'destinataires' => $choisis];
    redirect_with('site/frontend/post.php', 'danger', $message);
};

if ($titre === '' || $contenu === '') {
    $retourErreur('Indiquez un titre et un message.');
}

// Â« Tous Â» ou uniquement des identifiants de clients existants
if ($tous) {
    $ids = db()->query('SELECT id FROM utilisateurs')->fetchAll(PDO::FETCH_COLUMN);
} elseif ($choisis) {
    $marqueurs = implode(',', array_fill(0, count($choisis), '?'));
    $stmt = db()->prepare("SELECT id FROM utilisateurs WHERE id IN ($marqueurs)");
    $stmt->execute($choisis);
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
} else {
    $ids = [];
}
if (!$ids) {
    $retourErreur('Choisissez au moins un destinataire.');
}

$pdo = db();
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO poste (titre, contenu, id_utilisateur, id_administrateur) VALUES (?, ?, ?, ?)');
    foreach ($ids as $id) {
        $stmt->execute([$titre, $contenu, $id, (int) $_SESSION['user_id']]);
    }
    $pdo->commit();
    $n = count($ids);
    redirect_with('site/frontend/post.php', 'success', $n > 1 ? "Post envoyÃ© Ã  $n clients." : 'Post envoyÃ©.');
} catch (PDOException $e) {
    $pdo->rollBack();
    log_error($e);
    $retourErreur("Le post n'a pas pu Ãªtre envoyÃ©.");
}
