<?php
/**
 * Point d'entrée unique du site (contrôleur frontal).
 *
 * Toutes les requêtes arrivent ici :
 *   - Apache/WAMP : par la réécriture du fichier .htaccess ;
 *   - serveur intégré : php -S localhost:8000 -t public public/index.php (composer start)
 *
 * La route correspondant à la méthode et au chemin (config/routes.php) désigne le
 * script à exécuter ; les paramètres du chemin ({id}) sont placés dans $_GET.
 * Les anciennes adresses en .php sont redirigées vers leur nouvelle adresse.
 */

require_once __DIR__ . '/../app/lib/bootstrap.php';

$__chemin = chemin_requete();
$__methode = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Serveur intégré : les fichiers statiques (asset/) sont servis tels quels.
if (PHP_SAPI === 'cli-server' && str_starts_with($__chemin, '/asset/')) {
    $__fichier = realpath(PUBLIC_ROOT . $__chemin);
    $__dossier = realpath(PUBLIC_ROOT . '/asset');
    if ($__fichier && $__dossier && str_starts_with($__fichier, $__dossier . DIRECTORY_SEPARATOR) && is_file($__fichier)) {
        return false;
    }
}

$__route = route_trouver($__methode, $__chemin);

if (isset($__route['script'])) {
    $_GET = array_merge($_GET, $__route['params']);
    $_REQUEST = array_merge($_REQUEST, $__route['params']);
    unset($__chemin, $__methode, $__fichier, $__dossier);
    require APP_ROOT . '/' . $__route['script'];
    exit;
}

if (isset($__route['methodes'])) {
    http_response_code(405);
    header('Allow: ' . implode(', ', $__route['methodes']));
    exit('Méthode non autorisée.');
}

if (in_array($__methode, ['GET', 'HEAD'], true) && ($__nouvelle = ancienne_adresse($__chemin, $_GET))) {
    header('Location: ' . $__nouvelle, true, 301);
    exit;
}

// Aucune route : page 404
require_once APP_ROOT . '/app/lib/layout.php';
http_response_code(404);
layout_start('Page introuvable');
?>
<div class="card">
    <?= etat_vide('bi-signpost-split', "Cette page n'existe pas ou a été déplacée.",
        '<a class="btn btn-primary" href="' . e(route('accueil')) . '">Retour à l\'accueil</a> '
        . '<a class="btn btn-outline-primary" href="' . e(route('catalogue')) . '">Voir le catalogue</a>') ?>
</div>
<?php layout_end();
