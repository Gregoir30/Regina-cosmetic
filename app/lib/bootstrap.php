<?php
/**
 * Point d'entrée commun : configuration et chemins de l'application.
 */

define('APP_ROOT', dirname(__DIR__, 2));          // racine du projet
define('PUBLIC_ROOT', APP_ROOT . '/public');       // seul dossier servi par le serveur web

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
 * URL absolue (depuis la racine web) d'un chemin du site : fichier de public/
 * (ex. url('asset/css/app.css')) ; pour une page, utiliser route().
 * Le préfixe est déduit du contrôleur frontal public/index.php, ce qui fonctionne :
 *   - serveur intégré ou hôte virtuel pointant sur public/ : http://localhost:8000/
 *   - WAMP dans un sous-dossier (.htaccess racine) : http://localhost/Regina-cosmetic/
 */
function url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $base = '';
        if (!in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
            $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
            if (str_ends_with($base, '/public')) {
                $base = substr($base, 0, -strlen('/public'));
            }
        }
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
