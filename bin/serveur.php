<?php
/**
 * Lance le site avec le serveur intégré de PHP : composer start (ou php bin/serveur.php).
 * Port facultatif : composer start -- 8080   (par défaut 8000).
 * Arrêt : Ctrl+C.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$port = $argv[1] ?? '8000';
if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
    fwrite(STDERR, "Port invalide : $port\n");
    exit(1);
}

// Port déjà utilisé ? (un autre serveur, ou le site déjà lancé ; localhost peut être IPv4 ou IPv6)
foreach (['127.0.0.1', '[::1]'] as $hote) {
    $test = @fsockopen($hote, (int) $port, $errno, $errstr, 0.5);
    if (!$test) {
        continue;
    }
    fclose($test);
    fwrite(STDERR, "Le port $port est déjà utilisé. Arrêtez l'autre serveur ou choisissez un autre port : composer start -- 8080\n");
    exit(1);
}

$racine = dirname(__DIR__);
if (!is_file($racine . '/config/config.local.php') && getenv('DB_NAME') === false) {
    echo "Astuce : lancez d'abord « composer setup » pour configurer la base.\n";
}

echo "Site disponible sur http://localhost:$port  (Ctrl+C pour arrêter)\n\n";
passthru(implode(' ', array_map('escapeshellarg', [
    PHP_BINARY, '-S', "localhost:$port", '-t', $racine . '/public', $racine . '/public/index.php',
])), $code);
exit($code);
