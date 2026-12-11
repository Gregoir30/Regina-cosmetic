<?php
/**
 * Routage : génération des URL à partir du nom des routes (route()) et recherche de
 * la route qui correspond à une requête (route_trouver()). La table est dans
 * config/routes.php ; le point d'entrée unique est index.php à la racine.
 */

/** Table des routes (config/routes.php). */
function routes(): array
{
    static $routes = null;
    if ($routes === null) {
        $routes = require APP_ROOT . '/config/routes.php';
    }
    return $routes;
}

/**
 * URL d'une route nommée. Les paramètres du chemin ({id}) sont remplacés, les autres
 * forment la chaîne de requête (les valeurs null ou '' sont ignorées).
 *
 *   route('produit', ['id' => 5])              /produit/5
 *   route('catalogue', ['categorie' => 3])     /catalogue?categorie=3
 */
function route(string $nom, array $params = []): string
{
    $routes = routes();
    if (!isset($routes[$nom])) {
        throw new InvalidArgumentException("Route inconnue : $nom");
    }
    $chemin = preg_replace_callback('/\{(\w+)\}/', function (array $m) use (&$params, $nom): string {
        if (!isset($params[$m[1]]) || $params[$m[1]] === '') {
            throw new InvalidArgumentException("Paramètre « {$m[1]} » manquant pour la route $nom");
        }
        $valeur = rawurlencode((string) $params[$m[1]]);
        unset($params[$m[1]]);
        return $valeur;
    }, $routes[$nom][1]);

    $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
    return url(ltrim($chemin, '/')) . ($params ? '?' . http_build_query($params) : '');
}

/** Chemin de la requête courante, sans le dossier du projet ni la chaîne de requête. */
function chemin_requete(): string
{
    $chemin = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    $base = rtrim(url(''), '/');
    if ($base !== '' && stripos($chemin, $base) === 0) {
        $chemin = substr($chemin, strlen($base));
    }
    $chemin = '/' . trim($chemin, '/');
    // Accès direct par .../public/... (WAMP sans réécriture racine)
    if ($chemin === '/public' || str_starts_with($chemin, '/public/')) {
        $chemin = '/' . ltrim(substr($chemin, strlen('/public')), '/');
    }
    return $chemin;
}

/**
 * Cherche la route d'une requête.
 * Retourne ['nom' => …, 'script' => …, 'params' => […]] ; null si aucun chemin ne
 * correspond ; ['methodes' => [...]] si le chemin existe pour d'autres méthodes (405).
 */
function route_trouver(string $methode, string $chemin): ?array
{
    $methode = $methode === 'HEAD' ? 'GET' : strtoupper($methode);
    $autorisees = [];
    foreach (routes() as $nom => [$methodes, $modele, $script]) {
        $regex = '#^' . preg_replace('/\\\\\{(\w+)\\\\\}/', '(?P<$1>[1-9][0-9]{0,9})', preg_quote($modele, '#')) . '$#';
        if (!preg_match($regex, $chemin, $m)) {
            continue;
        }
        $liste = explode('|', $methodes);
        if (!in_array($methode, $liste, true)) {
            $autorisees = array_merge($autorisees, $liste);
            continue;
        }
        $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
        return ['nom' => $nom, 'script' => $script, 'params' => $params];
    }
    return $autorisees ? ['methodes' => array_values(array_unique($autorisees))] : null;
}

/**
 * Anciennes adresses (fichiers .php) : route équivalente, pour une redirection
 * permanente. Retourne l'URL ou null.
 */
function ancienne_adresse(string $chemin, array $query): ?string
{
    $id = isset($query['id']) && ctype_digit((string) $query['id']) && (int) $query['id'] > 0 ? (int) $query['id'] : null;
    unset($query['id']);

    $correspondances = [
        '/index.php'                             => 'accueil',
        '/site/frontend/index.php'               => 'accueil',
        '/site/frontend/section1.php'            => 'catalogue',
        '/site/frontend/section2.php'            => 'catalogue',
        '/site/frontend/section3.php'            => 'panier',
        '/site/frontend/section4.php'            => 'recherche',
        '/site/frontend/section5.php'            => 'contact',
        '/site/backend/view_product.php'         => $id ? 'produit' : 'catalogue',
        '/loginpage/login.php'                   => 'connexion',
        '/loginpage/admin_login.php'             => 'connexion',
        '/loginpage/register.php'                => 'inscription',
        '/loginpage/logout.php'                  => 'deconnexion',
        '/loginpage/mycount.php'                 => 'compte',
        '/loginpage/mot_de_passe.php'            => 'compte.mot_de_passe',
        '/site/frontend/admin.php'               => 'admin',
        '/site/backend/products.php'             => 'admin.produits',
        '/site/backend/edit_admin_product.php'   => $id ? 'admin.produits.modifier' : 'admin.produits.nouveau',
        '/site/backend/v_commande.php'           => 'admin.commandes',
        '/loginpage/view.php'                    => 'admin.clients',
        '/loginpage/u_view.php'                  => $id ? 'admin.clients.voir' : 'admin.clients',
        '/loginpage/edit.php'                    => $id ? 'admin.clients.modifier' : 'admin.clients',
        '/site/frontend/post.php'                => 'admin.posts',
        '/site/backend/v_messages.php'           => 'admin.messages',
    ];
    $nom = $correspondances[$chemin] ?? null;
    if ($nom === null) {
        return null;
    }
    if (str_contains(routes()[$nom][1], '{id}')) {
        $query['id'] = $id;
    }
    return route($nom, $query);
}
