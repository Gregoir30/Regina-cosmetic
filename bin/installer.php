<?php
/**
 * Installation du projet en une commande : composer setup (ou php bin/installer.php).
 *
 *   1. vérifie PHP et ses extensions ;
 *   2. configure l'accès à MySQL (config/config.local.php) s'il ne l'est pas encore ;
 *   3. crée la base et applique les migrations ;
 *   4. crée un compte administrateur s'il n'y en a aucun.
 *
 * Peut être relancé sans risque : chaque étape déjà faite est sautée.
 * Option --defaut : aucune question, valeurs par défaut (mot de passe admin généré).
 */

require_once __DIR__ . '/outils.php';

echo "Installation de " . boutique_nom() . "\n";

titre('1/4 PHP');
if (PHP_VERSION_ID < 80100) {
    erreur('PHP 8.1 ou plus est requis (version actuelle : ' . PHP_VERSION . ').');
}
$manquantes = array_filter(['pdo_mysql', 'fileinfo', 'mbstring'], fn ($ext) => !extension_loaded($ext));
if ($manquantes) {
    erreur('extension(s) PHP à activer dans php.ini : ' . implode(', ', $manquantes));
}
echo 'PHP ' . PHP_VERSION . " : OK\n";

titre('2/4 Connexion à MySQL');
$local = APP_ROOT . '/config/config.local.php';
$db = app_config()['db'];
$parEnvironnement = array_filter(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'], fn ($v) => getenv($v) !== false);
if (is_file($local)) {
    echo "Configuration existante : config/config.local.php\n";
} elseif ($parEnvironnement) {
    echo 'Configuration par variables d\'environnement (' . implode(', ', $parEnvironnement) . ") : aucun fichier écrit.\n";
} else {
    echo "Valeurs par défaut adaptées à WAMP ; appuyez sur Entrée pour les garder.\n";
    $db = [
        'host' => demander('Serveur MySQL', $db['host']),
        'name' => demander('Nom de la base (créée si besoin)', $db['name']),
        'user' => demander('Utilisateur MySQL', $db['user']),
        'pass' => demander('Mot de passe MySQL', $db['pass']),
    ];
}
if (!preg_match('/^[A-Za-z0-9_]+$/', $db['name'])) {
    erreur("nom de base invalide : {$db['name']} (lettres, chiffres et _ uniquement)");
}
$pdo = connexion_serveur($db);
if (is_string($pdo)) {
    erreur("connexion à MySQL impossible ($pdo).\n"
        . "Vérifiez que MySQL est démarré (icône WAMP verte) et les identifiants, puis relancez.");
}
echo "Connexion à MySQL ({$db['user']}@{$db['host']}) : OK\n";
if (!is_file($local) && !$parEnvironnement) {
    $contenu = "<?php\n// Configuration locale (non versionnée), créée par bin/installer.php\nreturn " . var_export(['db' => $db], true) . ";\n";
    file_put_contents($local, $contenu);
    echo "Configuration enregistrée dans config/config.local.php\n";
}

titre('3/4 Base de données');
passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(APP_ROOT . '/database/migrate.php'), $code);
if ($code !== 0) {
    erreur('les migrations ont échoué (voir le message ci-dessus).');
}

titre('4/4 Compte administrateur');
$pdo->exec("USE `{$db['name']}`");
$nbAdmins = (int) $pdo->query('SELECT COUNT(*) FROM administrateurs')->fetchColumn();
if ($nbAdmins > 0) {
    echo "$nbAdmins administrateur(s) déjà présent(s) : étape sautée (composer admin pour en ajouter).\n";
} else {
    [$email, $genere] = creer_administrateur($pdo);
    afficher_administrateur($email, $genere);
}

echo "\nInstallation terminée. Lancez le site avec :\n  composer start\n(ou php bin/serveur.php), puis ouvrez http://localhost:8000\n";

function boutique_nom(): string
{
    return (string) (app_config()['boutique']['nom'] ?? 'Regina');
}
