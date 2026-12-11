<?php
/**
 * Connexion unique à la base de données (PDO).
 */

require_once __DIR__ . '/bootstrap.php';

/**
 * Retourne la connexion PDO partagée (créée au premier appel).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $c = app_config()['db'];
        $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('[Regina] Connexion BD impossible : ' . $e->getMessage());
            http_response_code(500);
            exit(app_config()['debug']
                ? 'Erreur de connexion à la base de données : ' . $e->getMessage()
                : 'Service momentanément indisponible. Veuillez réessayer plus tard.');
        }
    }

    return $pdo;
}
