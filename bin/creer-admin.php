<?php
/**
 * Crée un compte administrateur : composer admin (ou php bin/creer-admin.php).
 * Option --defaut : aucune question (admin@regina.local, mot de passe généré).
 */

require_once __DIR__ . '/outils.php';

$db = app_config()['db'];
$pdo = connexion_serveur($db);
try {
    if (is_string($pdo)) {
        throw new RuntimeException($pdo);
    }
    $pdo->exec("USE `{$db['name']}`");
    $pdo->query('SELECT 1 FROM administrateurs LIMIT 1');
} catch (Throwable $e) {
    erreur("base `{$db['name']}` inaccessible ou non installée : lancez d'abord composer setup.");
}

[$email, $genere] = creer_administrateur($pdo);
afficher_administrateur($email, $genere);
