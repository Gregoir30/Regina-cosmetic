<?php
/**
 * Applique les migrations de database/migrations/ dans l'ordre (nom de fichier).
 *
 * Usage (en ligne de commande) :
 *   php database/migrate.php            crée la base si besoin et applique les migrations en attente
 *   php database/migrate.php --status   liste les migrations appliquées / en attente
 *
 * Paramètres de connexion : config/config.php (variables DB_* ou config.local.php).
 * Chaque migration appliquée est enregistrée dans la table `migrations` :
 * elle ne sera jamais rejouée. Pour faire évoluer le schéma, ajouter un
 * nouveau fichier (ex. 004_ajout_colonne.sql) au lieu de modifier un ancien.
 *
 * Deux formats de migration :
 *   - NNN_description.sql : instructions SQL séparées par « ; » en fin de ligne ;
 *   - NNN_description.php : fichier qui retourne une fonction
 *     function (PDO $pdo, array $db): ?string, pour les traitements impossibles
 *     en SQL pur (ex. hacher des mots de passe). Le texte retourné est affiché.
 *     Une exception arrête le processus sans enregistrer la migration.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ce script s'exécute en ligne de commande uniquement.\n");
}

require_once __DIR__ . '/../includes/bootstrap.php';

$c = app_config()['db'];
$statusOnly = in_array('--status', $argv, true);

if (!preg_match('/^[A-Za-z0-9_]+$/', $c['name'])) {
    fwrite(STDERR, "Nom de base invalide : {$c['name']}\n");
    exit(1);
}

try {
    // 1. Connexion au serveur, création de la base si elle n'existe pas
    $pdo = new PDO("mysql:host={$c['host']};charset=utf8mb4", $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $existe = (bool) $pdo->query('SELECT 1 FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = '
        . $pdo->quote($c['name']))->fetchColumn();

    if ($statusOnly && !$existe) {
        echo "La base `{$c['name']}` n'existe pas encore. Migrations en attente :\n";
        foreach (fichiers_migrations() as $f) {
            echo '[en attente] ' . basename($f) . "\n";
        }
        exit(0);
    }

    if (!$existe) {
        $pdo->exec("CREATE DATABASE `{$c['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "Base `{$c['name']}` créée.\n";
    }
    $pdo->exec("USE `{$c['name']}`");

    // Garde-fou : une base de l'ancien site (avant les migrations) ne peut pas être
    // migrée sur place. On crée une nouvelle base et on y importe les données (003).
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('utilisateurs', $tables, true) && !in_array('migrations', $tables, true)) {
        fwrite(STDERR, "La base `{$c['name']}` contient l'ancien schéma du site (sans suivi des migrations).\n"
            . "Elle n'est pas modifiée. Utilisez une nouvelle base, ses données y seront importées :\n"
            . "  DB_NAME=regina IMPORT_SOURCE_DB={$c['name']} php database/migrate.php\n");
        exit(1);
    }

    // 2. Table de suivi des migrations
    $pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        fichier VARCHAR(255) NOT NULL,
        applique_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_migrations_fichier (fichier)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $appliquees = $pdo->query('SELECT fichier FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
    $fichiers = fichiers_migrations();

    $enAttente = array_values(array_filter($fichiers, fn ($f) => !in_array(basename($f), $appliquees, true)));

    if ($statusOnly) {
        foreach ($fichiers as $f) {
            $nom = basename($f);
            echo (in_array($nom, $appliquees, true) ? '[appliquée]  ' : '[en attente] ') . $nom . "\n";
        }
        exit(0);
    }

    if (!$enAttente) {
        echo "Base `{$c['name']}` à jour : aucune migration en attente.\n";
        exit(0);
    }

    // 3. Application des migrations en attente, dans l'ordre
    foreach ($enAttente as $f) {
        $nom = basename($f);
        echo "Application de $nom ... ";

        $compteRendu = null;
        if (str_ends_with($nom, '.php')) {
            $migration = require $f;
            if (!is_callable($migration)) {
                throw new RuntimeException("$nom doit retourner une fonction (PDO \$pdo, array \$db).");
            }
            $compteRendu = $migration($pdo, $c);
        } else {
            foreach (sql_statements((string) file_get_contents($f)) as $sql) {
                $pdo->exec($sql);
            }
        }
        $pdo->prepare('INSERT INTO migrations (fichier) VALUES (?)')->execute([$nom]);

        echo "OK\n";
        if ($compteRendu) {
            echo '  ' . str_replace("\n", "\n  ", rtrim($compteRendu)) . "\n";
        }
    }

    echo count($enAttente) . " migration(s) appliquée(s) sur `{$c['name']}`.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "\nÉchec : " . $e->getMessage() . "\n");
    if (isset($nom)) {
        fwrite(STDERR, "La migration $nom n'a pas été enregistrée ; corrigez-la puis relancez.\n");
        if (str_ends_with($nom, '.sql')) {
            fwrite(STDERR, "Note : MySQL valide chaque CREATE TABLE immédiatement, supprimez les tables déjà créées si besoin.\n");
        }
    }
    exit(1);
}

/** Fichiers de migration (.sql et .php), triés par nom. */
function fichiers_migrations(): array
{
    $fichiers = array_merge(glob(__DIR__ . '/migrations/*.sql'), glob(__DIR__ . '/migrations/*.php'));
    sort($fichiers, SORT_STRING);
    return $fichiers;
}

/**
 * Découpe un fichier SQL en instructions (séparateur : « ; » en fin de ligne),
 * en ignorant les lignes de commentaire « -- ».
 */
function sql_statements(string $sql): array
{
    $lignes = array_filter(
        preg_split('/\R/', $sql),
        fn ($l) => !preg_match('/^\s*--/', $l)
    );
    $parts = preg_split('/;\s*$/m', implode("\n", $lignes));
    return array_values(array_filter(array_map('trim', $parts), 'strlen'));
}
