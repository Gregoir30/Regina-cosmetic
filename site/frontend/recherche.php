<?php
// API de recherche de produits (JSON), appelée par section4.php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$query = trim((string) ($_GET['query'] ?? ''));
if ($query === '') {
    echo '[]';
    exit;
}

try {
    // Les jokers LIKE saisis par l'utilisateur (% et _) sont traités comme du texte
    $stmt = db()->prepare("SELECT * FROM produits WHERE nom LIKE ?");
    $stmt->execute(['%' . addcslashes($query, '%_\\') . '%']);
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erreur' => log_error($e)]);
}
