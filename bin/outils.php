<?php
/**
 * Fonctions communes aux scripts de bin/ (ligne de commande uniquement).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../app/lib/bootstrap.php';

/** Mode non interactif : --defaut, ou entrée standard qui n'est pas un terminal. */
function non_interactif(): bool
{
    global $argv;
    return in_array('--defaut', $argv ?? [], true) || !stream_isatty(STDIN);
}

/** Pose une question ; Entrée (ou mode non interactif) garde la valeur par défaut. */
function demander(string $question, string $defaut = ''): string
{
    if (non_interactif()) {
        return $defaut;
    }
    echo $question . ($defaut !== '' ? " [$defaut]" : '') . ' : ';
    $reponse = trim((string) fgets(STDIN));
    return $reponse === '' ? $defaut : $reponse;
}

function titre(string $texte): void
{
    echo "\n== $texte\n";
}

function erreur(string $texte): never
{
    fwrite(STDERR, "\nErreur : $texte\n");
    exit(1);
}

/** Connexion au serveur MySQL (sans choisir de base), ou message d'erreur. */
function connexion_serveur(array $db): PDO|string
{
    try {
        return new PDO("mysql:host={$db['host']};charset=utf8mb4", $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    } catch (PDOException $e) {
        return $e->getMessage();
    }
}

/** Mot de passe aléatoire lisible (16 caractères). */
function mot_de_passe_aleatoire(): string
{
    return rtrim(strtr(base64_encode(random_bytes(12)), '+/', 'Kx'), '=');
}

/**
 * Crée un administrateur (questions, ou valeurs par défaut en mode non interactif).
 * Retourne [email, mot de passe en clair si généré, sinon null].
 */
function creer_administrateur(PDO $pdo): array
{
    $email = demander('Email de l\'administrateur', 'admin@regina.local');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        erreur("adresse email invalide : $email");
    }
    $stmt = $pdo->prepare('SELECT 1 FROM administrateurs WHERE email = ? UNION SELECT 1 FROM utilisateurs WHERE email = ?');
    $stmt->execute([$email, $email]);
    if ($stmt->fetchColumn()) {
        erreur("un compte utilise déjà l'adresse $email");
    }
    $prenom = demander('Prénom', 'Admin');
    $nom = demander('Nom', 'Regina');
    $mdp = demander('Mot de passe (8 caractères minimum, laisser vide pour en générer un)');
    $genere = null;
    if ($mdp === '') {
        $mdp = $genere = mot_de_passe_aleatoire();
    } elseif (mb_strlen($mdp) < 8) {
        erreur('le mot de passe doit contenir au moins 8 caractères');
    }
    $pdo->prepare('INSERT INTO administrateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)')
        ->execute([$nom, $prenom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
    return [$email, $genere];
}

/** Affiche les identifiants du compte créé. */
function afficher_administrateur(string $email, ?string $genere): void
{
    echo "Administrateur créé : $email\n";
    if ($genere !== null) {
        echo "Mot de passe généré : $genere\n";
        echo "Notez-le : il n'est affiché qu'une fois (modifiable ensuite dans l'administration, menu « Mot de passe »).\n";
    }
}
