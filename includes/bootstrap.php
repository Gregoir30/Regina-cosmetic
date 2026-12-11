<?php
/**
 * Point d'entrée commun : configuration et chemins de l'application.
 */

define('APP_ROOT', dirname(__DIR__));

/**
 * Configuration (voir config/config.php).
 */
function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require APP_ROOT . '/config/config.php';
    }
    return $config;
}

/**
 * URL absolue (depuis la racine web) d'un chemin relatif à la racine du projet.
 * Fonctionne que le projet soit servi à la racine (php -S) ou dans un
 * sous-dossier (WAMP : http://localhost/Regina-cosmetic/).
 */
function url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
        $root = realpath(APP_ROOT) ?: APP_ROOT;
        $base = '';
        if ($docRoot !== '' && stripos($root, $docRoot) === 0) {
            $base = str_replace('\\', '/', substr($root, strlen($docRoot)));
        }
        $base = rtrim($base, '/');
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Redirection puis arrêt du script.
 * $cible : URL produite par route() (commence par « / »), ou chemin relatif au projet.
 */
function redirect(string $cible): void
{
    header('Location: ' . (str_starts_with($cible, '/') ? $cible : url($cible)));
    exit;
}

require_once __DIR__ . '/router.php';
