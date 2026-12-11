<?php
/**
 * Configuration de l'application.
 *
 * Les valeurs par défaut correspondent à une installation WAMP locale.
 * Pour les surcharger : variables d'environnement (DB_HOST, DB_NAME, DB_USER,
 * DB_PASS, APP_DEBUG) ou fichier config/config.local.php (non versionné,
 * voir config.local.php.example).
 */

$env = static function (string $key, $default) {
    $value = getenv($key);
    return $value === false ? $default : $value;
};

$config = [
    'db' => [
        'host' => $env('DB_HOST', 'localhost'),
        'name' => $env('DB_NAME', 'regina'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASS', ''),
    ],
    // En mode debug, les erreurs techniques sont affichées (jamais en production).
    'debug' => filter_var($env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),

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

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
