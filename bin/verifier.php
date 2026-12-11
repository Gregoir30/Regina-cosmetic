<?php
/**
 * Vérifie la syntaxe de tous les fichiers PHP du projet : composer check.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$racine = dirname(__DIR__);
$fichiers = new RegexIterator(
    new RecursiveIteratorIterator(new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS)),
    '#^(?!.*[\\\\/](vendor|\.git)[\\\\/]).+\.php$#'
);

$erreurs = 0;
$total = 0;
foreach ($fichiers as $fichier) {
    $total++;
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg((string) $fichier) . ' 2>&1', $sortie, $code);
    if ($code !== 0) {
        $erreurs++;
        echo implode("\n", $sortie) . "\n";
    }
    $sortie = [];
}

echo $erreurs ? "$erreurs fichier(s) en erreur sur $total.\n" : "$total fichiers PHP : syntaxe correcte.\n";
exit($erreurs ? 1 : 0);
