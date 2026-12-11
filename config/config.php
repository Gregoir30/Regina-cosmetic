<?php
/**
 * Configuration de l'application.
 *
 * Les valeurs par défaut correspondent à une installation WAMP locale.
 * Pour les surcharger : variables d'environnement (DB_HOST, DB_NAME, DB_USER,
 * DB_PASS, APP_DEBUG) ou fichier config/config.local.php (non versionné,
 * voir config.local.php.example).
 */

$config = [
    'db' => [
        'host' => 'localhost',
        'name' => 'regina',
        'user' => 'root',
        'pass' => '',
    ],
    // En mode debug, les erreurs techniques sont affichées (jamais en production).
    'debug' => false,

    // Informations de la boutique (affichées dans le pied de page, le contact...)
    'boutique' => [
        'nom'       => 'Regina Cosmétics',
        'devise'    => '€',
        'adresse'   => '123, Rue du Cosmétique, Lomé, Togo',
        'telephone' => '+228 90 41 61 17',
        'email'     => 'contact@vente-produits-cosmetiques.tg',
        'whatsapp'  => 'https://wa.me/message/KSKZCGZPXVSPN1',
    ],
];

// Priorité : variables d'environnement > config.local.php > valeurs ci-dessus
$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}
foreach (['host' => 'DB_HOST', 'name' => 'DB_NAME', 'user' => 'DB_USER', 'pass' => 'DB_PASS'] as $cle => $variable) {
    if (getenv($variable) !== false) {
        $config['db'][$cle] = getenv($variable);
    }
}
if (getenv('APP_DEBUG') !== false) {
    $config['debug'] = getenv('APP_DEBUG');
}
$config['debug'] = filter_var($config['debug'], FILTER_VALIDATE_BOOLEAN);

return $config;
